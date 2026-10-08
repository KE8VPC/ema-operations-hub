<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisPayloadMapping
{
 public static function preview(array $report,array $units=[]):array {
  $source=NerisBaseDetails::saved($report);$locations=NerisLocationDetails::snapshot($report);$use=NerisLocationUseDetails::snapshot($report);$base=[];$gaps=[];
  $reference=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/payload-mapping-reference-1.5.1.json'),true,64,JSON_THROW_ON_ERROR);
  $allowed=array_keys($reference['schemas']['IncidentBasePayload']['properties']);
  foreach(($source['details']??[]) as $key=>$value)if(in_array($key,$allowed,true)&&$value!==null&&$value!==[])$base[$key]=$value;
  if(!empty($report['external_entity_id']))$base['department_neris_id']=$report['external_entity_id'];
  if(!preg_match('/^FD\d{8}$/D',(string)($base['department_neris_id']??'')))$gaps[]='Confirm the official reporting agency Entity ID (FD followed by eight digits).';
  if(empty($base['incident_number']))$gaps[]='Save the agency incident number in Incident-base facts. The shared incident number is not substituted.';
  $location=$locations['incident']??[];$address=[];$addressKeys=array_keys($reference['schemas']['LocationPayload']['properties']);
  if(!empty($location['confirmed'])){foreach(($location['address']??[]) as $key=>$value)if(in_array($key,$addressKeys,true)&&$value!==null&&$value!==[]&&$value!=='')$address[$key]=$value;$base['location']=(object)$address;$point=$locations['incident_neris_point']??null;if($point!==null)$base['point']=$point;}
  else $gaps[]='Review and confirm the primary reporting location before mapping it.';
  if($use['active_details']!==null)$base['location_use']=$use['active_details'];
  if(NerisBaseDetails::errors($report))$gaps[]='Incident-base facts still need local review.';
  if(NerisLocationUseDetails::errors($report))$gaps[]='Primary location use still needs local review.';
  $types=NerisIncidentTypes::saved($report);$typeErrors=NerisIncidentTypes::errors($report);foreach($typeErrors as $error)$gaps[]=$error;
  $officialTypes=array_map(static fn($item)=>is_array($item)?array_intersect_key($item,$reference['schemas']['IncidentTypePayload']['properties']):$item,$types);
  $mapped=['base'=>(object)$base,'incident_types'=>$officialTypes];
  $dispatchSource=NerisDispatchDetails::saved($report);$dispatch=[];
  if(!empty($dispatchSource['call_for_service_number']))$dispatch['incident_number']=$dispatchSource['call_for_service_number'];else $gaps[]='Confirm the dispatch call-for-service number. The agency incident number is not substituted.';
  foreach(['call_received_at'=>'call_arrival','call_answered_at'=>'call_answered','call_created_at'=>'call_create'] as $local=>$official){$iso=self::timestamp($dispatchSource[$local]??null,$dispatchSource['timezone']??'', $gaps,'Dispatch '.$official);if($iso!==null)$dispatch[$official]=$iso;}
  foreach(NerisDispatchDetails::errors($report) as $error)$gaps[]=$error;
  $dispatchLocation=$locations['effective_dispatch']??[];
  if(!empty($dispatchLocation['confirmed'])){$dispatchAddress=[];foreach(($dispatchLocation['address']??[]) as $key=>$value)if(in_array($key,$addressKeys,true)&&$value!==null&&$value!==[]&&$value!=='')$dispatchAddress[$key]=$value;$dispatch['location']=(object)$dispatchAddress;if(($locations['dispatch_neris_point']??null)!==null)$dispatch['point']=$locations['dispatch_neris_point'];}else $gaps[]='Confirm whether the dispatch location is the same as the incident or a separate reviewed location.';
  $mappedUnits=[];
  foreach($units as $row){$details=$row['data']??json_decode((string)($row['data_json']??'{}'),true,32,JSON_THROW_ON_ERROR);$unit=$details['unit']??[];$name=$unit['reported_unit_id']??'Unit';$entry=[];
   foreach(['unit_neris_id','reported_unit_id','staffing','unable_to_dispatch','response_mode'] as $key)if(isset($unit[$key])&&$unit[$key]!=='')$entry[$key]=$unit[$key];
   foreach(['dispatch','enroute_to_scene','on_scene','canceled_enroute','staging','unit_clear'] as $key){$iso=self::timestamp($unit[$key]??null,$details['timezone']??'',$gaps,$name.' '.$key);if($iso!==null)$entry[$key]=$iso;}
   if(empty($details['agency_confirmed']))$gaps[]=$name.': confirm agency ownership before using this response.';
   $medicalErrors=NerisUnitMedicalDetails::errors($row);foreach($medicalErrors as $error)$gaps[]=$name.': '.$error;
   if(!$medicalErrors)$entry+=NerisUnitMedicalDetails::snapshot($row)['active_details'];
   if(empty($entry['reported_unit_id'])&&empty($entry['unit_neris_id']))$gaps[]=$name.': add a unit identifier.';
   $point=NerisLocationDetails::nerisPoint(['confirmed'=>!empty($details['agency_confirmed']),'point'=>['latitude'=>$unit['latitude']??null,'longitude'=>$unit['longitude']??null]]);if($point)$entry['point']=$point;
   $mappedUnits[]=(object)$entry;
  }
  if(!$units)$gaps[]='Add individual unit responses. Legacy summary units are not copied into the mapping.';
  $dispatch['unit_responses']=$mappedUnits;$mapped['dispatch']=(object)$dispatch;$mapped['unit_responses']=$mappedUnits;

  $response=NerisResponseDetails::saved($report);$status=$response['action_status']??'unknown';$actions=$response['actions']??[];
  if($status==='taken'&&empty($response['no_action_reason'])&&is_array($actions)&&$actions&&!array_diff($actions,NerisResponseDetails::options('TypeActionTacticValue')))$mapped['actions_tactics']=['action_noaction'=>['type'=>'ACTION','actions'=>array_values(array_unique($actions))]];
  elseif($status==='none'&&empty($actions)&&in_array($response['no_action_reason']??'',NerisResponseDetails::options('TypeNoactionValue'),true))$mapped['actions_tactics']=['action_noaction'=>['type'=>'NOACTION','noaction_type'=>$response['no_action_reason']]];
  else $gaps[]='Review agency actions or the reason no agency action was taken. Unit tasks are not substituted.';
  $aidStatus=$response['aid_status']??'unknown';$aids=[];$seen=[];$badAid=false;
  if($aidStatus==='recorded'){
   foreach($response['aid']??[] as $aid){$id=$aid['department_neris_id']??'';
    if(!preg_match('/^(FD|FM)\d{8}$/D',$id)||!in_array($aid['aid_type']??'',NerisResponseDetails::options('TypeAidValue'),true)||!in_array($aid['aid_direction']??'',NerisResponseDetails::options('TypeAidDirectionValue'),true)){$gaps[]='Complete aid entries with the other agency official ID, aid type and direction.';$badAid=true;continue;}
    if($id===($report['external_entity_id']??'')){$gaps[]='Aid cannot name the reporting agency as the other agency.';$badAid=true;continue;}
    if(isset($seen[$id])){$gaps[]='Each other agency Entity ID must appear only once in the official aid list.';$badAid=true;continue;}$seen[$id]=true;
    $aids[]=['department_neris_id'=>$id,'aid_type'=>$aid['aid_type'],'aid_direction'=>$aid['aid_direction']];
   }
   if(!$aids)$gaps[]='Add the confirmed aid given or received.';
   if($aids&&!$badAid)$mapped['aids']=$aids;
  }elseif($aidStatus!=='none')$gaps[]='Confirm whether aid was given or received.';
  foreach([[NerisFireDetails::class,'fire_detail','FirePayload'],[NerisMedicalDetails::class,'medical_details','MedicalPayload'],[NerisHazsitDetails::class,'hazsit_detail','HazsitPayload']] as [$helper,$key,$schema]){
   $section=$helper::snapshot($report);if(!$section['applicable'])continue;
   $sectionErrors=$helper::errors($report);foreach($sectionErrors as $error)$gaps[]=$error;
   if($sectionErrors||$section['active_details']===null)continue;
   $official=array_intersect_key($section['active_details'],$reference['schemas'][$schema]['properties']);
   if($key==='medical_details')$mapped[$key]=[(object)$official];else $mapped[$key]=(object)$official;
  }
  if(NerisProtectionDetails::applicable($report)){
   $protection=NerisProtectionDetails::saved($report);$supportException=NerisProtectionDetails::supportOnly($report)&&isset($mapped['aids']);
   if(!$supportException||!empty($protection['reviewed'])){
    // Validate optional reviewed protection facts even when support-only aid exempts required entry.
    $checkReport=$report;if($supportException)$checkReport['response_details_json']='{}';
    $protectionErrors=NerisProtectionDetails::errors($checkReport);foreach($protectionErrors as $error)$gaps[]=$error;
    if(!$protectionErrors){$normalized=NerisProtectionDetails::normalize(['protection'=>$protection['details']??[],'protection_reviewed'=>'1']);$keys=array_keys(NerisProtectionDetails::reference()['roots']);
     foreach($keys as $key){if($key==='cooking_fire_suppression'&&!NerisProtectionDetails::cooking($report))continue;$value=$normalized['details'][$key]??null;if($value!==null)$mapped[$key]=(object)$value;}
    }
   }
  }
  foreach([NerisCasualtyDetails::class,NerisExposureDetails::class,NerisHazardsDetails::class] as $helper){
   $errors=$helper::errors($report);foreach($errors as $error)$gaps[]=$error;if($errors)continue;$section=$helper::snapshot($report);
   if($helper===NerisCasualtyDetails::class){$people=[];foreach($section['active_entries'] as $entry)$people[]=(object)array_intersect_key($entry,$reference['schemas']['CasualtyRescuePayload']['properties']);if($people)$mapped['casualty_rescues']=$people;}
   elseif($helper===NerisExposureDetails::class){$exposures=[];foreach($section['active_entries'] as $entry){$exposureLocation=$entry['confirmed_location']??[];$address=[];foreach(($exposureLocation['address']??[]) as $key=>$value)if(in_array($key,$addressKeys,true)&&$value!==null&&$value!==[]&&$value!=='')$address[$key]=$value;
     $official=array_intersect_key($entry,$reference['schemas']['ExposurePayload']['properties']);$official['location']=(object)$address;if(isset($entry['neris_point']))$official['point']=$entry['neris_point'];if(isset($official['location_use']))$official['location_use']=(object)$official['location_use'];$exposures[]=(object)$official;
    }if($exposures)$mapped['exposures']=$exposures;
   }else foreach($section['active_details'] as $key=>$value)if(isset($reference['schemas']['IncidentPayload']['properties'][$key]))$mapped[$key]=$value;
  }
  $additional=NerisAdditionalDetails::saved($report);foreach(NerisAdditionalDetails::errors($report) as $error)$gaps[]=$error;
  if(!empty($additional['reviewed'])){
   foreach($additional['dispatch']??[] as $key=>$value)if(in_array($key,['center_id','determinant_code','incident_code','automatic_alarm','incident_clear','disposition'],true))$dispatch[$key]=$value;
   $comments=[];foreach($additional['comments']??[] as $comment){unset($comment['local_time']);$comments[]=(object)$comment;}if($comments)$dispatch['comments']=$comments;
   if(!empty($additional['dispatch_tactics']))$dispatch['tactic_timestamps']=(object)$additional['dispatch_tactics'];
   if(!empty($additional['tactic_timestamps']))$mapped['tactic_timestamps']=(object)$additional['tactic_timestamps'];
   if(!empty($additional['nonfd_aids']))$mapped['nonfd_aids']=$additional['nonfd_aids'];if(!empty($additional['special_modifiers']))$mapped['special_modifiers']=$additional['special_modifiers'];
   $exposureExtras=false;foreach(array_merge($additional['aliases']??[],$additional['attributes']??[]) as $alias)if(str_starts_with($alias['target']??'','exposure:'))$exposureExtras=true;foreach(array_keys($additional['boundaries']??[]) as $target)if(str_starts_with($target,'exposure:'))$exposureExtras=true;
   $exposureFresh=!$exposureExtras||hash_equals((string)($additional['exposure_source_sha256']??''),hash('sha256',(string)($report['exposure_details_json']??'')));
   if(!$exposureFresh)$gaps[]='Exposure entries changed after alternate addresses or boundaries were reviewed. Reopen and review Additional reporting details.';
   foreach($additional['aliases']??[] as $alias){$target=$alias['target'];$address=(object)$alias['address'];if($target==='incident'&&isset($base['location']))$base['location']->location_aliases[]=$address;elseif($target==='dispatch'&&isset($dispatch['location']))$dispatch['location']->location_aliases[]=$address;elseif($exposureFresh&&str_starts_with($target,'exposure:')){$index=(int)substr($target,9);if(isset($mapped['exposures'][$index]))$mapped['exposures'][$index]->location->location_aliases[]=$address;}}
   foreach($additional['attributes']??[] as $attribute){$target=$attribute['target'];$key=$attribute['key'];$value=$attribute['value'];if($target==='incident'&&isset($base['location'])){$attrs=(array)($base['location']->additional_attributes??[]);$attrs[$key]=$value;$base['location']->additional_attributes=(object)$attrs;}elseif($target==='dispatch'&&isset($dispatch['location'])){$attrs=(array)($dispatch['location']->additional_attributes??[]);$attrs[$key]=$value;$dispatch['location']->additional_attributes=(object)$attrs;}elseif($exposureFresh&&str_starts_with($target,'exposure:')){$index=(int)substr($target,9);if(isset($mapped['exposures'][$index])){$attrs=(array)($mapped['exposures'][$index]->location->additional_attributes??[]);$attrs[$key]=$value;$mapped['exposures'][$index]->location->additional_attributes=(object)$attrs;}}}
   foreach($additional['boundaries']??[] as $target=>$boundary)if($target==='incident')$base['polygon']=$boundary;elseif($exposureFresh&&str_starts_with($target,'exposure:')){$index=(int)substr($target,9);if(isset($mapped['exposures'][$index]))$mapped['exposures'][$index]->polygon=$boundary;}
   $mapped['base']=(object)$base;$mapped['dispatch']=(object)$dispatch;
  }
  return ['schema_version'=>'1.5.1','schema_verified'=>false,'submittable'=>false,'mapped_sections'=>$mapped,'structural_errors'=>NerisSchemaCheck::report($mapped),'attention'=>array_values(array_unique($gaps)),
   'remaining_sections'=>['Hosted agency/site acceptance','Provider enrollment, authentication and submission acceptance'],
   'local_location_notes'=>['township'=>$location['township']??null,'verification_notes'=>$location['verification_notes']??null]];
 }
 private static function timestamp(mixed $value,string $zone,array &$gaps,string $label):?string {
  if($value===null||$value==='')return null;
  try{if(!is_string($value))throw new HttpException(422,'Use a valid saved time.');return NerisUnitMedicalDetails::time($value,$zone)['iso'];}
  catch(\Exception $error){$gaps[]=$label.': '.$error->getMessage();return null;}
 }
}
