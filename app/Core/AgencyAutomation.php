<?php
declare(strict_types=1);
namespace App\Core;
final class AgencyAutomation
{
 public const ITEMS=[
  'wind'=>['name'=>'NWS wind observation checks','module'=>'wind-conditions','job'=>'wind_observation_poll','help'=>'Checks selected agency NWS stations. Forecast checks and manual observations are separate.'],
  'utility'=>['name'=>'Utility outage checks','module'=>'utility-outages','job'=>'utility_outage_poll','help'=>'Reads selected provider county totals. Manual observations remain separate.'],
  'active911'=>['name'=>'Active911 automatic intake','module'=>'active911-cad','job'=>'active911_alert_poll','help'=>'Uses your saved connection and its check interval. Pausing a shared dispatch account also pauses intake for agencies receiving calls from that account.'],
  'river'=>['name'=>'USGS gauge checks','module'=>'river-gauges','job'=>'river_gauge_poll','help'=>'Checks enabled USGS stations owned by your agency. Manual gauges and saved readings are unchanged.'],
  'audio'=>['name'=>'Audio automatic intake','module'=>'pager-audio','job'=>'pager_audio_scan','help'=>'Processes files matching your agency intake rules. Shared source folders and file retention remain site settings.'],
  'backup'=>['name'=>'Weekly agency backup','module'=>null,'job'=>'core_weekly_backup','help'=>'Keeps weekly agency copies when the shared backup job is enabled. You can still create a backup manually.'],
 ];
 private static ?bool $ready=null;
 private static ?array $preferences=null;
 public static function reset():void{self::$preferences=null;}
 public static function ready():bool{return self::$ready??=ConfigurationBackup::exists(Database::connection(),'agency_automation_preferences');}
 public static function sql(string $key,string $column):string
 {
  if(!isset(self::ITEMS[$key])||!preg_match('/^[a-zA-Z_][a-zA-Z0-9_.]*$/D',$column))throw new \LogicException('Invalid automation filter');
  $scope=SingleAgencyMode::enabled()?$column.'='.(int)SingleAgencyMode::organizationId():'1=1';
  if(!self::ready())return $scope;
  return "($scope AND NOT EXISTS(SELECT 1 FROM agency_automation_preferences aap WHERE aap.organization_id=$column AND aap.automation_key='$key' AND aap.is_enabled=0))";
 }
 public static function allows(string $key,int $agency):bool
 {
  if(!isset(self::ITEMS[$key]))throw new \LogicException('Unknown automation');
  if($agency>0&&SingleAgencyMode::enabled()&&!SingleAgencyMode::allowsOrganization($agency))return false;
  if($agency<=0||!self::ready())return true;
  if(self::$preferences===null){self::$preferences=[];foreach(Database::connection()->query('SELECT organization_id,automation_key,is_enabled FROM agency_automation_preferences')->fetchAll() as $row)self::$preferences[(int)$row['organization_id']][$row['automation_key']]=(bool)$row['is_enabled'];}
  return self::$preferences[$agency][$key]??true;
 }
 public static function lastActivity(string $key,int $agency):?string
 {
  $pdo=Database::connection();
  [$table,$query]=match($key){
   'wind'=>['wind_agency_stations','SELECT CONVERT_TZ(MAX(s.last_success_at_utc),\'+00:00\',@@session.time_zone) FROM wind_agency_stations a JOIN wind_stations s ON s.station_id=a.station_id WHERE a.organization_id=?'],
   'utility'=>['utility_agency_settings','SELECT MAX(last_checked_at) FROM utility_agency_settings WHERE organization_id=?'],
   'active911'=>['cad_provider_adapter_states','SELECT MAX(s.last_check_at) FROM cad_provider_adapter_states s JOIN cad_provider_connections c ON c.id=s.connection_id WHERE c.organization_id=?'],
   'river'=>['river_gauge_stations','SELECT MAX(last_checked_at) FROM river_gauge_stations WHERE organization_id=? AND usgs_id IS NOT NULL'],
   'audio'=>['pager_audio_files','SELECT MAX(detected_at) FROM pager_audio_files WHERE organization_id=?'],
   'backup'=>['core_backups','SELECT MAX(created_at) FROM core_backups WHERE organization_id=?'],
  };
  if(!ConfigurationBackup::exists($pdo,$table))return null;
  $q=$pdo->prepare($query);$q->execute([$agency]);return $q->fetchColumn()?:null;
 }
 public static function status(string $key,int $agency):string
 {
  $item=self::ITEMS[$key];
  if($item['module']&&!isset(ModuleRegistry::enabled()[$item['module']]))return 'Module unavailable site-wide';
  if($item['module']&&!AgencyModules::allows($item['module'],$agency))return 'Module off for this agency';
  if(!self::allows($key,$agency))return 'Paused by this agency';
  $q=Database::connection()->prepare('SELECT is_enabled FROM scheduled_jobs WHERE job_key=?');$q->execute([$item['job']]);if(!$q->fetchColumn())return 'Shared job paused or not configured';
  return 'Enabled; runs when configured sources are due';
 }
}
