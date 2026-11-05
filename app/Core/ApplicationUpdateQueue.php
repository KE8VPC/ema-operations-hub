<?php
declare(strict_types=1);
namespace App\Core;

use App\Updates\{Engine,Package,Service,Trust};

/** Orchestrates the existing single-release engine; never skips its safeguards. */
final class ApplicationUpdateQueue
{
    private static function path(string $id): string
    {
        if (!preg_match('/^[a-f0-9]{32}$/D', $id)) throw new \RuntimeException('Invalid update queue.');
        $path = Service::directory().'/queue-'.$id;
        if (is_link($path)) throw new \RuntimeException('Linked update queue.');
        return $path;
    }

    public static function active(): ?array
    {
        if (!Service::configured()) return null;
        $pointer = Service::directory().'/queue-active.json';
        if (is_link($pointer)) throw new \RuntimeException('Linked update queue journal.');
        if (!is_file($pointer)) return null;
        $id = Trust::json((string)file_get_contents($pointer))['id'] ?? '';
        $file = self::path($id).'/state.json';
        if (is_link($file)) throw new \RuntimeException('Linked update queue state.');
        $state = Trust::json((string)file_get_contents($file));
        if (($state['id'] ?? '') !== $id || ($state['format']??'')!=='opshub-update-queue-v1') throw new \RuntimeException('Unsupported update queue identity or format.');
        return $state;
    }

    public static function pending(): bool
    {
        $queue = self::active();
        return $queue && !in_array($queue['phase'], ['complete','cancelled'], true);
    }

    public static function assertNoPending(): void
    {
        if (self::pending()) throw new HttpException(409, 'Finish or cancel the prepared update queue first.');
    }

    private static function save(array $queue): array
    {
        Engine::write(self::path($queue['id']).'/state.json', $queue);
        return $queue;
    }

    private static function lock(): mixed
    {
        $path = Service::directory().'/queue-worker.lock';
        if (is_link($path)) throw new \RuntimeException('Linked update queue lock.');
        $handle = fopen($path, 'c');
        if (!$handle || !flock($handle, LOCK_EX|LOCK_NB)) {if (is_resource($handle)) fclose($handle); throw new \RuntimeException('Another queue action is running.');}
        chmod($path, 0600);
        return $handle;
    }

    private static function unlock(mixed $lock): void {flock($lock, LOCK_UN); fclose($lock);}

    private static function environment(): array
    {
        if (version_compare(PHP_VERSION,'8.2','<') || PHP_INT_SIZE < 8 || !extension_loaded('curl') || !extension_loaded('openssl') || !function_exists('sodium_crypto_sign_verify_detached') || !class_exists(\ZipArchive::class) || !\ZipArchive::isEncryptionMethodSupported(\ZipArchive::EM_AES_256)) throw new \RuntimeException('Queued updates require 64-bit PHP 8.2+, cURL, OpenSSL, Sodium and ZIP with AES-256.');
        if (\App\Updates\Gate::maintenance()) throw new \RuntimeException('Finish the current installation before preparing another release.');
        if (Migrations::pending()) throw new \RuntimeException('Apply existing Core database updates before preparing a release.');
        $modules = array_keys(ModuleRegistry::enabled());
        foreach ($modules as $id) if (ModuleMigrator::pending(ModuleRegistry::get($id))) throw new \RuntimeException('Apply existing module database updates first.');
        return $modules;
    }

    /** Validate every before-hash against the virtual result of the preceding release. */
    public static function validateChain(string $root, array $items, array $identity): void
    {
        $virtual = [];
        foreach ($items as $item) {
            $offer = $item['offer'];
            if ($offer['base_build'] !== $identity['build'] || $offer['build'] <= $identity['build'] || version_compare($offer['version'],$identity['version'],'<')) throw new \RuntimeException('The queue is not a continuous forward upgrade path.');
            if (version_compare(PHP_VERSION,$item['manifest']['min_php'],'<')) throw new \RuntimeException('A queued release requires a newer PHP version.');
            foreach ($item['manifest']['files'] as $file) {
                $path = $file['path'];
                if (!array_key_exists($path, $virtual)) {
                    $destination = Package::destination($root, $path);
                    $virtual[$path] = is_file($destination) ? hash_file('sha256',$destination) : null;
                }
                if ($virtual[$path] !== $file['previous_sha256']) throw new \RuntimeException('Queued release baseline conflict: '.$path);
                $virtual[$path] = $file['sha256'];
            }
            $identity = ['build'=>$offer['build'],'version'=>$offer['version']];
        }
    }

    private static function stageRun(array $queue): array
    {
        $item = $queue['items'][$queue['index']];
        $lock = Service::lock();
        try {
            $active = Service::active();
            if ($active && !in_array($active['phase'], ['complete','cancelled'], true)) {
                if ($active['phase'] === 'staged' && $active['offer']['package_sha256'] === $item['offer']['package_sha256']) return $active;
                throw new \RuntimeException('Another release is unfinished; inspect its recorded state.');
            }
            $modules = self::environment();
            $archive = self::path($queue['id']).'/'.$queue['index'].'.zip';
            $offer = Package::localOffer($archive, Service::key(), Service::floor());
            if (!hash_equals($item['offer']['package_sha256'], $offer['package_sha256'])) throw new \RuntimeException('Private queued package changed.');
            $manifest = Package::inspect($archive,Service::key(),$offer);
            if ($manifest !== $item['manifest']) throw new \RuntimeException('Queue journal differs from the signed release.');
            Service::preflightModules($manifest,$archive,$modules);
            $version = (string)Database::connection()->query('SELECT VERSION()')->fetchColumn();
            if (stripos($version,'mariadb') !== false || version_compare(preg_replace('/[^0-9.].*$/','',$version),$manifest['min_mysql'],'<')) throw new \RuntimeException('A queued release requires a compatible MySQL server.');
            BackupVault::inventory(Database::connection());
            $state = Service::engine()->stage($archive,$offer,Service::key(),Service::moduleOrder($modules));
            Engine::write(Service::directory().'/active.json',['id'=>$state['id']]);
            Engine::write(Service::directory().'/highest.json',['sequence'=>max(Service::floor(),$offer['sequence'])]);
            Audit::log('application_update.queue_release_staged','application_update',null,['queue'=>$queue['id'],'run'=>$state['id'],'build'=>$offer['build']]);
            return $state;
        } finally {self::unlock($lock);}
    }

    public static function stage(string $mode, string $plan): array
    {
        if (!in_array($mode,['next','all'],true)) throw new HttpException(422,'Choose next or all updates.');
        $lock = self::lock(); $queue = null;
        try {
            self::assertNoPending(); self::environment();
            $active = Service::active();
            if ($active && !in_array($active['phase'],['complete','cancelled'],true)) throw new \RuntimeException('Finish or cancel the existing release first.');
            $identity = Trust::json((string)file_get_contents(ROOT_PATH.'/app/release.json'));
            $catalog = LocalUpdateCatalog::scan(ROOT_PATH,$identity,Service::key(),Service::floor());
            if (!hash_equals($catalog['plan'],$plan)) throw new \RuntimeException('Uploaded packages or installed build changed. Refresh the queue.');
            if (!$catalog['chain'] || $mode === 'all' && $catalog['problem']) throw new \RuntimeException($catalog['problem'] ?? 'No continuous update is available.');
            $selected = $mode === 'next' ? [$catalog['chain'][0]] : $catalog['chain'];
            $size = array_sum(array_column(array_column($selected,'offer'),'package_bytes'));
            $free = disk_free_space(Service::directory());
            if ($free === false || $free < $size*2+50*1024*1024) throw new \RuntimeException('Not enough private storage for this queue.');
            $id = bin2hex(random_bytes(16)); $directory = self::path($id);
            if (!mkdir($directory,0700)) throw new \RuntimeException('Could not create private update queue.');
            $items = [];
            foreach ($selected as $index => $entry) {
                $source = ROOT_PATH.'/updates/'.$entry['name']; $target = $directory.'/'.$index.'.zip';
                if (is_link(ROOT_PATH.'/updates') || is_link($source)) throw new \RuntimeException('Linked uploaded package.');
                $input = $output = null;
                try {
                    $input = fopen($source,'rb'); $output = fopen($target,'xb');
                    if (!$input || !$output) throw new \RuntimeException('Could not copy uploaded package into private storage.');
                    chmod($target,0600); $bytes = stream_copy_to_stream($input,$output,Trust::MAX_PACKAGE+1);
                    if ($bytes !== $entry['offer']['package_bytes']) throw new \RuntimeException('Uploaded package changed during preparation.');
                } finally {if (is_resource($input)) fclose($input); if (is_resource($output)) fclose($output);}
                $manifest = Package::inspect($target,Service::key(),$entry['offer']);
                $items[] = ['name'=>$entry['name'],'offer'=>$entry['offer'],'manifest'=>$manifest];
            }
            self::validateChain(ROOT_PATH,$items,$identity);
            $mysql=(string)Database::connection()->query('SELECT VERSION()')->fetchColumn();
            foreach($items as $item)if(stripos($mysql,'mariadb')!==false||version_compare(preg_replace('/[^0-9.].*$/','',$mysql),$item['manifest']['min_mysql'],'<'))throw new \RuntimeException('A queued release requires a newer compatible MySQL server.');
            $queue = ['format'=>'opshub-update-queue-v1','id'=>$id,'phase'=>'staged','index'=>0,'items'=>$items,'runs'=>[],'owner'=>null,'error'=>null,'created'=>time()];
            self::save($queue); Engine::write(Service::directory().'/queue-active.json',['id'=>$id]);
            $run = self::stageRun($queue); $queue['runs'][0] = $run['id'];
            Audit::log('application_update.queue_prepared','application_update',null,['queue'=>$id,'builds'=>array_column(array_column($items,'offer'),'build')]);
            return self::save($queue);
        } catch (\Throwable $error) {
            if ($queue) {$queue['phase']='blocked';$queue['error']=$error->getMessage();self::save($queue);}
            throw $error;
        } finally {self::unlock($lock);}
    }

    private static function required(string $id): array
    {
        $queue = self::active();
        if (!$queue || $queue['id'] !== $id) throw new \RuntimeException('Update queue changed. Refresh this page.');
        return $queue;
    }

    public static function begin(string $id, int $owner): array
    {
        $lock = self::lock();
        try {
            $queue = self::required($id);
            if (!in_array($queue['phase'],['staged','running','next'],true)) throw new \RuntimeException('This queue requires review or is already finished.');
            $queue['owner'] = $owner; $queue['approved_at'] = time();
            if ($queue['phase'] === 'staged') {
                $run = Service::active();
                $expected = $queue['items'][$queue['index']]['offer']['package_sha256'];
                if (!$run || $run['offer']['package_sha256'] !== $expected || !in_array($run['phase'],['backup','copy','migrate','health','complete'],true)) $run=self::stageRun($queue);
                $queue['runs'][$queue['index']] = $run['id']; self::save($queue);
                if ($run['phase']==='staged') Service::action('begin',$run['id'],$owner);
                $queue['phase']='running';
            }
            return self::save($queue);
        } finally {self::unlock($lock);}
    }

    public static function step(string $id, int $owner): array
    {
        $lock = self::lock(); $queue = null; $working = false;
        try {
            $queue = self::required($id);
            if ($queue['owner'] !== $owner || !in_array($queue['phase'],['running','next'],true)) throw new \RuntimeException('Approve this queue before continuing.');
            $working = true;
            if ($queue['phase'] === 'next') {
                $run = Service::active();$expected=$queue['items'][$queue['index']]['offer']['package_sha256'];
                if (!$run || $run['offer']['package_sha256']!==$expected || !in_array($run['phase'],['backup','copy','migrate','health','complete'],true)) $run=self::stageRun($queue);
                $queue['runs'][$queue['index']]=$run['id'];self::save($queue);
                if($run['phase']==='staged')Service::action('begin',$run['id'],$owner);
                $queue['phase']='running';self::save($queue);
            }
            $run = Service::active(); $expected = $queue['items'][$queue['index']]['offer'];
            if (!$run || $run['id'] !== ($queue['runs'][$queue['index']]??'') || $run['offer']['package_sha256'] !== $expected['package_sha256']) throw new \RuntimeException('Active release does not match the approved queue.');
            // Reconcile a lost response after the engine completed, never rerun it.
            if ($run['phase'] !== 'complete') $run = Service::action('step',$run['id'],$owner);
            if ($run['phase'] === 'complete') {
                $identity = Service::engine()->identity();
                if ($identity['build'] !== $expected['build'] || $identity['version'] !== $expected['version']) throw new \RuntimeException('Completed release identity does not match the queue.');
                $queue['index']++;$queue['phase']=$queue['index']===count($queue['items'])?'complete':'next';
            }
            self::save($queue);
            return ['phase'=>$queue['phase'],'release_phase'=>$run['phase'],'index'=>$queue['index'],'count'=>count($queue['items']),'files'=>$run['copy_index'],'total'=>count($run['manifest']['files'])];
        } catch (\Throwable $error) {
            if ($queue && $working) {$queue['phase']='blocked';$queue['error']=$error->getMessage();self::save($queue);}
            throw $error;
        } finally {self::unlock($lock);}
    }

    public static function cancel(string $id, int $owner): void
    {
        $lock = self::lock();
        try {
            $queue = self::required($id);$run = Service::active();
            if(in_array($queue['phase'],['complete','cancelled'],true))throw new \RuntimeException('This queue has already finished.');
            if ($run && !in_array($run['phase'],['staged','complete','cancelled'],true)) throw new \RuntimeException('An approved release must finish or be recovered before cancelling the queue.');
            if ($run && $run['phase']==='staged') {
                $expected=$queue['items'][$queue['index']]['offer']['package_sha256']??'';
                if(!hash_equals($expected,$run['offer']['package_sha256']))throw new \RuntimeException('The staged release does not belong to this queue.');
                Service::action('cancel',$run['id'],$owner);
            }
            $queue['phase']='cancelled';self::save($queue);
            Audit::log('application_update.queue_cancelled','application_update',null,['queue'=>$id,'completed'=>$queue['index']]);
        } finally {self::unlock($lock);}
    }
}
