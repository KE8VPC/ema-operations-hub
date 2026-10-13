<?php
declare(strict_types=1);
namespace Modules\RiverGauges;

use App\Core\{Database,EmailManager,EventBus,HttpException,IncidentSharing,ModuleRegistry,OperationalNotifications,Url,View};

/** Persist crossings and their actions together under a station row lock. */
final class AlertActions
{
 public static function process(int $stationId):void
 {
  ModuleRegistry::requireActive('river-gauges');
  $pdo=Database::connection();$pdo->beginTransaction();
  try{
   $q=$pdo->prepare('SELECT s.* FROM river_gauge_stations s JOIN organizations o ON o.id=s.organization_id AND o.is_active=1 WHERE s.id=? AND s.is_enabled=1 FOR UPDATE');$q->execute([$stationId]);$station=$q->fetch();
   if(!$station||!\App\Core\AgencyModules::allows('river-gauges',(int)$station['organization_id'])){$pdo->commit();return;}
   $readings=AlertStatus::latest($stationId);
   foreach(AlertStatus::rules($stationId) as $rule){
    if(!$rule['is_enabled'])continue;
    $result=AlertStatus::evaluate($station,$readings,[$rule]);$item=$result['rules'][0]??null;
    if(!$item||$item['state']!=='current')continue;
    $reading=null;foreach($readings as $r)if($r['parameter_code']===$rule['parameter_code']&&$r['unit']===$rule['unit']&&$r['source']===($station['usgs_id']?'USGS':'Manual')&&(!$station['usgs_id']||$r['series_id']===$rule['series_id'])){$reading=$r;break;}
    if(!$reading)continue;
    $q=$pdo->prepare('SELECT * FROM river_gauge_alert_state WHERE rule_id=?');$q->execute([$rule['id']]);$state=$q->fetch();
    // Corrections to the same observation cannot fabricate another crossing.
    if($state&&($reading['observed_at']<$state['last_observed_at']||($reading['observed_at']===$state['last_observed_at']&&(int)$reading['id']<=(int)$state['last_reading_id'])))continue;
    $triggered=(bool)$item['triggered'];$event=$state['event_id']??null;
    if($triggered&&(!$state||!$state['is_triggered'])){
     $pdo->prepare('INSERT INTO river_gauge_alert_events(rule_id,station_id,level_name,severity,value_text,unit,observed_at,created_at) VALUES(?,?,?,?,?,?,?,NOW())')->execute([$rule['id'],$stationId,$rule['name'],$rule['severity'],$reading['value_text'],$reading['unit'],$reading['observed_at']]);$event=(int)$pdo->lastInsertId();
     $incident=null;
     if(!empty($rule['incident_enabled'])&&\App\Core\IncidentAvailability::forAgency((int)$station['organization_id']))$incident=self::incident($station,$rule,$reading,$event);
     if(!empty($rule['email_enabled']))self::notify($station,$rule,$reading,$event,$incident);
     self::notifyOutside($station,$rule,$reading,$event);
     EventBus::publish('river_gauge.alert_triggered','river_gauge',$stationId,(int)$station['organization_id'],['alert_event_id'=>$event,'level_name'=>$rule['name'],'severity'=>$rule['severity'],'incident_id'=>$incident]);
    }elseif(!$triggered&&$state&&!empty($state['is_triggered'])&&$event){
     $pdo->prepare('UPDATE river_gauge_alert_events SET recovered_at=? WHERE id=?')->execute([$reading['observed_at'],$event]);
     EventBus::publish('river_gauge.alert_recovered','river_gauge',$stationId,(int)$station['organization_id'],['alert_event_id'=>(int)$event]);
     $event=null;
    }
    $pdo->prepare('INSERT INTO river_gauge_alert_state(rule_id,last_observed_at,last_reading_id,is_triggered,event_id) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE last_observed_at=VALUES(last_observed_at),last_reading_id=VALUES(last_reading_id),is_triggered=VALUES(is_triggered),event_id=VALUES(event_id)')->execute([$rule['id'],$reading['observed_at'],$reading['id'],(int)$triggered,$event]);
   }
   $pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }

 public static function canCreate(int $user,int $organization):bool
 {
  if(!\App\Core\IncidentAvailability::forAgency($organization))return false;
  if(\App\Core\AgencyWorkspace::ready()){$sql=\App\Core\AgencyWorkspace::permissionSql('u.id','o.id','incidents.create').' AND '.\App\Core\AgencyWorkspace::permissionSql('u.id','o.id','river_gauges.manage');$q=Database::connection()->prepare("SELECT 1 FROM users u JOIN organizations o ON o.id=? AND o.is_active=1 AND o.can_own_incidents=1 WHERE u.id=? AND u.is_active=1 AND $sql AND (EXISTS(SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=u.id AND r.slug='system-admin') OR EXISTS(SELECT 1 FROM user_organizations m WHERE m.user_id=u.id AND m.organization_id=o.id AND m.is_active=1 AND m.can_create_incidents=1 AND m.can_update_incidents=1))");$q->execute([$organization,$user]);return (bool)$q->fetchColumn();}
  $q=Database::connection()->prepare("SELECT 1 FROM users u JOIN organizations o ON o.id=? AND o.is_active=1 AND o.can_own_incidents=1 WHERE u.id=? AND u.is_active=1 AND (EXISTS(SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=u.id AND r.slug='system-admin') OR ((SELECT COUNT(DISTINCT p.slug) FROM user_roles ur JOIN role_permissions rp ON rp.role_id=ur.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=u.id AND p.slug IN ('incidents.create','river_gauges.manage'))=2 AND EXISTS(SELECT 1 FROM user_organizations m WHERE m.user_id=u.id AND m.organization_id=o.id AND m.is_active=1 AND m.can_create_incidents=1 AND m.can_update_incidents=1)))");$q->execute([$organization,$user]);return (bool)$q->fetchColumn();
 }

 private static function incident(array $station,array $rule,array $reading,int $event):int
 {
  $pdo=Database::connection();$user=(int)$rule['configured_by'];$org=(int)$station['organization_id'];
  if(!self::canCreate($user,$org))throw new HttpException(422,'The user who enabled gauge incident creation no longer has permission. Edit this alert level and save it with an authorized account.');
  foreach(['incident_types'=>'incident_type_id','incident_statuses'=>'incident_status_id','incident_priorities'=>'incident_priority_id'] as $table=>$key){$q=$pdo->prepare('SELECT id FROM '.$table.' WHERE id=? AND is_active=1'.($table==='incident_statuses'?' AND is_closed=0':''));$q->execute([$rule[$key]]);if(!$q->fetchColumn())throw new HttpException(422,'Gauge incident settings need an active type, open status and priority. Edit this alert level.');}
  $name=mb_substr($station['name'].' - '.$rule['name'],0,190);$description=self::description($station,$rule,$reading);
  $pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,location_description,latitude,longitude,is_restricted,record_classification,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,0,'Operational',?,?,?, ?,NOW(),NOW())")->execute([$org,'PENDING-'.bin2hex(random_bytes(8)),$name,$rule['incident_type_id'],$rule['incident_status_id'],$rule['incident_priority_id'],$description,mb_substr($station['reference_description'],0,255),$station['latitude'],$station['longitude'],$reading['observed_at'],$reading['observed_at'],$user,$user]);$id=(int)$pdo->lastInsertId();$number='INC-'.date('Y').'-'.str_pad((string)$id,5,'0',STR_PAD_LEFT);
  $pdo->prepare('UPDATE incidents SET incident_number=? WHERE id=?')->execute([$number,$id]);$pdo->prepare('UPDATE river_gauge_alert_events SET incident_id=? WHERE id=?')->execute([$id,$event]);
  Snapshots::capture((int)$station['id'],$id,mb_substr('Alert: '.$rule['name'],0,190),'Automatically captured when this gauge alert created the incident. Includes the saved 72-hour graph.',$user,true,72);
  IncidentSharing::applyAutomatic($id,$org,false,$user,'river-gauges');
  EventBus::publish('incident.created','incident',$id,$org,['incident_number'=>$number,'name'=>$name,'source'=>'river_gauge','alert_event_id'=>$event,'station_id'=>(int)$station['id']]);
  OperationalNotifications::incidentCreated($id,$org,$number,$name,false,$user);
  return $id;
 }

 private static function description(array $station,array $rule,array $reading):string
 {
  return 'Automatically entered from a '.($station['usgs_id']?'USGS':'manual').' gauge observation.' ."\nGauge: {$station['name']}\nAlert: {$rule['name']} ({$rule['severity']})\nReading: {$reading['value_text']} {$reading['unit']}\nObserved: {$reading['observed_at']}\nThreshold: ".($rule['direction']==='above'?'at or above ':'at or below ').$rule['threshold_value'].' '.$rule['unit']."\nMeasurement: ".Measurements::label($rule['parameter_code'])."\nReference: {$station['reference_description']}\nLocal monitoring level; verify conditions before operational decisions.";
 }

 private static function notifyOutside(array $station,array $rule,array $reading,int $event):void
 {
  $pdo=Database::connection();$account=$pdo->prepare('SELECT 1 FROM users WHERE email=? LIMIT 1');
  $context=['gauge_name'=>$station['name'],'level_name'=>$rule['name'],'severity'=>ucfirst($rule['severity']),'threshold'=>($rule['direction']==='above'?'at or above ':'at or below ').$rule['threshold_value'].' '.$rule['unit'],'measurement'=>Measurements::label($rule['parameter_code']),'reference'=>$station['reference_description'],'reading'=>$reading['value_text'].' '.$reading['unit'],'observed_at'=>$reading['observed_at']];
  foreach(ExternalRecipients::forRule((int)$rule['id']) as $email){
   // If this contact later joins OPSHUB, their account preferences take over.
   $account->execute([$email]);if($account->fetchColumn())continue;
   $text=self::description($station,$rule,$reading);
   EmailManager::queue(null,$email,'Outside contact','Gauge alert: '.$station['name'].' - '.$rule['name'],$text,'<p>'.nl2br(View::e($text)).'</p>','river_alert_external','river-alert-external-'.$event.'-'.hash('sha256',$email),$context);
  }
 }

 private static function notify(array $station,array $rule,array $reading,int $event,?int $incident):void
 {
  $pdo=Database::connection();$q=$pdo->prepare("SELECT DISTINCT u.id,u.name,u.email FROM users u WHERE u.is_active=1 AND u.email_verified_at IS NOT NULL AND ".\App\Core\AgencyWorkspace::permissionSql('u.id',(string)(int)$station['organization_id'],'river_gauges.view')." AND (EXISTS(SELECT 1 FROM user_organizations m WHERE m.user_id=u.id AND m.organization_id=? AND m.is_active=1 AND m.can_view_incidents=1) OR EXISTS(SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=u.id AND r.slug='system-admin'))");$q->execute([$station['organization_id']]);$url=Url::to('river-gauges/view?station_id='.(int)$station['id']);$body=self::description($station,$rule,$reading);
  if($incident)$body.="\nAn incident was created for the gauge's agency. Open the gauge's alert history to view it.";
  foreach($q->fetchAll() as $recipient)EmailManager::queue((int)$recipient['id'],$recipient['email'],$recipient['name'],'Gauge alert: '.$station['name'].' - '.$rule['name'],$body."\n\n".$url,'<p>'.nl2br(View::e($body)).'</p><p><a href="'.View::e($url).'">Open gauge</a></p>','river_alert','river-alert-'.$event.'-'.$recipient['id'],['gauge_name'=>$station['name'],'level_name'=>$rule['name'],'severity'=>ucfirst($rule['severity']),'threshold'=>($rule['direction']==='above'?'at or above ':'at or below ').$rule['threshold_value'].' '.$rule['unit'],'measurement'=>Measurements::label($rule['parameter_code']),'reference'=>$station['reference_description'],'reading'=>$reading['value_text'].' '.$reading['unit'],'observed_at'=>$reading['observed_at'],'url'=>$url,'link_label'=>'Open gauge']);
 }
}
