<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisBaseDetails
{
 public static function causes():array {static $r;$r??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/base-reference-1.5.1.json'),true,32,JSON_THROW_ON_ERROR);return $r['schemas']['TypeDisplaceCauseValueRelIncident']['enum'];}
 public static function saved(?array $r):array {try{$v=json_decode((string)($r['base_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($v)?$v:[];}catch(\JsonException){return [];}}
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT base_details_json FROM neris_reports WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 094 in System Updates before saving incident-base details.');throw $e;}}
 private static function text(array $i,string $k,int $limit):?string {$v=$i[$k]??'';if(!is_string($v)||mb_strlen(trim($v))>$limit)throw new HttpException(422,'Use the displayed incident-base fields and their length limits.');return trim($v)===''?null:trim($v);}
 public static function normalize(array $i):array {
  $facts=[];$number=self::text($i,'incident_number',255);if($number!==null&&!preg_match('/^[\p{L}\p{N}_:\-]+$/u',$number))throw new HttpException(422,'Use letters, numbers, underscores, colons or hyphens in the agency incident number.');$facts['incident_number']=$number;
  foreach(['people_present','person_experiencing_homelessness'] as $key){$v=self::text($i,$key,3);if($v!==null&&!in_array($v,['yes','no'],true))throw new HttpException(422,'Choose Yes, No or leave the incident-base answer unknown.');$facts[$key]=$v===null?null:$v==='yes';}
  foreach(['animals_rescued','displacement_count'] as $key){$v=self::text($i,$key,20);$n=$v===null?null:filter_var($v,FILTER_VALIDATE_INT);if($v!==null&&($n===false||$n<0))throw new HttpException(422,'Enter a non-negative whole count, 0 when none, or leave blank when unknown.');$facts[$key]=$n;}
  $causes=$i['displacement_causes']??[];if(!is_array($causes)||count($causes)>count(self::causes()))throw new HttpException(422,'Use the displayed displacement checkboxes.');foreach($causes as $v)if(!is_string($v)||!in_array($v,self::causes(),true))throw new HttpException(422,'Choose a displayed displacement cause.');$facts['displacement_causes']=array_values(array_unique($causes));
  foreach(['impediment_narrative','outcome_narrative'] as $key)$facts[$key]=self::text($i,$key,100000);
  $review=self::text($i,'base_reviewed',1);if($review!==null&&$review!=='1')throw new HttpException(422,'Use the incident-base review checkbox.');return ['catalog_version'=>'1.5.1','details'=>$facts,'reviewed'=>$review==='1','notes'=>self::text($i,'base_notes',1000)];
 }
 public static function input(array $v):array {$facts=$v['details']??[];if(!is_array($facts))throw new HttpException(422,'Review the saved incident-base draft.');foreach(['people_present','person_experiencing_homelessness'] as $key)$facts[$key]=isset($facts[$key])?($facts[$key]?'yes':'no'):'';foreach(['animals_rescued','displacement_count'] as $key)$facts[$key]=isset($facts[$key])?(string)$facts[$key]:'';$facts['base_reviewed']=!empty($v['reviewed'])?'1':'';$facts['base_notes']=$v['notes']??'';return $facts;}
 public static function errors(?array $r):array {
  if(!$r)return ['Review and save the incident-base facts for this agency.'];$v=self::saved($r);if(!$v)return ['Review and save the incident-base facts for this agency.'];try{self::normalize(self::input($v));}catch(HttpException $e){return ['Review saved incident-base details: '.$e->getMessage()];}
  $errors=[];if(empty($v['reviewed']))$errors[]='Confirm review of this agency incident-base facts.';if(empty($v['details']['incident_number']))$errors[]='Confirm the agency incident number.';return $errors;
 }
 public static function snapshot(?array $r,array $incident):array {$v=self::saved($r);$facts=$v['details']??[];if(empty($facts['displacement_causes']))unset($facts['displacement_causes']);return ['active_details'=>array_filter($facts,static fn($x)=>$x!==null),'reporting_entity_id'=>$r['external_entity_id']??null,'shared_incident_number'=>$incident['incident_number']??null,'retained_draft'=>$v];}
}
