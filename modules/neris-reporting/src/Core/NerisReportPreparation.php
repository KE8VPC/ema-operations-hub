<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;

final class NerisReportPreparation {
 public static function build(array $report,array $incident,array $units,array $review,?int $now=null):array {
  $now??=time();$mapping=NerisPayloadMapping::preview($report,$units);$copy=$report;$copy['_unit_errors']=NerisAgencyReports::unitErrors($report,$units);
  $local=array_values(array_unique(array_merge(NerisReadiness::errors($copy,$incident),NerisAdditionalDetails::errors($report),$mapping['attention'])));$structural=$mapping['structural_errors'];$rules=NerisReportingRules::errors($mapping['mapped_sections'],$now);
  $reviewErrors=[];if(($review['status']??'')!=='reviewed'||empty($review['snapshot_current']))$reviewErrors[]='Complete local validation, request agency review and mark the current draft Reviewed locally before final preparation.';
  $count=count($local)+count($structural)+count($rules)+count($reviewErrors);
  $sourceHash=NerisLocalReview::fingerprint($report,$incident,$units);$preparationHash=hash('sha256',$sourceHash.'|'.($review['version']??'').'|'.hash_file('sha256',ROOT_PATH.'/modules/neris-reporting/data/reporting-openapi-1.5.1.json').'|rules-1');
  return ['_meta'=>['artifact'=>'NERIS local report preparation package','schema_version'=>'1.5.1','prepared_at'=>gmdate('c',$now),'source_fingerprint'=>$sourceHash,'preparation_fingerprint'=>$preparationHash,'schema_verified'=>false,'submittable'=>false,'local_status'=>$count?'blocked':'locally_ready','blocker_count'=>$count,'provider_acceptance'=>'Pending hosted verification, onboarding and provider acceptance'],
   'checks'=>['local_details'=>$local,'structure'=>$structural,'reporting_rules'=>$rules,'agency_review'=>$reviewErrors],
   'incident_payload'=>$mapping['mapped_sections']];
 }
}
