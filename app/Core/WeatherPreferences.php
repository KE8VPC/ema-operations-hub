<?php
declare(strict_types=1);
namespace App\Core;
final class WeatherPreferences
{
 public const SECTIONS=['weather-alerts'=>'Alerts','river-gauges'=>'River gauges','cocorahs'=>'CoCoRaHS','wind-conditions'=>'Wind and conditions'];
 public static function canConfigure(string $section):bool{$permission=match($section){'weather-alerts'=>'weather_alerts.manage','river-gauges'=>'river_gauges.manage','cocorahs'=>'cocorahs.manage','wind-conditions'=>'wind.manage',default=>'__invalid_weather_section'};return SingleAgencyMode::enabled()&&Auth::isSystemAdmin()||Auth::hasAssignedPermission($permission);}
 public static function defaults(string $section):array{return json_decode((string)Settings::get('weather.defaults.'.$section,'{}'),true,16,JSON_THROW_ON_ERROR);}
 public static function ready():bool{return ConfigurationBackup::exists(Database::connection(),'weather_agency_settings');}
 public static function organization():int{return (int)(Auth::user()['organization_id']??0);}
 public static function settings(int $org,string $section):array
 {
  if(!self::ready())return [];$q=Database::connection()->prepare('SELECT settings_json FROM weather_agency_settings WHERE organization_id=? AND section_key=?');$q->execute([$org,$section]);return json_decode((string)($q->fetchColumn()?:'{}'),true,16,JSON_THROW_ON_ERROR);
 }
 public static function save(int $org,string $section,array $data,int $user):void
 {
  if(!self::ready())throw new HttpException(409,'Apply the Weather workspace update first.');
  Database::connection()->prepare('INSERT INTO weather_agency_settings(organization_id,section_key,settings_json,updated_by,updated_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE settings_json=VALUES(settings_json),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$org,$section,json_encode($data,JSON_THROW_ON_ERROR),$user]);
 }
 public static function counties(string $raw):array{$codes=array_values(array_unique(array_filter(preg_split('/[\s,]+/',strtoupper(trim($raw)))?:[])));if(count($codes)>5)throw new HttpException(422,'Enter up to five county codes.');foreach($codes as $code)if(!preg_match('/^[A-Z0-9]{1,8}$/D',$code))throw new HttpException(422,'Enter valid county codes.');return $codes;}
 public static function codes(string $raw):array
 {
  $codes=array_values(array_unique(array_filter(preg_split('/[\s,]+/',strtoupper(trim($raw)))?:[])));if(count($codes)>100)throw new HttpException(422,'Choose up to 100 county or zone codes.');
  foreach($codes as $code)if(!preg_match('/^[A-Z]{2}[CZ][0-9]{3}$/D',$code))throw new HttpException(422,'Use full county or zone codes, such as XXC001 or XXZ001.');return $codes;
 }
 public static function alertClause(string $alias='w',?int $org=null):string
 {
  if(!preg_match('/^[a-z][a-z0-9_]*$/D',$alias))throw new \LogicException('Invalid alert alias');$org??=self::organization();if(!self::ready()||$org===0)return '1=1';
  $c=self::settings($org,'alerts');$state=strtoupper((string)($c['state']??''));if(!preg_match('/^[A-Z]{2}$/D',$state))return '0=1';$pdo=Database::connection();$codes=self::codes((string)($c['ugc']??''));
  if($codes)return '('.implode(' OR ',array_map(static fn($code)=>'JSON_CONTAINS('.$alias.'.ugc_codes,'.$pdo->quote(json_encode($code)).')',$codes)).')';
  return "($alias.ugc_codes LIKE ".$pdo->quote('%"'.$state.'C%')." OR $alias.ugc_codes LIKE ".$pdo->quote('%"'.$state.'Z%').')';
 }
 public static function alertRegions():array
 {
  $pdo=Database::connection();$q=$pdo->query("SELECT s.organization_id,s.settings_json FROM weather_agency_settings s JOIN organizations o ON o.id=s.organization_id AND o.is_active=1 WHERE s.section_key='alerts' AND ".AgencyModules::sql('weather-alerts','s.organization_id'));
  $out=[];foreach($q->fetchAll() as $r){$c=json_decode($r['settings_json'],true,16,JSON_THROW_ON_ERROR);$state=$c['state']??'';if(($c['checks_enabled']??true)===false)continue;if(!preg_match('/^[A-Z]{2}$/D',$state))continue;$codes=self::codes((string)($c['ugc']??''));if(!isset($out[$state]))$out[$state]=$codes;elseif(!$out[$state]||!$codes)$out[$state]=[];else $out[$state]=array_values(array_unique(array_merge($out[$state],$codes)));}return $out;
 }
 public static function stationClause(string $alias='s',?int $org=null):string
 {
  if(!preg_match('/^[a-z][a-z0-9_]*$/D',$alias))throw new \LogicException('Invalid station alias');$org??=self::organization();if(!self::ready())return "$alias.is_monitored=1";
  if($org>0)return "EXISTS(SELECT 1 FROM weather_station_selections ws WHERE ws.organization_id=$org AND ws.station_number=$alias.station_number)";
  return "EXISTS(SELECT 1 FROM weather_station_selections ws JOIN organizations wo ON wo.id=ws.organization_id AND wo.is_active=1 WHERE ws.station_number=$alias.station_number AND ".AgencyModules::sql('cocorahs','ws.organization_id')." AND NOT EXISTS(SELECT 1 FROM weather_agency_settings wa WHERE wa.organization_id=ws.organization_id AND wa.section_key='cocorahs' AND JSON_EXTRACT(wa.settings_json,'$.checks_enabled')=false))";
 }
 public static function stationRegions():array
 {
  return Database::connection()->query('SELECT DISTINCT s.state_code,s.county_code FROM cocorahs_stations s WHERE '.self::stationClause('s',0).' ORDER BY s.state_code,s.county_code')->fetchAll();
 }
 public static function selectStations(int $org,string $state,string $county,array $numbers):void
 {
  if(count($numbers)>250)throw new HttpException(422,'Select up to 250 stations.');$pdo=Database::connection();$q=$pdo->prepare('SELECT station_number FROM cocorahs_stations WHERE state_code=? AND county_code=?');$q->execute([$state,$county]);$known=$q->fetchAll(\PDO::FETCH_COLUMN);$numbers=array_values(array_unique($numbers));if(array_diff($numbers,$known))throw new HttpException(422,'Discover this county and choose only its listed stations.');
  $pdo->beginTransaction();try{$q=$pdo->prepare('DELETE ws FROM weather_station_selections ws JOIN cocorahs_stations s ON s.station_number=ws.station_number WHERE ws.organization_id=? AND s.state_code=? AND s.county_code=?');$q->execute([$org,$state,$county]);$q=$pdo->prepare('INSERT INTO weather_station_selections(organization_id,station_number,updated_at) VALUES(?,?,NOW())');foreach($numbers as $number)$q->execute([$org,$number]);$q=$pdo->prepare('SELECT COUNT(*) FROM weather_station_selections WHERE organization_id=?');$q->execute([$org]);if((int)$q->fetchColumn()>250)throw new HttpException(422,'Monitor up to 250 stations across counties.');$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
}
