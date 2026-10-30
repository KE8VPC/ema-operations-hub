<?php
declare(strict_types=1);
namespace Modules\UtilityOutages\Controllers;
use App\Core\{AgencyModules,Audit,Auth,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Settings,Url,View};
use Modules\UtilityOutages\{Providers,Store};
final class UtilityController
{
 public function __construct(){ModuleRegistry::requireActive('utility-outages');}
 private function org():int
 {
  $org=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(Auth::isSystemAdmin()?(int)Request::input('organization_id'):(int)(Auth::user()['organization_id']??0));
  if(!$org)return 0;$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);
  if(!$q->fetchColumn()||!AgencyModules::allows('utility-outages',$org))throw new HttpException(403,'Choose an active agency with Utility Power Outages enabled.');return $org;
 }
 private function display(bool $settings=false,?array $discovery=null):void
 {
  $org=$this->org();$organizations=Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled()?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];$organizationName='';if($org){$q=Database::connection()->prepare('SELECT name FROM organizations WHERE id=?');$q->execute([$org]);$organizationName=(string)$q->fetchColumn();}
  $config=$org?Store::settings($org):[];if($settings&&\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin()){$q=Database::connection()->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='utility_outage_poll'");$config['checks_enabled']=!empty($config['checks_enabled'])&&(bool)$q->fetchColumn()&&\App\Core\AgencyAutomation::allows('utility',$org);}$summary=$org?Store::summary($org):['rows'=>[],'markers'=>[],'total'=>null,'fresh'=>0,'selected'=>0];$manual=[];
  if($org){$q=Database::connection()->prepare('SELECT * FROM utility_manual_observations WHERE organization_id=? ORDER BY observed_at DESC LIMIT 100');$q->execute([$org]);$manual=$q->fetchAll();}
  View::renderModule('utility-outages',$settings?'settings':'index',compact('org','organizations','organizationName','config','summary','manual','discovery'));
 }
 public function index():void{$this->display();}
 public function settings():void{$this->display(true);}
 public function discover():void{Csrf::verify();$this->requiredOrg();$key=(string)Request::input('provider');try{Store::refresh($key);$this->display(true,['provider'=>$key,'data'=>Store::cache($key)['payload']]);}catch(\Throwable $e){throw new HttpException(422,$e->getMessage());}}
 private function requiredOrg():int{$org=$this->org();if(!$org)throw new HttpException(422,'Choose an agency first.');return $org;}
 public function save():void
 {
  Csrf::verify();$org=$this->requiredOrg();$providers=Request::input('providers',[]);try{$config=Store::validate(['providers'=>$providers,'checks_enabled'=>Request::input('checks_enabled')==='1','stale_minutes'=>Request::input('stale_minutes',30)]);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  $pdo=Database::connection();$pdo->beginTransaction();try{
  Database::connection()->prepare('INSERT INTO utility_agency_settings(organization_id,settings_json,updated_by,updated_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE settings_json=VALUES(settings_json),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$org,json_encode($config,JSON_THROW_ON_ERROR),Auth::user()['id']]);
  \App\Core\Scheduler::syncSingleAgencyMonitoring('utility_outage_poll',(bool)$config['checks_enabled'],$org,Request::input('allow_pseudo_cron')==='1');
  $pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Audit::log('utility.settings_saved','organization',$org);Session::flash('success','Utility monitoring settings saved.');Url::redirect('admin/utility-outages?organization_id='.$org);
 }
 public function defaults():void
 {
  Csrf::verify();if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'Use Utility outages settings. Site defaults are not used by this installation.');$org=$this->requiredOrg();if(Request::input('action')==='publish'){if(!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can publish defaults.');Settings::set('utility_outages.defaults',json_encode(Store::settings($org)),(int)Auth::user()['id']);}else{$config=Store::validate(json_decode((string)Settings::get('utility_outages.defaults','{}'),true)?:[]);Database::connection()->prepare('INSERT INTO utility_agency_settings(organization_id,settings_json,updated_by,updated_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE settings_json=VALUES(settings_json),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$org,json_encode($config),Auth::user()['id']]);}Audit::log('utility.defaults_applied','organization',$org);Url::redirect('admin/utility-outages?organization_id='.$org);
 }
 public function check():void
 {
  Csrf::verify();$org=$this->requiredOrg();$errors=0;foreach(array_keys(Store::settings($org)['providers']??[]) as $key)try{Store::refresh($key);}catch(\Throwable){$errors++;}
  Audit::log('utility.checked','organization',$org,['errors'=>$errors]);Session::flash($errors?'error':'success',$errors?'Some provider checks failed. Saved readings remain available.':'Provider checks completed. Checks are limited to once per minute.');Url::redirect('utility-outages?organization_id='.$org);
 }
 public function manual():void
 {
  Csrf::verify();$org=$this->requiredOrg();$pdo=Database::connection();$id=(int)Request::input('id');
  if($id){$q=$pdo->prepare('UPDATE utility_manual_observations SET resolved_at=NOW(),updated_by=?,updated_at=NOW() WHERE id=? AND organization_id=? AND resolved_at IS NULL');$q->execute([Auth::user()['id'],$id,$org]);if(!$q->rowCount())throw new HttpException(404,'Open observation not found.');}
  else{
   $title=trim((string)Request::input('title'));$source=trim((string)Request::input('source_name'));$lat=Request::input('latitude');$lon=Request::input('longitude');$out=trim((string)Request::input('customers_out',''));$notes=trim((string)Request::input('notes',''));
   $observed=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',(string)Request::input('observed_at'));$expires=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',(string)Request::input('expires_at'));
   if($title===''||$source===''||strlen($title)>190||strlen($source)>190||strlen($notes)>10000||!is_numeric($lat)||!is_numeric($lon)||!is_finite((float)$lat)||!is_finite((float)$lon)||abs((float)$lat)>90||abs((float)$lon)>180||((float)$lat===0.0&&(float)$lon===0.0)||($out!==''&&!preg_match('/^\d{1,9}$/D',$out))||!$observed||!$expires||$observed->format('Y-m-d\TH:i')!==Request::input('observed_at')||$expires->format('Y-m-d\TH:i')!==Request::input('expires_at')||$observed->getTimestamp()>time()+300||$expires<=$observed||$expires->getTimestamp()>time()+30*86400)throw new HttpException(422,'Enter a title, source, valid location and dates. Expiry must follow the observation and be within 30 days.');
   $pdo->prepare('INSERT INTO utility_manual_observations(organization_id,title,source_name,customers_out,latitude,longitude,observed_at,expires_at,notes,entered_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$org,$title,$source,$out===''?null:(int)$out,$lat,$lon,$observed->format('Y-m-d H:i:s'),$expires->format('Y-m-d H:i:s'),$notes,Auth::user()['id'],Auth::user()['id']]);$id=(int)$pdo->lastInsertId();
  }
  Audit::log('utility.manual_saved','utility_observation',$id,['organization_id'=>$org]);Url::redirect('utility-outages?organization_id='.$org);
 }
 public function export():void
 {
  $org=$this->requiredOrg();header('Content-Type: application/json; charset=utf-8');header('Cache-Control: private, no-store');header('Content-Disposition: attachment; filename="utility-outage-snapshot.json"');echo json_encode(['agency_id'=>$org,'captured_at'=>date(DATE_ATOM),'coverage'=>'Selected providers only; manual observations are separate.',...Store::summary($org)],JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);exit;
 }
 public function deleteManual():void
 {
  Csrf::verify();$org=$this->requiredOrg();if(Request::input('confirmation')!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove this observation.');
  $id=(int)Request::input('id');$q=Database::connection()->prepare('DELETE FROM utility_manual_observations WHERE id=? AND organization_id=?');$q->execute([$id,$org]);if(!$q->rowCount())throw new HttpException(404,'Observation not found.');
  Audit::log('utility.manual_deleted','utility_observation',$id,['organization_id'=>$org]);Url::redirect('utility-outages?organization_id='.$org);
 }
}
