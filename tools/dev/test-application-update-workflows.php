<?php
declare(strict_types=1);
namespace App\Core {
    final class Config {public static array $values=[];public static function get(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}
    final class Settings {public static array $values=[];public static function get(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    final class ModuleRegistry {public static function enabled():array{return [];}public static function get(string $id):?array{return null;}}
}
namespace App\Updates {final class Gate {public static function maintenance():bool{return false;}}}
namespace {
    if(PHP_SAPI!=='cli')exit(2);$source=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-update-modes-'.bin2hex(random_bytes(6));mkdir($temp,0700);mkdir($temp.'/site',0700);mkdir($temp.'/private',0700);define('ROOT_PATH',$temp.'/site');$_SERVER['DOCUMENT_ROOT']=ROOT_PATH;
    require $source.'/app/Updates/Service.php';require $source.'/app/Updates/Setup.php';require $source.'/app/Core/Scheduler.php';
    use App\Core\{Config,Database,Scheduler,Settings};use App\Updates\{Service,Setup};
    $checks=0;$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
    $reject=static function(callable $call)use($check):void{try{$call();throw new LogicException('Unexpected acceptance');}catch(RuntimeException $error){$check(!$error instanceof LogicException,'Unsafe mode/setup operation accepted');}};
    try{
        Config::$values=['updates.public_key'=>base64_encode(str_repeat('x',32)),'updates.work_dir'=>$temp.'/private','updates.public_root'=>ROOT_PATH];
        $check(Service::mode()==='local'&&Service::configured(),'Local mode is default and needs no feed');$check(!Service::remoteEnabled(),'Local mode has no release-server access');
        $check(Service::directory()===realpath($temp.'/private'),'Local storage validates independently');
        $originalCwd=getcwd();chdir($temp);
        try{
            $_SERVER['DOCUMENT_ROOT']='';
            $check(Service::directory()===realpath($temp.'/private'),'An empty CLI document root does not make the working directory public.');
            $_SERVER['DOCUMENT_ROOT']=$temp;
            $reject(Service::directory(...));
        }finally{chdir($originalCwd);$_SERVER['DOCUMENT_ROOT']=ROOT_PATH;}
        $reject(Service::check(...));$reject(Service::stage(...));$check(Scheduler::pauseReason('application_update_check')!==null,'Local mode pauses release-check job');
        $check(Scheduler::run('application_update_check','manual',1)['status']==='skipped','Manual job cannot trigger local-mode network calls');
        Database::$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);Database::$pdo->sqliteCreateFunction('NOW',static fn()=>'2026-11-04 12:00:00');
        Database::$pdo->exec("CREATE TABLE scheduled_jobs(job_key TEXT,is_enabled INT,allow_pseudo_cron INT,next_run_at TEXT,lease_expires_at TEXT,interval_seconds INT,updated_at TEXT);INSERT INTO scheduled_jobs VALUES('application_update_check',1,1,NULL,NULL,43200,NULL)");
        $check(Scheduler::due()===[],'Old enabled job excluded from due queries in local mode');
        Config::$values['updates.feed_url']='https://updates.example.org/stable.json';$check(!Service::remoteEnabled(),'A saved feed address alone does not enable server mode');
        Config::$values['updates.mode']='server';$check(Service::remoteEnabled(),'Explicit server mode supports configured feed');$check(Scheduler::pauseReason('application_update_check')===null,'Configured server job eligible');$check(Scheduler::due()===['application_update_check'],'Explicitly enabled server check can be scheduled');
        $refresh = new ReflectionMethod(Scheduler::class, 'refreshReleaseCheckSchedule');
        $interval = static fn():int=>(int)Database::$pdo->query('SELECT interval_seconds FROM scheduled_jobs')->fetchColumn();
        Database::$pdo->exec("UPDATE scheduled_jobs SET next_run_at='2026-11-05 00:00:00', is_enabled=0");
        $refresh->invoke(null,true);
        $check($interval()===43200 && Scheduler::due()===[],'Disabled automatic checks stay disabled');
        Database::$pdo->exec("UPDATE scheduled_jobs SET is_enabled=1, allow_pseudo_cron=0");
        $refresh->invoke(null,true);
        $check($interval()===43200 && Scheduler::due()===[],'Visitor scheduling respects the release job setting');
        Database::$pdo->exec("UPDATE scheduled_jobs SET lease_expires_at='2026-11-04 12:10:00'");
        $refresh->invoke(null,false);
        $check($interval()===43200,'An active check retains its schedule and lease');
        Database::$pdo->exec('UPDATE scheduled_jobs SET lease_expires_at=NULL');
        $refresh->invoke(null,false);
        $check($interval()===900 && Scheduler::due(1,false)===['application_update_check'],'An enabled legacy schedule becomes due at the shorter interval');
        Database::$pdo->exec("UPDATE scheduled_jobs SET allow_pseudo_cron=1, next_run_at='2026-11-04 12:15:00'");
        $refresh->invoke(null,true);
        $check(Scheduler::due()===[],'Repeated dispatches retain the next check time');
        Config::$values['updates.feed_url']='';$check(!Service::remoteEnabled(),'Server mode without a feed fails closed');$reject(Service::check(...));
        Config::$values['updates.mode']='invalid';$check(!Service::configured()&&!Service::remoteEnabled(),'Unknown mode fails closed');
        Config::$values['updates.mode']='local';Config::$values['updates.work_dir']='';Config::$values['updates.public_root']='';
        $check(!Service::configured(),'Unset storage needs one-time setup');
        Settings::$values=['application_updates.work_dir'=>$temp.'/private','application_updates.public_root'=>ROOT_PATH];$check(Service::configured()&&Service::directory()===realpath($temp.'/private'),'Prepared host-local paths work without editing config/app.php');
        Settings::$values['application_updates.github_channel']='preview';
        $check(Service::remoteEnabled()&&Service::setting('github_repository')===Service::DISTRIBUTION_REPOSITORY&&Service::setting('github_channel')==='preview','An opted-in site uses the domain-independent Preview channel.');
        $check(!Service::automaticEnabled(),'Release notifications do not opt in to unattended installation.');
        Config::$values['updates.automatic_code_updates']=true;
        $check(Service::automaticEnabled(),'Unattended updates require an explicit host configuration value.');
        Config::$values['updates.mode']='server';Config::$values['updates.feed_url']='https://updates.example.org/stable.json';
        $check(!Service::sourceEditable()&&!Service::automaticEnabled(),'An explicit static provider overrides a saved browser source and cannot install unattended.');
        Config::$values['updates.mode']='local';Config::$values['updates.feed_url']='';
        unset(Settings::$values['application_updates.github_channel'],Config::$values['updates.automatic_code_updates']);
        Config::$values['updates.work_dir']=ROOT_PATH;$reject(Service::directory(...));Config::$values['updates.work_dir']='';
        $plan=Setup::plan(ROOT_PATH);$check(!file_exists($plan['bucket'])&&!file_exists($plan['work_dir']),'Preview creates no folders');
        $check(str_starts_with(str_replace('\\','/',$plan['work_dir']),str_replace('\\','/',$temp).'/.opshub-updates/'),'Proposed storage is outside the website');
        $check(Setup::plan(ROOT_PATH)===$plan,'Installation-specific storage is stable');$reject(static fn()=>Setup::plan($temp.'/private'));$reject(static fn()=>Setup::plan($temp.'/missing'));
        file_put_contents($plan['bucket'],'conflicting file');$reject(static fn()=>Setup::plan(ROOT_PATH));unlink($plan['bucket']);
        Config::$values['updates.public_key']='';$check(!Service::configured(),'Missing trust key cannot use prepared paths');$reject(Service::key(...));
        Config::$values['updates.public_key']=base64_encode(str_repeat('x',32));Settings::$values=[];
        if(DIRECTORY_SEPARATOR==='\\'){$reject(static fn()=>Setup::prepare(1));$check(Settings::$values===[]&&!file_exists($plan['bucket']),'Windows auto-setup refuses unverified NTFS storage');}
        echo "PASS $checks local/server mode, network/scheduler isolation, private-path setup planning and configuration fallback checks. No network, host setup or production changes.\n";
    }finally{
        $real=realpath($temp);if($real&&str_starts_with($real,realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'opshub-update-modes-')){$items=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($items as $item){if($item->isDir()&&!$item->isLink())rmdir($item->getPathname());else unlink($item->getPathname());}rmdir($real);}
    }
}
