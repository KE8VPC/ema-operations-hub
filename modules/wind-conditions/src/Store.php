<?php
declare(strict_types=1);
namespace Modules\WindConditions;
use App\Core\{AgencyModules,Auth,Config,Database,HttpException,ModuleRegistry,WeatherEvidence,WeatherPreferences};
final class Store
{
 public static function stations(int $org):array
 {
  $q=Database::connection()->prepare('SELECT s.* FROM wind_stations s JOIN wind_agency_stations a ON a.station_id=s.station_id WHERE a.organization_id=? ORDER BY s.name');$q->execute([$org]);return $q->fetchAll();
 }
 public static function saveReading(array $r,?int $org=null,?string $observer=null,string $notes=''):int
 {
  foreach(['speed_mph','gust_mph','direction_degrees','temperature_c','latitude','longitude'] as $field)if($r[$field]!==null)$r[$field]=round((float)$r[$field],in_array($field,['latitude','longitude'],true)?8:3);
  $hash=hash('sha256',json_encode($r,JSON_THROW_ON_ERROR));$q=Database::connection()->prepare('INSERT IGNORE INTO wind_readings(station_id,organization_id,source,observed_at_utc,speed_mph,gust_mph,direction_degrees,direction_status,temperature_c,latitude,longitude,observer,notes,reading_hash,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
  $q->execute([$r['station_id'],$org,$org?'Manual':'NWS',$r['observed_at_utc'],$r['speed_mph'],$r['gust_mph'],$r['direction_degrees'],$r['direction_status'],$r['temperature_c'],$r['latitude'],$r['longitude'],$observer,$notes,$hash,$org?(int)Auth::user()['id']:null]);return $q->rowCount();
 }
 public static function refresh(string $id,?Client $client=null):bool
 {
  $pdo=Database::connection();$q=$pdo->prepare('UPDATE wind_stations SET last_attempt_at_utc=UTC_TIMESTAMP() WHERE station_id=? AND (last_attempt_at_utc IS NULL OR last_attempt_at_utc<UTC_TIMESTAMP()-INTERVAL 60 SECOND)');$q->execute([$id]);if(!$q->rowCount())return false;
  $q=$pdo->prepare('SELECT * FROM wind_stations WHERE station_id=?');$q->execute([$id]);$s=$q->fetch();
  try{$r=Client::observation(($client??new Client())->request('/stations/'.$id.'/observations/latest'),['id'=>$id,'latitude'=>$s['latitude'],'longitude'=>$s['longitude']]);$inserted=self::saveReading($r);$pdo->prepare('UPDATE wind_stations SET last_success_at_utc=UTC_TIMESTAMP(),last_error=NULL WHERE station_id=?')->execute([$id]);}
  catch(\Throwable $e){$pdo->prepare('UPDATE wind_stations SET last_error=? WHERE station_id=?')->execute(['NWS check failed; saved observations retained.',$id]);error_log('Wind observation '.$id.': '.$e->getMessage());throw new \RuntimeException('NWS check failed; saved observations retained.',0,$e);}return $inserted>0;
 }
 public function poll():array
 {
  $result=['message'=>'NWS wind observation checks completed.','scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'expired'=>0,'errors'=>0];if(!isset(ModuleRegistry::enabled()['wind-conditions'])){$result['message']='Wind and conditions is disabled; checks paused.';return $result;}
  $selected=[];foreach(Database::connection()->query('SELECT a.organization_id,a.station_id FROM wind_agency_stations a JOIN organizations o ON o.id=a.organization_id WHERE o.is_active=1')->fetchAll() as $row){$org=(int)$row['organization_id'];if(AgencyModules::allows('wind-conditions',$org)&&(\App\Core\AgencyAutomation::allows('wind',$org))&&!empty(WeatherPreferences::settings($org,'wind')['checks_enabled']))$selected[$row['station_id']]=true;}
  if(!$selected)return $result;$q=Database::connection()->prepare('SELECT station_id FROM wind_stations WHERE station_id IN('.implode(',',array_fill(0,count($selected),'?')).') ORDER BY COALESCE(last_attempt_at_utc,\'1970-01-01\') LIMIT 2');$q->execute(array_keys($selected));
  foreach($q->fetchAll(\PDO::FETCH_COLUMN) as $id){$result['scanned']++;try{if(self::refresh($id))$result['imported']++;else $result['unchanged']++;}catch(\Throwable){$result['errors']++;}}return $result;
 }
 public static function current(int $org):array
 {
  $minutes=max(30,min(1440,(int)(WeatherPreferences::settings($org,'wind')['stale_minutes']??90)));$rows=[];
  foreach(self::stations($org) as $s){$q=Database::connection()->prepare('SELECT * FROM wind_readings WHERE station_id=? ORDER BY observed_at_utc DESC,id DESC LIMIT 1');$q->execute([$s['station_id']]);$r=$q->fetch()?:null;$age=$r?time()-strtotime($r['observed_at_utc'].' UTC'):PHP_INT_MAX;$status=!$r?'Missing':(!empty($s['last_error'])?'Check failed':($age< -300?'Invalid time':($age>$minutes*60?'Stale':'Current')));$rows[]=['station'=>$s,'reading'=>$r,'status'=>$status];}
  return $rows;
 }
 public static function manual(int $org):array{$q=Database::connection()->prepare("SELECT * FROM wind_readings WHERE organization_id=? AND source='Manual' ORDER BY observed_at_utc DESC,id DESC LIMIT 20");$q->execute([$org]);return $q->fetchAll();}
 public static function forecast(int $org):?array{$q=Database::connection()->prepare('SELECT * FROM wind_forecasts WHERE organization_id=?');$q->execute([$org]);$r=$q->fetch();if(!$r)return null;$r['data']=json_decode($r['payload_json'],true,32,JSON_THROW_ON_ERROR);return $r;}
 public static function graphs(int $org,int $limit=500):array
 {
  return array_values(array_map(static fn(array $chart):string=>$chart['svg'],self::chartPanels($org,$limit)));
 }
 public static function chartPanels(int $org,int $limit=500):array
 {
  $limit=max(10,min(500,$limit));$charts=[];$start=time()-72*3600;$end=time();foreach(self::stations($org) as $s){$q=Database::connection()->prepare('SELECT observed_at_utc,speed_mph,gust_mph FROM wind_readings WHERE station_id=? AND observed_at_utc>=? ORDER BY observed_at_utc DESC,id DESC LIMIT '.$limit);$q->execute([$s['station_id'],gmdate('Y-m-d H:i:s',$start)]);$rows=array_reverse($q->fetchAll());foreach(['speed_mph'=>'Wind speed','gust_mph'=>'Wind gust'] as $field=>$label){$points=[];foreach($rows as $r)if($r[$field]!==null)$points[]=['time'=>strtotime($r['observed_at_utc'].' UTC'),'value'=>(float)$r[$field],'label'=>$r['observed_at_utc'].' UTC','detail'=>'Saved NWS observation'];if(!$points)continue;$latest=$points[array_key_last($points)];$measurement=$s['name'].' ('.$s['station_id'].') | '.$label;$charts[]=['station_name'=>$s['name'],'station_id'=>$s['station_id'],'latitude'=>(float)$s['latitude'],'longitude'=>(float)$s['longitude'],'measurement'=>$label,'latest_value'=>$latest['value'],'latest_observed_at'=>$latest['label'],'observation_count'=>count($points),'svg'=>\App\Core\TimeSeriesGraph::svg(['measurement'=>$measurement,'source'=>'NWS','unit'=>'mph','points'=>$points,'gap_seconds'=>10800,'description'=>count($points).' saved NWS observations for '.$s['name'].' ('.$s['station_id'].'). Lines break across gaps over three hours. No chemical dispersion calculation.'],$start,$end,(string)Config::get('app.timezone','America/New_York'))];}}return $charts;
 }
 public static function snapshot(int $org,string $title,bool $includeForecast=false):int
 {
  Auth::requirePermission('wind.view');Auth::requirePermission('weather.snapshots');if(!\App\Core\AgencyScope::ownsOrganization($org,'update'))throw new HttpException(403,'Choose a snapshot agency you can manage.');if(!AgencyModules::allows('wind-conditions',$org))throw new HttpException(409,'Wind monitoring is off for this agency.');$rows=[];
  foreach(self::current($org) as $item){$r=$item['reading'];$rows[]=['Type'=>'Observed: NWS','Location'=>$item['station']['name'].' ('.$item['station']['station_id'].')','Wind speed (mph)'=>$r['speed_mph']??'Unknown','Gust (mph)'=>$r['gust_mph']??'Unknown','Wind FROM (degrees)'=>$r['direction_degrees']??($r['direction_status']??'Unknown'),'Observed / valid (UTC)'=>$r['observed_at_utc']??'Not received','Status'=>$item['status'],'Temperature (°F)'=>isset($r['temperature_c'])?round((float)$r['temperature_c']*9/5+32,1):'Unknown'];}
  foreach(self::manual($org) as $r)$rows[]=['Type'=>'Manual: '.$r['observer'],'Location'=>$r['latitude'].', '.$r['longitude'],'Wind speed (mph)'=>$r['speed_mph']??'Unknown','Gust (mph)'=>$r['gust_mph']??'Unknown','Wind FROM (degrees)'=>$r['direction_degrees']??$r['direction_status'],'Observed / valid (UTC)'=>$r['observed_at_utc'],'Status'=>$r['notes']??'Manual observation','Temperature (°F)'=>isset($r['temperature_c'])?round((float)$r['temperature_c']*9/5+32,1):'Unknown'];
  $forecast=null;
  if($includeForecast){
   try{$saved=self::forecast($org);}catch(\JsonException){throw new HttpException(422,'Saved forecast data could not be read. Check the forecast again, or clear Include forecast to save observations only.');}
   $periods=$saved['data']['periods']??null;
   if(!$saved||!is_array($periods)||!array_is_list($periods)||!$periods||array_filter($periods,static fn($period)=>!is_array($period)))throw new HttpException(422,'No usable saved forecast is available. Check the forecast first, or clear Include forecast to save observations only.');
   $saved['data']['periods']=array_slice($periods,0,24);
   $forecast=['source'=>'National Weather Service hourly forecast','source_url'=>$saved['data']['source_url']??'https://api.weather.gov/','issued_at_utc'=>$saved['issued_at_utc'],'fetched_at_utc'=>$saved['fetched_at_utc']??null,'latitude'=>$saved['latitude'],'longitude'=>$saved['longitude'],'periods'=>$saved['data']['periods']]+\App\Core\WeatherForecast::captureStatus($saved,time());
  }
  if(!$rows&&!$forecast)throw new HttpException(422,'Save an observation before capturing evidence, or explicitly include an available forecast.');
  $data=['version'=>2,'facts'=>['Captured'=>date('Y-m-d H:i:s').' '.Config::get('app.timezone','America/New_York'),'Forecast selection'=>$includeForecast?'Included separately; forecast values are not observations.':'Excluded; observations and saved station charts only.','Meaning'=>'Wind comes FROM the recorded direction. Downwind travel is toward the opposite direction. These readings do not calculate a chemical threat zone.','Source policy'=>'NWS station observations and manually entered measurements are labeled separately. Station conditions may differ from incident conditions.','Graphs'=>'Last 72 hours of saved station observations; up to 100 latest readings per station. Manual rows include the 20 most recent agency measurements; review their locations and times. Missing readings are not zero.'],'rows'=>$rows,'graphs'=>self::graphs($org,100)];
  if($forecast!==null)$data['forecast']=$forecast;
  return WeatherEvidence::archive('wind',null,$org,$title,$data);
 }
}
