<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Config,Database};
final class AlertStatus
{
 public const LEVELS=['advisory'=>'Advisory','warning'=>'Warning','critical'=>'Critical'];
 public static function rules(int $station):array{$q=Database::connection()->prepare('SELECT r.*,a.email_enabled,a.incident_enabled,a.incident_type_id,a.incident_status_id,a.incident_priority_id,a.configured_by FROM river_gauge_alert_rules r LEFT JOIN river_gauge_alert_actions a ON a.rule_id=r.id WHERE r.station_id=? ORDER BY r.id');$q->execute([$station]);return $q->fetchAll();}
 public static function latest(int $station):array
 {
  $q=Database::connection()->prepare("SELECT r.* FROM river_gauge_readings r WHERE r.station_id=? AND NOT EXISTS (SELECT 1 FROM river_gauge_readings newer WHERE newer.station_id=r.station_id AND newer.source=r.source AND newer.parameter_code=r.parameter_code AND newer.unit=r.unit AND (r.source='Manual' OR newer.series_id=r.series_id) AND (newer.observed_at>r.observed_at OR (newer.observed_at=r.observed_at AND newer.id>r.id))) ORDER BY r.observed_at DESC,r.id DESC");$q->execute([$station]);return $q->fetchAll();
 }
 /** Caller supplies station IDs already selected through agency scope. No persistent data cache. */
 public static function forStations(array $stations):array
 {
  $ids=array_values(array_unique(array_filter(array_map('intval',$stations),static fn($id)=>$id>0)));if(count($ids)>100)throw new \LogicException('Gauge status batch exceeds 100 stations.');$out=['readings'=>array_fill_keys($ids,[]),'rules'=>array_fill_keys($ids,[])];if(!$ids)return $out;
  $marks=implode(',',array_fill(0,count($ids),'?'));$pdo=Database::connection();
  $q=$pdo->prepare("SELECT r.* FROM river_gauge_readings r WHERE r.station_id IN ($marks) AND NOT EXISTS (SELECT 1 FROM river_gauge_readings newer WHERE newer.station_id=r.station_id AND newer.source=r.source AND newer.parameter_code=r.parameter_code AND newer.unit=r.unit AND (r.source='Manual' OR newer.series_id=r.series_id) AND (newer.observed_at>r.observed_at OR (newer.observed_at=r.observed_at AND newer.id>r.id))) ORDER BY r.observed_at DESC,r.id DESC");$q->execute($ids);foreach($q->fetchAll() as $row)$out['readings'][(int)$row['station_id']][]=$row;
  $q=$pdo->prepare("SELECT r.*,a.email_enabled,a.incident_enabled,a.incident_type_id,a.incident_status_id,a.incident_priority_id,a.configured_by FROM river_gauge_alert_rules r LEFT JOIN river_gauge_alert_actions a ON a.rule_id=r.id WHERE r.station_id IN ($marks) ORDER BY r.id");$q->execute($ids);foreach($q->fetchAll() as $row)$out['rules'][(int)$row['station_id']][]=$row;return $out;
 }
 public static function evaluate(array $station,array $readings,array $rules,?int $now=null):array
 {
  $now??=time();$items=[];$rank=0;$uncertain=false;$enabled=0;$ranks=['advisory'=>1,'warning'=>2,'critical'=>3];
  foreach($rules as $rule){if(empty($rule['is_enabled']))continue;$enabled++;$found=null;
   foreach($readings as $reading){if($reading['parameter_code']===$rule['parameter_code']&&$reading['unit']===$rule['unit']&&$reading['source']===($station['usgs_id']?'USGS':'Manual')&&(!$station['usgs_id']||$reading['series_id']===$rule['series_id'])){if(!$found||$reading['observed_at']>$found['observed_at'])$found=$reading;}}
   $state='missing';$triggered=false;
   if($found&&is_numeric($found['value_text'])&&is_finite((float)$found['value_text'])){try{$timestamp=(new \DateTimeImmutable($found['observed_at'],new \DateTimeZone((string)Config::get('app.timezone','America/New_York'))))->getTimestamp();$state=$timestamp>$now+300?'missing':($now-$timestamp>(int)$rule['stale_minutes']*60?'stale':'current');}catch(\Throwable){$state='missing';}
    $triggered=$rule['direction']==='above'?(float)$found['value_text']>=(float)$rule['threshold_value']:(float)$found['value_text']<=(float)$rule['threshold_value'];
   }
   if($state!=='current')$uncertain=true;elseif($triggered)$rank=max($rank,$ranks[$rule['severity']]??0);
   $items[]=['name'=>$rule['name'],'severity'=>$rule['severity'],'state'=>$state,'triggered'=>$triggered,'observed_at'=>$found['observed_at']??null];
  }
  $state=$rank?array_search($rank,$ranks,true):($uncertain?'unknown':($enabled?'normal':'not_configured'));
  return ['state'=>$state,'label'=>self::LEVELS[$state]??match($state){'normal'=>'Within configured limits','unknown'=>'Reading needs attention',default=>'No alert levels configured'},'uncertain'=>$uncertain,'rules'=>$items];
 }
}
