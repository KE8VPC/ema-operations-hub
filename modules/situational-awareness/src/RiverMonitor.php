<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{AgencyScope,Auth,Database,ErrorHandler,ModuleRegistry};
final class RiverMonitor
{
 public static function selected(int $tileId):array
 {
  $tile=DashboardRepository::tile($tileId);if(!$tile)return [];$raw=\App\Core\Settings::get('situational_awareness.dashboard.'.(int)$tile['dashboard_id'].'.river_tile.'.$tileId.'.gauges','[]');try{$ids=json_decode($raw,true,8,JSON_THROW_ON_ERROR);}catch(\Throwable){return [];}return is_array($ids)?array_slice(array_values(array_unique(array_filter(array_map('intval',$ids),static fn($id)=>$id>0))),0,50):[];
 }
 public static function choices(?int $organizationId=null):array
 {
  if(!Auth::can('river_gauges.view')||!isset(ModuleRegistry::enabled()['river-gauges']))return [];$ids=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?[]:AgencyScope::organizationIds(null,'view');if($organizationId&&(!\App\Core\SingleAgencyMode::allowsOrganization($organizationId)||(!Auth::isSystemAdmin()&&!in_array($organizationId,$ids,true))))return [];if((!Auth::isSystemAdmin()||\App\Core\SingleAgencyMode::enabled())&&!$ids)return [];
  $where='s.is_enabled=1';$args=[];if($organizationId){$where.=' AND s.organization_id=?';$args=[$organizationId];}elseif($ids){$where.=' AND s.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;}
  $q=Database::connection()->prepare('SELECT s.id,s.name,s.organization_id,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id AND o.is_active=1 WHERE '.$where.' ORDER BY s.name LIMIT 1000');$q->execute($args);return $q->fetchAll();
 }
 public static function validateSelection(?int $organizationId,mixed $raw):array
 {
  if(!is_array($raw)||!$raw||count($raw)>50)throw new \App\Core\HttpException(422,'Select between 1 and 50 gauges for this tile.');$ids=[];foreach($raw as $id){if(!is_scalar($id)||!ctype_digit((string)$id)||(int)$id<1)throw new \App\Core\HttpException(422,'Choose valid gauges.');$ids[]=(int)$id;}$ids=array_values(array_unique($ids));$allowed=array_map(static fn($g)=>(int)$g['id'],self::choices($organizationId));if(array_diff($ids,$allowed))throw new \App\Core\HttpException(403,'A selected gauge is outside this tile’s authorized agency scope or is unavailable.');return $ids;
 }
 public static function saveSelection(int $tileId,array $ids,?int $hours=null):void{$tile=DashboardRepository::tile($tileId);if(!$tile)throw new \App\Core\HttpException(404,'Tile not found.');\App\Core\Settings::set('situational_awareness.dashboard.'.(int)$tile['dashboard_id'].'.river_tile.'.$tileId.'.gauges',json_encode($ids,JSON_THROW_ON_ERROR),(int)Auth::user()['id']);if($hours!==null)\App\Core\Settings::set('situational_awareness.dashboard.'.(int)$tile['dashboard_id'].'.river_tile.'.$tileId.'.hours',(string)$hours,(int)Auth::user()['id']);}
 public static function validateGraphSelection(?int $organizationId,mixed $raw):array{$ids=self::validateSelection($organizationId,$raw);if(count($ids)!==1)throw new \App\Core\HttpException(422,'Choose exactly one gauge for a river graph tile.');return $ids;}
 public static function validateHours(mixed $raw):int{if(!is_scalar($raw)||!in_array((string)$raw,['24','72','168'],true))throw new \App\Core\HttpException(422,'Choose a graph period of 24 hours, 72 hours or 7 days.');return (int)$raw;}
 public static function hours(int $tileId):int{$tile=DashboardRepository::tile($tileId);if(!$tile)return 72;$raw=\App\Core\Settings::get('situational_awareness.dashboard.'.(int)$tile['dashboard_id'].'.river_tile.'.$tileId.'.hours','72');return in_array((int)$raw,[24,72,168],true)?(int)$raw:72;}
 public static function graph(?int $organizationId,array $selected,int $hours=72):array
 {
  $data=self::current($organizationId,$selected);$data['graphs']=[];if($data['state']!=='available'||count($data['gauges'])!==1)return $data;
  $hours=in_array($hours,[24,72,168],true)?$hours:72;$zone=new \DateTimeZone((string)\App\Core\Config::get('app.timezone','America/New_York'));$end=new \DateTimeImmutable('now',$zone);$start=$end->modify('-'.$hours.' hours');
  $q=Database::connection()->prepare('SELECT * FROM river_gauge_readings WHERE station_id=? AND observed_at BETWEEN ? AND ? ORDER BY observed_at DESC,id DESC LIMIT 1001');$q->execute([$data['gauges'][0]['id'],$start->format('Y-m-d H:i:s'),$end->format('Y-m-d H:i:s')]);$rows=$q->fetchAll();$data['graphs']=\Modules\RiverGauges\ReadingGraph::groups(array_slice($rows,0,1000));$data['start']=$start->getTimestamp();$data['end']=$end->getTimestamp();$data['timezone']=$zone->getName();$data['hours']=$hours;$data['graph_limited']=count($rows)>1000;$data['message']='Last '.$hours.' hours of saved readings. Refresh does not contact USGS.';return $data;
 }
 public static function clearSelection(int $tileId,int $dashboardId):void{Database::connection()->prepare('DELETE FROM app_settings WHERE setting_key IN (?,?)')->execute(['situational_awareness.dashboard.'.$dashboardId.'.river_tile.'.$tileId.'.gauges','situational_awareness.dashboard.'.$dashboardId.'.river_tile.'.$tileId.'.hours']);}
 public static function current(?int $organizationId,?array $selected=null):array
 {
  $empty=['state'=>'restricted','message'=>'River gauge view permission and agency access are required.','gauges'=>[],'limited'=>false];
  if(!Auth::can('river_gauges.view'))return $empty;
  if(!isset(ModuleRegistry::enabled()['river-gauges']))return ['state'=>'unavailable','message'=>'River Gauges or its Weather dependency is disabled.','gauges'=>[],'limited'=>false];
  $ids=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?[]:AgencyScope::organizationIds(null,'view');if($organizationId&&(!\App\Core\SingleAgencyMode::allowsOrganization($organizationId)||(!Auth::isSystemAdmin()&&!in_array($organizationId,$ids,true))))return $empty;if((!Auth::isSystemAdmin()||\App\Core\SingleAgencyMode::enabled())&&!$ids)return $empty;
  try{
   $where='s.is_enabled=1';$args=[];if($selected!==null){$selected=array_values(array_unique(array_map('intval',$selected)));if(!$selected)return ['state'=>'available','message'=>'Choose gauges in this tile’s dashboard settings.','gauges'=>[],'limited'=>false];$where.=' AND s.id IN ('.implode(',',array_fill(0,count($selected),'?')).')';$args=$selected;}if($organizationId){$where.=' AND s.organization_id=?';$args[]=$organizationId;}elseif($ids){$where.=' AND s.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=[...$args,...$ids];}
   $q=Database::connection()->prepare('SELECT s.*,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id AND o.is_active=1 WHERE '.$where.' ORDER BY s.name LIMIT 51');$q->execute($args);$stations=$q->fetchAll();$limited=count($stations)>50;$gauges=[];
   $visibleStations=array_slice($stations,0,50);$batch=\Modules\RiverGauges\AlertStatus::forStations(array_column($visibleStations,'id'));
   foreach($visibleStations as $station){$readings=$batch['readings'][(int)$station['id']];$rules=$batch['rules'][(int)$station['id']];$status=\Modules\RiverGauges\AlertStatus::evaluate($station,$readings,$rules);$lines=[];foreach($readings as $r)$lines[]=['measurement'=>\Modules\RiverGauges\Measurements::label($r['parameter_code']),'value'=>$r['value_text'].' '.$r['unit'],'observed_at'=>$r['observed_at'],'source'=>$r['source'],'stale'=>time()-(new \DateTimeImmutable($r['observed_at'],new \DateTimeZone((string)\App\Core\Config::get('app.timezone','America/New_York'))))->getTimestamp()>7200];
    $gauges[]=['id'=>(int)$station['id'],'name'=>$station['name'],'agency'=>$station['agency_name'],'status'=>$status,'readings'=>$lines,'error'=>(bool)$station['last_error']];
   }
   return ['state'=>'available','message'=>'Latest saved readings. Dashboard refresh does not contact USGS.','gauges'=>$gauges,'limited'=>$limited];
  }catch(\Throwable $e){ErrorHandler::log($e,'river-monitor-tile');return ['state'=>'unavailable','message'=>'River monitoring is unavailable. Apply the River Gauges alert-level migration.','gauges'=>[],'limited'=>false];}
 }
}
