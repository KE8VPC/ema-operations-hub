<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;

final class NerisReportingRules {
 public static function errors(array $payload,?int $now=null):array {
  $p=json_decode(json_encode($payload,JSON_THROW_ON_ERROR),true,128,JSON_THROW_ON_ERROR);$now??=time();$errors=[];$types=$p['incident_types']??[];$codes=array_column($types,'type');$primary=count(array_filter($types,static fn($x)=>($x['primary']??false)===true));
  if($primary!==1)$errors[]='Choose exactly one primary incident type.';if(count($codes)!==count(array_unique($codes)))$errors[]='Incident types must be unique.';
  foreach(['fire_detail'=>'FIRE||','medical_details'=>'MEDICAL||','hazsit_detail'=>'HAZSIT||'] as $key=>$prefix)if(isset($p[$key])&&!array_filter($codes,static fn($code)=>str_starts_with($code,$prefix)))$errors[]='The '.$key.' section does not match a selected reporting type.';
  $owner=$p['base']['department_neris_id']??'';$seen=[];$support=!empty($p['aids']);foreach($p['aids']??[] as $aid){$id=$aid['department_neris_id']??'';if($id===$owner)$errors[]='Aid cannot name the reporting agency as the other agency.';if(isset($seen[$id]))$errors[]='Aid agency IDs must be unique.';$seen[$id]=true;if(($aid['aid_type']??'')!=='SUPPORT_AID'||($aid['aid_direction']??'')!=='GIVEN'||$id===$owner)$support=false;}
  $structure=(bool)array_filter($codes,static fn($code)=>str_starts_with($code,'FIRE||STRUCTURE_FIRE||'));if($structure&&!$support){foreach(['smoke_alarm','fire_alarm','other_alarm','fire_suppression'] as $key)if(!isset($p[$key]))$errors[]='Structure-fire reporting requires reviewed '.$key.' details.';if(in_array('FIRE||STRUCTURE_FIRE||CONFINED_COOKING_APPLIANCE_FIRE',$codes,true)&&!isset($p['cooking_fire_suppression']))$errors[]='Cooking-fire reporting requires cooking suppression details.';}
  $dispatch=$p['dispatch']??[];self::ordered($dispatch,['call_arrival','call_answered','call_create'],$errors,'Dispatch call times');$first=self::epoch($dispatch['call_create']??null);$clear=self::epoch($dispatch['incident_clear']??null);if($first!==null&&$clear!==null&&$clear<$first)$errors[]='Dispatch incident clear cannot precede call creation.';
  $identities=[];foreach($p['unit_responses']??[] as $idx=>$unit){$label='Unit '.($idx+1);if(empty($unit['reported_unit_id'])&&empty($unit['unit_neris_id']))$errors[]=$label.': record a unit identifier.';foreach(['reported_unit_id','unit_neris_id'] as $key)if(!empty($unit[$key])){$id=$key.':'.mb_strtolower($unit[$key]);if(isset($identities[$id]))$errors[]=$label.': duplicate unit identity.';$identities[$id]=true;}
   if(!empty($unit['unit_neris_id'])&&$owner!==''&&!str_starts_with($unit['unit_neris_id'],$owner.'S'))$errors[]=$label.': official Unit ID belongs to a different reporting agency.';
   self::ordered($unit,['dispatch','enroute_to_scene','on_scene','unit_clear'],$errors,$label);$sent=self::epoch($unit['dispatch']??null);if($first!==null&&$sent!==null&&$sent<$first)$errors[]=$label.': unit dispatch precedes dispatch-record creation.';
   if(($unit['unable_to_dispatch']??null)===true&&array_filter(array_intersect_key($unit,array_flip(['dispatch','enroute_to_scene','on_scene','staging','unit_clear','canceled_enroute','med_responses']))))$errors[]=$label.': unable-to-dispatch conflicts with response activity.';
   $cancel=self::epoch($unit['canceled_enroute']??null);if($cancel!==null){if(isset($unit['on_scene'])||!empty($unit['med_responses']))$errors[]=$label.': cancellation conflicts with on-scene or medical activity.';foreach(['dispatch','enroute_to_scene'] as $key){$t=self::epoch($unit[$key]??null);if($t!==null&&$cancel<$t)$errors[]=$label.': cancellation precedes response.';}}
   $stage=self::epoch($unit['staging']??null);$unitClear=self::epoch($unit['unit_clear']??null);if($stage!==null&&(($sent!==null&&$stage<$sent)||($unitClear!==null&&$stage>$unitClear)))$errors[]=$label.': staging must be within the unit response period.';
   foreach($unit['med_responses']??[] as $medical){self::ordered($medical,['at_patient','enroute_to_hospital','arrived_at_hospital','transferred_to_facility','hospital_cleared'],$errors,$label.' medical');$handoff=self::epoch($medical['transferred_to_agency']??null);$contact=self::epoch($medical['at_patient']??null);$hospitalClear=self::epoch($medical['hospital_cleared']??null);if($handoff!==null&&(($contact!==null&&$handoff<$contact)||($hospitalClear!==null&&$handoff>$hospitalClear)))$errors[]=$label.': medical handoff is outside the recorded medical period.';$patient=self::epoch($medical['at_patient']??null);$scene=self::epoch($unit['on_scene']??null);if($patient!==null&&(($sent!==null&&$patient<$sent)||($scene!==null&&$patient<$scene)))$errors[]=$label.': patient contact precedes dispatch or on-scene time.';}
  }
  self::walk($p,'Report',$errors,$now);return array_values(array_unique($errors));
 }
 private static function epoch(mixed $value):?int {if(!is_string($value))return null;try{return (new \DateTimeImmutable($value))->getTimestamp();}catch(\Exception){return null;}}
 private static function ordered(array $v,array $keys,array &$errors,string $label):void {$previous=null;foreach($keys as $key){$t=self::epoch($v[$key]??null);if($t!==null){if($previous!==null&&$t<$previous)$errors[]=$label.': times are out of order.';$previous=$t;}}}
 private static function walk(mixed $v,string $path,array &$errors,int $now):void {
  if(!is_array($v))return;
  foreach($v as $key=>$child){$at=$path.' / '.$key;
   if(is_string($child)&&in_array($key,['call_arrival','call_answered','call_create','incident_clear','timestamp','dispatch','enroute_to_scene','on_scene','unit_clear','staging','canceled_enroute','at_patient','enroute_to_hospital','arrived_at_hospital','transferred_to_agency','transferred_to_facility','hospital_cleared','command_established','completed_sizeup','suppression_complete','primary_search_begin','primary_search_complete','water_on_fire','fire_under_control','fire_knocked_down','extrication_complete','rapid_intervention_established'],true)){$t=self::epoch($child);$minimum=(new \DateTimeImmutable('2025-01-01T00:00:00-05:00'))->getTimestamp();if($t!==null&&($t<=$minimum||$t>=$now))$errors[]=$at.': reporting time must be after January 1, 2025 Eastern time and before the preparation time.';}
   if(is_array($child)&&in_array($key,['ppe_items','actions','impediments','suppression_appliances','investigation_types'],true)&&in_array('NONE',$child,true)&&count($child)>1)$errors[]=$at.': None must be the only choice.';
   self::walk($child,$at,$errors,$now);
  }
  if(array_key_exists('intended',$v)&&($v['in_use']??null)!==true)$errors[]=$path.': intended use is only allowed when in use is Yes.';
  if(isset($v['release_factors'])&&($v['release_occurred']??null)!==true)$errors[]=$path.': release factors require a confirmed release.';
  if(isset($v['release'])&&($v['release_occurred']??null)!==true)$errors[]=$path.': release details require a confirmed release.';
  if(isset($v['involved_in_crash'])&&!str_starts_with($v['type']??'','ELECTRIC_VEHICLE||'))$errors[]=$path.': crash involvement applies only to electric vehicles.';
  if(($v['type']??'')==='NONFF'){if(isset($v['rank'])||isset($v['years_of_service'])||isset($v['rescue']['mayday'])||isset($v['casualty']['injury_or_noninjury']['ff_injury_details']))$errors[]=$path.': firefighter-only facts cannot be attached to a non-firefighter.';}
  if(($v['type']??'')==='FF'&&isset($v['rescue']['presence_known']))$errors[]=$path.': presence-known rescue detail applies only to non-firefighters.';
 }
}
