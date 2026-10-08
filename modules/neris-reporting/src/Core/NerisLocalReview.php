<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisLocalReview
{
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT content_sha256 FROM neris_report_reviews WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 093 in System Updates before using agency report review.');throw $e;}}
 public static function fingerprint(array $report,array $incident,array $units):string {
  $facts=[];foreach(['organization_id','ownership_confirmed_at','unit_entries_migrated_at','reporting_entity_id','reportability','schema_version','external_incident_id','source_system','source_event_id','incident_type_code','incident_types_json','incident_types_catalog_version','dispatch_details_json','response_details_json','location_details_json','fire_details_json','protection_details_json','medical_details_json','hazsit_details_json','base_details_json','casualty_details_json','exposure_details_json','hazards_details_json','location_use_details_json','additional_details_json','aid_type_code','location_use_code','dispatch_at','arrival_at','controlled_at','cleared_at','actions_tactics_text','casualty_summary','external_entity_id','enrollment_status','reporting_enabled','reporting_organization'] as $key)$facts[$key]=isset($report[$key])?(string)$report[$key]:null;
  $context=[];foreach(['organization_id','type_id','name','incident_number','address','location_description','latitude','longitude','is_restricted','voided_at'] as $key)$context[$key]=isset($incident[$key])?(string)$incident[$key]:null;
  $unitFacts=[];foreach($units as $unit)$unitFacts[]=[(int)$unit['id'],(string)$unit['data_json'],(int)$unit['revision'],(string)($unit['med_transport_json']??'')];
  return hash('sha256',json_encode([$facts,$context,$unitFacts],JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES));
 }
 public static function state(\PDO $pdo,?array $report,array $incident,array $units):array {
  self::requireStorage($pdo);$history=[];$snapshot=null;$hash=$report?self::fingerprint($report,$incident,$units):'';
  if($report){$stmt=$pdo->prepare('SELECT r.*,u.name created_by_name,s.snapshot_number FROM neris_report_reviews r JOIN users u ON u.id=r.created_by JOIN neris_report_snapshots s ON s.id=r.snapshot_id WHERE r.neris_report_id=? ORDER BY r.id DESC');$stmt->execute([$report['id']]);$history=$stmt->fetchAll();$stmt=$pdo->prepare('SELECT * FROM neris_report_snapshots WHERE neris_report_id=? ORDER BY snapshot_number DESC LIMIT 1');$stmt->execute([$report['id']]);$snapshot=$stmt->fetch()?:null;}
  $snapshotCurrent=false;if($snapshot&&hash_equals((string)$snapshot['payload_sha256'],hash('sha256',(string)$snapshot['payload_json']))){try{$payload=json_decode($snapshot['payload_json'],true,64,JSON_THROW_ON_ERROR);$snapshotCurrent=hash_equals($hash,(string)($payload['_meta']['local_review_fingerprint']??''));}catch(\JsonException){}}
  $current=$snapshotCurrent&&($report['workflow_status']??'')==='validation_ready';$last=$history[0]??null;$fresh=$current&&$last&&(int)$last['snapshot_id']===(int)$snapshot['id']&&hash_equals($hash,(string)$last['content_sha256']);
  $status=$fresh?$last['action']:($last?'outdated':'draft');$version=hash('sha256',json_encode([$hash,$snapshot['id']??0,$last['id']??0,$report['workflow_status']??'']));
  return ['status'=>$status,'history'=>$history,'snapshot'=>$snapshot,'snapshot_current'=>$current,'fingerprint'=>$hash,'version'=>$version];
 }
 public static function label(string $status):string{return ['draft'=>'Draft','requested'=>'Awaiting agency review','reviewed'=>'Reviewed locally','returned'=>'Returned for changes','reopened'=>'Reopened draft','outdated'=>'Earlier review is out of date'][$status]??'Draft';}
}
