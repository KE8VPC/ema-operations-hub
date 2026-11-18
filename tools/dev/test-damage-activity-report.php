<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $restricted=false;public static bool $admin=false;public static array $denied=[];public static function user():array{return ['id'=>7,'organization_id'=>1];}public static function isSystemAdmin():bool{return self::$admin;}public static function can(string $p):bool{return ($p!=='incidents.view_restricted'||self::$restricted)&&!in_array($p,self::$denied,true);}public static function requirePermission(string $p):void{if(!self::can($p))throw new HttpException(403,'Denied');}}
 final class IncidentAvailability {public static function forUser():bool{return isset(ModuleRegistry::available()['incidents']);}}
 final class AgencyWorkspace {public static function id():int{return 1;}}
 final class ModuleRegistry {public static function requireActive(string $id):void{if(in_array($id,self::$off,true))throw new HttpException(409,'Off');}public static array $off=[];public static function available():array{return array_diff_key(['reports-analytics'=>[],'damage-assessment'=>[],'incidents'=>[]],array_fill_keys(self::$off,[]));}}
 final class Request {public static array $input=[];public static function input(string $key,mixed $default=null):mixed{return self::$input[$key]??$default;}}
 final class Audit {public static array $events=[];public static function log(...$args):void{self::$events[]=$args;}}
 final class Url {public static function to(string $path):string{return '/opshub/'.$path;}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $key==='app.name'?'Fictional OPSHUB':$default;}}
 final class Migrations {public const APP_VERSION='1.3.57';}
 final class View {
  public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
  public static function dateTime(?string $v,bool $time=true):string{return $v?date($time?'n/j/Y g:i A':'n/j/Y',strtotime($v)):'—';}
  public static function renderModulePartial(string $module,string $view,array $data=[]):void{extract($data);require ROOT_PATH.'/modules/'.$module.'/Views/'.$view.'.php';}
  public static function renderModule(string $module,string $view,array $data=[],string $layout='app'):void{ob_start();self::renderModulePartial($module,$view,$data);$content=ob_get_clean();if($layout==='print'){require ROOT_PATH.'/app/Views/layouts/print.php';}else echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head><body><main class="container py-3">'.$content.'</main></body></html>';}
 }
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));date_default_timezone_set('America/New_York');
 spl_autoload_register(static function(string $class):void{foreach(['App\\Core\\'=>ROOT_PATH.'/app/Core/','Modules\\ReportsAnalytics\\'=>ROOT_PATH.'/modules/reports-analytics/src/'] as $prefix=>$dir)if(str_starts_with($class,$prefix)){ $path=$dir.str_replace('\\','/',substr($class,strlen($prefix))).'.php';if(is_file($path))require $path;}});
 use App\Core\{AgencyScope,Audit,Auth,Database,HttpException,ModuleRegistry,Request};
 use Modules\ReportsAnalytics\DamageActivityReport as Report;
 use Modules\ReportsAnalytics\Controllers\ReportController;
 $mysql=in_array('--mysql',$argv,true);$csv=in_array('--csv',$argv,true);
 $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
 if($mysql){$admin=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',$options);$schema='ema_damage_activity_'.bin2hex(random_bytes(6));$admin->exec('CREATE DATABASE `'.$schema.'`');register_shutdown_function(static function()use($admin,$schema):void{$admin->exec('DROP DATABASE `'.$schema.'`');});$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$schema.';charset=utf8mb4','root','',$options);}
 else{$class=class_exists('Pdo\\Sqlite')?'Pdo\\Sqlite':PDO::class;$pdo=new $class('sqlite::memory:',null,null,$options);}
 Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE app_settings(setting_key VARCHAR(100),setting_value VARCHAR(100));INSERT INTO app_settings VALUES('installation.agency_id','1');
 CREATE TABLE organizations(id INT PRIMARY KEY,name VARCHAR(190),is_active INT,logo_file VARCHAR(190),report_header_text TEXT,report_footer_text TEXT);
 INSERT INTO organizations VALUES(1,'Fictional <Agency>',1,NULL,'Header <sample>','Footer reference'),(2,'Foreign agency',1,NULL,NULL,NULL);
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT);INSERT INTO user_organizations VALUES(7,1,1,1);
 CREATE TABLE incidents(id INT PRIMARY KEY,organization_id INT,incident_number VARCHAR(80),name VARCHAR(190),record_classification VARCHAR(40),is_restricted INT,voided_at DATETIME);
 INSERT INTO incidents VALUES(1,1,'=SUM(1,2)','<script>Fictional incident</script>','Operational',0,NULL),(2,2,'FOREIGN','Foreign incident','Operational',0,NULL),(3,1,'RESTRICTED','Restricted incident','Test',1,NULL),(4,1,'VOIDED','Voided incident','Operational',0,'2026-11-02 00:00:00'),(5,1,'EXERCISE','Exercise incident','Exercise',0,NULL),(6,1,'TRAINING','Training incident','Training',0,NULL);
 CREATE TABLE damage_assessments(id INT PRIMARY KEY,assessment_uuid VARCHAR(36),incident_id INT,organization_id INT,status VARCHAR(40),assessment_type VARCHAR(60),severity VARCHAR(40),verified_severity VARCHAR(40),created_at DATETIME,deleted_at DATETIME,address VARCHAR(100),latitude VARCHAR(40),affected_people INT,field_notes TEXT);");
 $insert=$pdo->prepare('INSERT INTO damage_assessments(id,assessment_uuid,incident_id,organization_id,status,assessment_type,severity,verified_severity,created_at,deleted_at,address,latitude,affected_people,field_notes) VALUES(?,?,?,?,?,?,?,?,?,?,\'PRIVATE_ADDRESS\',\'PRIVATE_COORDINATE\',987654,\'PRIVATE_FIELD_NOTES\')');
 $records=[
 [1,'=SUM(1,2)',1,1,'draft','structure','minor','destroyed','2026-11-01 00:00:00',null],
 [2,'SUBMITTED',1,1,'submitted','infrastructure','major',null,'2026-11-02 00:00:00',null],
 [3,'REVIEWED',1,1,'reviewed','utility','affected','minor','2026-11-03 00:00:00',null],
 [4,'VERIFIED',1,1,'verified','structure','minor','major','2026-11-04 00:00:00',null],
 [5,'CORRECTION',1,1,'needs_correction','roadway','major','destroyed','2026-11-05 00:00:00',null],
 [6,'MISSING-VERIFIED',1,1,'verified','structure','minor',null,'2026-11-06 00:00:00',null],
 [7,'LEGACY',1,1,'legacy_status','legacy_type','legacy_severity',null,'2026-11-07 00:00:00',null],
 [8,'HIDDEN-FOREIGN',2,2,'verified','structure','destroyed','destroyed','2026-11-08 00:00:00',null],
 [9,'HIDDEN-RESTRICTED',3,1,'verified','structure','destroyed','destroyed','2026-11-09 00:00:00',null],
 [10,'HIDDEN-VOIDED',4,1,'verified','structure','destroyed','destroyed','2026-11-10 00:00:00',null],
 [11,'HIDDEN-DELETED',1,1,'draft','structure','major',null,'2026-11-11 00:00:00','2026-11-12 00:00:00'],
 [12,'HIDDEN-ASSESSMENT-OWNER',1,2,'verified','structure','destroyed','destroyed','2026-11-12 00:00:00',null],
 [13,'HIDDEN-INCIDENT-OWNER',2,1,'verified','structure','destroyed','destroyed','2026-11-13 00:00:00',null],
 [14,'HIDDEN-EARLY',1,1,'draft','structure','minor',null,'2026-10-31 23:59:59',null],
 [15,'HIDDEN-LATE',1,1,'draft','structure','minor',null,'2026-12-01 00:00:00',null],
 [16,'LAST-DAY',5,1,'verified','debris','affected','minor','2026-11-30 23:59:59',null],
 [17,'TRAINING',6,1,'submitted','agriculture','undetermined',null,'2026-11-17 00:00:00',null],
 [18,'UNDETERMINED',1,1,'verified','other','destroyed','undetermined','2026-11-18 00:00:00',null],
 ];foreach($records as $record)$insert->execute($record);
 $base=['start'=>'2026-11-01','end'=>'2026-11-30'];Request::$input=$base;
 if($csv)(new ReportController())->exportDamage();
 $count=0;$check=static function(bool $ok,string $why)use(&$count):void{if(!$ok)throw new RuntimeException($why);++$count;};
 $reject=static function(callable $fn,int $status)use($check):void{try{$fn();}catch(HttpException $error){$check($error->status===$status,'Expected HTTP '.$status);return;}throw new RuntimeException('Expected rejection '.$status);};
 $filters=Report::filters();$report=Report::run($filters);$rows=array_column($report['rows'],null,'id');
 foreach(array_keys(\Modules\ReportsAnalytics\ReportPeriods::options()) as $period){
  Request::$input=['period'=>$period,'start'=>'1900-01-01','end'=>'1900-01-02'];$periodFilters=Report::filters();$actual=array_column(Report::run($periodFilters)['rows'],'id');$expected=[];
  foreach($records as $record)if(in_array($record[0],[1,2,3,4,5,6,7,14,15,16,17,18],true)&&substr($record[8],0,10)>=$periodFilters['start']&&substr($record[8],0,10)<=$periodFilters['end'])$expected[]=$record[0];
  sort($actual);sort($expected);$check($actual===$expected,'Preset '.$period.' reaches the scoped damage query');
 }Request::$input=$base;
 $check($report['summary']===['total'=>10,'verified'=>4,'submitted'=>2,'needs_correction'=>1,'verified_without_severity'=>1],'Exact scoped workflow totals');
 $check(array_column($report['rows'],'id')===[16,18,17,7,6,5,4,3,2,1],'Creation boundaries, deleted/voided/restricted/foreign exclusions and stable ordering');
 $check($report['groups']['initial_severity']['minor']===3&&array_sum($report['groups']['initial_severity'])===10,'Initial severity covers all included records');
 $check($report['groups']['verified_severity']===['major'=>1,'minor'=>1,'Not recorded'=>1,'undetermined'=>1],'Verified severity never falls back to initial or obsolete reviews');
 $check($rows[1]['current_verified_severity']===null&&$rows[3]['current_verified_severity']===null&&$rows[5]['current_verified_severity']===null,'Draft, reviewed and correction records cannot imply current verification');
 $check(array_intersect(['address','latitude','field_notes','affected_people','verified_severity'],array_keys($rows[1]))===[],'Result DTO omits private fields and stale verified values');
 $check(isset($report['groups']['status']['legacy_status'],$report['groups']['type']['legacy_type'],$report['groups']['initial_severity']['legacy_severity']),'Unrecognized legacy values retained as recorded');
 foreach(['draft'=>1,'submitted'=>2,'reviewed'=>1,'verified'=>4,'needs_correction'=>1] as $status=>$expected){Request::$input=[...$base,'status'=>$status];$check(count(Report::run(Report::filters())['rows'])===$expected,'Status filter '.$status);}
 foreach(['Operational'=>8,'Exercise'=>1,'Training'=>1,'Test'=>0] as $classification=>$expected){Request::$input=[...$base,'classification'=>$classification];$check(count(Report::run(Report::filters())['rows'])===$expected,'Classification filter '.$classification);}
 Request::$input=[...$base,'assessment_type'=>'structure'];$check(count(Report::run(Report::filters())['rows'])===3,'Assessment type filter');
 Request::$input=[...$base,'status'=>'draft','classification'=>'Exercise'];$empty=Report::run(Report::filters());$check($empty['rows']===[]&&$empty['groups']['verified_severity']===[]&&$empty['branding']['id']===1,'Empty results keep branding without guessed severity counts');
 foreach([['start'=>'2026-02-30'],['end'=>['2026-11-01']],['start'=>"2026-11\0-01"],['start'=>'2026-12-01'],['start'=>'2025-11-01'],['status'=>"draft' OR 1=1 --"],['assessment_type'=>'unknown'],['classification'=>'unknown'],['status'=>['draft']],['organization_id'=>'1 OR 1=1'],['organization_id'=>['1']]] as $bad){Request::$input=[...$base,...$bad];$reject(fn()=>Report::filters(),422);}
 Request::$input=[...$base,'organization_id'=>'2'];$reject(fn()=>Report::filters(),403);
 Request::$input=['start'=>'2024-01-01','end'=>'2024-12-31'];$check(Report::filters()['end']==='2024-12-31','366-day inclusive leap-year accepted');Request::$input=['start'=>'2024-01-01','end'=>'2025-01-01'];$reject(fn()=>Report::filters(),422);
 Auth::$admin=true;Request::$input=$base;$check(Report::run(Report::filters())['summary']['total']===11,'Administrator restricted access still confines both owners');Auth::$admin=false;
 Auth::$restricted=true;$check(Report::run($filters)['summary']['total']===11,'Explicit restricted-view permission admits authorized restricted incident');Auth::$restricted=false;
 $pdo->exec('UPDATE user_organizations SET is_active=0');AgencyScope::resetCaches();$check(Report::run($filters)['rows']===[],'Revoked membership denies all agency assessment rows');$pdo->exec('UPDATE user_organizations SET is_active=1');AgencyScope::resetCaches();
 foreach(['reports.run_organization','damage_assessment.view'] as $permission){Auth::$denied=[$permission];$check(!Report::available(),'Missing source permission hides entry');$reject(fn()=>Report::run($filters),403);}Auth::$denied=[];
 foreach(['reports-analytics','damage-assessment','incidents'] as $module){ModuleRegistry::$off=[$module];$reject(fn()=>Report::run($filters),409);}ModuleRegistry::$off=[];
 $controller=new ReportController();
 foreach(['reports.print','damage_assessment.print'] as $permission){Auth::$denied=[$permission];$reject(fn()=>$controller->printDamage(),403);}
 foreach(['reports.export','damage_assessment.export'] as $permission){Auth::$denied=[$permission];$reject(fn()=>$controller->exportDamage(),403);}Auth::$denied=[];
 foreach(['damage_assessment.view','reports.run_organization'] as $permission){Auth::$denied=[$permission];ob_start();$controller->index();$landing=ob_get_clean();$check(!str_contains($landing,'Run damage activity report'),'Landing respects source permission');}Auth::$denied=[];
 ModuleRegistry::$off=['damage-assessment'];ob_start();$controller->index();$landing=ob_get_clean();$check(!str_contains($landing,'Run damage activity report'),'Landing hides disabled source');ModuleRegistry::$off=[];
 Request::$input=$base;$before=(int)$pdo->query('SELECT COUNT(*) FROM damage_assessments')->fetchColumn();ob_start();$controller->damage();$html=ob_get_clean();
 $check(!str_contains($html,'<script>Fictional')&&str_contains($html,'&lt;script&gt;Fictional'),'Incident labels are escaped');
 $check(!str_contains($html,'HIDDEN-')&&!str_contains($html,'PRIVATE_')&&!str_contains($html,'987654'),'Rendered output excludes hidden records and private fields');
 $check((int)$pdo->query('SELECT COUNT(*) FROM damage_assessments')->fetchColumn()===$before,'Report does not mutate operational rows');
 foreach(['reports.print','damage_assessment.print'] as $permission){Auth::$denied=[$permission];ob_start();$controller->damage();$limited=ob_get_clean();$check(!str_contains($limited,'Printable report'),'Print link requires both output permissions');}
 foreach(['reports.export','damage_assessment.export'] as $permission){Auth::$denied=[$permission];ob_start();$controller->damage();$limited=ob_get_clean();$check(!str_contains($limited,'Export CSV'),'CSV link requires both output permissions');}Auth::$denied=[];
 ob_start();$controller->printDamage();$print=ob_get_clean();$check(str_contains($print,'Header &lt;sample&gt;')&&str_contains($print,'Footer reference')&&!str_contains($print,'PRIVATE_'),'Shared print branding and private-field exclusion');
 $check(Audit::$events[0][0]==='reports.damage_printed'&&Audit::$events[0][3]['records']===10,'Print audit includes exact count and filter scope');
 $cmd=[PHP_BINARY,'-d','extension='.($mysql?'pdo_mysql':'pdo_sqlite'),'-d','extension=mbstring',__FILE__,'--csv'];if($mysql)$cmd[]='--mysql';$pipes=[];$child=proc_open($cmd,[1=>['pipe','w'],2=>['pipe','w']],$pipes);$csvText=stream_get_contents($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($child);$check($exit===0&&$errors==='','Actual CSV controller path completes without warnings');
 $stream=fopen('php://temp','w+b');fwrite($stream,substr($csvText,3));rewind($stream);$csvRows=[];while(($line=fgetcsv($stream,0,',','"',''))!==false)$csvRows[]=$line;fclose($stream);
 $check(str_starts_with($csvText,"\xEF\xBB\xBF")&&count($csvRows)===11&&count($csvRows[0])===10,'CSV exact dataset, header and UTF-8 BOM');
 $csvById=array_column(array_slice($csvRows,1),null,0);$check(isset($csvById["'=SUM(1,2)"])&&$csvById["'=SUM(1,2)"][1]==="'=SUM(1,2)",'Formula protection on both source identifiers');
 $check($csvById["'=SUM(1,2)"][8]===''&&$csvById['REVIEWED'][8]===''&&$csvById['MISSING-VERIFIED'][8]===''&&$csvById['VERIFIED'][8]==='major','CSV current verification distinguishes stale/missing from a recorded result');
 $check(!str_contains($csvText,'PRIVATE_')&&!str_contains($csvText,'987654')&&!str_contains($csvText,'HIDDEN-'),'CSV excludes all private and hidden source data');
 $out=ROOT_PATH.'/outputs/damage-activity-report';if(!is_dir($out))mkdir($out,0777,true);
 Request::$input=[...$base,'status'=>'draft','classification'=>'Exercise'];ob_start();$controller->damage();file_put_contents($out.'/empty.html',ob_get_clean());
 $pdo->exec("UPDATE incidents SET name='SYNTHETIC Long incident name for pagination and wrapping checks only' WHERE id=1");
 $pdo->beginTransaction();for($id=100;$id<145;$id++)$insert->execute([$id,sprintf('00000000-0000-4000-8000-%012d',$id),1,1,'verified','structure','minor','major','2026-11-12 01:00:00',null]);$pdo->commit();
 Request::$input=$base;ob_start();$controller->damage();file_put_contents($out.'/populated.html',ob_get_clean());ob_start();$controller->printDamage();file_put_contents($out.'/print.html',ob_get_clean());file_put_contents($out.'/sample.csv',$csvText);
 $pdo->beginTransaction();for($id=1000;$id<11001;$id++)$insert->execute([$id,(string)$id,1,1,'draft','structure','minor',null,'2026-11-12 01:00:00',null]);$pdo->commit();$reject(fn()=>Report::run($filters),422);
 if($mysql){foreach(['incident_types','incident_statuses','incident_priorities','incident_narratives','incident_organizations'] as $table)$pdo->exec('CREATE TABLE `'.$table.'`(id INT)');$health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='healthy','Enabled damage source health');$pdo->exec('DROP TABLE damage_assessments');$health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='error','Missing enabled source diagnosed');ModuleRegistry::$off=['damage-assessment'];$health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='healthy','Disabled damage source leaves incident reporting health independent');}
 echo "$count damage activity report checks passed (".($mysql?'native MySQL':'SQLite')."). Fictional data, identity/module adapters, actual scopes, queries, CSV, views and controllers.\n";
}
