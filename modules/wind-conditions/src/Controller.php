<?php
declare(strict_types=1);
namespace Modules\WindConditions;
use App\Core\{AgencyModules,AgencyScope,Audit,Auth,Config,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Url,View,WeatherPreferences};
final class Controller
{
 public function __construct(){ModuleRegistry::requireActive('wind-conditions');if(!\App\Core\ConfigurationBackup::exists(Database::connection(),'wind_readings'))throw new HttpException(409,'Apply the Wind and conditions migration through the Weather module in System Updates first.');}
 private function org(bool $required=true):int
 {
  $org=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(Auth::isSystemAdmin()?(int)Request::input('organization_id',WeatherPreferences::organization()):(int)(Auth::user()['organization_id']??0));if(!$org&&!$required)return 0;
  $q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);if(!$org||!$q->fetchColumn()||!AgencyScope::ownsOrganization($org)||!AgencyModules::allows('wind-conditions',$org))throw new HttpException(403,'Choose an active agency with Wind and conditions enabled.');return $org;
 }
 private function display(bool $settings=false,?array $discovery=null):void
 {
  $org=$this->org(false);$organizations=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];
  $config=$org?WeatherPreferences::settings($org,'wind'):[];if($settings&&\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin()){$q=Database::connection()->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='wind_observation_poll'");$config['checks_enabled']=!empty($config['checks_enabled'])&&(bool)$q->fetchColumn()&&\App\Core\AgencyAutomation::allows('wind',$org);}$stations=$org?Store::stations($org):[];$current=$org?Store::current($org):[];$manual=$org?Store::manual($org):[];$forecast=$org?Store::forecast($org):null;$graphs=$org?Store::chartPanels($org):[];
  View::renderModule('wind-conditions',$settings?'settings':'index',compact('org','organizations','config','stations','current','manual','forecast','graphs','discovery'));
 }
 public function index():void{$this->display();}
 public function settings():void{Url::redirect('agency-admin/weather/wind-monitoring?organization_id='.(int)Request::input('organization_id',WeatherPreferences::organization()));}
 public function adminSettings():void{$this->display(true);}
 public function postalLookup():void
 {
  Auth::requirePermission('wind.manage');Csrf::verify();$this->org();$zip=PostalLocation::zip(Request::input('zip'));
  header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
  if((int)Session::get('wind_zip_lookup_at',0)>time()-3){http_response_code(429);echo json_encode(['error'=>'Wait a few seconds before another ZIP lookup.']);return;}
  Session::put('wind_zip_lookup_at',time());
  try{echo json_encode(['places'=>(new PostalLocation())->lookup($zip)],JSON_THROW_ON_ERROR);}
  catch(\RuntimeException $error){http_response_code(422);echo json_encode(['error'=>$error->getMessage()],JSON_THROW_ON_ERROR);}
 }
 private function redirect(int $org,bool $settings=false):void{Url::redirect(($settings?'agency-admin/weather/wind-monitoring':'weather/wind').'?organization_id='.$org);}
 public function save():void
 {
  Csrf::verify();$org=$this->org();[$lat,$lon]=Client::location(Request::input('latitude'),Request::input('longitude'));$pdo=Database::connection();$pdo->beginTransaction();try{WeatherPreferences::save($org,'wind',['latitude'=>$lat,'longitude'=>$lon,'checks_enabled'=>Request::input('checks_enabled')==='1','stale_minutes'=>max(30,min(1440,(int)Request::input('stale_minutes',90)))],(int)Auth::user()['id']);\App\Core\Scheduler::syncSingleAgencyMonitoring('wind_observation_poll',Request::input('checks_enabled')==='1',$org,Request::input('allow_pseudo_cron')==='1');$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('wind.settings_saved','organization',$org);Session::flash('success','Wind monitoring location saved. Station selections are unchanged.');$this->redirect($org,true);
 }
 public function discover():void
 {
  Csrf::verify();$org=$this->org();$c=WeatherPreferences::settings($org,'wind');[$lat,$lon]=Client::location($c['latitude']??null,$c['longitude']??null);
  try{$rows=(new Client())->discover($lat,$lon);}catch(\Throwable $e){throw new HttpException(422,$e->getMessage());}
  $q=Database::connection()->prepare('INSERT INTO wind_stations(station_id,name,latitude,longitude) VALUES(?,?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name),latitude=VALUES(latitude),longitude=VALUES(longitude)');foreach($rows as $r)$q->execute([$r['id'],$r['name'],$r['latitude'],$r['longitude']]);$this->display(true,$rows);
 }
 public function stations():void
 {
  Csrf::verify();$org=$this->org();$ids=Request::input('station_ids',[]);if(!is_array($ids)||count($ids)>20||array_filter($ids,static fn($id)=>!is_string($id)))throw new HttpException(422,'Choose up to 20 stations.');$ids=array_values(array_unique(array_map(static fn($id)=>Client::stationId((string)$id),$ids)));$pdo=Database::connection();
  foreach($ids as $id){$q=$pdo->prepare('SELECT station_id FROM wind_stations WHERE station_id=?');$q->execute([$id]);if(!$q->fetchColumn())throw new HttpException(422,'Discover stations before selecting them.');}
  $pdo->beginTransaction();try{$pdo->prepare('DELETE FROM wind_agency_stations WHERE organization_id=?')->execute([$org]);$q=$pdo->prepare('INSERT INTO wind_agency_stations(organization_id,station_id) VALUES(?,?)');foreach($ids as $id)$q->execute([$org,$id]);$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}Audit::log('wind.stations_saved','organization',$org,['stations'=>$ids]);$this->redirect($org,true);
 }
 public function check():void
 {
  Csrf::verify();$org=$this->org();$id=Client::stationId((string)Request::input('station_id'));if(!in_array($id,array_column(Store::stations($org),'station_id'),true))throw new HttpException(404,'Selected agency station not found.');
  try{Store::refresh($id);Session::flash('success','Station readings checked. Repeated checks within one minute use saved data. NWS may not have a newer observation.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}$this->redirect($org);
 }
 public function manual():void
 {
  Csrf::verify();$org=$this->org();[$lat,$lon]=Client::location(Request::input('latitude'),Request::input('longitude'));$speed=Request::input('speed_mph');$gust=Request::input('gust_mph','');$bearing=Request::input('direction_degrees','');$status=(string)Request::input('direction_status');$dateRaw=(string)Request::input('observed_at');$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$dateRaw,$zone);$observer=trim((string)Request::input('observer'));$notes=trim((string)Request::input('notes',''));
  if(!is_numeric($speed)||!is_finite((float)$speed)||(float)$speed<0||(float)$speed>350||($gust!==''&&(!is_numeric($gust)||!is_finite((float)$gust)||(float)$gust<0||(float)$gust>350))||!in_array($status,['Known','Calm','Variable','Unknown'],true)||($status==='Known'&&(!is_numeric($bearing)||!is_finite((float)$bearing)||(float)$bearing<0||(float)$bearing>360))||($status==='Calm'&&(float)$speed!==0.0)||!$date||$date->format('Y-m-d\TH:i')!==$dateRaw||$date->getTimestamp()>time()+300||$observer===''||mb_strlen($observer)>190||strlen($notes)>10000)throw new HttpException(422,'Enter a valid wind reading, observation time, location and observer. Calm requires zero wind speed.');
  Store::saveReading(['station_id'=>null,'observed_at_utc'=>$date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'speed_mph'=>(float)$speed,'gust_mph'=>$gust===''?null:(float)$gust,'direction_degrees'=>$status==='Known'?fmod((float)$bearing,360):null,'direction_status'=>$status,'temperature_c'=>null,'latitude'=>$lat,'longitude'=>$lon],$org,$observer,$notes);Audit::log('wind.manual_saved','organization',$org);$this->redirect($org);
 }
 public function delete():void
 {
  Csrf::verify();$org=$this->org();if(Request::input('confirmation')!=='DELETE')throw new HttpException(422,'Type DELETE to remove this manual reading.');$q=Database::connection()->prepare("DELETE FROM wind_readings WHERE id=? AND organization_id=? AND source='Manual'");$id=(int)Request::input('id');$q->execute([$id,$org]);if(!$q->rowCount())throw new HttpException(404,'Manual reading not found.');Audit::log('wind.manual_deleted','wind_reading',$id,['organization_id'=>$org]);$this->redirect($org);
 }
 public function forecast():void
 {
  Csrf::verify();$org=$this->org();$c=WeatherPreferences::settings($org,'wind');[$lat,$lon]=Client::location($c['latitude']??null,$c['longitude']??null);
  try{$client=new Client();$p=$client->request('/points/'.$lat.','.$lon);$forecastPath=Client::linkedPath((string)($p['properties']['forecastHourly']??''),'forecast');$data=$client->request($forecastPath);$parsed=Client::forecastData($data);
   Database::connection()->prepare('INSERT INTO wind_forecasts(organization_id,latitude,longitude,payload_json,issued_at_utc,fetched_at_utc) VALUES(?,?,?,?,?,UTC_TIMESTAMP()) ON DUPLICATE KEY UPDATE latitude=VALUES(latitude),longitude=VALUES(longitude),payload_json=VALUES(payload_json),issued_at_utc=VALUES(issued_at_utc),fetched_at_utc=UTC_TIMESTAMP()')->execute([$org,$lat,$lon,json_encode(['periods'=>$parsed['periods'],'source_url'=>'https://api.weather.gov'.$forecastPath],JSON_THROW_ON_ERROR),$parsed['issued_at_utc']]);Session::flash('success','Forecast saved. Forecast wind is not an observed station measurement.');
  }catch(\Throwable $e){Session::flash('error','Forecast check failed; any previous forecast remains.');error_log('Wind forecast: '.$e->getMessage());}$this->redirect($org);
 }
 public function snapshot():void{Csrf::verify();$org=$this->org();$id=Store::snapshot($org,trim((string)Request::input('title')),Request::input('include_forecast')==='1');Session::flash('success','Fixed wind snapshot saved in the Weather evidence library.');Url::redirect('weather/snapshots/view?id='.$id);}
}
