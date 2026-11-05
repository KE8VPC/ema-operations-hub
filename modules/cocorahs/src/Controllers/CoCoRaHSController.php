<?php
declare(strict_types=1);
namespace Modules\CoCoRaHS\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,ModuleRegistry,Request,Scheduler,Session,Settings,Url,View};
use Modules\CoCoRaHS\CoCoRaHSImporter;
final class CoCoRaHSController
{
 public function __construct(){ModuleRegistry::requireActive('cocorahs');\App\Core\AgencyModules::requireForUser('cocorahs');}
 public function index():void
 {
  $config=\App\Core\WeatherPreferences::settings(\App\Core\WeatherPreferences::organization(),'cocorahs');$state=(string)($config['state']??'');$county=(string)($config['counties']??'');$counties=\App\Core\WeatherPreferences::counties($county);
  $scope=\App\Core\WeatherPreferences::stationClause('s');$pdo=Database::connection();
  $observations=$pdo->query('SELECT o.* FROM cocorahs_observations o JOIN cocorahs_stations s ON s.station_number=o.station_number WHERE '.$scope.' ORDER BY o.observed_at_utc DESC,o.station_number LIMIT 500')->fetchAll();
  $latestObservations=$pdo->query('SELECT o.* FROM cocorahs_observations o JOIN cocorahs_stations s ON s.station_number=o.station_number WHERE '.$scope.' AND NOT EXISTS(SELECT 1 FROM cocorahs_observations newer WHERE newer.station_number=o.station_number AND newer.observed_at_utc>o.observed_at_utc) ORDER BY o.station_name LIMIT 250')->fetchAll();
  $stations=$pdo->query('SELECT s.* FROM cocorahs_stations s WHERE '.$scope.' ORDER BY station_name LIMIT 250')->fetchAll();
  $job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='cocorahs_daily_poll'")->fetch();
  $runs=Database::connection()->query("SELECT started_at,status,result_summary FROM scheduled_job_runs WHERE job_key='cocorahs_daily_poll' ORDER BY id DESC LIMIT 5")->fetchAll();
  View::renderModule('cocorahs','cocorahs',compact('state','county','counties','stations','observations','latestObservations','job','runs'));
 }
 public function station():void{$this->stationView(false);}
 public function printStation():void{$this->stationView(true);}
 private function stationView(bool $print):void
 {
  $stationData=\Modules\CoCoRaHS\CoCoRaHSReport::load((string)Request::input('station'),(int)Request::input('days',30),(string)Request::input('start',''));
  $appearance=\App\Core\Appearance::current();$report=['organization_id'=>\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(Auth::isSystemAdmin()?0:(int)(Auth::user()['organization_id']??0))];
  $organizations=[];$snapshots=[];$incidents=[];$soloOrganizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():0;
  if(!$print&&Auth::can('cocorahs.manage')&&\Modules\CoCoRaHS\CoCoRaHSSnapshots::ready()){
   $ids=Auth::isSystemAdmin()?[]:\App\Core\AgencyScope::organizationIds(null,'update');
   if(Auth::isSystemAdmin())$organizations=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizations():Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();elseif($ids){$q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id IN ('.implode(',',array_fill(0,count($ids),'?')).') AND is_active=1 ORDER BY name');$q->execute($ids);$organizations=$q->fetchAll();}
  }
  if(!$print&&$organizations&&Auth::can('incidents.view')&&Auth::can('incidents.update')){[$where,$args]=\App\Core\AgencyScope::incidentSql('i');$q=Database::connection()->prepare('SELECT i.id,i.organization_id,i.name,i.incident_number,i.opened_at,i.is_restricted,o.name agency_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.voided_at IS NULL AND '.$where.' ORDER BY i.opened_at DESC LIMIT 100');$q->execute($args);$incidents=array_values(array_filter($q->fetchAll(),static fn($i)=>\App\Core\AgencyScope::incidentCan((int)$i['id'],'collaborate')&&(!$i['is_restricted']||\App\Core\AgencyScope::canViewRestricted((int)$i['organization_id']))));}
  if(Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()){$appearance['agency_name']='';$appearance['logo_url']=\App\Core\Settings::get('appearance.site.logo_file','')!==''?Url::to('appearance/logo'):null;}
  if(!$print)$snapshots=array_values(array_filter(\Modules\CoCoRaHS\CoCoRaHSSnapshots::choices(),static fn($s)=>$s['station_number']===$stationData['station']['station_number']));
  View::renderModule('cocorahs','cocorahs-station',compact('stationData','appearance','report','organizations','snapshots','incidents','print','soloOrganizationId'),$print?'print':'app');
 }
 public function capture():void
 {
  Csrf::verify();$stationData=\Modules\CoCoRaHS\CoCoRaHSReport::load((string)Request::input('station'),(int)Request::input('days',30),(string)Request::input('start',''));
  $organizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('organization_id');if($organizationId<1||!\App\Core\AgencyScope::ownsOrganization($organizationId,'update'))throw new HttpException(403,'Choose an agency you can manage.');$id=\Modules\CoCoRaHS\CoCoRaHSSnapshots::capture($stationData,$organizationId,(int)Request::input('incident_id')?:null,trim((string)Request::input('title')));
  $weatherSnapshot=\App\Core\WeatherEvidence::ready()?\App\Core\WeatherEvidence::importNative('cocorahs',$id):null;Session::flash('success','Reporting snapshot saved with its readings and graph.');Url::redirect($weatherSnapshot?'weather/snapshots/view?id='.$weatherSnapshot:'weather/cocorahs/snapshot?id='.$id);
 }
 public function snapshot():void
 {
  $snapshot=\Modules\CoCoRaHS\CoCoRaHSSnapshots::find((int)Request::input('id'));$stationData=$snapshot['data'];$report=['organization_id'=>(int)$snapshot['organization_id']];$appearance=\App\Core\Appearance::current();
  $q=Database::connection()->prepare('SELECT name,logo_file FROM organizations WHERE id=?');$q->execute([$snapshot['organization_id']]);$owner=$q->fetch();$appearance['agency_name']=$owner['name']??'';$appearance['logo_url']=!empty($owner['logo_file'])?Url::to('organization-logo?id='.$snapshot['organization_id']):null;
  $print=true;$organizations=[];$snapshots=[];View::renderModule('cocorahs','cocorahs-station',compact('stationData','snapshot','report','appearance','print','organizations','snapshots'),'print');
 }
 public function save():void
 {
  Csrf::verify();throw new HttpException(409,'Manage counties and station choices in Agency administration, Weather settings.');
 }

 public function discover():void
 {
  Csrf::verify();throw new HttpException(409,'Manage counties and station choices in Agency administration, Weather settings.');
 }

 public function saveStations():void
 {
  Csrf::verify();throw new HttpException(409,'Manage counties and station choices in Agency administration, Weather settings.');
 }

 public function removeCounty():void
 {
  Csrf::verify();throw new HttpException(409,'Manage counties and station choices in Agency administration, Weather settings.');
 }

 public function deleteStation():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration deletes saved station data.');
  if(Request::input('confirmation')!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove the station and its saved observations.');
  $station=(string)Request::input('station');$selected=Database::connection()->prepare('SELECT COUNT(*) FROM weather_station_selections WHERE station_number=?');$selected->execute([$station]);if((int)$selected->fetchColumn())throw new HttpException(409,'Remove this station from every agency’s monitoring choices before deleting its shared readings.');
  $q=Database::connection()->prepare('SELECT station_number FROM cocorahs_stations WHERE station_number=?');$q->execute([$station]);if(!$q->fetchColumn())throw new HttpException(404,'Station not found in this state.');
  (new CoCoRaHSImporter())->deleteStation($station);
  Audit::log('cocorahs.station_deleted','settings',null,['station'=>$station]);Session::flash('success','Station and its saved observations and revisions deleted. Discovery may list it again, unchecked.');Url::redirect('weather/cocorahs');
 }

 public function run():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administration runs this shared observation feed.');
  $result=Scheduler::run('cocorahs_daily_poll','manual',(int)Auth::user()['id']);Session::flash(($result['status']??'')==='success'?'success':'error',(string)$result['message']);Url::redirect('weather/cocorahs');
 }
}
