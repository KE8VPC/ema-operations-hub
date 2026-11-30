<?php
declare(strict_types=1);
namespace App\Updates;
use App\Core\{Audit,Config,Database,Migrations,ModuleMigrator,ModuleRegistry};

final class Service
{
    public const DISTRIBUTION_REPOSITORY='KE8VPC/opshub-releases';

    public static function setting(string $key):string
    {
        if(in_array($key,['github_repository','github_channel'],true)&&($channel=self::selectedChannel())!==''){
            return $key==='github_repository'?self::DISTRIBUTION_REPOSITORY:$channel;
        }
        $value=Config::get('updates.'.$key,'');
        if(is_string($value)&&trim($value)!=='')return $value;
        if(in_array($key,['work_dir','public_root'],true)&&class_exists(\App\Core\Settings::class)){
            $saved=\App\Core\Settings::get('application_updates.'.$key,'');
            return is_string($saved)?$saved:'';
        }
        return '';
    }
    public static function mode():string
    {
        $mode=Config::get('updates.mode','local');
        if($mode==='local'&&self::selectedChannel()!=='')return 'server';
        return is_string($mode)&&in_array($mode,['local','server'],true)?$mode:'disabled';
    }
    public static function sourceEditable():bool
    {
        return Config::get('updates.mode','local')==='local'&&self::setting('feed_url')===''&&Config::get('updates.github_repository','')==='';
    }
    public static function selectedChannel():string
    {
        if(!self::sourceEditable()||!class_exists(\App\Core\Settings::class))return '';
        $channel=\App\Core\Settings::get('application_updates.github_channel','');
        return in_array($channel,['stable','preview'],true)?$channel:'';
    }
    public static function selectChannel(string $channel,int $userId):void
    {
        if(!in_array($channel,['','stable','preview'],true)||!self::sourceEditable()||!self::configured()||Gate::maintenance())throw new \RuntimeException('Release source settings are unavailable.');
        $lock=self::lock();
        try{
            $active=self::active();
            if($active&&!in_array($active['phase'],['complete','cancelled'],true))throw new \RuntimeException('Finish or cancel the current update before changing release channels.');
            \App\Core\ApplicationUpdateQueue::assertNoPending();
            if(self::selectedChannel()===$channel)return;
            $offer=self::directory().'/offer.json';
            if(is_file($offer)&&!unlink($offer))throw new \RuntimeException('The prior cached release could not be cleared.');
            \App\Core\Settings::set('application_updates.github_channel',$channel,$userId);
            Audit::log('application_update.release_source_changed','application_update',null,['channel'=>$channel?:'local']);
        }finally{flock($lock,LOCK_UN);fclose($lock);}
    }
    public static function configured():bool
    {
        if(self::mode()==='disabled')return false;
        foreach(['public_key','work_dir','public_root'] as $key)if(self::setting($key)==='')return false;
        return true;
    }
    public static function remoteEnabled():bool
    {
        return self::configured()&&self::mode()==='server'&&(self::setting('github_repository')!==''||self::setting('feed_url')!=='');
    }
    public static function automaticEnabled():bool
    {
        return self::remoteEnabled()&&self::setting('github_repository')!==''&&Config::get('updates.automatic_code_updates')===true;
    }
    public static function directory():string
    {
        return self::validateDirectory(self::setting('work_dir'),self::setting('public_root'));
    }
    public static function validateDirectory(string $input,string $publicRoot):string
    {
        if(!str_starts_with($input,'/')&&!preg_match('/^[A-Za-z]:[\\\\\/]/',$input))throw new \RuntimeException('Use an absolute private update folder.');$dir=realpath($input);
        if(!$dir||!is_dir($dir)||is_link($input)||!is_writable($dir))throw new \RuntimeException('Configure an existing writable private update folder outside the public website.');
        $normal=static fn($p)=>strtolower(str_replace('\\','/',rtrim($p,'/\\'))).'/';$real=$normal($dir);
        if($publicRoot===''||!realpath($publicRoot))throw new \RuntimeException('Configure the actual public document root for update checks.');
        // CLI can supply an empty DOCUMENT_ROOT, which realpath treats as the working directory.
        $documentRoot=$_SERVER['DOCUMENT_ROOT']??'';
        $requestRoot=$documentRoot!==''?realpath($documentRoot):false;
        foreach([realpath(ROOT_PATH),realpath($publicRoot),$requestRoot] as $web)if($web&&str_starts_with($real,$normal($web)))throw new \RuntimeException('Update staging must be outside the public website.');
        $cursor=$input;while($cursor!==dirname($cursor)){if(is_link($cursor))throw new \RuntimeException('Private update path contains a symbolic link.');$cursor=dirname($cursor);}
        if(DIRECTORY_SEPARATOR!=='\\'&&(fileperms($dir)&0077)!==0)throw new \RuntimeException('Private update folder must have permissions 0700.');return $dir;
    }
    public static function key():string
    {
        $key=base64_decode((string)Config::get('updates.public_key',''),true);if($key===false||strlen($key)!==32)throw new \RuntimeException('Configure the trusted Ed25519 release public key.');return $key;
    }
    public static function lock():mixed
    {
        $path=self::directory().'/worker.lock';if(is_link($path))throw new \RuntimeException('Linked worker lock.');$handle=fopen($path,'c');if(!$handle||!flock($handle,LOCK_EX|LOCK_NB)){if(is_resource($handle))fclose($handle);throw new \RuntimeException('Another update action is running.');}chmod($path,0600);return $handle;
    }
    public static function engine():Engine
    {
        return new Engine(ROOT_PATH,self::directory(),Backups::create(...),self::migrate(...),static function(array $state):void{
            Database::connection()->query('SELECT 1')->fetchColumn();if(Migrations::APP_VERSION!==$state['offer']['version'])throw new \RuntimeException('Installed application version does not match the release.');if(Migrations::pending())throw new \RuntimeException('Core migrations remain pending.');
            foreach($state['modules'] as $id){$module=ModuleRegistry::get($id);if(!$module||ModuleMigrator::pending($module))throw new \RuntimeException('Module migration verification failed: '.$id);}
            $url=rtrim((string)Config::get('app.base_url',''),'/').'/login';$parts=Trust::url($url);$probe=self::directory().'/login-probe-'.bin2hex(random_bytes(8));try{Trust::download($url,$probe,2*1024*1024,$parts['host']);$html=(string)file_get_contents($probe);if(!str_contains($html,'name="email"')||!str_contains($html,'<form'))throw new \RuntimeException('The updated sign-in page did not render correctly.');}finally{if(is_file($probe))unlink($probe);}
        });
    }
    public static function active():?array
    {
        if(!self::configured())return null;$file=self::directory().'/active.json';if(!is_file($file))return null;$value=Trust::json((string)file_get_contents($file));return self::engine()->state($value['id']);
    }
    public static function check():array
    {
        if(!self::remoteEnabled())throw new \RuntimeException('Release-server checks are off. Local development uses the signed /updates/release.zip package.');
        if(Gate::maintenance())throw new \RuntimeException('Update checking is paused during installation.');$lock=self::lock();$file=self::directory().'/feed-'.bin2hex(random_bytes(8));
        try{
            $repo=self::setting('github_repository');$floor=self::floor();$key=self::key();
            if($repo!==''){
                $channel=self::setting('github_channel')?:'stable';
                DownloadDiagnostics::run(static fn()=>Trust::downloadGitHub(GitHubReleases::feed($repo,$channel),$file,1048576,$repo),$channel);
                $offer=DownloadDiagnostics::run(static fn()=>Trust::feed((string)file_get_contents($file),$key,$floor,time()),$channel);
                $build=self::engine()->identity()['build'];
                if($offer['build']>$build&&$offer['base_build']!==$build){
                    $latestBuild=$offer['build'];unlink($file);
                    DownloadDiagnostics::run(static fn()=>Trust::downloadGitHub(GitHubReleases::feed($repo,$channel,$build),$file,1048576,$repo),$channel,true);
                    $offer=Trust::feed((string)file_get_contents($file),$key,$floor,time());
                    if($offer['base_build']!==$build||$offer['build']>$latestBuild)throw new \RuntimeException('No compatible next release on this channel.');
                }
                GitHubReleases::requireAsset($offer['package_url'],$repo);
            }else{
                $url=self::setting('feed_url');$parts=Trust::url($url);
                Trust::download($url,$file,1048576,$parts['host']);
                $offer=Trust::feed((string)file_get_contents($file),$key,$floor,time());
                if(strtolower(parse_url($offer['package_url'],PHP_URL_HOST))!==strtolower($parts['host']))throw new \RuntimeException('Release package host mismatch.');
            }
            $offer['checked_at']=time();Engine::write(self::directory().'/offer.json',$offer);Engine::write(self::directory().'/highest.json',['sequence'=>$offer['sequence']]);return $offer;
        }finally{if(is_file($file))unlink($file);flock($lock,LOCK_UN);fclose($lock);}
    }
    public static function offer():?array{$file=self::directory().'/offer.json';return is_file($file)?Trust::json((string)file_get_contents($file)):null;}
    public static function floor():int
    {
        $file=self::directory().'/highest.json';$saved=is_file($file)?Trust::json((string)file_get_contents($file)):[];$offer=self::offer();return max((int)($saved['sequence']??0),(int)($offer['sequence']??0));
    }
    private static function requirements():void
    {
        if(version_compare(PHP_VERSION,'8.2','<')||PHP_INT_SIZE<8||!extension_loaded('curl')||!extension_loaded('sodium')||!extension_loaded('openssl')||!class_exists(\ZipArchive::class)||!\ZipArchive::isEncryptionMethodSupported(\ZipArchive::EM_AES_256))throw new \RuntimeException('Application updates require 64-bit PHP 8.2+, cURL, OpenSSL, Sodium and ZIP with AES-256.');
        if(Gate::maintenance())throw new \RuntimeException('An installation is already in progress.');
    }
    private static function prepare(string $download,array $offer,bool $automatic=false):array
    {
        $active=self::active();if($active&&!in_array($active['phase'],['complete','cancelled'],true))throw new \RuntimeException('Finish or cancel the current update first.');
        if(Migrations::pending())throw new \RuntimeException('Apply existing Core database updates before preparing a release.');$modules=array_keys(ModuleRegistry::enabled());foreach($modules as $id)if(ModuleMigrator::pending(ModuleRegistry::get($id)))throw new \RuntimeException('Apply existing module database updates first.');
        $manifest=Package::inspect($download,self::key(),$offer);
        if($automatic)self::requireCodeOnly($manifest);
        self::preflightModules($manifest,$download,$modules);$version=(string)Database::connection()->query('SELECT VERSION()')->fetchColumn();if(stripos($version,'mariadb')!==false||version_compare(preg_replace('/[^0-9.].*$/','',$version),$manifest['min_mysql'],'<'))throw new \RuntimeException('This updater release requires a compatible MySQL server.');
        \App\Core\BackupVault::inventory(Database::connection());
        $state=self::engine()->stage($download,$offer,self::key(),self::moduleOrder($modules),$automatic);Engine::write(self::directory().'/active.json',['id'=>$state['id']]);Engine::write(self::directory().'/highest.json',['sequence'=>max(self::floor(),$offer['sequence'])]);Audit::log('application_update.staged','application_update',null,['run'=>$state['id'],'build'=>$offer['build']]);return $state;
    }
    public static function stage(bool $automatic=false):array
    {
        if(!self::remoteEnabled())throw new \RuntimeException('Release-server downloads are off. Inspect the locally uploaded signed release.zip instead.');
        self::requirements();$lock=self::lock();$download=self::directory().'/download-'.bin2hex(random_bytes(8));
        try{
            if($automatic&&!self::automaticEnabled())throw new \RuntimeException('Automatic code updates are off.');
            $offer=self::offer();if(!$offer||$offer['expires']<time())throw new \RuntimeException('Check for a fresh release offer first.');
            $repo=self::setting('github_repository');
            if($repo!=='')Trust::downloadGitHub($offer['package_url'],$download,$offer['package_bytes'],$repo);
            else Trust::download($offer['package_url'],$download,$offer['package_bytes'],Trust::url(self::setting('feed_url'))['host']);
            return self::prepare($download,$offer,$automatic);
        }
        finally{if(is_file($download))unlink($download);flock($lock,LOCK_UN);fclose($lock);}
    }
    public static function stageLocal():array
    {
        self::requirements();$lock=self::lock();$download=self::directory().'/local-'.bin2hex(random_bytes(8));
        try{$source=ROOT_PATH.'/updates/release.zip';if(is_link(ROOT_PATH.'/updates')||is_link($source)||!is_file($source))throw new \RuntimeException('Place the signed release.zip in this installation’s /updates folder first.');
            $input=$output=null;try{$input=fopen($source,'rb');$output=fopen($download,'xb');if(!$input||!$output)throw new \RuntimeException('Uploaded package could not be staged.');chmod($download,0600);$bytes=stream_copy_to_stream($input,$output,Trust::MAX_PACKAGE+1);if($bytes===false||$bytes>Trust::MAX_PACKAGE)throw new \RuntimeException('Uploaded release exceeds the package limit.');}finally{if(is_resource($input))fclose($input);if(is_resource($output))fclose($output);}
            $offer=Package::localOffer($download,self::key(),self::floor());return self::prepare($download,$offer);
        }finally{if(is_file($download))unlink($download);flock($lock,LOCK_UN);fclose($lock);}
    }
    public static function preflightModules(array $manifest,string $archive,array $enabled):void
    {
        $candidates=[];$zip=new \ZipArchive();if($zip->open($archive,\ZipArchive::RDONLY)!==true)throw new \RuntimeException('Cannot inspect module compatibility.');
        try{foreach($manifest['files'] as $file)if(preg_match('#^(?:modules|plugins)/([^/]+)/(?:module|plugin)\.json$#D',$file['path'],$match)){$value=json_decode($zip->getFromName('payload/'.$file['path']),true,32,JSON_THROW_ON_ERROR);if(!is_array($value)||($value['id']??'')!==$match[1])throw new \RuntimeException('Module identity changed.');$candidates[$match[1]]=$value;}}
        finally{$zip->close();}
        foreach($enabled as $id){$module=$candidates[$id]??ModuleRegistry::get($id);if(!$module||!is_array($module['dependencies']??[])||version_compare((string)($module['minimum_core_version']??'0'),$manifest['version'],'>'))throw new \RuntimeException('Module is incompatible with the offered Core version: '.$id);
            foreach(array_merge($module['dependencies']??[],isset($module['component_of'])?[$module['component_of']]:[]) as $dependency)if(!in_array($dependency,$enabled,true))throw new \RuntimeException('Enabled module requires an unavailable dependency: '.$id);
        }
    }
    public static function moduleOrder(array $ids):array
    {
        $done=[];while($ids){$progress=false;foreach($ids as $key=>$id){$module=ModuleRegistry::get($id);$needs=array_intersect(array_merge($module['dependencies']??[],isset($module['component_of'])?[$module['component_of']]:[]),$ids);if($needs)continue;$done[]=$id;unset($ids[$key]);$progress=true;}if(!$progress)throw new \RuntimeException('Module dependency cycle.');}return $done;
    }
    private static function requireCodeOnly(array $manifest):void
    {
        if($manifest['version']!==Migrations::APP_VERSION)throw new \RuntimeException('Application version changes require administrator review.');
        foreach($manifest['files'] as $file)if(str_ends_with(strtolower($file['path']),'.sql'))throw new \RuntimeException('Releases containing SQL require administrator review.');
    }
    public static function action(string $action,string $id,int $owner,bool $automatic=false):array
    {
        $lock=self::lock();$gate=null;
        try{$active=self::active();if(!$active||$active['id']!==$id)throw new \RuntimeException('Update run changed. Refresh the preview.');if($action==='step'&&!in_array($active['phase'],['backup','copy','migrate','health'],true))throw new \RuntimeException('This run has no automatic next step.');
            if($action==='begin'&&$active['phase']!=='staged')throw new \RuntimeException('This run is not awaiting installation approval.');
            if($action==='begin'&&$active['offer']['sequence']<self::floor())throw new \RuntimeException('A newer release has already been observed. Cancel this preview and check again.');
            if($automatic){
                if(!self::automaticEnabled()||empty($active['automatic'])||($action==='step'&&$active['owner']!==$owner))throw new \RuntimeException('The automatic worker cannot take over this run.');
                self::requireCodeOnly($active['manifest']);
            }
            $gate=Gate::exclusive();$engine=self::engine();
            if($action==='begin'){$state=$engine->begin($id,$owner,self::key());Gate::set(true,$id);if($automatic)Audit::log('application_update.automatic_started','application_update',null,['run'=>$id,'owner'=>$owner,'build'=>$state['offer']['build']]);}
            elseif($action==='step'){Gate::set(true,$id);$state=$engine->step($id,self::key());if($state['phase']==='complete'){Gate::set(false);Audit::log('application_update.completed','application_update',null,['run'=>$id,'build'=>$state['offer']['build']]);}}
            elseif($action==='cancel'){$state=$engine->cancel($id);if(Gate::maintenance())Gate::set(false);}
            else throw new \RuntimeException('Unknown update action.');return $state;
        }finally{if(is_resource($gate)){flock($gate,LOCK_UN);fclose($gate);}flock($lock,LOCK_UN);fclose($lock);}
    }
    public static function migrate(string $path,int $owner):void
    {
        $pdo=Database::connection();$file=Package::destination(ROOT_PATH,$path);$name=basename($path);
        if(str_starts_with($path,'database/migrations/')){$q=$pdo->prepare('SELECT 1 FROM migrations WHERE migration=?');$q->execute([$name]);if($q->fetchColumn())throw new \RuntimeException('Migration already recorded; reconcile the update journal.');Database::executeScript($pdo,(string)file_get_contents($file));$pdo->prepare('INSERT INTO migrations(migration,applied_at) VALUES(?,NOW())')->execute([$name]);}
        else{preg_match('#^(?:modules|plugins)/([^/]+)/#',$path,$match);$module=$match[1];$q=$pdo->prepare('SELECT 1 FROM module_migrations WHERE module_id=? AND migration=?');$q->execute([$module,$name]);if($q->fetchColumn())throw new \RuntimeException('Module migration already recorded; reconcile the journal.');Database::executeScript($pdo,(string)file_get_contents($file));$pdo->prepare('INSERT INTO module_migrations(module_id,migration,checksum,applied_by,applied_at) VALUES(?,?,?,?,NOW())')->execute([$module,$name,hash_file('sha256',$file),$owner]);}
        Audit::log('application_update.migration_applied','migration',null,['path'=>$path]);
    }
}
