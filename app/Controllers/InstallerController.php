<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Clock; use App\Core\Config; use App\Core\Csrf; use App\Core\Database; use App\Core\HttpException; use App\Core\ModuleMigrator; use App\Core\ModuleRegistry; use App\Core\Request; use App\Core\Session; use App\Core\Url; use App\Core\View;

final class InstallerController
{
    public function handle(string $path): void
    {
        $detected=Url::detectBasePath();
        if ($detected!==''&&($path===$detected||str_starts_with($path,$detected.'/'))) $path=substr($path,strlen($detected))?:'/';
        if ($path === '/install/run' && Request::isPost()) { $this->install(); return; }
        $this->welcome();
    }
    private function checks(): array
    {
        $folders = ['config','storage','storage/logs','storage/uploads','storage/cache'];
        return [
            ['PHP 8.1 or newer', version_compare(PHP_VERSION,'8.1.0','>=')],
            ['PDO extension', extension_loaded('pdo')], ['PDO MySQL extension', extension_loaded('pdo_mysql')],
            ['cURL for bundled weather/reference modules', extension_loaded('curl')], ['DOM for reference imports', class_exists(\DOMDocument::class)],
            ['Multibyte text support', extension_loaded('mbstring')],
            ['OpenSSL extension', extension_loaded('openssl')], ['Sodium extension for authenticator 2FA', extension_loaded('sodium')], ['JSON extension', extension_loaded('json')], ['Fileinfo extension', extension_loaded('fileinfo')],
            ...array_map(fn($f) => ["Writable: $f", is_writable(ROOT_PATH . '/' . $f)], $folders),
        ];
    }
    private function welcome(): void
    {
        $checks=$this->checks(); $ready=!in_array(false,array_column($checks,1),true); $detectedPath=Url::detectBasePath();
        $scheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':'http'; $detectedUrl=$scheme.'://'.($_SERVER['HTTP_HOST']??'localhost').$detectedPath;
        View::render('installer',compact('checks','ready','detectedPath','detectedUrl'),'installer');
    }
    private function install(): void
    {
        Csrf::verify(); if (in_array(false,array_column($this->checks(),1),true)) throw new \RuntimeException('Server requirements are not satisfied.');
        $d=['host'=>trim((string)Request::input('db_host')),'port'=>(int)Request::input('db_port',3306),'name'=>trim((string)Request::input('db_name')),'user'=>trim((string)Request::input('db_user')),'password'=>(string)Request::input('db_password'),'charset'=>'utf8mb4'];
        $name=trim((string)Request::input('admin_name')); $email=filter_var(Request::input('admin_email'),FILTER_VALIDATE_EMAIL); $password=(string)Request::input('admin_password');
        $organization=trim((string)Request::input('organization_name')); $baseUrl=rtrim(trim((string)Request::input('base_url')),'/'); $basePath=trim((string)Request::input('base_path'));
        if (!$name||!$email||strlen($password)<12||!$organization||!$baseUrl) throw new \RuntimeException('Complete all required fields. Passwords must be at least 12 characters.');
        $basePath=$basePath===''?'':'/'.trim($basePath,'/');
        $timezone=trim((string)Request::input('timezone','America/New_York'));
        try { Clock::timezone($timezone); } catch (\InvalidArgumentException $e) { throw new HttpException(422,$e->getMessage()); }
        $url=parse_url($baseUrl);
        if(!filter_var($baseUrl,FILTER_VALIDATE_URL)||!in_array($url['scheme']??'', ['http','https'],true)||isset($url['user'])||isset($url['pass'])||isset($url['query'])||isset($url['fragment'])||rtrim($url['path']??'','/')!==$basePath||preg_match('~[\\\\\s?#]|(?:^|/)\.{1,2}(?:/|$)~',$basePath)) {
            throw new HttpException(422,'Enter an HTTP(S) base URL whose path matches Base path. For a subfolder, include that folder in both fields.');
        }
        $installConfig=['app'=>['installed'=>false,'name'=>(string)Request::input('app_name','EMA Operations Hub'),'environment'=>'production','debug'=>false,'base_url'=>$baseUrl,'base_path'=>$basePath,'timezone'=>$timezone,'clock_policy'=>Clock::POLICY,'session_name'=>'county_ema_'.substr(hash('sha256',$baseUrl),0,12),'key'=>bin2hex(random_bytes(32))],'db'=>$d];
        Config::merge($installConfig);
        date_default_timezone_set($timezone);
        $pdo=Database::connection($d);
        Database::useConnection($pdo);
        $clockChecks=Clock::checks($pdo);
        if(in_array(false,array_column($clockChecks,2),true))throw new HttpException(422,'The database and PHP clocks could not be aligned. Ask your host to check clock synchronization before installing.');
        $existing=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE'")->fetchColumn();
        if($existing>0)throw new \RuntimeException('Clean installation requires a new, empty database. This installer will not overwrite existing tables or data.');
        $sql=file_get_contents(ROOT_PATH.'/database/schema.sql');
        $moduleWarnings=[];
        try {
            Database::executeScript($pdo,$sql);
            $this->applyCoreMigrations($pdo);
            $pdo->beginTransaction();
            $slug=$this->slug($organization);
            $stmt=$pdo->prepare('SELECT id FROM organizations WHERE slug=? LIMIT 1'); $stmt->execute([$slug]); $org=(int)($stmt->fetchColumn()?:0);
            if(!$org){$pdo->prepare('INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,?,1,NOW(),NOW())')->execute([$organization,$slug,'Emergency Management']);$org=(int)$pdo->lastInsertId();}
            $stmt=$pdo->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) LIMIT 1'); $stmt->execute([$email]); $uid=(int)($stmt->fetchColumn()?:0);
            if($uid){$pdo->prepare('UPDATE users SET organization_id=?,name=?,password_hash=?,is_active=1,updated_at=NOW() WHERE id=?')->execute([$org,$name,password_hash($password,PASSWORD_DEFAULT),$uid]);}
            else{$pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([$org,$name,$email,password_hash($password,PASSWORD_DEFAULT)]);$uid=(int)$pdo->lastInsertId();}
            $pdo->prepare("INSERT IGNORE INTO organization_capability_assignments(organization_id,capability_id,is_primary,created_by,created_at) SELECT ?,id,1,?,NOW() FROM organization_capabilities WHERE slug='emergency-management'")->execute([$org,$uid]);
            $pdo->prepare("INSERT IGNORE INTO user_roles(user_id,role_id) SELECT ?,id FROM roles WHERE slug='system-admin'")->execute([$uid]);
            $pdo->prepare("INSERT INTO user_organizations(user_id,organization_id,membership_role,is_primary,is_active,can_view_incidents,can_create_incidents,can_update_incidents,can_view_restricted,created_by,updated_by,created_at,updated_at) VALUES(?,?,'primary',1,1,1,1,1,1,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE is_primary=1,is_active=1,can_view_incidents=1,can_create_incidents=1,can_update_incidents=1,can_view_restricted=1,updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$uid,$org,$uid,$uid]);
            $pdo->prepare("INSERT INTO audit_logs(user_id,organization_id,action,entity_type,entity_id,ip_address,details,created_at) VALUES(?,?,'system.installed','user',?,?,?,NOW())")->execute([$uid,$org,$uid,$_SERVER['REMOTE_ADDR']??null,json_encode(['base_url'=>$baseUrl,'recovery'=>$uid>0])]);
            $pdo->commit();
            $this->installPagerAudio($pdo,$uid);
            $moduleWarnings=$this->installBundledModules($pdo,$uid);
            // Core migrations run before bundled module migrations. Normalize the
            // completed snapshot only after every bundled extension has seeded its
            // changelog rows so a clean install matches the accepted release state.
            // Later development migrations still retain their own testing status.
            $pdo->exec("UPDATE changelog_releases SET status='released',release_date=COALESCE(release_date,CURDATE()),is_public=1,is_pinned=0,updated_at=NOW() WHERE status<>'released' OR is_public<>1 OR is_pinned<>0 OR release_date IS NULL");
            // A new install must never start external polling, delivery or destructive jobs.
            $pdo->exec("UPDATE scheduled_jobs SET is_enabled=0");
            \App\Core\Settings::set('scheduler.pseudo_cron_enabled','0',$uid);
        } catch (\Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        $installConfig['app']['installed']=true;
        $config="<?php\ndeclare(strict_types=1);\n\nreturn ".var_export($installConfig,true).";\n";
        $tmp=ROOT_PATH.'/config/app.php.tmp';
        if (file_put_contents($tmp,$config,LOCK_EX)===false) throw new \RuntimeException('Could not write temporary configuration.');
        $written=require $tmp;
        if (!is_array($written)||empty($written['app']['installed'])||$written['app']['base_url']!==$baseUrl||empty($written['db']['name'])) { @unlink($tmp); throw new \RuntimeException('Configuration validation failed.'); }
        if (!rename($tmp,ROOT_PATH.'/config/app.php')) { @unlink($tmp); throw new \RuntimeException('Could not activate config/app.php.'); }
        \App\Core\Config::load();
        Session::flash('success','Installation complete. Sign in with your administrator account.'.($moduleWarnings?' Some bundled modules need administrator review.':''));
        if($moduleWarnings)Session::flash('error','Module setup review: '.implode(' | ',$moduleWarnings));
        Url::redirect('login');
    }
    private function applyCoreMigrations(\PDO $pdo): void
    {
        $files=glob(ROOT_PATH.'/database/migrations/*.sql')?:[]; sort($files);
        foreach($files as $file){$name=basename($file);$stmt=$pdo->prepare('SELECT 1 FROM migrations WHERE migration=?');$stmt->execute([$name]);$applied=(bool)$stmt->fetchColumn();$stmt->closeCursor();if($applied)continue;$this->executeSqlFile($pdo,$file);$pdo->prepare('INSERT INTO migrations(migration,applied_at) VALUES(?,NOW())')->execute([$name]);}
    }
    private function installPagerAudio(\PDO $pdo,int $userId): void
    {
        $path=ROOT_PATH.'/plugins/pager-audio'; if(!is_file($path.'/plugin.json'))return;
        $manifest=json_decode((string)file_get_contents($path.'/plugin.json'),true,32,JSON_THROW_ON_ERROR);
        $files=glob($path.'/migrations/*.sql')?:[]; sort($files);
        foreach($files as $file){$name=basename($file);$stmt=$pdo->prepare('SELECT checksum FROM module_migrations WHERE module_id=? AND migration=?');$stmt->execute(['pager-audio',$name]);$checksum=$stmt->fetchColumn();$stmt->closeCursor();if($checksum!==false){if(!hash_equals((string)$checksum,hash_file('sha256',$file)))throw new \RuntimeException('Pager Audio migration checksum validation failed: '.$name);continue;}$this->executeSqlFile($pdo,$file);$pdo->prepare('INSERT INTO module_migrations(module_id,migration,checksum,applied_by,applied_at) VALUES(?,?,?,?,NOW())')->execute(['pager-audio',$name,hash_file('sha256',$file),$userId]);}
        $pdo->prepare("INSERT INTO modules(module_id,module_type,installed_version,is_enabled,enabled_by,enabled_at,failure_count,last_error,last_error_at,updated_at) VALUES('pager-audio','plugin',?,1,?,NOW(),0,NULL,NULL,NOW()) ON DUPLICATE KEY UPDATE installed_version=VALUES(installed_version),is_enabled=1,enabled_by=VALUES(enabled_by),enabled_at=NOW(),failure_count=0,last_error=NULL,last_error_at=NULL,updated_at=NOW()")->execute([(string)($manifest['version']??'1.1.0-beta'),$userId]);
    }
    private function installBundledModules(\PDO $pdo,int $userId): array
    {
        $warnings=[];$remaining=[];
        foreach(ModuleRegistry::all() as $module)if($module['type']==='module'&&$module['id']!=='developer-example')$remaining[$module['id']]=$module;
        while($remaining){$progress=false;foreach($remaining as $id=>$module){
            if(array_diff($module['dependencies'],array_keys(array_filter(ModuleRegistry::all(),static fn(array $candidate):bool=>$candidate['enabled']))))continue;
            try{ModuleMigrator::apply($module,$userId);ModuleRegistry::activate($id,$userId);unset($remaining[$id]);$progress=true;}
            catch(\Throwable $e){$message=substr($e->getMessage(),0,900);$pdo->prepare("INSERT INTO modules(module_id,module_type,installed_version,is_enabled,failure_count,last_error,last_error_at,updated_at) VALUES(?,?,?,0,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE is_enabled=0,failure_count=failure_count+1,last_error=VALUES(last_error),last_error_at=NOW(),updated_at=NOW()")->execute([$id,'module',$module['version'],$message]);$warnings[]=$module['name'].': '.$message;unset($remaining[$id]);$progress=true;}
        }if(!$progress){foreach($remaining as $module)$warnings[]=$module['name'].': required module dependency was not activated.';break;}}
        return $warnings;
    }
    private function executeSqlFile(\PDO $pdo,string $file): void
    {
        $sql=file_get_contents($file);if($sql===false)throw new \RuntimeException('Could not read database file: '.basename($file));
        Database::executeScript($pdo,$sql);
    }
    private function slug(string $value): string { $s=strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$value),'-')); return $s?:'organization'; }
}
