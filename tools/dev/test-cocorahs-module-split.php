<?php
namespace App\Core {
 class Config {static function get($key,$default=null){return $default;}}
 class Migrations {const APP_VERSION='1.3.55';}
 class Auth {static function user(){return ['organization_id'=>1];}static function isSystemAdmin(){return false;}}
 class ConfigurationBackup {static function exists($pdo,$table){$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);return (bool)$q->fetchColumn();}}
 class ErrorHandler {static function log($e,$context){throw $e;}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));
 foreach(['Clock','Database','HttpException','AgencyModules','ModuleRegistry','Scheduler'] as $file)require ROOT_PATH.'/app/Core/'.$file.'.php';
 spl_autoload_register([App\Core\ModuleRegistry::class,'autoload']);
 $pdo=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
 $db='opshub_coco_split_'.bin2hex(random_bytes(5));$pdo->exec("CREATE DATABASE `$db`");$pdo->exec("USE `$db`");App\Core\Database::useConnection($pdo);
 $n=0;$check=function($ok,$why)use(&$n){if(!$ok)throw new RuntimeException($why);$n++;};
 $reset=function(){(new ReflectionProperty(App\Core\ModuleRegistry::class,'manifests'))->setValue(null,null);App\Core\AgencyModules::reset();};
 try{
  $pdo->exec('CREATE TABLE modules(module_id VARCHAR(100) PRIMARY KEY,module_type VARCHAR(30),installed_version VARCHAR(40),is_enabled INT,failure_count INT,updated_at DATETIME)');
  $pdo->exec('CREATE TABLE permissions(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(190),slug VARCHAR(100) UNIQUE,description TEXT)');
  $pdo->exec('CREATE TABLE roles(id INT PRIMARY KEY,slug VARCHAR(100))');
  $pdo->exec('CREATE TABLE role_permissions(role_id INT,permission_id INT,PRIMARY KEY(role_id,permission_id))');
  $pdo->exec('CREATE TABLE agency_module_preferences(organization_id INT,module_id VARCHAR(100),is_enabled INT,updated_by INT,updated_at DATETIME,PRIMARY KEY(organization_id,module_id))');
  $pdo->exec('CREATE TABLE organizations(id INT PRIMARY KEY,is_active INT)');
  $pdo->exec("CREATE TABLE scheduled_jobs(job_key VARCHAR(100) PRIMARY KEY,display_name VARCHAR(190),interval_seconds INT,is_enabled INT,allow_pseudo_cron INT,next_run_at DATETIME,updated_at DATETIME)");
  $pdo->exec("INSERT INTO modules VALUES('weather-alerts','module','0.6.0-preview',1,0,NOW());INSERT INTO roles VALUES(1,'system-admin'),(2,'agency-admin');INSERT INTO permissions(name,slug) VALUES('View','weather_alerts.view'),('Manage','weather_alerts.manage');INSERT INTO role_permissions VALUES(2,1),(2,2);INSERT INTO organizations VALUES(1,1),(2,1);INSERT INTO agency_module_preferences VALUES(2,'weather-alerts',0,NULL,NOW())");
  $sql=file_get_contents(ROOT_PATH.'/database/migrations/108_independent_cocorahs_module.sql');App\Core\Database::executeScript($pdo,$sql);
  $check((int)$pdo->query("SELECT is_enabled FROM modules WHERE module_id='cocorahs'")->fetchColumn()===1,'Transfer module availability');
  $check((int)$pdo->query("SELECT COUNT(*) FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id WHERE rp.role_id=2 AND p.slug LIKE 'cocorahs.%'")->fetchColumn()===2,'Preserve agency role access');
  $check((int)$pdo->query("SELECT is_enabled FROM agency_module_preferences WHERE organization_id=2 AND module_id='cocorahs'")->fetchColumn()===0,'Preserve agency opt-out');
  foreach(glob(ROOT_PATH.'/modules/cocorahs/migrations/*.sql') as $f)App\Core\Database::executeScript($pdo,file_get_contents($f));
  $pdo->exec("INSERT INTO cocorahs_observations(station_number,station_name,observed_at,observed_at_utc,state_code,county_code,payload_json,payload_hash,first_seen_at,last_seen_at,updated_at) VALUES('TEST-1','TEST',NOW(),NOW(),'ZZ','TEST','{}',REPEAT('a',64),NOW(),NOW(),NOW())");
  foreach(glob(ROOT_PATH.'/modules/cocorahs/migrations/*.sql') as $f)App\Core\Database::executeScript($pdo,file_get_contents($f));
  $check((int)$pdo->query('SELECT COUNT(*) FROM cocorahs_observations')->fetchColumn()===1,'Repeated migrations preserve readings');
  $reset();App\Core\ModuleRegistry::boot();$check(class_exists(Modules\CoCoRaHS\CoCoRaHSImporter::class),'Independent autoload');
  $check(isset(App\Core\ModuleRegistry::available()['cocorahs']),'Agency A module visible');
  $routes=App\Core\ModuleRegistry::routes();$check($routes['GET /weather/cocorahs'][3]==='cocorahs','Route ownership');$check($routes['GET /weather/cocorahs'][2]==='cocorahs.view','Route permission');
  $pdo->exec("INSERT INTO agency_module_preferences VALUES(1,'cocorahs',0,NULL,NOW())");$reset();
  $check(!isset(App\Core\ModuleRegistry::available()['cocorahs'])&&isset(App\Core\ModuleRegistry::available()['weather-alerts']),'Agency CoCoRaHS off leaves Alerts on');
  try{new Modules\CoCoRaHS\Controllers\CoCoRaHSController();$check(false,'Direct route should block');}catch(App\Core\HttpException $e){$check($e->status===409,'Direct agency route blocked');}
  $check((new Modules\CoCoRaHS\CoCoRaHSImporter())->poll()['errors']===0,'All agencies opted out skips provider polling');
  $pdo->exec("UPDATE agency_module_preferences SET is_enabled=1 WHERE organization_id=1 AND module_id='cocorahs';UPDATE modules SET is_enabled=0 WHERE module_id='weather-alerts'");$reset();
  $check(isset(App\Core\ModuleRegistry::available()['cocorahs']),'Alerts off leaves CoCoRaHS on');
  $check(App\Core\Scheduler::pauseReason('cocorahs_daily_poll')===null,'CoCoRaHS job independent of Alerts');
  $check(App\Core\Scheduler::pauseReason('weather_alert_poll')!==null,'NWS job paused separately');
  $pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id='cocorahs'");$reset();$check(App\Core\Scheduler::pauseReason('cocorahs_daily_poll')!==null,'CoCoRaHS job pauses with module');
  App\Core\Database::executeScript($pdo,$sql);$check((int)$pdo->query("SELECT is_enabled FROM modules WHERE module_id='cocorahs'")->fetchColumn()===0,'Repeat transfer preserves later choices');
  echo "$n independent module, migration, access and scheduling checks passed. No provider requests.\n";
 }finally{$pdo->exec("DROP DATABASE `$db`");}
}
