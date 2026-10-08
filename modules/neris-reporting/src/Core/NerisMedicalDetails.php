<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisMedicalDetails
{
 public static function options(string $name):array {static $r;$r??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/medical-reference-1.5.1.json'),true,32,JSON_THROW_ON_ERROR);return $r['schemas'][$name]['enum'];}
 public static function applicable(?array $r):bool {foreach(NerisIncidentTypes::saved($r) as $t)if(str_starts_with($t['type']??'','MEDICAL||'))return true;return false;}
 public static function saved(?array $r):array {try{$v=json_decode((string)($r['medical_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($v)?$v:[];}catch(\JsonException){return [];}}
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT medical_details_json FROM neris_reports WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 091 in System Updates before saving medical details.');throw $e;}}
 private static function text(array $input,string $key,int $limit):?string {$v=$input[$key]??'';if(!is_string($v)||mb_strlen(trim($v))>$limit)throw new HttpException(422,'Use the displayed medical fields and their length limits.');return trim($v)===''?null:trim($v);}
 public static function normalize(array $input):array {
  $out=[];foreach(['patient_care_evaluation'=>'TypeMedicalPatientCareValue','patient_status'=>'TypeMedicalPatientStatusValue','transport_disposition'=>'TypeMedicalTransportValue'] as $key=>$enum){$v=self::text($input,$key,100);if($v!==null&&!in_array($v,self::options($enum),true))throw new HttpException(422,'Choose a medical answer from the displayed options.');$out[$key]=$v;}
  $out['patient_care_report_id']=self::text($input,'patient_care_report_id',255);$review=self::text($input,'medical_reviewed',1);if($review!==null&&$review!=='1')throw new HttpException(422,'Use the medical review checkbox.');
  return ['catalog_version'=>'1.5.1','details'=>$out,'reviewed'=>$review==='1','notes'=>self::text($input,'medical_notes',1000)];
 }
 public static function errors(?array $r):array {
  if(!self::applicable($r))return [];$v=self::saved($r);if(!$v)return ['Review and save this agency medical response details.'];
  try{if(!is_array($v['details']??null))throw new HttpException(422,'Review the saved medical draft.');self::normalize($v['details']+['medical_reviewed'=>!empty($v['reviewed'])?'1':'','medical_notes'=>$v['notes']??'']);}catch(HttpException $e){return ['Review saved medical details: '.$e->getMessage()];}
  $errors=[];if(empty($v['reviewed']))$errors[]='Confirm review of this agency medical response details.';if(empty($v['details']['patient_care_evaluation']))$errors[]='Record the patient-care evaluation outcome.';return $errors;
 }
 public static function snapshot(?array $r):array {$v=self::saved($r);return ['applicable'=>self::applicable($r),'active_details'=>self::applicable($r)?array_filter($v['details']??[],static fn($x)=>$x!==null):null,'retained_draft'=>$v];}
 public static function labels():array {return ['PATIENT_DEAD_ON_ARRIVAL'=>'Patient deceased on arrival','PATIENT_EVALUATED_CARE_PROVIDED'=>'Evaluated; care provided','PATIENT_EVALUATED_NO_CARE_REQUIRED'=>'Evaluated; no care required','PATIENT_EVALUATED_REFUSED_CARE'=>'Evaluated; patient declined care','PATIENT_REFUSED_EVALUATION_CARE'=>'Patient declined evaluation and care','PATIENT_SUPPORT_SERVICES_PROVIDED'=>'Patient support services provided','IMPROVED'=>'Improved','UNCHANGED'=>'Unchanged','WORSE'=>'Worse','NONPATIENT_TRANSPORT'=>'Transport without a patient','NO_TRANSPORT'=>'No transport','OTHER_AGENCY_TRANSPORT'=>'Transported by another agency','PATIENT_REFUSED_TRANSPORT'=>'Patient declined transport','TRANSPORT_BY_EMS_UNIT'=>'Transported by an EMS unit'];}
}
