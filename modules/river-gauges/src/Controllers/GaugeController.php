<?php
declare(strict_types=1);
namespace Modules\RiverGauges\Controllers;
use App\Core\{AgencyScope,Audit,Auth,Config,Csrf,Database,HttpException,ModuleRegistry,Request,Scheduler,SecretBox,Session,Settings,SingleAgencyMode,Url,View};
use Modules\RiverGauges\UsgsClient;
final class GaugeController
{
 private const TOLTHAWK_SETTING='river_gauges.tolthawk_auglaize_camera.';

 public function __construct(){ModuleRegistry::requireActive('river-gauges');}
 private function scope(string $mode='view'):array
 {
  if(Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled())return ['1=1',[]];$ids=Auth::isSystemAdmin()?[\App\Core\SingleAgencyMode::organizationId()]:AgencyScope::organizationIds(null,$mode);$ids=array_values(array_filter($ids,static fn(int $id):bool=>$id>0));return $ids?['s.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')',$ids]:['1=0',[]];
 }
 private function station():array
 {
  [$where,$params]=$this->scope('update');$q=Database::connection()->prepare('SELECT s.*,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id WHERE s.id=? AND '.$where);$q->execute([(int)Request::input('station_id'),...$params]);$station=$q->fetch();if(!$station)throw new HttpException(404,'Gauge not found.');return $station;
 }
 public function index():void{$this->display(false);}
 public function detail():void{$this->display(true);}
 private function saveToltHawk():never
 {
  Auth::requirePermission('river_gauges.configure');
  Csrf::verify();
  $agency=SingleAgencyMode::organizationId();
  if($agency<1||!Auth::isSystemAdmin())throw new HttpException(403,'ToltHawk settings require administrator access to the configured agency.');
  $enabled=Request::input('enabled')==='1';
  Settings::set(self::TOLTHAWK_SETTING.$agency,$enabled?'1':'0',(int)Auth::user()['id']);
  Audit::log('river_gauge.tolthawk_reference_saved','organization',$agency,['enabled'=>$enabled]);
  Session::flash('success',$enabled?'ToltHawk reference shown in River gauges.':'ToltHawk reference hidden from River gauges.');
  Url::redirect('admin/river-gauges');
 }
 public function settingsIndex():void
 {
  [$where,$params]=$this->scope('update');$q=Database::connection()->prepare('SELECT s.id,s.name,s.usgs_id,s.reference_description,o.id organization_id,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id WHERE '.$where.' ORDER BY o.name,s.name LIMIT 250');$q->execute($params);$stations=$q->fetchAll();View::renderModule('river-gauges','settings-index',compact('stations'));
 }
 public function configure():void
 {
   $station=$this->station();$pdo=Database::connection();$stationId=(int)$station['id'];$batch=\Modules\RiverGauges\AlertStatus::forStations([$stationId]);$readings=[$stationId=>$batch['readings'][$stationId]??[]];$alertRules=[$stationId=>$batch['rules'][$stationId]??[]];$alertStatuses=[$stationId=>\Modules\RiverGauges\AlertStatus::evaluate($station,$readings[$stationId],$alertRules[$stationId])];$q=$pdo->prepare('SELECT * FROM river_gauge_alert_events WHERE station_id=? ORDER BY id DESC LIMIT 20');$q->execute([$stationId]);$alertHistory=[$stationId=>$q->fetchAll()];$incidentOptions=[];foreach(['types'=>'incident_types','statuses'=>'incident_statuses','priorities'=>'incident_priorities'] as $key=>$table)$incidentOptions[$key]=$pdo->query('SELECT id,name FROM '.$table.' WHERE is_active=1'.($key==='statuses'?' AND is_closed=0':'').' ORDER BY id')->fetchAll();$gaugeSnapshots=\Modules\RiverGauges\Snapshots::choices($stationId);View::renderModule('river-gauges','settings',compact('station','readings','alertRules','alertStatuses','alertHistory','incidentOptions','gaugeSnapshots','stationId'));
 }
 public function administration(?array $discovery=null):void
 {
  if(!Auth::can('river_gauges.manage')&&!(Auth::isSystemAdmin()&&Auth::can('river_gauges.configure')))throw new HttpException(403,'River gauge management permission is required.');
  $ids=AgencyScope::organizationIds(null,'update');$pdo=Database::connection();$organizations=Auth::isSystemAdmin()?\App\Core\SingleAgencyMode::organizations():($ids?$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 AND id IN ('.implode(',',array_map('intval',$ids)).') ORDER BY name')->fetchAll():[]);
  $job=$pdo->query("SELECT * FROM scheduled_jobs WHERE job_key='river_gauge_poll'")->fetch();$hasKey=Settings::get('river_gauges.api_key','')!=='';
  $configuredAgency=SingleAgencyMode::organizationId();
  $showToltHawk=$configuredAgency>0&&Settings::get(self::TOLTHAWK_SETTING.$configuredAgency)==='1';
  View::renderModule('river-gauges','admin',compact('organizations','job','hasKey','discovery','configuredAgency','showToltHawk'));
 }
 public function discover():void
 {
  Auth::requirePermission('river_gauges.manage');Csrf::verify();$this->administration((new UsgsClient())->discover((string)Request::input('usgs_id')));
 }
 private function display(bool $single):void
 {
  [$where,$params]=$this->scope();if($single){$where.=' AND s.id=?';$params[]=(int)Request::input('station_id');}$pdo=Database::connection();$q=$pdo->prepare('SELECT s.*,o.name agency_name FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id WHERE '.$where.' ORDER BY s.name LIMIT 100');$q->execute($params);$stations=$q->fetchAll();$snapshotIncidents=[];$gaugeSnapshots=[];if($single&&Auth::can('incidents.update')){[$scopeSql,$scopeArgs]=AgencyScope::incidentSql('i');[$restrictedSql,$restrictedArgs]=AgencyScope::restrictionSql('i');$q=$pdo->prepare('SELECT i.id,i.incident_number,i.name FROM incidents i WHERE i.voided_at IS NULL AND '.$scopeSql.' AND '.$restrictedSql.' ORDER BY i.id DESC LIMIT 100');$q->execute([...$scopeArgs,...$restrictedArgs]);$snapshotIncidents=array_values(array_filter($q->fetchAll(),static fn($i)=>AgencyScope::incidentCan((int)$i['id'],'collaborate')));}$incidentOptions=[];if($single)foreach(['types'=>'incident_types','statuses'=>'incident_statuses','priorities'=>'incident_priorities'] as $key=>$table)$incidentOptions[$key]=$pdo->query('SELECT id,name FROM '.$table.' WHERE is_active=1'.($key==='statuses'?' AND is_closed=0':'').' ORDER BY id')->fetchAll();$alertHistory=[];$alertRules=[];$alertStatuses=[];if($single&&!$stations)throw new HttpException(404,'Gauge not found.');$readings=[];
  $hours=(int)Request::input('hours',72);if(!in_array($hours,[24,72,168],true))$hours=72;$graphEnd=time();$graphStart=$graphEnd-$hours*3600;$historyDate=trim((string)Request::input('history_date',''));if($historyDate!==''){$day=\DateTimeImmutable::createFromFormat('!Y-m-d',$historyDate,new \DateTimeZone((string)Config::get('app.timezone','America/New_York')));if(!$day||$day->format('Y-m-d')!==$historyDate||$day->getTimestamp()>time())throw new HttpException(422,'Choose a valid date that is not in the future.');$graphStart=$day->getTimestamp();$graphEnd=min(time(),$day->modify('+'.$hours.' hours')->getTimestamp());}$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));$start=(new \DateTimeImmutable('@'.$graphStart))->setTimezone($zone)->format('Y-m-d H:i:s');$end=(new \DateTimeImmutable('@'.$graphEnd))->setTimezone($zone)->format('Y-m-d H:i:s');$graphs=[];$graphLimited=[];
  $gaugeStatusBatch=\Modules\RiverGauges\AlertStatus::forStations(array_column($stations,'id'));
  foreach($stations as $station){$readings[$station['id']]=$gaugeStatusBatch['readings'][(int)$station['id']];$alertRules[$station['id']]=$gaugeStatusBatch['rules'][(int)$station['id']];$alertStatuses[$station['id']]=\Modules\RiverGauges\AlertStatus::evaluate($station,$readings[$station['id']],$alertRules[$station['id']]);if(!$single)continue;$gaugeSnapshots=\Modules\RiverGauges\Snapshots::choices((int)$station['id']);$q=$pdo->prepare('SELECT * FROM river_gauge_alert_events WHERE station_id=? ORDER BY id DESC LIMIT 20');$q->execute([$station['id']]);$alertHistory[$station['id']]=$q->fetchAll();$q=$pdo->prepare('SELECT r.* FROM river_gauge_readings r WHERE station_id=? AND observed_at BETWEEN ? AND ? ORDER BY observed_at DESC,id DESC LIMIT 1001');$q->execute([$station['id'],$start,$end]);$history=$q->fetchAll();$graphLimited[$station['id']]=count($history)>1000;$graphs[$station['id']]=\Modules\RiverGauges\ReadingGraph::groups(array_slice($history,0,1000));}
  $ids=AgencyScope::organizationIds(null,'update');$organizations=Auth::isSystemAdmin()?\App\Core\SingleAgencyMode::organizations():($ids?$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 AND id IN ('.implode(',',array_map('intval',$ids)).') ORDER BY name')->fetchAll():[]);
  $job=$pdo->query("SELECT * FROM scheduled_jobs WHERE job_key='river_gauge_poll'")->fetch();$hasKey=Settings::get('river_gauges.api_key','')!=='';
  $configuredAgency=SingleAgencyMode::organizationId();
  $showToltHawk=!$single&&$configuredAgency>0
   &&(Auth::isSystemAdmin()||in_array($configuredAgency,AgencyScope::organizationIds(null,'view'),true))
   &&Settings::get(self::TOLTHAWK_SETTING.$configuredAgency)==='1';
  View::renderModule('river-gauges',$single?'detail':'index',compact('snapshotIncidents','gaugeSnapshots','incidentOptions','alertHistory','alertRules','alertStatuses','stations','readings','organizations','job','hasKey','hours','graphStart','graphEnd','graphs','graphLimited','historyDate','showToltHawk'));
 }
 public function history():void
 {
  Csrf::verify();$station=$this->station();if(!$station['usgs_id'])throw new HttpException(422,'Historical USGS readings require a USGS station.');
  $raw=(string)Request::input('history_date');$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));$day=\DateTimeImmutable::createFromFormat('!Y-m-d',$raw,$zone);
  if(!$day||$day->format('Y-m-d')!==$raw||$day->getTimestamp()>time())throw new HttpException(422,'Choose a valid date that is not in the future.');
  $end=$day->modify('+1 day');if($end->getTimestamp()>time())$end=new \DateTimeImmutable('now',$zone);
  $interval=$day->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z').'/'.$end->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s\Z');$features=[];
  $discovery=(new UsgsClient())->discover($station['usgs_id']);$codes=array_values(array_unique(array_column(array_filter($discovery['measurements'],static fn($m)=>$m['supported']),'code')));if(!$codes)throw new HttpException(422,'This station has no supported continuous water measurements. Review Discover station in River gauge administration.');
  foreach($codes as $code)$features=array_merge($features,(new UsgsClient())->request('continuous',['monitoring_location_id'=>$station['usgs_id'],'parameter_code'=>$code,'datetime'=>$interval]));
  $counts=(new \Modules\RiverGauges\ReadingIngest())->save($station,$features,$day->getTimestamp(),$end->getTimestamp());
  Audit::log('river_gauge.history_import','river_gauge',(int)$station['id'],['date'=>$raw,...$counts]);Session::flash('success','Historical USGS import: '.\Modules\RiverGauges\ReadingIngest::summary($counts));Url::redirect('river-gauges/view?station_id='.(int)$station['id'].'&hours=24&history_date='.rawurlencode($raw));
 }
 public function check():void
 {
  Auth::requirePermission('river_gauges.manage');Csrf::verify();$station=$this->station();$counts=(new \Modules\RiverGauges\Poller())->refreshDetailed($station);Audit::log('river_gauge.checked','river_gauge',(int)$station['id'],$counts);Session::flash('success','USGS check complete. '.\Modules\RiverGauges\ReadingIngest::summary($counts));Url::redirect('river-gauges/view?station_id='.(int)$station['id']);
 }
 public function add():void
 {
  Csrf::verify();$org=(int)Request::input('organization_id');if(!AgencyScope::ownsOrganization($org,'update'))throw new HttpException(403,'Choose an agency you can manage.');$q=Database::connection()->prepare('SELECT 1 FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active agency.');
  $name=trim((string)Request::input('name'));$reference=trim((string)Request::input('reference'));$raw=trim((string)Request::input('usgs_id'));$id=$raw===''?null:UsgsClient::stationId($raw);$lat=null;$lon=null;
  if($id){$discovery=(new UsgsClient())->discover($id);$match=$discovery['station'];$name=(string)$match['properties']['monitoring_location_name'];$coordinates=$match['geometry']['coordinates']??[];if(count($coordinates)>=2&&is_numeric($coordinates[0])&&is_numeric($coordinates[1])&&abs((float)$coordinates[0])<=180&&abs((float)$coordinates[1])<=90){$lon=$coordinates[0];$lat=$coordinates[1];}}
  if($name===''||mb_strlen($name)>190||$reference===''||mb_strlen($reference)>500)throw new HttpException(422,'Enter a gauge name and its measurement reference (up to 500 characters).');
  $pdo=Database::connection();$pdo->prepare('INSERT INTO river_gauge_stations(organization_id,name,usgs_id,latitude,longitude,reference_description,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$org,$name,$id,$lat,$lon,$reference]);Audit::log('river_gauge.created','river_gauge',(int)$pdo->lastInsertId(),['organization_id'=>$org]);Session::flash('success',$id?'Gauge added. Station measurements were discovered. Supported continuous water measurements will be imported when checked. Use Discover station to review the full list.':'Local gauge added for manual observations.');Url::redirect('admin/river-gauges');
 }
 public function saveAlert():void
 {
  Auth::requirePermission('river_gauges.manage');Csrf::verify();$station=$this->station();$pdo=Database::connection();$id=(int)Request::input('id');
  if($id){$q=$pdo->prepare('SELECT id FROM river_gauge_alert_rules WHERE id=? AND station_id=?');$q->execute([$id,$station['id']]);if(!$q->fetchColumn())throw new HttpException(404,'Alert level not found.');}
  $name=trim((string)Request::input('name'));$severity=(string)Request::input('severity');$direction=(string)Request::input('direction');$minutes=(int)Request::input('stale_minutes');
  if($name===''||mb_strlen($name)>100||!isset(\Modules\RiverGauges\AlertStatus::LEVELS[$severity])||!in_array($direction,['above','below'],true)||$minutes<1||$minutes>10080)throw new HttpException(422,'Enter a name, alert level, direction, and reading age between 1 and 10,080 minutes.');
  try{$measurement=json_decode((string)Request::input('measurement'),true,8,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new HttpException(422,'Choose a measurement.');}
  if(!is_array($measurement)||count($measurement)!==3||!is_string($measurement[0]??null)||!is_string($measurement[1]??null)||!is_string($measurement[2]??null))throw new HttpException(422,'Choose a valid measurement.');[$code,$series,$unit]=$measurement;
  $valid=false;foreach(\Modules\RiverGauges\AlertStatus::latest((int)$station['id']) as $r)if($r['parameter_code']===$code&&($station['usgs_id']?$r['series_id']===$series:$series==='')&&$r['unit']===$unit&&$r['source']===($station['usgs_id']?'USGS':'Manual'))$valid=true;
  if(!$station['usgs_id']&&$code==='00065'&&$series===''&&in_array($unit,['ft','m','in'],true))$valid=true;
  if(!$valid)throw new HttpException(422,'Import a reading first, then choose that measurement and reference.');
  $value=\Modules\RiverGauges\ManualReading::value(trim((string)Request::input('threshold_value')),$unit==='ft'?'ft':($unit==='in'?'in':'m'),trim((string)Request::input('additional_inches','')));
  if($unit!=='ft'&&trim((string)Request::input('additional_inches',''))!=='')throw new HttpException(422,'Leave Additional inches blank unless the measurement uses ft.');
  $externalInput=Request::input('external_emails','');if(!is_string($externalInput))throw new HttpException(422,'Enter outside email addresses as plain text.');$external=\Modules\RiverGauges\ExternalRecipients::parse($externalInput);$email=Request::input('email_enabled')==='1';$automatic=Request::input('incident_enabled')==='1';$type=$status=$priority=null;
  if($automatic){if(!\Modules\RiverGauges\AlertActions::canCreate((int)Auth::user()['id'],(int)$station['organization_id']))throw new HttpException(403,'Incident creation permission for this agency is required.');foreach(['incident_type_id'=>'incident_types','incident_status_id'=>'incident_statuses','incident_priority_id'=>'incident_priorities'] as $key=>$table){$q=$pdo->prepare('SELECT id FROM '.$table.' WHERE id=? AND is_active=1'.($table==='incident_statuses'?' AND is_closed=0':''));$q->execute([(int)Request::input($key)]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active incident type, open status and priority.');}$type=(int)Request::input('incident_type_id');$status=(int)Request::input('incident_status_id');$priority=(int)Request::input('incident_priority_id');}
  $pdo->beginTransaction();try{
  $lock=$pdo->prepare('SELECT id FROM river_gauge_stations WHERE id=? FOR UPDATE');$lock->execute([$station['id']]);if(!$lock->fetchColumn())throw new HttpException(404,'Gauge no longer exists.');
  $args=[$name,$severity,$direction,$code,$series,$unit,$value,$minutes,(int)(Request::input('enabled')==='1')];
  if($id)$pdo->prepare('UPDATE river_gauge_alert_rules SET name=?,severity=?,direction=?,parameter_code=?,series_id=?,unit=?,threshold_value=?,stale_minutes=?,is_enabled=?,updated_at=NOW() WHERE id=? AND station_id=?')->execute([...$args,$id,$station['id']]);
  else{$q=$pdo->prepare('SELECT COUNT(*) FROM river_gauge_alert_rules WHERE station_id=?');$q->execute([$station['id']]);if((int)$q->fetchColumn()>=20)throw new HttpException(422,'This gauge already has 20 alert levels. Edit or delete an existing level.');$pdo->prepare('INSERT INTO river_gauge_alert_rules(name,severity,direction,parameter_code,series_id,unit,threshold_value,stale_minutes,is_enabled,updated_at,station_id) VALUES(?,?,?,?,?,?,?,?,?,NOW(),?)')->execute([...$args,$station['id']]);$id=(int)$pdo->lastInsertId();}
  $pdo->prepare('INSERT INTO river_gauge_alert_actions(rule_id,email_enabled,incident_enabled,incident_type_id,incident_status_id,incident_priority_id,configured_by) VALUES(?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE email_enabled=VALUES(email_enabled),incident_enabled=VALUES(incident_enabled),incident_type_id=VALUES(incident_type_id),incident_status_id=VALUES(incident_status_id),incident_priority_id=VALUES(incident_priority_id),configured_by=VALUES(configured_by)')->execute([$id,(int)$email,(int)$automatic,$type,$status,$priority,(int)Auth::user()['id']]);
  \Modules\RiverGauges\ExternalRecipients::save($id,$external);
  $pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Audit::log('river_gauge.alert_saved','river_gauge_alert_rule',$id,['station_id'=>(int)$station['id'],'external_recipient_count'=>count($external),'email_enabled'=>$email,'incident_enabled'=>$automatic]);Session::flash('success','Gauge alert level saved. Actions are evaluated on the next current reading or USGS check. Subscribers must enable River gauge alerts in their email preferences.');Url::redirect('agency-admin/weather/river-gauges/manage?station_id='.(int)$station['id']);
 }
 public function deleteAlert():void
 {
  Auth::requirePermission('river_gauges.manage');Csrf::verify();$station=$this->station();$id=(int)Request::input('id');$q=Database::connection()->prepare('DELETE FROM river_gauge_alert_rules WHERE id=? AND station_id=?');$q->execute([$id,$station['id']]);if(!$q->rowCount())throw new HttpException(404,'Alert level not found.');Audit::log('river_gauge.alert_deleted','river_gauge_alert_rule',$id,['station_id'=>(int)$station['id']]);Session::flash('success','Alert level and its alert history deleted. Gauge readings and created incidents remain.');Url::redirect('agency-admin/weather/river-gauges/manage?station_id='.(int)$station['id']);
 }
 public function manual():void
 {
  Csrf::verify();$station=$this->station();if(!empty($station['usgs_id']))throw new HttpException(422,'USGS gauges use imported observations only. Add a separate local gauge to enter manual readings.');$value=trim((string)Request::input('value'));$unit=(string)Request::input('unit');$observer=trim((string)Request::input('observer'));$notes=trim((string)Request::input('notes'));$raw=(string)Request::input('observed_at');$zone=new \DateTimeZone((string)Config::get('app.timezone','America/New_York'));$time=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$raw,$zone);
  $value=\Modules\RiverGauges\ManualReading::value($value,$unit,trim((string)Request::input('additional_inches','')));
  if(!$time||$time->format('Y-m-d\TH:i')!==$raw||$time->getTimestamp()>time()+300)throw new HttpException(422,'Enter a valid observation time that is not in the future.');
  if($observer===''||mb_strlen($observer)>190||mb_strlen($notes)>4000)throw new HttpException(422,'Enter the observer name; notes may contain up to 4,000 characters.');
  $pdo=Database::connection();$pdo->prepare("INSERT INTO river_gauge_readings(station_id,source,parameter_code,series_id,value_text,unit,observed_at,fetched_at,quality,observer_name,entered_by,notes) VALUES(?,'Manual','00065',?,?,?,?,NOW(),'Observer reported',?,?,?)")->execute([$station['id'],bin2hex(random_bytes(12)),$value,$unit,$time->format('Y-m-d H:i:s'),$observer,(int)Auth::user()['id'],$notes]);Audit::log('river_gauge.manual_report','river_gauge_reading',(int)$pdo->lastInsertId(),['station_id'=>$station['id']]);\Modules\RiverGauges\AlertActions::process((int)$station['id']);Session::flash('success','Manual observation saved. It does not replace USGS readings.');Url::redirect('river-gauges/view?station_id='.(int)$station['id']);
 }
 public function delete():void
 {
  Csrf::verify();$station=$this->station();if(Request::input('confirmation')!=='DELETE')throw new HttpException(422,'Type DELETE to remove this gauge and its readings.');Database::connection()->prepare('DELETE FROM river_gauge_stations WHERE id=?')->execute([$station['id']]);Audit::log('river_gauge.deleted','river_gauge',(int)$station['id'],['organization_id'=>$station['organization_id']]);Session::flash('success','Gauge and its readings deleted.');Url::redirect('river-gauges');
 }
 public function settings():void
 {
  if(Request::input('source')==='tolthawk')$this->saveToltHawk();
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Provider settings require Site Administrator access.');$key=trim((string)Request::input('api_key'));if($key!==''&&!preg_match('/^[A-Za-z0-9_-]{20,100}$/',$key))throw new HttpException(422,'Enter a valid api.data.gov key.');if($key!=='')Settings::set('river_gauges.api_key',SecretBox::encrypt($key,'usgs-api-key'),(int)Auth::user()['id']);if(Request::input('clear_key')==='1')Settings::set('river_gauges.api_key','',(int)Auth::user()['id']);
  $enabled=Request::input('enabled')==='1';if(\App\Core\SingleAgencyMode::enabled()){Scheduler::syncSingleAgencyMonitoring('river_gauge_poll',$enabled,\App\Core\SingleAgencyMode::organizationId(),Request::input('pseudo')==='1');}else Database::connection()->prepare("UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?,NOW(),NULL),updated_at=NOW() WHERE job_key='river_gauge_poll'")->execute([(int)$enabled,(int)(Request::input('pseudo')==='1'),(int)$enabled]);Audit::log('river_gauge.settings','settings',null,['polling'=>$enabled]);Session::flash('success','USGS settings saved.');Url::redirect('admin/river-gauges');
 }
 public function run():void
 {
  Csrf::verify();if(!Auth::isSystemAdmin())throw new HttpException(403,'Shared polling requires Site Administrator access.');$result=Scheduler::run('river_gauge_poll','manual',(int)Auth::user()['id']);Session::flash($result['status']==='success'?'success':'error',$result['message']);Url::redirect('admin/river-gauges');
 }
}
