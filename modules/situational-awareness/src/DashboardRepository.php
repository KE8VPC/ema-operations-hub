<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\Database;
final class DashboardRepository
{
 public static function visible(string $slug=''):?array{$dashboards=self::available(true);$d=$slug!==''?current(array_filter($dashboards,static fn(array $item):bool=>$item['slug']===$slug)):($dashboards[0]??null);if(!$d)return null;$d['tiles']=self::tiles((int)$d['id'],true);return $d;}
 public static function all():array{return self::available(false);}
 public static function active():array{return array_map(static fn(array $item):array=>['id'=>$item['id'],'name'=>$item['name'],'slug'=>$item['slug'],'is_default'=>$item['is_default'],'sharing_mode'=>$item['sharing_mode']??'site'],self::available(true));}
 public static function canAccess(array $dashboard):bool
 {
  if(\App\Core\SingleAgencyMode::enabled()&&!empty($dashboard['owner_organization_id'])&&!\App\Core\SingleAgencyMode::allowsOrganization((int)$dashboard['owner_organization_id']))return false;
  return \App\Core\Auth::isSystemAdmin()||empty($dashboard['owner_organization_id'])||in_array((int)$dashboard['owner_organization_id'],self::organizationIds(),true)||(!\App\Core\SingleAgencyMode::enabled()&&self::isShared((int)$dashboard['id']));
 }
 private static function available(bool $enabled):array
 {
  $pdo=Database::connection();$where=$enabled?' WHERE d.is_enabled=1':'';
  if(\App\Core\SingleAgencyMode::enabled()){
   $ids=self::organizationIds();$id=\App\Core\SingleAgencyMode::organizationId();
   $q=$pdo->prepare('SELECT d.* FROM situational_dashboards d'.($enabled?' WHERE d.is_enabled=1 AND ':' WHERE ').'(d.owner_organization_id IS NULL OR d.owner_organization_id=?) ORDER BY d.is_default DESC,d.name');
   $q->execute([\App\Core\Auth::isSystemAdmin()||in_array($id,$ids,true)?$id:0]);return $q->fetchAll();
  }
  if(\App\Core\Auth::isSystemAdmin())return $pdo->query('SELECT d.* FROM situational_dashboards d'.$where.' ORDER BY d.is_default DESC,d.name')->fetchAll();
  $ids=self::organizationIds();if(!$ids)return $pdo->query('SELECT d.* FROM situational_dashboards d'.($enabled?' WHERE d.is_enabled=1 AND ':' WHERE ').'d.owner_organization_id IS NULL ORDER BY d.is_default DESC,d.name')->fetchAll();
  $marks=implode(',',array_fill(0,count($ids),'?'));$join=' LEFT JOIN situational_dashboard_agency_shares sh ON sh.dashboard_id=d.id AND sh.organization_id IN ('.$marks.')';
  $sql='SELECT DISTINCT d.* FROM situational_dashboards d'.$join.($enabled?' WHERE d.is_enabled=1 AND ':' WHERE ').'(d.owner_organization_id IS NULL OR d.owner_organization_id IN ('.$marks.') OR sh.organization_id IS NOT NULL) ORDER BY d.is_default DESC,d.name';$q=$pdo->prepare($sql);$q->execute([...$ids,...$ids]);return $q->fetchAll();
 }
 private static function organizationIds():array{return array_values(array_unique(array_map('intval',\App\Core\AgencyScope::organizationIds(null,'view'))));}
 private static function isShared(int $dashboardId):bool{$ids=self::organizationIds();if(!$ids)return false;$marks=implode(',',array_fill(0,count($ids),'?'));$s=Database::connection()->prepare('SELECT 1 FROM situational_dashboard_agency_shares WHERE dashboard_id=? AND organization_id IN ('.$marks.')');$s->execute([$dashboardId,...$ids]);return(bool)$s->fetchColumn();}
 public static function find(int $id):?array{$s=Database::connection()->prepare('SELECT * FROM situational_dashboards WHERE id=?');$s->execute([$id]);$r=$s->fetch();return $r?:null;}
 public static function tile(int $id):?array{$s=Database::connection()->prepare('SELECT * FROM situational_dashboard_tiles WHERE id=?');$s->execute([$id]);$r=$s->fetch();return $r?:null;}
 /** Viewer refreshes must authorize the parent before loading sources or computing metrics. */
 public static function readableTile(int $id):?array
 {
  $tile=self::tile($id);if(!$tile||empty($tile['is_enabled']))return null;
  if(\App\Core\SingleAgencyMode::enabled()&&!empty($tile['organization_id'])&&!\App\Core\SingleAgencyMode::allowsOrganization((int)$tile['organization_id']))return null;
  $dashboard=self::find((int)$tile['dashboard_id']);
  return $dashboard&&!empty($dashboard['is_enabled'])&&self::canAccess($dashboard)?$tile:null;
 }
 public static function tileWithSources(int $id,bool $enabledOnly=true):?array
 {
  $tile=$enabledOnly?self::readableTile($id):self::tile($id);if(!$tile)return null;
  return self::withSources([$tile],$enabledOnly)[0];
 }
 private static function withSources(array $tiles,bool $enabledOnly):array
 {
  if(!$tiles)return [];$ids=array_map(static fn(array $tile):int=>(int)$tile['id'],$tiles);
  $sql='SELECT s.*,IF(s.last_checked_at IS NULL,NULL,GREATEST(0,TIMESTAMPDIFF(SECOND,s.last_checked_at,NOW()))) check_age_seconds FROM situational_dashboard_sources s WHERE s.tile_id IN ('.implode(',',array_fill(0,count($ids),'?')).')'.($enabledOnly?' AND s.is_enabled=1':'').' ORDER BY s.tile_id,s.sort_order,s.id';
  $q=Database::connection()->prepare($sql);$q->execute($ids);$sources=[];
  foreach($q->fetchAll() as $source)if(!$enabledOnly||SourceHealth::hostAllowed((string)$source['source_host']))$sources[(int)$source['tile_id']][]=$source;
  foreach($tiles as &$tile){$tile['tile_type']=$tile['tile_type']??'external';$tile['organization_id']=$tile['organization_id']??null;$tile['metric_period']=$tile['metric_period']??'month';$tile['ranking_limit']=$tile['ranking_limit']??3;$tile['active_minutes']=$tile['active_minutes']??15;$tile['sources']=$sources[(int)$tile['id']]??[];}unset($tile);
  return $tiles;
 }
 public static function tiles(int $dashboardId,bool $enabledOnly=false):array
 {
  $sql='SELECT * FROM situational_dashboard_tiles WHERE dashboard_id=?'.($enabledOnly?' AND is_enabled=1':'');
  $args=[$dashboardId];
  if($enabledOnly&&\App\Core\SingleAgencyMode::enabled()){
   $sql.=' AND (organization_id IS NULL OR organization_id=0 OR organization_id=?)';
   $args[]=\App\Core\SingleAgencyMode::organizationId();
  }
  $sql.=' ORDER BY position_number,id';$s=Database::connection()->prepare($sql);$s->execute($args);$tiles=self::withSources($s->fetchAll(),$enabledOnly);
  foreach($tiles as &$tile){if($tile['tile_type']==='weather_alerts')$tile['internal_data']=self::weatherData();elseif($tile['tile_type']==='call_volume')$tile['internal_data']=OperationalMetrics::callVolume(!empty($tile['organization_id'])?(int)$tile['organization_id']:null);elseif($tile['tile_type']==='road_closures')$tile['internal_data']=OperationalMetrics::roadClosures(!empty($tile['organization_id'])?(int)$tile['organization_id']:null);elseif($tile['tile_type']==='agency_activity')$tile['internal_data']=OperationalMetrics::agencyActivity((string)$tile['metric_period'],(int)$tile['ranking_limit']);elseif($tile['tile_type']==='active_users')$tile['internal_data']=OperationalMetrics::activeUsers(!empty($tile['organization_id'])?(int)$tile['organization_id']:null,(int)$tile['active_minutes']);}unset($tile);return $tiles;
 }
 private static function weatherData():array{try{$module=\App\Core\ModuleRegistry::get('weather-alerts');if(!$module||!$module['enabled']||!class_exists(\Modules\WeatherAlerts\DashboardAlertFeed::class))return ['state'=>'unavailable','message'=>'Weather and Alerts is not active.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>false];return \Modules\WeatherAlerts\DashboardAlertFeed::current();}catch(\Throwable $error){\App\Core\ErrorHandler::log($error,'situational-weather-tile');return ['state'=>'unavailable','message'=>'Weather alert information could not be loaded.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>false];}}
}
