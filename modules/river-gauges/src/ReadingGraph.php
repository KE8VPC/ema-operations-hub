<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Config,View};
final class ReadingGraph
{
 public static function groups(array $readings):array
 {
  $groups=[];$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));
  foreach($readings as $reading){
   if(!Measurements::supported((string)($reading['parameter_code']??''))||!is_numeric($reading['value_text']??null)||!is_finite((float)$reading['value_text']))continue;
   try{$time=new \DateTimeImmutable($reading['observed_at'],$zone);}catch(\Throwable){continue;}
   $source=(string)$reading['source'];$unit=(string)$reading['unit'];$series=$source==='USGS'?(string)$reading['series_id']:'';$key=json_encode([$source,$reading['parameter_code'],$unit,$series],JSON_THROW_ON_ERROR);
   $groups[$key]??=['source'=>$source,'unit'=>$unit,'series'=>$series,'measurement'=>Measurements::label((string)$reading['parameter_code']),'points'=>[]];
   $groups[$key]['points'][]=['time'=>$time->getTimestamp(),'label'=>$time->format('n/j g:i A'),'value'=>(float)$reading['value_text'],'detail'=>(string)($reading['quality']??'').($source==='Manual'?' · '.(string)($reading['observer_name']??''):'')];
  }
  foreach($groups as &$group)usort($group['points'],static fn(array $a,array $b):int=>$a['time']<=>$b['time']);unset($group);return array_values($groups);
 }
 public static function svg(array $group,int $start,int $end):string
 {
  return \App\Core\TimeSeriesGraph::svg($group,$start,$end);
 }
}
