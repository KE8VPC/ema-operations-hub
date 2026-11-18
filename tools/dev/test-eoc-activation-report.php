<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $admin=false;public static array $denied=[];public static function user():array{return ['id'=>7,'organization_id'=>1];}public static function isSystemAdmin():bool{return self::$admin;}public static function can(string $p):bool{return !in_array($p,self::$denied,true);}public static function requirePermission(string $p):void{if(!self::can($p))throw new HttpException(403,'Denied');}}
 final class AgencyWorkspace {public static function id():int{return 1;}}
 final class ModuleRegistry {public static function requireActive(string $id):void{if(in_array($id,self::$off,true))throw new HttpException(409,'Off');}public static array $off=[];public static function available():array{return array_diff_key(['reports-analytics'=>[],'eoc-coordination'=>[]],array_fill_keys(self::$off,[]));}}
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
 use Modules\ReportsAnalytics\EocActivationReport as Report;
 use Modules\ReportsAnalytics\Controllers\ReportController;
 $mysql=in_array('--mysql',$argv,true);$csv=in_array('--csv',$argv,true);
 $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
 $admin=null;$schema=null;
 if($mysql){$admin=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',$options);$schema='ema_eoc_report_'.bin2hex(random_bytes(6));$admin->exec('CREATE DATABASE `'.$schema.'`');register_shutdown_function(static function()use($admin,$schema):void{$admin->exec('DROP DATABASE `'.$schema.'`');});$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$schema.';charset=utf8mb4','root','',$options);}
 else{$class=class_exists('Pdo\\Sqlite')?'Pdo\\Sqlite':PDO::class;$pdo=new $class('sqlite::memory:',null,null,$options);}
 Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE app_settings(setting_key VARCHAR(100),setting_value VARCHAR(100));INSERT INTO app_settings VALUES('installation.agency_id','1');
 CREATE TABLE organizations(id INT PRIMARY KEY,name VARCHAR(190),is_active INT,logo_file VARCHAR(190),report_header_text TEXT,report_footer_text TEXT);
 INSERT INTO organizations VALUES(1,'Fictional <Agency>',1,NULL,'Header <sample>','Footer reference'),(2,'Foreign agency',1,NULL,NULL,NULL);
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT);INSERT INTO user_organizations VALUES(7,1,1,1);
 CREATE TABLE eoc_activations(id INT PRIMARY KEY,organization_id INT,activation_number VARCHAR(80),name VARCHAR(190),activation_level VARCHAR(80),status VARCHAR(80),record_classification VARCHAR(80),activated_at DATETIME,deactivated_at DATETIME,voided_at DATETIME);");
 $insert=$pdo->prepare('INSERT INTO eoc_activations VALUES(?,?,?,?,?,?,?,?,?,?)');
 $records=[
 [1,1,'=SUM(1,2)','<b>Fictional activation</b>','Level 1','Active','Operational','2026-11-01 00:00:00',null,null],
 [2,1,'EOC-2','Monitoring','Level 2','Monitoring','Exercise','2026-11-02 00:00:00','2026-11-03 00:00:00',null],
 [3,1,'EOC-3','Closed valid','Level 1','Deactivated','Operational','2026-11-03 01:00:00','2026-11-03 03:00:00',null],
 [4,1,'EOC-4','Closed missing','Level 1','Deactivated','Test','2026-11-04 01:00:00',null,null],
 [5,1,'EOC-5','Closed reversed','Level 1','Deactivated','Training','2026-11-05 01:00:00','2026-11-04 01:00:00',null],
 [6,2,'HIDDEN','Foreign activation','Level 1','Deactivated','Operational','2026-11-05 01:00:00','2026-11-05 02:00:00',null],
 [7,1,'VOID','Voided activation','Level 1','Active','Operational','2026-11-05 01:00:00',null,'2026-11-06 01:00:00'],
 [8,1,'EARLY','Earlier still active','Level 1','Active','Operational','2026-10-31 23:59:59',null,null],
 [9,1,'EOC-9','Last-day activation','Level 1','Deactivated','Operational','2026-11-30 23:59:59','2026-12-01 00:29:59',null],
 [10,1,'LATER','Next-day activation','Level 1','Active','Operational','2026-12-01 00:00:00',null,null],
 [11,1,'EOC-11','Legacy status','Level 1','Legacy','Operational','2026-11-11 00:00:00',null,null],
 ];foreach($records as $record)$insert->execute($record);
 $base=['start'=>'2026-11-01','end'=>'2026-11-30'];Request::$input=$base;
 if($csv)(new ReportController())->exportEoc();
 $count=0;$check=static function(bool $ok,string $why)use(&$count):void{if(!$ok)throw new RuntimeException($why);++$count;};
 $reject=static function(callable $action,int $status)use($check):void{try{$action();}catch(HttpException $error){$check($error->status===$status,'Expected HTTP '.$status);return;}throw new RuntimeException('Expected request rejection '.$status);};
 $filters=Report::filters();$report=Report::run($filters);$s=$report['summary'];
 foreach(array_keys(\Modules\ReportsAnalytics\ReportPeriods::options()) as $period){
  Request::$input=['period'=>$period,'start'=>'1900-01-01','end'=>'1900-01-02'];$periodFilters=Report::filters();$actual=array_column(Report::run($periodFilters)['rows'],'id');$expected=[];
  foreach($records as $record)if(in_array($record[0],[1,2,3,4,5,8,9,10,11],true)&&substr($record[7],0,10)>=$periodFilters['start']&&substr($record[7],0,10)<=$periodFilters['end'])$expected[]=$record[0];
  sort($actual);sort($expected);$check($actual===$expected,'Preset '.$period.' reaches the scoped EOC query');
 }Request::$input=$base;
 $check($s['total']===7&&$s['active']===1&&$s['monitoring']===1&&$s['deactivated']===4&&$s['other_status']===1,'Scoped status totals preserve unknown statuses');
 $check($s['duration_sample']===2&&$s['duration_excluded']===2&&$s['duration_average']==4500,'Only valid deactivated timestamps contribute to duration');
 $check(array_column($report['rows'],'id')===[9,11,5,4,3,2,1],'Date boundaries, foreign and voided exclusions, deterministic order');
 $rows=array_column($report['rows'],null,'id');$check($rows[1]['duration_seconds']===null&&$rows[2]['duration_seconds']===null,'Active/monitoring duration is not inferred from stale end');
 $check($report['branding']['id']===1&&$report['timezone']==='America/New_York','Configured branding and timezone retained');
 foreach(['Active'=>1,'Monitoring'=>1,'Deactivated'=>4] as $status=>$expected){Request::$input=[...$base,'status'=>$status];$check(count(Report::run(Report::filters())['rows'])===$expected,'Status filter '.$status);}
 foreach(['Operational'=>4,'Exercise'=>1,'Training'=>1,'Test'=>1] as $classification=>$expected){Request::$input=[...$base,'classification'=>$classification];$check(count(Report::run(Report::filters())['rows'])===$expected,'Classification filter '.$classification);}
 Request::$input=[...$base,'status'=>'Active','classification'=>'Test'];$empty=Report::run(Report::filters());$check($empty['rows']===[]&&$empty['summary']['duration_average']===null&&$empty['branding']['id']===1,'Empty results keep branding without inventing average');
 foreach([['start'=>'2026-02-30'],['end'=>['2026-11-01']],['start'=>"2026-11\0-01"],['start'=>'2026-12-01'],['start'=>'2025-11-01'],['status'=>"Active' OR 1=1 --"],['classification'=>'unknown'],['status'=>['Active']],['organization_id'=>'1 OR 1=1'],['organization_id'=>['1']]] as $bad){Request::$input=[...$base,...$bad];$reject(fn()=>Report::filters(),422);}
 Request::$input=[...$base,'organization_id'=>'2'];$reject(fn()=>Report::filters(),403);
 Auth::$admin=true;Request::$input=$base;$check(Report::run(Report::filters())['summary']['total']===7,'Administrator remains confined to configured agency');Auth::$admin=false;
 $pdo->exec('UPDATE user_organizations SET is_active=0');AgencyScope::resetCaches();$check(Report::run($filters)['rows']===[],'Revoked membership cannot report agency activations');$pdo->exec('UPDATE user_organizations SET is_active=1');AgencyScope::resetCaches();
 foreach(['reports.run_organization','eoc.view'] as $permission){Auth::$denied=[$permission];$check(!Report::available(),'Report link hides missing '.$permission);$reject(fn()=>Report::run($filters),403);}Auth::$denied=[];
 foreach(['reports-analytics','eoc-coordination'] as $module){ModuleRegistry::$off=[$module];$reject(fn()=>Report::run($filters),409);}ModuleRegistry::$off=[];
 $controller=new ReportController();Auth::$denied=['reports.print'];$reject(fn()=>$controller->printEoc(),403);Auth::$denied=['reports.export'];$reject(fn()=>$controller->exportEoc(),403);Auth::$denied=[];
 foreach(['eoc.view','reports.run_organization'] as $permission){Auth::$denied=[$permission];ob_start();$controller->index();$landing=ob_get_clean();$check(!str_contains($landing,'Run EOC report'),'Landing link respects '.$permission);}Auth::$denied=[];
 ModuleRegistry::$off=['eoc-coordination'];ob_start();$controller->index();$landing=ob_get_clean();$check(!str_contains($landing,'Run EOC report'),'Landing hides disabled EOC source');ModuleRegistry::$off=[];
 Request::$input=['start'=>'2024-01-01','end'=>'2024-12-31'];$check(Report::filters()['end']==='2024-12-31','366-day inclusive leap-year period is accepted');
 Request::$input=['start'=>'2024-01-01','end'=>'2025-01-01'];$reject(fn()=>Report::filters(),422);
 $insert->execute([12,1,'ZERO','Zero recorded duration','Level 1','Deactivated','Test','2026-11-12 01:00:00','2026-11-12 01:00:00',null]);$zero=Report::run($filters);$check($zero['summary']['duration_sample']===3&&$zero['summary']['duration_average']==3000,'Valid zero is included rather than treated as unknown');$pdo->exec('DELETE FROM eoc_activations WHERE id=12');
 $before=(int)$pdo->query('SELECT COUNT(*) FROM eoc_activations')->fetchColumn();Request::$input=$base;ob_start();$controller->eoc();$html=ob_get_clean();
 $check(str_contains($html,'&lt;b&gt;Fictional activation&lt;/b&gt;')&&!str_contains($html,'<b>Fictional activation</b>'),'Activation names remain escaped');
 $check(str_contains($html,'classification=')&&str_contains($html,'end=2026-11-30'),'Print/export retain filter values');
 Auth::$denied=['reports.print','reports.export'];ob_start();$controller->eoc();$limited=ob_get_clean();$check(!str_contains($limited,'Printable report')&&!str_contains($limited,'Export CSV'),'Output controls require their independent permissions');Auth::$denied=[];
 $check(!str_contains($html,'Foreign activation')&&!str_contains($html,'Earlier still active')&&!str_contains($html,'Voided activation'),'Rendered report retains dataset bounds');
 $check((int)$pdo->query('SELECT COUNT(*) FROM eoc_activations')->fetchColumn()===$before,'Read-only report does not change source records');
 ob_start();$controller->printEoc();$print=ob_get_clean();$check(str_contains($print,'report-agency-logo')&&str_contains($print,'Header &lt;sample&gt;')&&str_contains($print,'Footer reference'),'Print uses existing branded layout');
 $check(Audit::$events[0][0]==='reports.eoc_printed'&&Audit::$events[0][3]['records']===7,'Print audit records count and filters');
 $cmd=[PHP_BINARY,'-d','extension='.($mysql?'pdo_mysql':'pdo_sqlite'),'-d','extension=mbstring',__FILE__,'--csv'];if($mysql)$cmd[]='--mysql';
 $pipes=[];$child=proc_open($cmd,[1=>['pipe','w'],2=>['pipe','w']],$pipes);$csvText=stream_get_contents($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($child);$check($exit===0&&$errors==='','Actual controller CSV export completes without warnings');
 $stream=fopen('php://temp','w+b');fwrite($stream,substr($csvText,3));rewind($stream);$csvRows=[];while(($line=fgetcsv($stream,0,',','"',''))!==false)$csvRows[]=$line;fclose($stream);
 $check(str_starts_with($csvText,"\xEF\xBB\xBF")&&count($csvRows)===8&&count($csvRows[0])===9,'CSV contains header plus exact scoped dataset');
 $csvByNumber=array_column(array_slice($csvRows,1),null,0);$check(isset($csvByNumber["'=SUM(1,2)"])&&!isset($csvByNumber['HIDDEN']),'CSV formula protection and agency isolation');
 $check($csvByNumber['EOC-4'][7]===''&&$csvByNumber['EOC-9'][7]==='30.0'&&$csvByNumber['EOC-9'][8]==='America/New_York','CSV preserves unknown versus valid recorded duration');
 // Populate synthetic long names to verify table flow and retained final-row markers in both paper sizes.
 $pdo->beginTransaction();for($id=100;$id<145;$id++)$insert->execute([$id,1,'EOC-LONG-'.$id,'SYNTHETIC '.str_repeat('Long activation name ',5).$id,'Level 2','Deactivated','Exercise','2026-11-12 01:00:00','2026-11-12 03:00:00',null]);$pdo->commit();
 Request::$input=$base;ob_start();$controller->eoc();$longHtml=ob_get_clean();ob_start();$controller->printEoc();$longPrint=ob_get_clean();
 $out=ROOT_PATH.'/outputs/eoc-report';if(!is_dir($out))mkdir($out,0777,true);file_put_contents($out.'/populated.html',$longHtml);file_put_contents($out.'/print.html',$longPrint);file_put_contents($out.'/sample.csv',$csvText);
 Request::$input=[...$base,'status'=>'Active','classification'=>'Test'];ob_start();$controller->eoc();$emptyHtml=ob_get_clean();file_put_contents($out.'/empty.html',$emptyHtml);$check(str_contains($emptyHtml,'No accessible activations match these filters.'),'Empty result is explicit');
 // The shared-host ceiling rejects instead of silently truncating totals or CSV.
 $pdo->beginTransaction();for($id=1000;$id<11001;$id++)$insert->execute([$id,1,'EOC-CAP-'.$id,'Ceiling fixture','Level 1','Active','Test','2026-11-12 01:00:00',null,null]);$pdo->commit();
 $reject(fn()=>Report::run($filters),422);
 if($mysql){
  foreach(['incidents','incident_types','incident_statuses','incident_priorities','incident_narratives','incident_organizations'] as $table)$pdo->exec('CREATE TABLE `'.$table.'`(id INT)');
  $health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='healthy','Enabled EOC source health is ready');
  $pdo->exec('DROP TABLE eoc_activations');$health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='error','Missing enabled EOC source is diagnosed');
  ModuleRegistry::$off=['eoc-coordination'];$health=require ROOT_PATH.'/modules/reports-analytics/health.php';$check($health['status']==='healthy','EOC absence does not disable independent incident reports when EOC is off');ModuleRegistry::$off=[];
 }
 echo "$count EOC activation report checks passed (".($mysql?'native MySQL':'SQLite')."). Fictional local data and identity/module adapters; actual scopes, queries, controller, CSV and views.\n";
}
