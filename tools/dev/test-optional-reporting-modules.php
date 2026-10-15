<?php
declare(strict_types=1);
namespace App\Core {
 class Migrations {const APP_VERSION='1.3.55';}
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class Audit {public static function log(...$args):void{}}
 class ErrorHandler {public static function log(...$args):void{throw $args[0];}}
 class Request {public static array $values=[];public static function input($key,$default=null){return self::$values[$key]??$default;}}
}
namespace {
define('ROOT_PATH',dirname(__DIR__,2));
require ROOT_PATH.'/app/Core/HttpException.php';require ROOT_PATH.'/app/Core/ModuleRegistry.php';
spl_autoload_register(static function($class){if(str_starts_with($class,'App\\')){$file=ROOT_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require_once $file;}});
spl_autoload_register([App\Core\ModuleRegistry::class,'autoload']);
$pdo=method_exists(PDO::class,'connect')?PDO::connect('sqlite::memory:'):new PDO('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);if($pdo instanceof \Pdo\Sqlite){$pdo->createFunction('NOW',fn()=>date('Y-m-d H:i:s'));}else{$pdo->sqliteCreateFunction('NOW',fn()=>date('Y-m-d H:i:s'));}App\Core\Database::$pdo=$pdo;
$pdo->exec('CREATE TABLE modules(module_id TEXT PRIMARY KEY,module_type TEXT,installed_version TEXT,is_enabled INTEGER,failure_count INTEGER,last_error TEXT,last_error_at TEXT,disabled_by INTEGER,disabled_at TEXT,updated_at TEXT)');
foreach(['incidents','neris-reporting','eoc-coordination','help-center'] as $id)$pdo->prepare('INSERT INTO modules(module_id,is_enabled,failure_count) VALUES(?,1,0)')->execute([$id]);
$pdo->exec("CREATE TABLE retained_records(kind TEXT,content TEXT);INSERT INTO retained_records VALUES('neris','preserved draft'),('eoc','preserved activation'),('sitrep','preserved revision')");
$n=0;function check($ok,$label){global $n;if(!$ok)throw new RuntimeException($label);$n++;}
function resetRegistry(){(new ReflectionProperty(App\Core\ModuleRegistry::class,'manifests'))->setValue(null,null);}
App\Core\ModuleRegistry::boot();$routes=App\Core\ModuleRegistry::routes();
foreach(['neris-reporting','eoc-coordination'] as $moduleId){$manifest=json_decode(file_get_contents(ROOT_PATH.'/modules/'.$moduleId.'/module.json'),true,512,JSON_THROW_ON_ERROR);$declared=require ROOT_PATH.'/modules/'.$moduleId.'/'.$manifest['routes'];$expected=array_map(fn($r)=>strtoupper((string)$r[0]).' /'.trim((string)$r[1],'/'),$declared);$registered=array_keys(array_filter($routes,fn($r)=>$r[3]===$moduleId));sort($expected);sort($registered);check($registered===$expected,'All declared routes registered: '.$moduleId);}

foreach($routes as $key=>$route)check(class_exists($route[0])&&method_exists($route[0],$route[1]),'Handler loads: '.$key);
check($routes['GET /eoc/report'][2]==='eoc.print'&&$routes['GET /sitreps/report'][2]==='sitreps.print','Print permissions preserved');
$original=$pdo->query('SELECT * FROM retained_records')->fetchAll();
App\Core\ModuleRegistry::deactivate('neris-reporting',1,'Test disabling reporting');$routes=App\Core\ModuleRegistry::routes();check(!isset($routes['GET /incidents/neris'])&&!isset($routes['GET /incidents/neris/package']),'NERIS routes unavailable while disabled');check(isset($routes['GET /eoc'])&&isset($routes['GET /help']),'Other modules and core Help remain');
App\Core\ModuleRegistry::deactivate('eoc-coordination',1,'Test disabling coordination');$routes=App\Core\ModuleRegistry::routes();check(!isset($routes['GET /eoc'])&&!isset($routes['POST /sitreps/workflow'])&&!isset($routes['POST /eoc/restore']),'EOC read/write/lifecycle routes disabled');check(isset($routes['GET /help']),'Help stays available');check($pdo->query('SELECT * FROM retained_records')->fetchAll()===$original,'No record deletion on deactivation');
$blocked=false;try{App\Core\ModuleRegistry::deactivate('help-center',1,'Cannot disable core help');}catch(App\Core\HttpException $e){$blocked=true;}check($blocked,'Core Help cannot be disabled');
$pdo->exec("UPDATE modules SET is_enabled=1 WHERE module_id IN ('neris-reporting','eoc-coordination')");resetRegistry();$routes=App\Core\ModuleRegistry::routes();check(isset($routes['GET /incidents/neris'])&&isset($routes['GET /eoc']),'Routes restored on reenable');
$pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id='incidents'");resetRegistry();$routes=App\Core\ModuleRegistry::routes();check(!isset($routes['GET /incidents/neris/package'])&&isset($routes['GET /sitreps']),'Missing incident dependency blocks NERIS but preserves EOC');
$pdo->exec("UPDATE modules SET is_enabled=1 WHERE module_id='incidents'");resetRegistry();$routes=App\Core\ModuleRegistry::routes();check(isset($routes['GET /incidents/neris/package']),'NERIS returns when incident dependency returns');
require ROOT_PATH.'/app/Controllers/InstallerController.php';$select=new ReflectionMethod(App\Controllers\InstallerController::class,'selectedExtensions');$selected=$select->invoke(new App\Controllers\InstallerController());check(isset($selected['help-center'])&&!isset($selected['neris-reporting'])&&!isset($selected['eoc-coordination']),'Setup always selects Help, optional reporting deferred');
check(class_exists(App\Core\NerisIncidentTypes::class)&&App\Core\NerisIncidentTypes::VERSION==='1.5.1','Legacy reporting class bridge');check(class_exists(App\Controllers\EocController::class)&&method_exists(App\Controllers\EocController::class,'index'),'Legacy EOC controller bridge');
foreach(['101_neris_reporting_module.sql','102_eoc_coordination_module.sql'] as $file){$sql=file_get_contents(ROOT_PATH.'/database/migrations/'.$file);check(!preg_match('/\b(DROP|TRUNCATE|DELETE|ALTER)\b/i',$sql),'Adoption migration preserves tables');}
$source=file_get_contents(ROOT_PATH.'/app/Core/App.php');check(!str_contains($source,"'GET /incidents/neris'")&&!str_contains($source,"'GET /eoc'")&&!str_contains($source,"'GET /sitreps'"),'No core route bypass');
echo "Optional reporting modules: $n checks passed.\n";
}
