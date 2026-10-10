<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Config,Database,HttpException,ModuleRegistry};
final class ReadingIngest
{
 public function save(array $station,array $features,?int $start=null,?int $end=null):array
 {
  ModuleRegistry::requireActive('river-gauges');$pdo=Database::connection();$counts=['imported'=>0,'updated'=>0,'unchanged'=>0,'skipped'=>0];$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));
  $pdo->beginTransaction();try{
   $lock=$pdo->prepare('SELECT id FROM river_gauge_stations WHERE id=? FOR UPDATE');$lock->execute([$station['id']]);if(!$lock->fetchColumn())throw new HttpException(404,'Gauge no longer exists.');
   $find=$pdo->prepare("SELECT id,value_text,unit,quality FROM river_gauge_readings WHERE station_id=? AND source='USGS' AND parameter_code=? AND series_id=? AND observed_at=?");
   $insert=$pdo->prepare("INSERT INTO river_gauge_readings(station_id,source,parameter_code,series_id,value_text,unit,observed_at,fetched_at,quality) VALUES(?,'USGS',?,?,?,?,?,NOW(),?)");
   $update=$pdo->prepare('UPDATE river_gauge_readings SET value_text=?,unit=?,quality=?,fetched_at=NOW() WHERE id=?');
   foreach($features as $feature){$properties=is_array($feature)?($feature['properties']??[]):[];if(!is_array($properties)||($properties['monitoring_location_id']??'')!==$station['usgs_id']){$counts['skipped']++;continue;}$r=UsgsClient::observation($properties);if(!$r){$counts['skipped']++;continue;}$timestamp=(new \DateTimeImmutable($r['time'],$zone))->getTimestamp();if(($start!==null&&$timestamp<$start)||($end!==null&&$timestamp>=$end)){$counts['skipped']++;continue;}
    $find->execute([$station['id'],$r['code'],$r['series'],$r['time']]);$old=$find->fetch();if(!$old){$insert->execute([$station['id'],$r['code'],$r['series'],$r['value'],$r['unit'],$r['time'],$r['quality']]);$counts['imported']++;}elseif($old['value_text']===$r['value']&&$old['unit']===$r['unit']&&$old['quality']===$r['quality']){$counts['unchanged']++;}else{$update->execute([$r['value'],$r['unit'],$r['quality'],$old['id']]);$counts['updated']++;}
   }$pdo->commit();if($start===null&&$end===null&&($counts['imported']+$counts['updated']+$counts['unchanged'])>0)AlertActions::process((int)$station['id']);return $counts;
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
 public static function summary(array $counts):string{return 'New: '.($counts['imported']??0).'; corrected: '.($counts['updated']??0).'; unchanged: '.($counts['unchanged']??0).'; skipped: '.($counts['skipped']??0).'.';}
}
