<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Database,HttpException,ModuleRegistry};
final class Poller
{
 public function poll():array
 {
  ModuleRegistry::requireActive('river-gauges');$pdo=Database::connection();$stations=$pdo->query("SELECT * FROM river_gauge_stations s WHERE ".\App\Core\AgencyModules::sql('river-gauges','s.organization_id')." AND ".\App\Core\AgencyAutomation::sql('river','s.organization_id')." AND is_enabled=1 AND usgs_id IS NOT NULL ORDER BY COALESCE(last_checked_at,'1970-01-01'),id LIMIT 5")->fetchAll();$result=['message'=>'USGS gauge check completed.','scanned'=>count($stations),'imported'=>0,'updated'=>0,'unchanged'=>0,'skipped'=>0,'errors'=>0];
  foreach($stations as $station){try{$counts=$this->refreshDetailed($station);foreach(['imported','updated','unchanged','skipped'] as $key)$result[$key]+=$counts[$key];}catch(HttpException $e){if($e->status===409)$result['skipped']++;else $result['errors']++;}catch(\Throwable){$result['errors']++;}}
  return $result;
 }
 public function refresh(array $station):int{$counts=$this->refreshDetailed($station);return $counts['imported']+$counts['updated']+$counts['unchanged'];}
 public function refreshDetailed(array $station):array
 {
  ModuleRegistry::requireActive('river-gauges');if(!\App\Core\AgencyModules::allows('river-gauges',(int)$station['organization_id']))return ['imported'=>0,'updated'=>0,'unchanged'=>0,'skipped'=>1];if(!$station['usgs_id'])throw new HttpException(422,'This is a manual gauge. Enter an observer report instead.');$pdo=Database::connection();$file=fopen(ROOT_PATH.'/storage/cache/river-gauge-'.(int)$station['id'].'.lock','c');if(!$file)throw new HttpException(503,'Gauge check lock could not be opened.');if(!flock($file,LOCK_EX|LOCK_NB)){fclose($file);throw new HttpException(409,'This gauge is already being checked. Please try shortly.');}
  try{
   $q=$pdo->prepare('SELECT s.*,TIMESTAMPDIFF(SECOND,last_checked_at,NOW()) check_age FROM river_gauge_stations s WHERE id=?');$q->execute([$station['id']]);$current=$q->fetch();if(!$current)throw new HttpException(404,'Gauge not found.');if($current['last_checked_at']!==null&&(int)$current['check_age']<60)throw new HttpException(409,'This gauge was checked within the last minute. Saved readings remain available.');
   try{$features=(new UsgsClient())->request('latest-continuous',['monitoring_location_id'=>UsgsClient::stationId($current['usgs_id'])]);$counts=(new ReadingIngest())->save($current,$features);$valid=$counts['imported']+$counts['updated']+$counts['unchanged'];if(!$valid)throw new HttpException(422,'No supported continuous water readings returned. Use Discover station in River gauge administration to review available measurements. Saved readings retained.');$pdo->prepare('UPDATE river_gauge_stations SET last_checked_at=NOW(),last_error=? WHERE id=?')->execute([$valid?null:'No supported continuous water readings returned. Use Discover station in River gauge administration to review available measurements. Saved readings retained.',$current['id']]);return $counts;}
   catch(\Throwable $e){$pdo->prepare('UPDATE river_gauge_stations SET last_checked_at=NOW(),last_error=? WHERE id=?')->execute([mb_substr($e->getMessage(),0,500),$current['id']]);throw $e;}
  }finally{flock($file,LOCK_UN);fclose($file);}
 }
}
