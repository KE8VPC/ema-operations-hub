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
        $extensions=ModuleRegistry::catalog();
        View::render('installer',compact('checks','ready','detectedPath','detectedUrl','extensions'),'installer');
    }
    private function install(): void
    {
        Csrf::verify(); if (in_array(false,array_column($this->checks(),1),true)) throw new \RuntimeException('Server requirements are not satisfied.');
        $d=['host'=>trim((string)Request::input('db_host')),'port'=>(int)Request::input('db_port',3306),'name'=>trim((string)Request::input('db_name')),'user'=>trim((string)Request::input('db_user')),'password'=>(string)Request::input('db_password'),'charset'=>'utf8mb4'];
        $name=trim((string)Request::input('admin_name')); $email=filter_var(Request::input('admin_email'),FILTER_VALIDATE_EMAIL); $password=(string)Request::input('admin_password');
        $appNameInput=Request::input('app_name','OPSHUB');$appName=is_string($appNameInput)?trim($appNameInput):'';
        $installationMode='single_agency'; $baseUrl=rtrim(trim((string)Request::input('base_url')),'/'); $basePath=trim((string)Request::input('base_path'));
        $selectedExtensions=$this->selectedExtensions();
        if (!$name||!$email||strlen($password)<12||!$baseUrl||$appName===''||mb_strlen($appName)>100||preg_match('/[\x00-\x1F\x7F]/u',$appName)) throw new HttpException(422,'Enter an application name of up to 100 characters, complete all required fields for this installation. Passwords must be at least 12 characters.');
        $basePath=$basePath===''?'':'/'.trim($basePath,'/');
        $timezone=trim((string)Request::input('timezone','America/New_York'));
        try { Clock::timezone($timezone); } catch (\InvalidArgumentException $e) { throw new HttpException(422,$e->getMessage()); }
        $url=parse_url($baseUrl);
        if(!filter_var($baseUrl,FILTER_VALIDATE_URL)||!in_array($url['scheme']??'', ['http','https'],true)||isset($url['user'])||isset($url['pass'])||isset($url['query'])||isset($url['fragment'])||rtrim($url['path']??'','/')!==$basePath||preg_match('~[\\\\\s?#]|(?:^|/)\.{1,2}(?:/|$)~',$basePath)) {
            throw new HttpException(422,'Enter an HTTP(S) base URL whose path matches Base path. For a subfolder, include that folder in both fields.');
        }
        $installConfig=['app'=>['installed'=>false,'name'=>$appName,'environment'=>'production','debug'=>false,'base_url'=>$baseUrl,'base_path'=>$basePath,'timezone'=>$timezone,'clock_policy'=>Clock::POLICY,'session_name'=>'county_ema_'.substr(hash('sha256',$baseUrl),0,12),'key'=>bin2hex(random_bytes(32))],'db'=>$d];
        Config::merge($installConfig);
        date_default_timezone_set($timezone);
        try {
            $pdo=Database::connection($d);
        } catch (\PDOException $e) {
            $code=(int)($e->errorInfo[1]??$e->getCode());
            $message=match($code) {
                1044=>'The database user does not have permission to access the selected database. In your hosting control panel, assign this MySQL user to this database, then check the exact database name and try installation again.',
                1045=>'MySQL did not accept the database login. Check the database username and password and confirm that this user is allowed to connect from the website server.',
                1049=>'MySQL could not find the selected database. Create the database in your hosting control panel and enter its exact name.',
                2002,2003=>'The website could not connect to MySQL. Check the database hostname and port supplied by your host. Use the database hostname supplied by your hosting provider rather than assuming localhost.',
                default=>null,
            };
            if($message===null)throw $e;
            throw new HttpException(422,$message);
        }
        Database::useConnection($pdo);
        $clockChecks=Clock::checks($pdo);
        if(in_array(false,array_column($clockChecks,2),true))throw new HttpException(422,'The database and PHP clocks could not be aligned. Ask your host to check clock synchronization before installing.');
        $existing=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE'")->fetchColumn();
        if($existing>0)throw new HttpException(422,'Clean installation requires a new, empty database. A failed setup may have left partial tables. Use a new empty database, or have the partial test database cleared before retrying. This installer will not overwrite existing tables or data.');
        $sql=file_get_contents(ROOT_PATH.'/database/schema.sql');
        $moduleWarnings=[];
        try {
            Database::executeScript($pdo,$sql);
            $this->applyCoreMigrations($pdo);
            $pdo->beginTransaction();
            // Both install profiles start with a Site Administrator and no agency.
            // The single-agency profile completes setup when that administrator
            // creates the first agency; that transaction assigns their agency role.
            $stmt=$pdo->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) LIMIT 1'); $stmt->execute([$email]); $uid=(int)($stmt->fetchColumn()?:0);
            if($uid){$pdo->prepare('UPDATE users SET organization_id=NULL,name=?,password_hash=?,is_active=1,updated_at=NOW() WHERE id=?')->execute([$name,password_hash($password,PASSWORD_DEFAULT),$uid]);}
            else{$pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([null,$name,$email,password_hash($password,PASSWORD_DEFAULT)]);$uid=(int)$pdo->lastInsertId();}
            $pdo->prepare("INSERT IGNORE INTO user_roles(user_id,role_id) SELECT ?,id FROM roles WHERE slug='system-admin'")->execute([$uid]);
            $pdo->prepare('INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=VALUES(updated_by),updated_at=NOW()')->execute(['installation.mode',$installationMode,$uid]);
            // The setup administrator starts as a platform account. In single
            // agency mode, membership is granted only when the first agency is
            // deliberately created after sign-in.
            $pdo->prepare("INSERT INTO audit_logs(user_id,organization_id,action,entity_type,entity_id,ip_address,details,created_at) VALUES(?,NULL,'system.installed','user',?,?,?,NOW())")->execute([$uid,$uid,$_SERVER['REMOTE_ADDR']??null,json_encode(['base_url'=>$baseUrl,'installation_mode'=>$installationMode])]);
            $pdo->commit();
            $this->installSelectedExtensions($pdo,$uid,$selectedExtensions);
            // Legacy core migrations can seed disabled component flags before Weather is selected.
            foreach($selectedExtensions as $selectedModule)foreach(ModuleRegistry::components($selectedModule['id']) as $component)\App\Core\Settings::set(($component['component_settings_prefix']??'weather.sections.').$component['id'].'.enabled','1',$uid);
            // Core migrations run before the explicitly selected extension migrations.
            // Normalize the completed snapshot only after selected extensions have
            // seeded their changelog rows so a clean install matches the release state.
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
        Session::flash('success','Installation complete. Sign in with your Site Administrator account. '.($installationMode==='single_agency'?'Create your agency after sign-in; your account will also receive Agency Administrator access. ':'Create agencies and assign separate Agency Administrators after sign-in. ').'Deferred modules can be enabled later from System > Modules.');
        Url::redirect('login');
    }
    private function applyCoreMigrations(\PDO $pdo): void
    {
        $files=glob(ROOT_PATH.'/database/migrations/*.sql')?:[]; sort($files);
        foreach($files as $file){$name=basename($file);$stmt=$pdo->prepare('SELECT 1 FROM migrations WHERE migration=?');$stmt->execute([$name]);$applied=(bool)$stmt->fetchColumn();$stmt->closeCursor();if($applied)continue;
            // These historical CAD updates predate optional-module setup. The
            // reset is unnecessary on an empty database; the fingerprint schema
            // is supplied by Active911 module migration 011 when selected.
            // Account for both so System Updates cannot offer them again.
            if(!in_array($name,['080_reset_active911_beta_testing.sql','081_active911_credential_fingerprint.sql'],true))$this->executeSqlFile($pdo,$file);
            $pdo->prepare('INSERT INTO migrations(migration,applied_at) VALUES(?,NOW())')->execute([$name]);}
    }
    private function selectedExtensions(): array
    {
        $requested=Request::input('extensions',[]);
        if(!is_array($requested)) throw new HttpException(422,'Select valid setup capabilities.');
        $all=ModuleRegistry::catalog(); $selected=[];
        foreach($all as $id=>$module)if(!empty($module['core']))$selected[$id]=$module;
        foreach($requested as $id){
            if(!is_string($id)||!isset($all[$id])) throw new HttpException(422,'A selected setup capability was not detected.');
            $selected[$id]=$all[$id];
        }
        foreach($selected as $module){
            if(!$module['compatible']) throw new HttpException(422,$module['name'].' is incompatible with this Core version.');
            foreach($module['dependencies'] as $dependency){
                if(!isset($selected[$dependency])) throw new HttpException(422,$module['name'].' requires '.$dependency.'. Select both capabilities.');
            }
        }
        return $selected;
    }
    private function installSelectedExtensions(\PDO $pdo,int $userId,array $selected): void
    {
        $optional=array_filter(ModuleRegistry::catalog(),static fn($module)=>empty($module['core']));
        foreach($optional as $id=>$module)if(!isset($selected[$id]))$pdo->prepare('UPDATE modules SET is_enabled=0 WHERE module_id=?')->execute([$id]);
        $remaining=$selected; $activated=[];
        while($remaining){
            $progress=false;
            foreach($remaining as $id=>$module){
                if(array_diff($module['dependencies'],$activated)) continue;
                ModuleMigrator::applyWithComponents($module,$userId);
                ModuleRegistry::activate($id,$userId);
                $activated[]=$id; unset($remaining[$id]); $progress=true;
            }
            if(!$progress) throw new HttpException(422,'Selected capabilities have unresolved dependencies.');
        }
    }
    private function executeSqlFile(\PDO $pdo,string $file): void
    {
        $sql=file_get_contents($file);if($sql===false)throw new \RuntimeException('Could not read database file: '.basename($file));
        Database::executeScript($pdo,$sql);
    }
    private function slug(string $value): string { $s=strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/','-',$value),'-')); return $s?:'organization'; }
}
