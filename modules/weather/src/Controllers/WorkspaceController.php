<?php
declare(strict_types=1);
namespace Modules\Weather\Controllers;
use App\Core\{AgencyModules,AgencyScope,AgencyWorkspace,Audit,Auth,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Settings,Url,View,WeatherPreferences};
final class WorkspaceController
{
 public function __construct(){ModuleRegistry::requireActive('weather');}
 private function agency():array
 {
  Auth::requirePermission('agency_admin.manage');$id=Auth::isSystemAdmin()?(int)Request::input('organization_id',WeatherPreferences::organization()):WeatherPreferences::organization();
  $q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$agency=$q->fetch();if(!$agency||!AgencyWorkspace::canManage($id))throw new HttpException(403,'Choose an agency you can manage.');return $agency;
 }
 public function index():void{Auth::requirePermission('weather.view');AgencyModules::requireForUser('weather');View::renderModule('weather','overview');}
 public function settings():void{$this->sectionSettings(null);}
 public function alertsSettings():void{$this->sectionSettings('weather-alerts');}
 public function riverSettings():void{$this->sectionSettings('river-gauges');}
 public function windSettings():void{$this->sectionSettings('wind-conditions');}
 public function cocoSettings():void{$this->sectionSettings('cocorahs');}
 private function sectionSettings(?string $selectedSection):void
 {
  if(Auth::isSystemAdmin()&&(int)Request::input('organization_id',WeatherPreferences::organization())===0){$agencies=Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();View::renderModule('weather','agency-select',compact('agencies'));return;}$agency=$this->agency();if(!AgencyModules::allows('weather',(int)$agency['id']))throw new HttpException(409,'Enable Weather for this agency under Agency module availability first.');if($selectedSection===null){View::renderModule('weather','settings-home',compact('agency'));return;}if(!WeatherPreferences::canConfigure($selectedSection))throw new HttpException(403,'You do not have permission to configure this Weather section.');if($selectedSection==='wind-conditions'){View::renderModule('weather','wind-settings',compact('agency'));return;}$alerts=WeatherPreferences::settings((int)$agency['id'],'alerts');$coco=WeatherPreferences::settings((int)$agency['id'],'cocorahs');$stations=[];
  if($selectedSection==='cocorahs'&&WeatherPreferences::ready()&&\App\Core\ConfigurationBackup::exists(Database::connection(),'cocorahs_stations')){$q=Database::connection()->prepare('SELECT s.*,IF(ws.station_number IS NULL,0,1) agency_selected FROM cocorahs_stations s LEFT JOIN weather_station_selections ws ON ws.station_number=s.station_number AND ws.organization_id=? WHERE s.state_code=? ORDER BY s.county_code,s.station_name LIMIT 1000');$q->execute([$agency['id'],$coco['state']??'']);$stations=$q->fetchAll();}
  View::renderModule('weather','settings',compact('agency','alerts','coco','stations','selectedSection'));
 }
 public function save():void
 {
  $agency=$this->agency();Csrf::verify();$section=(string)Request::input('section');if(!isset(WeatherPreferences::SECTIONS[$section]))throw new HttpException(422,'Choose a Weather section.');if(!WeatherPreferences::canConfigure($section))throw new HttpException(403,'You do not have permission to configure this Weather section.');if(!AgencyModules::allows('weather',(int)$agency['id']))throw new HttpException(409,'Enable Weather for this agency first.');$org=(int)$agency['id'];$user=(int)Auth::realUser()['id'];
  if(!WeatherPreferences::ready())throw new HttpException(409,'Apply update 109 first.');
  $data=null;
  if($section==='weather-alerts'||$section==='cocorahs'){$state=strtoupper(trim((string)Request::input('state')));if($state!==''&&!preg_match('/^[A-Z]{2}$/D',$state))throw new HttpException(422,'Enter a two-letter state code.');$data=['state'=>$state,'checks_enabled'=>Request::input('checks_enabled')==='1'];if($section==='weather-alerts'){$codes=WeatherPreferences::codes((string)Request::input('ugc'));foreach($codes as $code)if(substr($code,0,2)!==$state)throw new HttpException(422,'County and zone codes must match the selected state.');$data['ugc']=implode(',',$codes);}else{$raw=strtoupper(trim((string)Request::input('counties')));$codes=$raw===''?[]:WeatherPreferences::counties($raw);$data['counties']=implode(',',$codes);}}
  if(Request::input('use_defaults')==='1'&&$data!==null){$data=WeatherPreferences::defaults($section==='weather-alerts'?'alerts':'cocorahs');if(!$data)throw new HttpException(409,'The Site Administrator has not saved defaults for this section.');}
  $pdo=Database::connection();$pdo->beginTransaction();try{if($data)WeatherPreferences::save($org,$section==='weather-alerts'?'alerts':'cocorahs',$data,$user);if($section==='cocorahs'&&$data){$q=$pdo->prepare('DELETE ws FROM weather_station_selections ws LEFT JOIN cocorahs_stations s ON s.station_number=ws.station_number WHERE ws.organization_id=? AND (s.station_number IS NULL OR s.state_code<>? OR NOT FIND_IN_SET(s.county_code,?))');$q->execute([$org,$data['state'],$data['counties']]);}$pdo->prepare('INSERT INTO agency_module_preferences(organization_id,module_id,is_enabled,updated_by,updated_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$org,$section,Request::input('enabled')==='1'?1:0,$user]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}AgencyModules::reset();Audit::log('weather.agency_section_saved','organization',$org,['section'=>$section]);Session::flash('success','Agency Weather settings saved. Other agencies are unchanged.');Url::redirect(($section==='wind-conditions'&&Request::input('enabled')!=='1'?'agency-admin/weather':'agency-admin/weather/'.($section==='weather-alerts'?'alerts':$section)).'?organization_id='.$org);
 }
 public function discover():void
 {
  $agency=$this->agency();Csrf::verify();ModuleRegistry::requireActive('cocorahs');AgencyModules::requireForUser('cocorahs');Auth::requirePermission('cocorahs.manage');if(!AgencyModules::allows('cocorahs',(int)$agency['id']))throw new HttpException(409,'Enable CoCoRaHS for this agency first.');$c=WeatherPreferences::settings((int)$agency['id'],'cocorahs');$county=strtoupper(trim((string)Request::input('county')));$codes=WeatherPreferences::counties((string)($c['counties']??''));if(!in_array($county,$codes,true))throw new HttpException(422,'Save this county in your agency settings before discovery.');$client=new \Modules\CoCoRaHS\CoCoRaHSImporter();$rows=$client->fetch((string)$c['state'],$county);$client->discover($rows,(string)$c['state'],$county);Session::flash('success','Station discovery completed. Existing agency selections are unchanged.');Url::redirect('agency-admin/weather/cocorahs?organization_id='.$agency['id']);
 }
 public function stations():void
 {
  $agency=$this->agency();Csrf::verify();ModuleRegistry::requireActive('cocorahs');Auth::requirePermission('cocorahs.manage');if(!AgencyModules::allows('cocorahs',(int)$agency['id']))throw new HttpException(409,'Enable CoCoRaHS for this agency first.');$c=WeatherPreferences::settings((int)$agency['id'],'cocorahs');$county=strtoupper(trim((string)Request::input('county')));if(!in_array($county,WeatherPreferences::counties((string)($c['counties']??'')),true))throw new HttpException(422,'Choose a saved agency county.');$numbers=Request::input('stations',[]);if(!is_array($numbers)||array_filter($numbers,static fn($v)=>!is_string($v)))throw new HttpException(422,'Choose valid stations.');WeatherPreferences::selectStations((int)$agency['id'],(string)$c['state'],$county,$numbers);Session::flash('success','This county’s agency station selections saved. Other counties and agencies are unchanged.');Url::redirect('agency-admin/weather/cocorahs?organization_id='.$agency['id']);
 }
 public function saveDefaults():void
 {
  Auth::requirePermission('modules.manage');Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Site Administration only.');
  $section=(string)Request::input('section');if(!in_array($section,['alerts','cocorahs'],true))throw new HttpException(422,'Choose Alerts or CoCoRaHS.');
  $state=strtoupper(trim((string)Request::input('state')));if($state!==''&&!preg_match('/^[A-Z]{2}$/D',$state))throw new HttpException(422,'Enter a two-letter state code.');
  $data=['state'=>$state,'checks_enabled'=>Request::input('checks_enabled')==='1'];
  if($section==='alerts'){$codes=WeatherPreferences::codes((string)Request::input('codes'));foreach($codes as $code)if(substr($code,0,2)!==$state)throw new HttpException(422,'County and zone codes must match the state.');$data['ugc']=implode(',',$codes);}else{$data['counties']=implode(',',WeatherPreferences::counties((string)Request::input('codes')));}
  Settings::set('weather.defaults.'.$section,json_encode($data,JSON_THROW_ON_ERROR),(int)Auth::realUser()['id']);Audit::log('weather.site_defaults_saved','module',null,['section'=>$section]);Session::flash('success','Site defaults saved. Existing agency settings have not changed.');Url::redirect('admin/weather');
 }
 public function site():void{Auth::requirePermission('modules.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Site Administration only.');View::renderModule('weather','site');}
 public function saveSite():void{Auth::requirePermission('modules.manage');Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Site Administration only.');$selected=Request::input('sections',[]);if(!is_array($selected)||array_diff($selected,array_keys(WeatherPreferences::SECTIONS)))throw new HttpException(422,'Choose valid sections.');foreach(WeatherPreferences::SECTIONS as $id=>$name){Settings::set('weather.sections.'.$id.'.enabled',in_array($id,$selected,true)?'1':'0',(int)Auth::realUser()['id']);if(in_array($id,$selected,true))Database::connection()->prepare('UPDATE modules SET failure_count=0,last_error=NULL,last_error_at=NULL WHERE module_id=?')->execute([$id]);}Audit::log('weather.site_sections_saved','module',null,['sections'=>$selected]);Session::flash('success','Site Weather sections saved. Data retained.');Url::redirect('admin/weather');}
}
