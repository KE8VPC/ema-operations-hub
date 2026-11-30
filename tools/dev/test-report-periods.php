<?php
declare(strict_types=1);
namespace App\Core {
 final class Url {public static function to(string $path=''):string{return 'https://opshub.test/opshub/'.$path;}}
 final class Request {public static array $input=[];public static function input(string $key,mixed $default=null):mixed{return self::$input[$key]??$default;}}
 final class Auth {public static function can(string $p):bool{return true;}public static function requirePermission(string $p):void{}}
 final class ModuleRegistry {public static function requireActive(string $m):void{}public static function available():array{return array_fill_keys(['reports-analytics','eoc-coordination','damage-assessment','incidents'],[]);}}
 final class Database {public static function connection():never{throw new \RuntimeException('Period selection must not query source data.');}}
 final class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
}
namespace {
 $root=dirname(__DIR__,2);date_default_timezone_set('America/New_York');
 require $root.'/app/Core/HttpException.php';
 foreach(['ReportPeriods','IncidentReport','UnitActivityReport','EocActivationReport','DamageActivityReport'] as $name)require $root.'/modules/reports-analytics/src/'.$name.'.php';
 use App\Core\{HttpException,Request};use Modules\ReportsAnalytics\ReportPeriods;
 $checks=0;$check=static function(bool $ok,string $why)use(&$checks):void{if(!$ok)throw new RuntimeException($why);++$checks;};
 $cases=[
 ['2026-11-17','last7','2026-11-11','2026-11-17'],['2026-11-17','last30','2026-10-19','2026-11-17'],['2026-11-17','month','2026-11-01','2026-11-17'],['2026-11-17','previous_month','2026-10-01','2026-10-31'],['2026-11-17','year','2026-01-01','2026-11-17'],
 ['2024-03-01','previous_month','2024-02-01','2024-02-29'],['2025-03-01','previous_month','2025-02-01','2025-02-28'],['2024-03-01','last30','2024-02-01','2024-03-01'],['2026-01-01','previous_month','2025-12-01','2025-12-31'],['2026-01-01','last7','2025-12-26','2026-01-01'],['2026-01-01','year','2026-01-01','2026-01-01'],['2024-12-31','year','2024-01-01','2024-12-31'],['2026-03-09','last7','2026-03-03','2026-03-09'],['2026-11-02','last7','2026-10-27','2026-11-02']];
 foreach($cases as [$today,$key,$start,$end]){Request::$input=['period'=>$key];$check(ReportPeriods::selection(new DateTimeImmutable($today))===['start'=>$start,'end'=>$end],'Calendar bounds '.$today.' '.$key);}
 foreach(['America/New_York','UTC','Pacific/Kiritimati'] as $zone)foreach(['2024-12-31','2026-01-01','2026-03-09','2026-11-02'] as $date){$today=new DateTimeImmutable($date.' 23:30:00',new DateTimeZone($zone));foreach(ReportPeriods::options($today) as $range){$start=new DateTimeImmutable($range['start']);$end=new DateTimeImmutable($range['end']);$check($start<=$end&&$start->diff($end)->days<366&&$range['end']<=$today->format('Y-m-d'),'Every calendar range is ordered, bounded and not future in '.$zone);}}
 Request::$input=[];$check(ReportPeriods::selection()===null,'Manual date selection remains default');
 foreach([['last7'],7,'unknown','https://example.test',' last7','LAST7'] as $bad){Request::$input=['period'=>$bad];try{ReportPeriods::selection();throw new RuntimeException('Expected invalid preset rejection');}catch(HttpException $e){$check($e->status===422,'Invalid period rejected');}}
 $today=new DateTimeImmutable('today');$dates=ReportPeriods::options($today)['last7'];
 foreach(['IncidentReport','UnitActivityReport','EocActivationReport','DamageActivityReport'] as $name){$class='Modules\\ReportsAnalytics\\'.$name;
  Request::$input=['period'=>'last7','start'=>['invalid old date'],'end'=>'1900-01-01','type_id'=>'3','status_id'=>'2','priority_id'=>'4','chart_style'=>'donut','status'=>$name==='EocActivationReport'?'Deactivated':'verified','assessment_type'=>'structure','classification'=>'Exercise'];
  $filters=$class::filters();$check($filters['start']===$dates['start']&&$filters['end']===$dates['end'],'Actual '.$name.' selects preset dates');$check(!isset($filters['period']),'Printed/exported date filters remain fixed');
  if(in_array($name,['IncidentReport','UnitActivityReport'],true))$check($filters['chart_style']==='donut','Chart presentation retained');
  if($name==='IncidentReport')$check($filters['type_id']===3&&$filters['status_id']===2&&$filters['priority_id']===4,'Incident filters retained');
  if($name==='EocActivationReport')$check($filters['status']==='Deactivated'&&$filters['classification']==='Exercise','EOC filters retained');
  if($name==='DamageActivityReport')$check($filters['status']==='verified'&&$filters['assessment_type']==='structure'&&$filters['classification']==='Exercise','Damage filters retained');
  Request::$input=['period'=>'unknown'];try{$class::filters();throw new RuntimeException('Expected invalid period');}catch(HttpException $e){$check($e->status===422,'Actual source rejects unknown preset');}
  Request::$input=['start'=>'2026-01-02','end'=>'2026-01-03'];$filters=$class::filters();$check($filters['start']==='2026-01-02'&&$filters['end']==='2026-01-03','Manual dates remain valid for '.$name);
 }
 set_error_handler(static function(int $level,string $message):never{throw new RuntimeException($message);});
 foreach(['IncidentReport','UnitActivityReport','EocActivationReport','DamageActivityReport'] as $name){
  $class='Modules\\ReportsAnalytics\\'.$name;
  foreach(['start','end'] as $field)foreach([['2026-11-01'],"2026-11-\0".'01','2026-02-30','not-a-date'] as $bad){
   Request::$input=[$field=>$bad];
   try{$class::filters();throw new RuntimeException('Expected malformed date rejection');}catch(HttpException $e){$check($e->status===422,'Controlled malformed date rejection '.$name.' '.$field);}
  }
 }
 foreach(['IncidentReport','UnitActivityReport'] as $name){
  $class='Modules\\ReportsAnalytics\\'.$name;
  foreach(['organization_id',...($name==='IncidentReport'?['type_id','status_id','priority_id']:[])] as $field){
   foreach([['1'],'1abc','1.5','-1','999999999999999999999999999'] as $bad){Request::$input=[$field=>$bad];try{$class::filters();throw new RuntimeException('Expected invalid identifier rejection');}catch(HttpException $e){$check($e->status===422,'Invalid identifier rejected '.$name.' '.$field);}}
   foreach(['0','0003',3] as $good){Request::$input=[$field=>$good];$check($class::filters()[$field]===(int)$good,'Valid identifier retained');}
  }
  Request::$input=['chart_style'=>['pie']];try{$class::filters();throw new RuntimeException('Expected array chart rejection');}catch(HttpException $e){$check($e->status===422,'Malformed chart rejected');}
  Request::$input=['chart_style'=>'unknown'];$check($class::filters()['chart_style']==='bar','Unknown scalar chart retains default');
 }
 restore_error_handler();
 $out=$root.'/outputs/report-periods';if(!is_dir($out))mkdir($out,0777,true);
 $forms=['incidents'=>['incident-report-filters',['status_id'=>'3','chart_style'=>'donut']],'unit-activity'=>['unit-report-filters',['chart_style'=>'donut']],'eoc'=>['eoc-report-filters',['status'=>'Deactivated','classification'=>'Exercise']],'damage'=>['damage-report-filters',['status'=>'verified','assessment_type'=>'structure','classification'=>'Exercise']]];
 foreach($forms as $path=>[$reportFormId,$fields]){
  $report=['filters'=>['start'=>$dates['start'],'end'=>$dates['end']]];
  ob_start();require $root.'/modules/reports-analytics/Views/periods.php';$periods=ob_get_clean();
  $check(substr_count($periods,'form="'.$reportFormId.'"')===5&&substr_count($periods,'formnovalidate')===5,'Buttons submit their owning report form');
  $inputs='<label for="start">Start date</label><input type="date" id="start" name="start" required value="1900-01-01"><label for="end">End date</label><input type="date" id="end" name="end" required value="1900-01-02">';
  foreach($fields as $key=>$value)$inputs.='<input name="'.$key.'" value="'.$value.'" aria-label="'.$key.'">';
  $html='<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"></head><body><main class="container py-3"><form method="get" id="'.$reportFormId.'" action="https://opshub.test/opshub/reports/'.$path.'">'.$inputs.'<button>Run report</button></form>'.$periods.'</main></body></html>';
  file_put_contents($out.'/'.$path.'.html',$html);
 }
 echo "$checks calendar preset and actual report-filter checks passed. No database, provider or hosted operational data used.\n";
}
