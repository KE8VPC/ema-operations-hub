<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,ModuleRegistry,Request,Scheduler,Session,Settings,Url,View};
use Modules\WeatherAlerts\CoCoRaHSImporter;
final class CoCoRaHSController
{
 public function __construct(){ModuleRegistry::requireActive('weather-alerts');}
 public function index():void
 {
  $state=(string)Settings::get('cocorahs.state','');$county=(string)Settings::get('cocorahs.counties',Settings::get('cocorahs.county',''));
  try{$counties=CoCoRaHSImporter::counties($county);}catch(\InvalidArgumentException){$counties=[];}
  $observations=[];$latestObservations=[];$stations=[];
  if($counties){$marks=implode(',',array_fill(0,count($counties),'?'));$args=array_merge([$state],$counties);
   $q=Database::connection()->prepare('SELECT o.* FROM cocorahs_observations o JOIN cocorahs_stations s ON s.station_number=o.station_number AND s.is_monitored=1 WHERE o.state_code=? AND o.county_code IN ('.$marks.') ORDER BY o.observed_at_utc DESC,o.station_number LIMIT 500');$q->execute($args);$observations=$q->fetchAll();
   $q=Database::connection()->prepare('SELECT o.* FROM cocorahs_observations o JOIN cocorahs_stations s ON s.station_number=o.station_number AND s.is_monitored=1 WHERE o.state_code=? AND o.county_code IN ('.$marks.') AND NOT EXISTS (SELECT 1 FROM cocorahs_observations newer WHERE newer.station_number=o.station_number AND newer.observed_at_utc>o.observed_at_utc) ORDER BY o.station_name LIMIT 250');$q->execute($args);$latestObservations=$q->fetchAll();
   $q=Database::connection()->prepare('SELECT * FROM cocorahs_stations WHERE state_code=? AND county_code IN ('.$marks.') ORDER BY county_code,station_name');$q->execute($args);$stations=$q->fetchAll();
  }
  $job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='cocorahs_daily_poll'")->fetch();
  $runs=Database::connection()->query("SELECT started_at,status,result_summary FROM scheduled_job_runs WHERE job_key='cocorahs_daily_poll' ORDER BY id DESC LIMIT 5")->fetchAll();
  View::renderModule('weather-alerts','cocorahs',compact('state','county','counties','stations','observations','latestObservations','job','runs'));
 }
 public function station():void{$this->stationView(false);}
 public function printStation():void{$this->stationView(true);}
 private function stationView(bool $print):void
 {
  $stationData=\Modules\WeatherAlerts\CoCoRaHSReport::load((string)Request::input('station'),(int)Request::input('days',30),(string)Request::input('start',''));
  $appearance=\App\Core\Appearance::current();$report=['organization_id'=>Auth::isSystemAdmin()?0:(int)(Auth::user()['organization_id']??0)];
  $organizations=[];$snapshots=[];$incidents=[];
  if(!$print&&Auth::can('weather_alerts.manage')&&\Modules\WeatherAlerts\CoCoRaHSSnapshots::ready()){
   $ids=Auth::isSystemAdmin()?[]:\App\Core\AgencyScope::organizationIds(null,'update');
   if(Auth::isSystemAdmin())$organizations=Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();elseif($ids){$q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id IN ('.implode(',',array_fill(0,count($ids),'?')).') AND is_active=1 ORDER BY name');$q->execute($ids);$organizations=$q->fetchAll();}
  }
  if(!$print&&$organizations&&Auth::can('incidents.view')){[$where,$args]=\App\Core\AgencyScope::incidentSql('i');$q=Database::connection()->prepare('SELECT i.id,i.organization_id,i.name,i.incident_number,i.opened_at,i.is_restricted,o.name agency_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.voided_at IS NULL AND '.$where.' ORDER BY i.opened_at DESC LIMIT 100');$q->execute($args);$incidents=array_values(array_filter($q->fetchAll(),static fn($i)=>\App\Core\AgencyScope::incidentCan((int)$i['id'],'update')&&(!$i['is_restricted']||\App\Core\AgencyScope::canViewRestricted((int)$i['organization_id']))));}
  if(Auth::isSystemAdmin()){$appearance['agency_name']='';$appearance['logo_url']=\App\Core\Settings::get('appearance.site.logo_file','')!==''?Url::to('appearance/logo'):null;}
  if(!$print)$snapshots=array_values(array_filter(\Modules\WeatherAlerts\CoCoRaHSSnapshots::choices(),static fn($s)=>$s['station_number']===$stationData['station']['station_number']));
  View::renderModule('weather-alerts','cocorahs-station',compact('stationData','appearance','report','organizations','snapshots','incidents','print'),$print?'print':'app');
 }
 public function capture():void
 {
  Csrf::verify();$stationData=\Modules\WeatherAlerts\CoCoRaHSReport::load((string)Request::input('station'),(int)Request::input('days',30),(string)Request::input('start',''));
  $id=\Modules\WeatherAlerts\CoCoRaHSSnapshots::capture($stationData,(int)Request::input('organization_id'),(int)Request::input('incident_id')?:null,trim((string)Request::input('title')));
  Session::flash('success','Reporting snapshot saved with its readings and graph.');Url::redirect('weather/cocorahs/snapshot?id='.$id);
 }
 public function snapshot():void
 {
  $snapshot=\Modules\WeatherAlerts\CoCoRaHSSnapshots::find((int)Request::input('id'));$stationData=$snapshot['data'];$report=['organization_id'=>(int)$snapshot['organization_id']];$appearance=\App\Core\Appearance::current();
  $q=Database::connection()->prepare('SELECT name,logo_file FROM organizations WHERE id=?');$q->execute([$snapshot['organization_id']]);$owner=$q->fetch();$appearance['agency_name']=$owner['name']??'';$appearance['logo_url']=!empty($owner['logo_file'])?Url::to('organization-logo?id='.$snapshot['organization_id']):null;
  $print=true;$organizations=[];$snapshots=[];View::renderModule('weather-alerts','cocorahs-station',compact('stationData','snapshot','report','appearance','print','organizations','snapshots'),'print');
 }
 public function save():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration configures this shared observation feed.');
  $state=strtoupper(trim((string)Request::input('state')));$county=strtoupper(trim((string)Request::input('county')));
  try{$counties=CoCoRaHSImporter::mergedCounties($state,$county);foreach($counties as $code)CoCoRaHSImporter::sourceUrl($state,$code,new \DateTimeImmutable('today'));}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  $id=(int)Auth::user()['id'];Settings::set('cocorahs.state',$state,$id);Settings::set('cocorahs.counties',implode(',',$counties),$id);
  $enabled=Request::input('enabled')==='1';Database::connection()->prepare("UPDATE scheduled_jobs SET is_enabled=?,interval_seconds=86400,allow_pseudo_cron=?,next_run_at=IF(?,NOW(),NULL),updated_at=NOW() WHERE job_key='cocorahs_daily_poll'")->execute([$enabled?1:0,Request::input('pseudo')==='1'?1:0,$enabled?1:0]);
  Audit::log('cocorahs.settings_saved','settings',null,['state'=>$state,'counties'=>$counties,'enabled'=>$enabled]);Session::flash('success','CoCoRaHS counties saved. Discover stations for each county, select stations, then save monitoring choices before Check now.');Url::redirect('weather/cocorahs');
 }
 public function discover():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration discovers stations for this shared feed.');
  [$state,$counties]=CoCoRaHSImporter::regions();$county=strtoupper(trim((string)Request::input('county')));
  if(!in_array($county,$counties,true))throw new HttpException(422,'Save this county in feed setup before discovering stations.');
  try{$importer=new CoCoRaHSImporter();$count=$importer->discover($importer->fetch($state,$county),$state,$county);Audit::log('cocorahs.stations_discovered','settings',null,['state'=>$state,'county'=>$county,'stations'=>$count]);Session::flash('success',"Found $count stations reporting in the last ten days for $state/$county. Select the stations to monitor and save monitoring choices. Discovery does not import readings.");}
  catch(\Throwable $e){\App\Core\ErrorHandler::log($e,'cocorahs-discovery');Session::flash('error','Station discovery failed. Saved stations and readings were kept. Review the protected application log.');}
  Url::redirect('weather/cocorahs');
 }
 public function saveStations():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration selects stations for this shared feed.');
  [$state,$counties]=CoCoRaHSImporter::regions();$county=strtoupper(trim((string)Request::input('county')));
  if(!in_array($county,$counties,true))throw new HttpException(422,'Select a saved county before saving station choices.');
  $wanted=(array)Request::input('stations',[]);
  try{(new CoCoRaHSImporter())->selectStations($state,$county,$wanted);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  Audit::log('cocorahs.stations_selected','settings',null,['state'=>$state,'county'=>$county,'stations'=>$wanted]);Session::flash('success','Station choices saved for '.$state.'/'.$county.'. Other counties are unchanged.');Url::redirect('weather/cocorahs');
 }
 public function removeCounty():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration removes counties from this shared feed.');
  [$state,$counties]=CoCoRaHSImporter::regions();$county=strtoupper(trim((string)Request::input('county')));
  if(!in_array($county,$counties,true))throw new HttpException(422,'Choose a saved county to remove.');
  $remaining=array_values(array_diff($counties,[$county]));$pdo=Database::connection();$pdo->beginTransaction();try{
   $pdo->prepare('UPDATE cocorahs_stations SET is_monitored=0 WHERE state_code=? AND county_code=?')->execute([$state,$county]);
   Settings::set('cocorahs.counties',implode(',',$remaining),(int)Auth::user()['id']);
   if(!$remaining)$pdo->exec("UPDATE scheduled_jobs SET is_enabled=0,next_run_at=NULL,updated_at=NOW() WHERE job_key='cocorahs_daily_poll'");
   $pdo->commit();
  }catch(\Throwable $e){$pdo->rollBack();throw $e;}
  Audit::log('cocorahs.county_removed','settings',null,['state'=>$state,'county'=>$county]);Session::flash('success','County removed from monitoring. Its saved readings remain. Other counties are unchanged.');Url::redirect('weather/cocorahs');
 }
 public function deleteStation():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration deletes saved station data.');
  if(Request::input('confirmation')!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove the station and its saved observations.');
  $station=(string)Request::input('station');$state=(string)Settings::get('cocorahs.state','');
  $q=Database::connection()->prepare('SELECT station_number FROM cocorahs_stations WHERE station_number=? AND state_code=?');$q->execute([$station,$state]);if(!$q->fetchColumn())throw new HttpException(404,'Station not found in this state.');
  (new CoCoRaHSImporter())->deleteStation($station);
  Audit::log('cocorahs.station_deleted','settings',null,['station'=>$station]);Session::flash('success','Station and its saved observations and revisions deleted. Discovery may list it again, unchecked.');Url::redirect('weather/cocorahs');
 }

 public function run():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration runs this shared observation feed.');
  $result=Scheduler::run('cocorahs_daily_poll','manual',(int)Auth::user()['id']);Session::flash(($result['status']??'')==='success'?'success':'error',(string)$result['message']);Url::redirect('weather/cocorahs');
 }
}
