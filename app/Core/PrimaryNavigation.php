<?php
declare(strict_types=1);
namespace App\Core;

/** One permission-filtered navigation model shared by desktop and mobile. */
final class PrimaryNavigation
{
 public static function groups(array $items):array
 {
  $groups=[];$seen=[];
  $add=static function(string $group,string $label,string $url)use(&$groups,&$seen):void{if(isset($seen[$url]))return;$seen[$url]=true;$groups[$group][]=['label'=>$label,'url'=>$url];};
  if(Auth::can('incidents.view'))$add('Operations','All incidents','incidents');
  if(isset(ModuleRegistry::available()['eoc-coordination'])){
   if(Auth::can('eoc.view'))$add('Operations','EOC activations','eoc');
   if(Auth::can('sitreps.view'))$add('Operations','Situation reports','sitreps');
  }
  foreach($items as $item){
   $id=$item['module_id']??'';$url=trim((string)$item['url'],'/');
   if($id==='help-center'||str_starts_with($url,'admin/')||str_starts_with($url,'agency-admin/')||!empty($item['permission'])&&!Auth::can($item['permission']))continue;
   $group=match($id){
    'incidents','eoc-coordination','active911-cad','pager-audio','neris-reporting','damage-assessment'=>'Operations',
    'operational-map','situational-awareness','weather','weather-alerts','river-gauges','cocorahs','wind-conditions','utility-outages'=>'Maps & Monitoring',
    'agency-procedures','safety-references','emergency-response-guidebook','hazmat'=>'Personnel & Resources',
    'reports-analytics'=>'Reports',
    'gpims'=>'GPIMS',
    default=>'Modules',
   };
   $add($group,(string)$item['label'],$url);
   if($id==='agency-procedures')foreach(['procedures/agreements'=>'MOUs and agreements','procedures/forms'=>'Forms and templates','procedures/plans'=>'Plans','procedures/policies-procedures'=>'Policies and procedures','procedures/checklists'=>'Checklists'] as $path=>$label)$add($group,$label,$path);
  }
  return $groups;
 }
}
