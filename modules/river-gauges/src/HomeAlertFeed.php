<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{AgencyScope,Auth,Database,ErrorHandler,ModuleRegistry};
final class HomeAlertFeed
{
 public static function current():array
 {
  $result=['present'=>false,'available'=>false,'alerts'=>[],'count'=>0,'uncertain'=>0,'limited'=>false,'message'=>''];
  if(!isset(ModuleRegistry::enabled()['river-gauges'])||!Auth::can('river_gauges.view'))return $result;
  $result['present']=true;$ids=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?[]:AgencyScope::organizationIds(null,'view');
  if((!Auth::isSystemAdmin()||\App\Core\SingleAgencyMode::enabled())&&!$ids){$result['message']='No agency river monitoring is available to this account.';return $result;}
  try{
   $where='s.is_enabled=1 AND o.is_active=1';$args=[];
   if($ids){$where.=' AND s.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;}
   $q=Database::connection()->prepare('SELECT s.*,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id WHERE '.$where.' AND EXISTS(SELECT 1 FROM river_gauge_alert_rules r WHERE r.station_id=s.id AND r.is_enabled=1) ORDER BY s.id LIMIT 101');$q->execute($args);$stations=$q->fetchAll();$result['limited']=count($stations)>100;$rank=['critical'=>3,'warning'=>2,'advisory'=>1];
   $visibleStations=array_slice($stations,0,100);$batch=AlertStatus::forStations(array_column($visibleStations,'id'));
   foreach($visibleStations as $station){$status=AlertStatus::evaluate($station,$batch['readings'][(int)$station['id']],$batch['rules'][(int)$station['id']]);if($status['uncertain'])$result['uncertain']++;
    if(!isset($rank[$status['state']]))continue;
    $levels=[];foreach($status['rules'] as $rule)if($rule['state']==='current'&&$rule['triggered'])$levels[]=$rule['name'];
    $result['alerts'][]=['id'=>(int)$station['id'],'name'=>$station['name'],'agency'=>$station['agency_name'],'severity'=>$status['state'],'label'=>$status['label'],'levels'=>$levels];
   }
   usort($result['alerts'],static fn($a,$b)=>($rank[$b['severity']]<=>$rank[$a['severity']])?:strcmp($a['name'],$b['name']));$result['count']=count($result['alerts']);$result['alerts']=array_slice($result['alerts'],0,3);$result['available']=true;
   $result['message']=$result['count']?($result['limited']?'At least ':'').$result['count'].' gauge'.($result['count']===1?' is':'s are').' at a configured alert level.':($stations?'No current river gauge alerts among the checked gauges.':'No enabled gauge alert levels in your authorized agencies.');
   return $result;
  }catch(\Throwable $e){ErrorHandler::log($e,'home-river-alerts');$result['message']='River gauge alerts could not be checked. Review River Gauges and pending module updates.';return $result;}
 }
}
