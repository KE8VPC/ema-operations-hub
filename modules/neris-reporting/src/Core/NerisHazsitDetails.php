<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisHazsitDetails
{
 public static function options(string $name):array {static $r;$r??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/hazsit-reference-1.5.1.json'),true,32,JSON_THROW_ON_ERROR);return $r['schemas'][$name]['enum'];}
 public static function applicable(?array $r):bool {foreach(NerisIncidentTypes::saved($r) as $t)if(str_starts_with($t['type']??'','HAZSIT||'))return true;return false;}
 public static function saved(?array $r):array {try{$v=json_decode((string)($r['hazsit_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($v)?$v:[];}catch(\JsonException){return [];}}
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT hazsit_details_json FROM neris_reports WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 092 in System Updates before saving hazardous-situation details.');throw $e;}}
 private static function text(array $i,string $k,int $limit=255):?string {$v=$i[$k]??'';if(!is_string($v)||mb_strlen(trim($v))>$limit)throw new HttpException(422,'Use the displayed hazard fields and their length limits.');return trim($v)===''?null:trim($v);}
 private static function choice(array $i,string $k,string $enum):?string {$v=self::text($i,$k);if($v!==null&&!in_array($v,self::options($enum),true))throw new HttpException(422,'Choose a hazard answer from the displayed options.');return $v;}
 public static function normalize(array $i):array {
  $count=self::text($i,'evacuated',20);$n=$count===null?null:filter_var($count,FILTER_VALIDATE_INT);if($count!==null&&($n===false||$n<0))throw new HttpException(422,'Enter a non-negative whole number evacuated; use 0 when none, or leave blank when unknown.');
  $rows=$i['chemicals']??[];if(!is_array($rows)||count($rows)>25)throw new HttpException(422,'Use up to 25 material rows.');$chem=[];
  foreach($rows as $row){if(!is_array($row))throw new HttpException(422,'Use the displayed material rows.');$name=self::text($row,'name');$dot=self::choice($row,'dot_class','TypeHazardDotValue');$occurred=self::text($row,'release_occurred',3);if($occurred!==null&&!in_array($occurred,['yes','no'],true))throw new HttpException(422,'Choose Yes, No or leave the release decision unknown.');
   $amount=self::text($row,'estimated_amount',40);if($amount!==null&&(!is_numeric($amount)||!is_finite((float)$amount)||(float)$amount<0))throw new HttpException(422,'Enter a non-negative release quantity, or leave blank when unknown.');
   $release=['estimated_amount'=>$amount===null?null:(float)$amount];foreach(['unit_of_measurement'=>'TypeHazardUnitValue','physical_state'=>'TypeHazardPhysicalStateValue','released_into'=>'TypeHazardReleasedIntoValue','cause'=>'TypeHazardCauseValue'] as $key=>$enum)$release[$key]=self::choice($row,$key,$enum);
   if($name===null&&$dot===null&&$occurred===null&&!array_filter($release,static fn($v)=>$v!==null))continue;
   $chem[]=['name'=>$name,'dot_class'=>$dot,'release_occurred'=>$occurred===null?null:$occurred==='yes','release'=>$release];
  }
  $review=self::text($i,'hazsit_reviewed',1);if($review!==null&&$review!=='1')throw new HttpException(422,'Use the hazard review checkbox.');return ['catalog_version'=>'1.5.1','evacuated'=>$n,'disposition'=>self::choice($i,'disposition','TypeHazardDispositionValue'),'chemicals'=>$chem,'reviewed'=>$review==='1','notes'=>self::text($i,'hazsit_notes',1000)];
 }
 public static function input(array $v):array {if(isset($v['chemicals'])&&!is_array($v['chemicals']))throw new HttpException(422,'Review the saved material list.');$rows=[];foreach($v['chemicals']??[] as $c){if(!is_array($c)||!is_array($c['release']??null))throw new HttpException(422,'Review the saved material rows.');$r=$c['release'];$r['estimated_amount']=isset($r['estimated_amount'])?(string)$r['estimated_amount']:'';$r['name']=$c['name']??'';$r['dot_class']=$c['dot_class']??'';$r['release_occurred']=isset($c['release_occurred'])?($c['release_occurred']?'yes':'no'):'';$rows[]=$r;}return ['evacuated'=>isset($v['evacuated'])?(string)$v['evacuated']:'','disposition'=>$v['disposition']??'','chemicals'=>$rows,'hazsit_reviewed'=>!empty($v['reviewed'])?'1':'','hazsit_notes'=>$v['notes']??''];}
 public static function errors(?array $r):array {
  if(!self::applicable($r))return [];$v=self::saved($r);if(!$v)return ['Review and save hazardous-situation details.'];try{self::normalize(self::input($v));}catch(HttpException $e){return ['Review saved hazard details: '.$e->getMessage()];}
  $errors=[];if(empty($v['reviewed']))$errors[]='Confirm review of this agency hazardous-situation details.';if(($v['evacuated']??null)===null)$errors[]='Record the number evacuated, using 0 when none.';if(empty($v['disposition']))$errors[]='Record the hazardous-situation outcome.';
  foreach($v['chemicals']??[] as $idx=>$c){$label='Material '.($idx+1).': ';if(empty($c['name']))$errors[]=$label.'record the material name.';if(empty($c['dot_class']))$errors[]=$label.'record the DOT class.';if(($c['release_occurred']??null)===null)$errors[]=$label.'confirm whether a release occurred.';}return $errors;
 }
 public static function snapshot(?array $r):array {$v=self::saved($r);$active=self::applicable($r);$details=null;if($active&&$v){$chem=[];foreach($v['chemicals']??[] as $c){$release=$c['release']??[];unset($c['release']);$c=array_filter($c,static fn($x)=>$x!==null);if(($c['release_occurred']??null)===true&&array_filter($release,static fn($x)=>$x!==null))$c['release']=array_filter($release,static fn($x)=>$x!==null);$chem[]=$c;}$details=array_filter(['evacuated'=>$v['evacuated']??null,'disposition'=>$v['disposition']??null,'chemicals'=>$chem?:null],static fn($x)=>$x!==null);}return ['applicable'=>$active,'active_details'=>$details,'retained_draft'=>$v];}
 public static function label(string $code):string{return ucwords(strtolower(str_replace('_',' ',$code)));}
}
