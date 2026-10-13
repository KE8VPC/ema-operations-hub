<?php
declare(strict_types=1);
namespace Modules\UtilityOutages;
use App\Core\{AgencyModules,Database};
final class Store
{
 public static function settings(int $org):array
 {
  $q=Database::connection()->prepare('SELECT settings_json FROM utility_agency_settings WHERE organization_id=?');$q->execute([$org]);
  return json_decode((string)($q->fetchColumn()?:'{}'),true)?:['providers'=>[],'checks_enabled'=>false,'stale_minutes'=>30];
 }
 public static function validate(array $input):array
 {
  if(!is_array($input['providers']??[]))throw new \InvalidArgumentException('Select counties using the provider checkboxes.');
  $out=['providers'=>[],'checks_enabled'=>!empty($input['checks_enabled']),'stale_minutes'=>max(15,min(1440,(int)($input['stale_minutes']??30)))];
  foreach(($input['providers']??[]) as $key=>$counties){if(!isset(Providers::SOURCES[$key])||!is_array($counties)||count($counties)>50)throw new \InvalidArgumentException('Choose counties from the available providers.');foreach($counties as $county)$out['providers'][$key][]=Providers::county((string)$county);$out['providers'][$key]=array_values(array_unique($out['providers'][$key]??[]));if(!$out['providers'][$key])unset($out['providers'][$key]);}
  return $out;
 }
 public static function cache(string $key):array
 {
  $q=Database::connection()->prepare('SELECT * FROM utility_provider_cache WHERE provider_key=?');$q->execute([$key]);$row=$q->fetch()?:[];$row['payload']=json_decode((string)($row['payload_json']??'{}'),true)?:[];return $row;
 }
 public static function refresh(string $key):bool
 {
  if(!isset(Providers::SOURCES[$key]))throw new \InvalidArgumentException('Unknown provider.');
  $pdo=Database::connection();$pdo->prepare('INSERT IGNORE INTO utility_provider_cache(provider_key) VALUES(?)')->execute([$key]);
  $q=$pdo->prepare('UPDATE utility_provider_cache SET last_attempt_at_utc=UTC_TIMESTAMP() WHERE provider_key=? AND (last_attempt_at_utc IS NULL OR last_attempt_at_utc<UTC_TIMESTAMP()-INTERVAL 60 SECOND)');$q->execute([$key]);if(!$q->rowCount())return false;
  try{$payload=Providers::fetch($key);if(strtotime($payload['source_at_utc'].' UTC')>time()+300)throw new \RuntimeException('Provider returned a future update time.');$pdo->prepare('UPDATE utility_provider_cache SET payload_json=?,source_at_utc=?,last_success_at_utc=UTC_TIMESTAMP(),last_error=NULL WHERE provider_key=?')->execute([json_encode($payload,JSON_THROW_ON_ERROR),$payload['source_at_utc'],$key]);}
  catch(\Throwable $e){$pdo->prepare('UPDATE utility_provider_cache SET last_error=? WHERE provider_key=?')->execute(['Provider check failed; previously saved readings retained.',$key]);error_log('Utility provider '.$key.': '.$e->getMessage());throw new \RuntimeException('Provider check failed; previously saved readings retained.',0,$e);}
  return true;
 }
 public static function summary(int $org):array
 {
  $config=self::settings($org);$rows=[];$markers=[];$total=0;$fresh=0;
  foreach($config['providers']??[] as $key=>$counties){$cache=self::cache($key);$payload=$cache['payload'];$timestamp=strtotime(($payload['source_at_utc']??'').' UTC');$age=$timestamp?time()-$timestamp:PHP_INT_MAX;
   foreach($counties as $county){$reading=$payload['counties'][$county]??null;$status=!$reading?'Unavailable':(!empty($cache['last_error'])?'Check failed':($age< -300?'Invalid source time':($age>(int)($config['stale_minutes']??30)*60?'Stale':'Current')));
    $rows[]=['provider'=>$key,'county'=>$county,'reading'=>$reading,'status'=>$status,'source_at_utc'=>$payload['source_at_utc']??null];
    if($status==='Current'){$fresh++;$total+=(int)$reading['out'];foreach($reading['markers']??[] as $marker)$markers[]=['provider'=>Providers::SOURCES[$key]['name'],'county'=>$county,...$marker];}
   }
  }
  return ['rows'=>$rows,'markers'=>$markers,'total'=>$fresh?$total:null,'fresh'=>$fresh,'selected'=>count($rows)];
 }
 public function poll():array
 {
  if(!isset(\App\Core\ModuleRegistry::enabled()['utility-outages']))return ['message'=>'Utility Power Outages is disabled; checks are paused.','scanned'=>0,'imported'=>0,'errors'=>0];
  $pdo=Database::connection();$targets=[];$agencies=[];
  foreach($pdo->query('SELECT s.organization_id,s.settings_json FROM utility_agency_settings s JOIN organizations o ON o.id=s.organization_id WHERE o.is_active=1')->fetchAll() as $row){$org=(int)$row['organization_id'];$config=json_decode($row['settings_json'],true)?:[];if(empty($config['checks_enabled'])||!AgencyModules::allows('utility-outages',$org)||!\App\Core\AgencyAutomation::allows('utility',$org))continue;$agencies[]=$org;foreach($config['providers']??[] as $key=>$counties)foreach($counties as $county)$targets[$key][$county]=true;}
  $result=['message'=>'Utility outage checks completed.','scanned'=>0,'imported'=>0,'errors'=>0];
  foreach($targets as $key=>$counties){$result['scanned']++;try{self::refresh($key);$cache=self::cache($key);$payload=$cache['payload'];if(!empty($cache['last_error']))throw new \RuntimeException('Provider unavailable.');foreach(array_keys($counties) as $county){$r=$payload['counties'][$county]??null;if(!$r)continue;$hash=hash('sha256',json_encode([$r['out'],$r['served']]));$q=$pdo->prepare('INSERT IGNORE INTO utility_county_readings(provider_key,county_key,source_at_utc,fetched_at_utc,customers_out,customers_served,reading_hash) VALUES(?,?,?,UTC_TIMESTAMP(),?,?,?)');$q->execute([$key,$county,$payload['source_at_utc'],$r['out'],$r['served'],$hash]);$result['imported']+=$q->rowCount();}}catch(\Throwable $e){$result['errors']++;}}
  foreach($agencies as $org)$pdo->prepare('UPDATE utility_agency_settings SET last_checked_at=NOW() WHERE organization_id=?')->execute([$org]);
  return $result;
 }
}
