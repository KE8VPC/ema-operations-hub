<?php
declare(strict_types=1);
namespace Modules\CoCoRaHS;
use App\Core\{AgencyModules,Database,Settings};

final class CoCoRaHSImporter
{
 public static function counties(string $raw):array
 {
  $codes=array_values(array_unique(array_filter(preg_split('/[\s,]+/',strtoupper(trim($raw)))?:[])));
  if(!$codes||count($codes)>5)throw new \InvalidArgumentException('Enter one to five CoCoRaHS county codes, separated by commas.');
  foreach($codes as $code)if(!preg_match('/^[A-Z0-9]{1,8}$/',$code))throw new \InvalidArgumentException('County codes may contain only letters and numbers.');
  return $codes;
 }
 public static function regions():array
 {
  $state=(string)Settings::get('cocorahs.state','');$counties=self::counties((string)Settings::get('cocorahs.counties',Settings::get('cocorahs.county','')));
  foreach($counties as $county)self::sourceUrl($state,$county,new \DateTimeImmutable('today'));
  return [$state,$counties];
 }
 public static function mergedCounties(string $state,string $raw):array
 {
  $new=trim($raw)===''?[]:self::counties($raw);$old=[];
  if(Settings::get('cocorahs.state','')===$state){try{$old=self::counties((string)Settings::get('cocorahs.counties',Settings::get('cocorahs.county','')));}catch(\InvalidArgumentException){}}
  $q=Database::connection()->prepare('SELECT DISTINCT county_code FROM cocorahs_stations WHERE state_code=? AND is_monitored=1');$q->execute([$state]);
  return self::counties(implode(',',array_merge($old,$q->fetchAll(\PDO::FETCH_COLUMN),$new)));
 }
 public function selectStations(string $state,string $county,array $wanted):void
 {
  if(count($wanted)>250||array_filter($wanted,static fn($value):bool=>!is_string($value)))throw new \InvalidArgumentException('Select up to 250 discovered stations.');
  $pdo=Database::connection();$q=$pdo->prepare('SELECT station_number FROM cocorahs_stations WHERE state_code=? AND county_code=?');$q->execute([$state,$county]);$known=$q->fetchAll(\PDO::FETCH_COLUMN);
  if(array_diff($wanted,$known))throw new \InvalidArgumentException('Select stations belonging to this county.');
  $pdo->beginTransaction();try{
   $pdo->prepare('UPDATE cocorahs_stations SET is_monitored=0 WHERE state_code=? AND county_code=?')->execute([$state,$county]);
   $q=$pdo->prepare('UPDATE cocorahs_stations SET is_monitored=1 WHERE state_code=? AND county_code=? AND station_number=?');foreach(array_unique($wanted) as $station)$q->execute([$state,$county,$station]);
   $total=$pdo->prepare('SELECT COUNT(*) FROM cocorahs_stations WHERE state_code=? AND is_monitored=1');$total->execute([$state]);if((int)$total->fetchColumn()>250)throw new \InvalidArgumentException('Monitor up to 250 stations across all counties.');$pdo->commit();
  }catch(\Throwable $e){$pdo->rollBack();throw $e;}
 }
 public function deleteStation(string $station):void
 {
  $pdo=Database::connection();$pdo->beginTransaction();try{
   $busy=$pdo->query("SELECT (lease_token IS NOT NULL AND lease_expires_at>=NOW()) FROM scheduled_jobs WHERE job_key='cocorahs_daily_poll' FOR UPDATE")->fetchColumn();
   if($busy)throw new \App\Core\HttpException(409,'Wait until the current CoCoRaHS import finishes before deleting this station.');
   $pdo->prepare('DELETE FROM cocorahs_observation_revisions WHERE observation_id IN (SELECT id FROM cocorahs_observations WHERE station_number=?)')->execute([$station]);
   $pdo->prepare('DELETE FROM cocorahs_observations WHERE station_number=?')->execute([$station]);
   $pdo->prepare('DELETE FROM cocorahs_stations WHERE station_number=?')->execute([$station]);$pdo->commit();
  }catch(\Throwable $e){$pdo->rollBack();throw $e;}
 }
 public static function sourceUrl(string $state,string $county,\DateTimeImmutable $end):string
 {
  if(!preg_match('/^[A-Z]{2}$/',$state)||!preg_match('/^[A-Z0-9]{1,8}$/',$county))throw new \InvalidArgumentException('Enter valid CoCoRaHS state and county codes.');
  return 'https://data.cocorahs.org/export/exportreports.aspx?'.http_build_query(['ReportType'=>'Daily','dtf'=>'1','Format'=>'XML','State'=>$state,'County'=>$county,'ReportDateType'=>'reportdate','StartDate'=>$end->modify('-9 days')->format('n/j/Y'),'EndDate'=>$end->format('n/j/Y'),'TimesInGMT'=>'True']);
 }
 public static function parse(string $body,string $state,string $county):array
 {
  if(strlen($body)>4*1024*1024||str_contains($body,"\0")||preg_match('/<!DOCTYPE|<!ENTITY/i',$body))throw new \RuntimeException('CoCoRaHS returned oversized or unsafe XML.');
  if(!function_exists('simplexml_load_string'))throw new \RuntimeException('Enable the PHP SimpleXML extension for CoCoRaHS imports.');
  $old=libxml_use_internal_errors(true);
  try{$xml=simplexml_load_string($body,\SimpleXMLElement::class,LIBXML_NONET);if($xml===false||$xml->getName()!=='Cocorahs'||!isset($xml->DailyPrecipReports))throw new \RuntimeException('CoCoRaHS returned an unexpected XML report.');
   $rows=[];foreach($xml->DailyPrecipReports->DailyPrecipReport as $report){
    if(count($rows)>=10000)throw new \RuntimeException('CoCoRaHS returned too many observations for this preview.');
    $p=[];foreach($report->children() as $key=>$value){$text=trim((string)$value);if(strlen($text)>10000)throw new \RuntimeException('CoCoRaHS report field exceeded limits.');$p[$key]=$text;}
    $station=$p['StationNumber']??'';if(!preg_match('/^[A-Z0-9-]{1,40}$/',$station)||!str_starts_with($station,$state.'-'.$county.'-'))throw new \RuntimeException('CoCoRaHS returned a station outside the configured region.');
    $time=\DateTimeImmutable::createFromFormat('!Y-m-d h:i A',($p['ObservationDate']??'').' '.($p['ObservationTime']??''),new \DateTimeZone('UTC'));
    $errors=\DateTimeImmutable::getLastErrors();if(!$time||($errors&&($errors['warning_count']||$errors['error_count'])))throw new \RuntimeException('CoCoRaHS observation time is invalid.');
    foreach(['TotalPrecipAmt','NewSnowDepth','SnowCorePrecipAmt','TotalSnowDepth','TotalSnowSWE'] as $field){$value=$p[$field]??'NA';if(!in_array(strtoupper($value),['','NA','T','TRACE'],true)&&(!is_numeric($value)||!is_finite((float)$value)||(float)$value<0))throw new \RuntimeException('CoCoRaHS measurement is invalid.');}
    if(strlen($p['StationName']??'')>190)throw new \RuntimeException('CoCoRaHS station name exceeded limits.');
    ksort($p);$json=json_encode($p,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
    $rows[]=['station'=>$station,'name'=>$p['StationName']??$station,'utc'=>$time->format('Y-m-d H:i:s'),'local'=>$time->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s'),'json'=>$json,'hash'=>hash('sha256',$json)];
   }return $rows;
  }finally{libxml_clear_errors();libxml_use_internal_errors($old);}
 }
 public function store(array $rows,string $state,string $county):array
 {
  $pdo=Database::connection();$result=['scanned'=>count($rows),'imported'=>0,'updated'=>0,'unchanged'=>0,'errors'=>0,'message'=>'CoCoRaHS daily observation check completed.'];
  $pdo->beginTransaction();try{
   foreach($rows as $row){$q=$pdo->prepare('SELECT id,payload_hash FROM cocorahs_observations WHERE station_number=? AND observed_at_utc=?');$q->execute([$row['station'],$row['utc']]);$old=$q->fetch();
    if($old&&hash_equals($old['payload_hash'],$row['hash'])){$pdo->prepare('UPDATE cocorahs_observations SET last_seen_at=NOW() WHERE id=?')->execute([$old['id']]);$result['unchanged']++;continue;}
    if($old){$id=(int)$old['id'];$pdo->prepare('UPDATE cocorahs_observations SET station_name=?,observed_at=?,payload_json=?,payload_hash=?,last_seen_at=NOW(),updated_at=NOW() WHERE id=?')->execute([$row['name'],$row['local'],$row['json'],$row['hash'],$id]);$result['updated']++;}
    else{$pdo->prepare('INSERT INTO cocorahs_observations(station_number,station_name,observed_at,observed_at_utc,state_code,county_code,payload_json,payload_hash,first_seen_at,last_seen_at,updated_at) VALUES(?,?,?,?,?,?,?,?,NOW(),NOW(),NOW())')->execute([$row['station'],$row['name'],$row['local'],$row['utc'],$state,$county,$row['json'],$row['hash']]);$id=(int)$pdo->lastInsertId();$result['imported']++;}
    $pdo->prepare('INSERT INTO cocorahs_observation_revisions(observation_id,payload_json,payload_hash,saved_at) VALUES(?,?,?,NOW())')->execute([$id,$row['json'],$row['hash']]);
   }$pdo->commit();return $result;
  }catch(\Throwable $e){$pdo->rollBack();throw $e;}
 }
 public function fetch(string $state,string $county,int $timeout=10):array
 {
  $url=self::sourceUrl($state,$county,new \DateTimeImmutable('today'));
  $body='';$ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to start the CoCoRaHS request.');
  curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>min(3,$timeout),CURLOPT_TIMEOUT=>$timeout,CURLOPT_HTTPHEADER=>['Accept: application/xml','User-Agent: OPSHUB-CoCoRaHS-Preview/1.0'],CURLOPT_WRITEFUNCTION=>static function($ch,string $chunk)use(&$body):int{if(strlen($body)+strlen($chunk)>4*1024*1024)return 0;$body.=$chunk;return strlen($chunk);}]);
  if(curl_exec($ch)===false)throw new \RuntimeException('CoCoRaHS request failed or exceeded the 4 MiB limit.');
  if((int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE)!==200)throw new \RuntimeException('CoCoRaHS returned HTTP '.(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE).'.');
  return self::parse($body,$state,$county);
 }
 public function discover(array $rows,string $state,string $county):int
 {
  $pdo=Database::connection();$stations=[];foreach($rows as $row){if(!isset($stations[$row['station']])||$row['local']>$stations[$row['station']]['local'])$stations[$row['station']]=$row;}
  $q=$pdo->prepare('INSERT INTO cocorahs_stations(station_number,station_name,state_code,county_code,is_monitored,latest_observed_at,last_discovered_at) VALUES(?,?,?,?,0,?,NOW()) ON DUPLICATE KEY UPDATE station_name=VALUES(station_name),latest_observed_at=GREATEST(COALESCE(latest_observed_at,VALUES(latest_observed_at)),VALUES(latest_observed_at)),last_discovered_at=NOW()');
  foreach($stations as $row)$q->execute([$row['station'],$row['name'],$state,$county,$row['local']]);return count($stations);
 }
 public function selectedRows(array $rows,string $state,string $county):array
 {
  $q=Database::connection()->prepare('SELECT s.station_number FROM cocorahs_stations s WHERE s.state_code=? AND s.county_code=? AND '.\App\Core\WeatherPreferences::stationClause('s',0));$q->execute([$state,$county]);$wanted=array_fill_keys($q->fetchAll(\PDO::FETCH_COLUMN),true);
  return array_values(array_filter($rows,static fn(array $row):bool=>isset($wanted[$row['station']])));
 }
 public function poll():array
 {
  \App\Core\ModuleRegistry::requireActive('cocorahs');
  if(!AgencyModules::anyAgency('cocorahs'))return ['errors'=>0,'message'=>'CoCoRaHS check skipped: all agencies opted out of CoCoRaHS.'];
  $regions=\App\Core\WeatherPreferences::ready()?\App\Core\WeatherPreferences::stationRegions():array_map(static fn($county)=>['state_code'=>self::regions()[0],'county_code'=>$county],self::regions()[1]);$result=['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'errors'=>0,'message'=>'CoCoRaHS selected-station check completed.','counties'=>[]];
  $total=count($regions);$offset=$total?(int)Settings::get('weather.cocorahs.region_cursor','0')%$total:0;$batch=array_slice($regions,$offset,5);
  foreach($batch as $region){$state=$region['state_code'];$county=$region['county_code'];
   $q=Database::connection()->prepare('SELECT COUNT(*) FROM cocorahs_stations s WHERE state_code=? AND county_code=? AND '.\App\Core\WeatherPreferences::stationClause('s',0).'');$q->execute([$state,$county]);
   if(!(int)$q->fetchColumn()){$result['counties'][$state.'/'.$county]=['status'=>'skipped','message'=>'No stations selected.'];continue;}
   try{$rows=$this->fetch($state,$county,5);$this->discover($rows,$state,$county);$saved=$this->store($this->selectedRows($rows,$state,$county),$state,$county);foreach(['scanned','imported','updated','unchanged'] as $key)$result[$key]+=$saved[$key];$result['counties'][$state.'/'.$county]=['status'=>'success','saved'=>$saved['imported']+$saved['updated']];}
   catch(\Throwable $e){\App\Core\ErrorHandler::log($e,'cocorahs-'.$state.'-'.$county);$result['errors']++;$result['counties'][$state.'/'.$county]=['status'=>'failed','message'=>$e->getMessage()];}
  }
  if($total){$next=$offset+count($batch);Settings::set('weather.cocorahs.region_cursor',(string)($next<$total?$next:0),null);if($next<$total){$result['next_delay_seconds']=60;$result['message'].=' Remaining counties will continue in the next scheduled batch.';}}
  if($result['errors'])$result['message'].=' Failed counties: '.implode(', ',array_keys(array_filter($result['counties'],static fn(array $r):bool=>$r['status']==='failed'))).'.';
  if(!$result['scanned']&&!$result['errors'])$result['message'].=' No new reports for selected stations, or no stations selected.';
  return $result;
 }
}
