<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo; public static function connection():\PDO{return self::$pdo;}}
    class Auth {
        public static bool $admin=true,$permission=true;
        public static function isSystemAdmin():bool{return self::$admin;}
        public static function requirePermission(string $permission):void{if(!self::$permission)throw new HttpException(403,'Denied');}
    }
    class SingleAgencyMode {
        public static bool $single=true;
        public static function enabled():bool{return self::$single;}public static function organizationId():int{return 1;}
        public static function requireOrganization(int $id):void{if($id!==1)throw new HttpException(403,'Wrong agency');}
    }
    class AgencyAutomation {public static function ready():bool{return true;} public static function reset():void{}}
    class ModuleRegistry {public static array $modules=[]; public static function enabled():array{return self::$modules;}}
    class AgencyModules {public static bool $allowed=true; public static function forUser(string $module):bool{return self::$allowed;}public static function allows(string $module,int $org):bool{return self::$allowed;}}
}
namespace {
    use App\Core\{Auth,Database,HttpException,ModuleRegistry,Scheduler,SingleAgencyMode};
    $root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/Scheduler.php';
    class FixturePdo extends \Pdo\Sqlite {public function prepare(string $sql,array $options=[]):\PDOStatement|false{return parent::prepare(str_replace('?=1','CAST(? AS INTEGER)=1',$sql),$options);}}
    $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    $pdo->sqliteCreateFunction('NOW',fn()=>'2026-10-26 12:00:00');$pdo->sqliteCreateFunction('IF',fn($condition,$yes,$no)=>$condition?$yes:$no);
    $pdo->exec("CREATE TABLE scheduled_jobs(job_key TEXT PRIMARY KEY,is_enabled INT,allow_pseudo_cron INT,next_run_at TEXT,updated_at TEXT,lease_token TEXT);
        CREATE TABLE agency_automation_preferences(organization_id INT,automation_key TEXT,is_enabled INT,updated_at TEXT);
        INSERT INTO agency_automation_preferences VALUES(1,'wind',0,NULL),(2,'wind',0,NULL),(1,'utility',0,NULL);");
    $checks=0;
    function check(bool $ok,string $message):void{global $checks;if(!$ok)throw new RuntimeException($message);$checks++;}
    foreach(['wind_observation_poll','utility_outage_poll','cocorahs_daily_poll','weather_alert_poll','river_gauge_poll'] as $key){
        $pdo->prepare('INSERT INTO scheduled_jobs VALUES(?,0,0,NULL,NULL,?)')->execute([$key,'existing-lease']);
        Scheduler::syncSingleAgencyMonitoring($key,true,1,true);
        $row=$pdo->query('SELECT * FROM scheduled_jobs WHERE job_key='.$pdo->quote($key))->fetch();
        check((int)$row['is_enabled']===1&&(int)$row['allow_pseudo_cron']===1&&$row['next_run_at']!==null,'Enabling monitoring schedules '.$key);
        check($row['lease_token']==='existing-lease','Saving does not release an active worker lease');
        check(Scheduler::settingsPath($key)!==null,'Every monitoring task has a settings destination');
        Scheduler::syncSingleAgencyMonitoring($key,false,1,false);
        $row=$pdo->query('SELECT * FROM scheduled_jobs WHERE job_key='.$pdo->quote($key))->fetch();
        check((int)$row['is_enabled']===0&&$row['next_run_at']===null,'Disabling monitoring pauses '.$key);
    }
    check((int)$pdo->query("SELECT is_enabled FROM agency_automation_preferences WHERE organization_id=2")->fetchColumn()===0,'Other agency preferences are preserved');
    Scheduler::syncSingleAgencyMonitoring('wind_observation_poll',true,1);
    check((int)$pdo->query("SELECT is_enabled FROM agency_automation_preferences WHERE organization_id=1 AND automation_key='wind'")->fetchColumn()===1,'Old agency pause is synchronized');
    foreach([[false,true,1],[true,false,1],[true,true,2]] as [$admin,$permission,$org]){
        Auth::$admin=$admin;Auth::$permission=$permission;
        try{Scheduler::syncSingleAgencyMonitoring('utility_outage_poll',true,$org);check(!$admin,'Only non-root no-op is permitted');}catch(HttpException $e){check($e->status===403,'Unauthorized scheduling is denied');}
        check((int)$pdo->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='utility_outage_poll'")->fetchColumn()===0,'Denied or non-root request leaves job unchanged');
    }
    Auth::$admin=Auth::$permission=true;SingleAgencyMode::$single=false;Scheduler::syncSingleAgencyMonitoring('utility_outage_poll',true,1);
    check((int)$pdo->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='utility_outage_poll'")->fetchColumn()===0,'Legacy multi-agency scheduling remains separate');SingleAgencyMode::$single=true;
    check(!Scheduler::visible('wind_observation_poll'),'Disabled module task is hidden');ModuleRegistry::$modules=['wind-conditions'=>true];
    Scheduler::syncSingleAgencyMonitoring('wind_observation_poll',false,1);
    check(Scheduler::visible('wind_observation_poll'),'Enabled module with paused job remains visible');
    check(Scheduler::visible('email_queue_delivery'),'Core tasks remain visible');App\Core\AgencyModules::$allowed=false;check(!Scheduler::visible('wind_observation_poll'),'Configured agency disabled task is hidden even for root');App\Core\AgencyModules::$allowed=true;
    $pdo->exec("DELETE FROM scheduled_jobs WHERE job_key='wind_observation_poll'");
    try{Scheduler::syncSingleAgencyMonitoring('wind_observation_poll',true,1);throw new RuntimeException('Missing job silently accepted');}catch(HttpException $e){check($e->status===409,'Missing module migration is explicit');}
    echo "$checks single-agency scheduler checks passed.\n";
}
