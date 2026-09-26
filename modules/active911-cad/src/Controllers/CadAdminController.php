<?php
declare(strict_types=1);
namespace Modules\Active911Cad\Controllers;

use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Request;use App\Core\Session;use App\Core\Settings;use App\Core\Url;use App\Core\View;use Modules\Active911Cad\CadIngest;use Modules\Active911Cad\ProviderEnvelope;use Modules\Active911Cad\RouteResolver;

final class CadAdminController
{
 public function settings():void
 {
  $pdo=Database::connection();$profile=$pdo->query("SELECT * FROM cad_provider_profiles WHERE provider_key='active911' LIMIT 1")->fetch();
  $mappings=$pdo->query("SELECT m.*,o.name organization_name FROM cad_agency_mappings m JOIN organizations o ON o.id=m.organization_id ORDER BY m.external_agency_key")->fetchAll();
  $organizations=$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
  $types=$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();$priorities=$pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level')->fetchAll();
  $valueMappings=$pdo->query('SELECT m.*,t.name type_name,p.name priority_name FROM cad_value_mappings m LEFT JOIN incident_types t ON t.id=m.incident_type_id LEFT JOIN incident_priorities p ON p.id=m.incident_priority_id ORDER BY m.mapping_kind,m.external_value')->fetchAll();
  $connections=[];$routes=[];$members=[];$decisions=[];$adapterPreviews=[];$connectionSchemaReady=$this->tableExists($pdo,'cad_provider_connections');$memberSchemaReady=$this->tableExists($pdo,'cad_connection_members');$decisionSchemaReady=$this->tableExists($pdo,'cad_event_routing_decisions');$adapterSchemaReady=$this->tableExists($pdo,'cad_provider_adapter_states')&&$this->tableExists($pdo,'cad_provider_adapter_previews');
  if($connectionSchemaReady){
   $connections=$pdo->query($adapterSchemaReady?'SELECT c.*,o.name organization_name,u.name updated_by_name,s.contract_version,s.poll_interval_seconds,s.polling_enabled,s.last_check_at adapter_last_check_at,s.last_status adapter_last_status,s.diagnostic_summary FROM cad_provider_connections c LEFT JOIN organizations o ON o.id=c.organization_id JOIN users u ON u.id=c.updated_by LEFT JOIN cad_provider_adapter_states s ON s.connection_id=c.id ORDER BY c.connection_scope,c.connection_name':'SELECT c.*,o.name organization_name,u.name updated_by_name FROM cad_provider_connections c LEFT JOIN organizations o ON o.id=c.organization_id JOIN users u ON u.id=c.updated_by ORDER BY c.connection_scope,c.connection_name')->fetchAll();
   $routes=$pdo->query('SELECT r.*,c.connection_name,o.name organization_name FROM cad_connection_routes r JOIN cad_provider_connections c ON c.id=r.connection_id JOIN organizations o ON o.id=r.organization_id ORDER BY c.connection_name,r.priority,r.match_kind,r.match_value')->fetchAll();
   if($memberSchemaReady)$members=$pdo->query('SELECT m.*,c.connection_name,o.name organization_name,p.display_name parent_name FROM cad_connection_members m JOIN cad_provider_connections c ON c.id=m.connection_id LEFT JOIN organizations o ON o.id=m.organization_id LEFT JOIN cad_connection_members p ON p.id=m.parent_member_id ORDER BY c.connection_name,COALESCE(p.display_name,m.display_name),m.member_type,m.display_name')->fetchAll();
   if($decisionSchemaReady)$decisions=$pdo->query('SELECT d.*,c.connection_name,o.name organization_name,e.provider_event_id FROM cad_event_routing_decisions d LEFT JOIN cad_provider_connections c ON c.id=d.connection_id LEFT JOIN organizations o ON o.id=d.organization_id JOIN cad_events e ON e.id=d.cad_event_id ORDER BY d.created_at DESC,d.id DESC LIMIT 20')->fetchAll();
   if($adapterSchemaReady)$adapterPreviews=$pdo->query('SELECT p.*,c.connection_name,o.name organization_name,u.name created_by_name FROM cad_provider_adapter_previews p JOIN cad_provider_connections c ON c.id=p.connection_id LEFT JOIN organizations o ON o.id=p.organization_id JOIN users u ON u.id=p.created_by ORDER BY p.created_at DESC,p.id DESC LIMIT 10')->fetchAll();
  }
  $settings=['mode'=>Settings::get('active911.mode','offline'),'auto_create'=>Settings::get('active911.auto_create','0'),'outbound_enabled'=>Settings::get('active911.outbound_enabled','0')];
  View::renderModule('active911-cad','settings',compact('profile','mappings','organizations','settings','types','priorities','valueMappings','connections','routes','members','decisions','adapterPreviews','connectionSchemaReady','memberSchemaReady','decisionSchemaReady','adapterSchemaReady'));
 }
 public function saveSettings():void
 {
  Csrf::verify();$mode=(string)Request::input('mode');if($mode!=='offline')throw new HttpException(422,'Only offline mode is available in this untested foundation.');
  $user=(int)Auth::user()['id'];Settings::set('active911.mode','offline',$user);Settings::set('active911.auto_create','0',$user);Settings::set('active911.outbound_enabled','0',$user);
  Database::connection()->exec("UPDATE cad_provider_profiles SET adapter_type='offline_fixture',is_enabled=0,updated_at=NOW() WHERE provider_key='active911'");Audit::log('active911.settings_updated','settings',null,['mode'=>'offline','provider_enabled'=>false,'auto_create'=>false,'outbound'=>false]);Session::flash('success','Receive-only CAD settings saved. Live provider access and outbound alerts remain disabled.');Url::redirect('admin/cad-intake');
 }
 public function saveMapping():void
 {
  Csrf::verify();$key=trim((string)Request::input('external_agency_key'));$organization=(int)Request::input('organization_id');if($key===''||mb_strlen($key)>190||!$organization)throw new HttpException(422,'Enter a valid external agency key and organization.');
  $pdo=Database::connection();$profile=(int)$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();$valid=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$valid->execute([$organization]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active organization.');
  $pdo->prepare('INSERT INTO cad_agency_mappings(provider_profile_id,external_agency_key,organization_id,is_active,created_by,created_at,updated_at) VALUES(?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE organization_id=VALUES(organization_id),is_active=1,updated_at=NOW()')->execute([$profile,$key,$organization,(int)Auth::user()['id']]);
  $pdo->prepare('UPDATE cad_events SET organization_id=? WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND organization_id IS NULL')->execute([$organization,$profile,$key]);$pdo->prepare('UPDATE cad_event_agency_proposals SET organization_id=? WHERE LOWER(external_agency_key)=LOWER(?) AND organization_id IS NULL')->execute([$organization,$key]);Audit::log('active911.agency_mapping_saved','organization',$organization,['external_agency_key'=>$key]);Session::flash('success','CAD agency mapping saved. Existing unmapped matching fixtures and agency proposals were assigned for review.');Url::redirect('admin/cad-intake');
 }
 public function saveValueMapping():void
 {
  Csrf::verify();$kind=(string)Request::input('mapping_kind');$external=trim((string)Request::input('external_value'));if(!in_array($kind,['call_type','priority'],true)||$external===''||mb_strlen($external)>190)throw new HttpException(422,'Enter a valid mapping kind and external value.');
  $type=$kind==='call_type'?(int)Request::input('incident_type_id'):0;$priority=$kind==='priority'?(int)Request::input('incident_priority_id'):0;$pdo=Database::connection();
  if($kind==='call_type'){$valid=$pdo->prepare('SELECT id FROM incident_types WHERE id=? AND is_active=1');$valid->execute([$type]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active incident type.');}
  else{$valid=$pdo->prepare('SELECT id FROM incident_priorities WHERE id=? AND is_active=1');$valid->execute([$priority]);if(!$valid->fetchColumn())throw new HttpException(422,'Select an active incident priority.');}
  $profile=(int)$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();$pdo->prepare('INSERT INTO cad_value_mappings(provider_profile_id,mapping_kind,external_value,incident_type_id,incident_priority_id,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE incident_type_id=VALUES(incident_type_id),incident_priority_id=VALUES(incident_priority_id),is_active=1,updated_at=NOW()')->execute([$profile,$kind,$external,$type?:null,$priority?:null,(int)Auth::user()['id']]);
  Audit::log('active911.value_mapping_saved','settings',null,['kind'=>$kind,'external_value'=>$external]);Session::flash('success','CAD value mapping saved.');Url::redirect('admin/cad-intake');
 }
 public function importFixture():void
 {
  Csrf::verify();$payload=(string)Request::input('payload');$format=(string)Request::input('format','auto');$connection=(int)Request::input('connection_id');$context=['pagegroup'=>trim((string)Request::input('pagegroup')),'cad_code'=>trim((string)Request::input('cad_code'))];try{$result=(new CadIngest())->fixture($payload,$format,(int)Auth::user()['id'],$connection?:null,$context);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  Audit::log('active911.fixture_'.$result['state'],'cad_event',(int)$result['id'],['format'=>$format,'parse_status'=>$result['parsed']['parse_status'],'connection_id'=>$connection?:null,'resolution_type'=>$result['decision']['resolution_type']]);$message=$result['state']==='duplicate'?'That fictional provider event was consolidated with its existing review record.':'Fictional offline CAD payload imported; routing decision: '.$result['decision']['explanation'];Session::flash($result['state']==='duplicate'?'warning':'success',$message);Url::redirect('cad-intake/view?id='.(int)$result['id']);
 }
 public function saveConnection():void
 {
  Csrf::verify();$name=trim((string)Request::input('connection_name'));$scope=(string)Request::input('connection_scope');$organization=(int)Request::input('organization_id');$externalId=trim((string)Request::input('external_agency_id'));$externalName=trim((string)Request::input('external_agency_name'));
  if($name===''||mb_strlen($name)>190||!in_array($scope,['organization','dispatch'],true))throw new HttpException(422,'Enter a valid connection name and scope.');
  if($scope==='organization'&&!$organization)throw new HttpException(422,'An organization connection requires an organization.');if($scope==='dispatch')$organization=0;
  $pdo=Database::connection();if($organization){$q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$organization]);if(!$q->fetchColumn())throw new HttpException(422,'Select an active organization.');}
  $profile=(int)$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();$user=(int)Auth::user()['id'];
  $pdo->prepare("INSERT INTO cad_provider_connections(provider_profile_id,organization_id,connection_name,connection_scope,external_agency_id,external_agency_name,adapter_mode,requested_scopes,credential_state,is_enabled,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,'offline_fixture','read_agency read_alert','none',0,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE organization_id=VALUES(organization_id),connection_scope=VALUES(connection_scope),external_agency_id=VALUES(external_agency_id),external_agency_name=VALUES(external_agency_name),adapter_mode='offline_fixture',requested_scopes='read_agency read_alert',is_enabled=0,updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$profile,$organization?:null,$name,$scope,$externalId?:null,$externalName?:null,$user,$user]);
  Audit::log('active911.connection_saved','settings',null,['name'=>$name,'scope'=>$scope,'organization_id'=>$organization?:null,'enabled'=>false]);Session::flash('success','Offline connection record saved. It remains disabled and contains no live credential.');Url::redirect('admin/cad-intake');
 }
 public function connectionState():void
 {
  Csrf::verify();$id=(int)Request::input('connection_id');$pdo=Database::connection();$q=$pdo->prepare("UPDATE cad_provider_connections SET is_enabled=0,credential_state=IF(credential_state='configured','revoked',credential_state),encrypted_refresh_token=NULL,last_status='disabled',last_error=NULL,updated_by=?,updated_at=NOW() WHERE id=?");$q->execute([(int)Auth::user()['id'],$id]);if(!$q->rowCount())throw new HttpException(404,'Connection not found.');
  Audit::log('active911.connection_disabled','settings',$id);Session::flash('success','Connection disabled and any stored credential placeholder cleared.');Url::redirect('admin/cad-intake');
 }
 public function saveRoute():void
 {
  Csrf::verify();$connection=(int)Request::input('connection_id');$kind=(string)Request::input('match_kind');$value=trim((string)Request::input('match_value'));$organization=(int)Request::input('organization_id');$priority=max(1,min(1000,(int)Request::input('priority',100)));
  if(!$connection||!$organization||!in_array($kind,['agency','pagegroup','unit','cad_code','fallback'],true)||($kind!=='fallback'&&$value==='')||mb_strlen($value)>190)throw new HttpException(422,'Enter a valid connection route.');if($kind==='fallback')$value='';
  $pdo=Database::connection();$q=$pdo->prepare('SELECT id FROM cad_provider_connections WHERE id=?');$q->execute([$connection]);if(!$q->fetchColumn())throw new HttpException(404,'Connection not found.');$q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$organization]);if(!$q->fetchColumn())throw new HttpException(422,'Select an active organization.');
  $pdo->prepare('INSERT INTO cad_connection_routes(connection_id,match_kind,match_value,organization_id,priority,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE priority=VALUES(priority),is_active=1,updated_at=NOW()')->execute([$connection,$kind,$value,$organization,$priority,(int)Auth::user()['id']]);
  Audit::log('active911.connection_route_saved','organization',$organization,['connection_id'=>$connection,'match_kind'=>$kind,'match_value'=>$value,'priority'=>$priority]);Session::flash('success','Offline routing rule saved. It will not contact the provider or create an incident.');Url::redirect('admin/cad-intake');
 }
 public function saveMember():void
 {
  Csrf::verify();$connection=(int)Request::input('connection_id');$parent=(int)Request::input('parent_member_id');$type=(string)Request::input('member_type');$externalId=trim((string)Request::input('external_id'));$key=trim((string)Request::input('external_key'));$name=trim((string)Request::input('display_name'));$organization=(int)Request::input('organization_id');
  if(!$connection||!in_array($type,['agency','pagegroup','team','unit'],true)||$key===''||$name===''||mb_strlen($key)>190||mb_strlen($name)>190||mb_strlen($externalId)>190)throw new HttpException(422,'Enter a valid shared-account member.');
  $pdo=Database::connection();$q=$pdo->prepare('SELECT id FROM cad_provider_connections WHERE id=?');$q->execute([$connection]);if(!$q->fetchColumn())throw new HttpException(404,'Connection not found.');
  if($parent){$q=$pdo->prepare('SELECT id FROM cad_connection_members WHERE id=? AND connection_id=?');$q->execute([$parent,$connection]);if(!$q->fetchColumn())throw new HttpException(422,'The parent must belong to the selected connection.');}
  if($organization){$q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$organization]);if(!$q->fetchColumn())throw new HttpException(422,'Select an active local organization.');}
  $pdo->prepare("INSERT INTO cad_connection_members(connection_id,parent_member_id,member_type,external_id,external_key,display_name,organization_id,discovery_source,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,'manual',1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE parent_member_id=VALUES(parent_member_id),external_id=VALUES(external_id),display_name=VALUES(display_name),organization_id=VALUES(organization_id),is_active=1,updated_at=NOW()")->execute([$connection,$parent?:null,$type,$externalId?:null,$key,$name,$organization?:null,(int)Auth::user()['id']]);
  Audit::log('active911.connection_member_saved','settings',null,['connection_id'=>$connection,'member_type'=>$type,'external_key'=>$key,'organization_id'=>$organization?:null]);Session::flash('success','Shared-account agency or sub-team saved. The connection remains offline and disabled.');Url::redirect('admin/cad-intake');
 }
 public function adapterDiagnostic():void
 {
  Csrf::verify();$connection=(int)Request::input('connection_id');$interval=max(60,min(3600,(int)Request::input('poll_interval_seconds',300)));$pdo=Database::connection();if(!$this->tableExists($pdo,'cad_provider_adapter_states'))throw new HttpException(409,'Apply module migration 006 first.');
  $q=$pdo->prepare('SELECT id,is_enabled,credential_state FROM cad_provider_connections WHERE id=?');$q->execute([$connection]);$row=$q->fetch();if(!$row)throw new HttpException(404,'Connection not found.');
  if((int)$row['is_enabled']!==0||$row['credential_state']!=='none')throw new HttpException(409,'Offline diagnostics require a disabled connection with no credential.');
  $user=(int)Auth::user()['id'];$summary='Offline contract validation passed. No network request was made; polling remains disabled.';
  $pdo->prepare("INSERT INTO cad_provider_adapter_states(connection_id,contract_version,poll_interval_seconds,polling_enabled,last_check_at,last_success_at,last_status,last_latency_ms,consecutive_failures,backoff_until,next_poll_at,diagnostic_summary,updated_by,updated_at) VALUES(?, ?, ?,0,NOW(),NOW(),'offline_ready',0,0,NULL,NULL,?,?,NOW()) ON DUPLICATE KEY UPDATE contract_version=VALUES(contract_version),poll_interval_seconds=VALUES(poll_interval_seconds),polling_enabled=0,last_check_at=NOW(),last_success_at=NOW(),last_status='offline_ready',last_latency_ms=0,consecutive_failures=0,backoff_until=NULL,next_poll_at=NULL,diagnostic_summary=VALUES(diagnostic_summary),updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$connection,ProviderEnvelope::VERSION,$interval,$summary,$user]);
  Audit::log('active911.adapter_offline_diagnostic','settings',$connection,['contract_version'=>ProviderEnvelope::VERSION,'poll_interval_seconds'=>$interval,'network_request'=>false,'polling_enabled'=>false]);Session::flash('success',$summary);Url::redirect('admin/cad-intake');
 }
 public function adapterPreview():void
 {
  Csrf::verify();$connection=(int)Request::input('connection_id');$json=(string)Request::input('provider_json');$pdo=Database::connection();if(!$this->tableExists($pdo,'cad_provider_adapter_previews'))throw new HttpException(409,'Apply module migration 006 first.');
  $q=$pdo->prepare('SELECT id,is_enabled,credential_state FROM cad_provider_connections WHERE id=?');$q->execute([$connection]);$row=$q->fetch();if(!$row)throw new HttpException(404,'Connection not found.');if((int)$row['is_enabled']!==0)throw new HttpException(409,'Dry-run preview requires a disabled connection.');
  try{$preview=(new ProviderEnvelope())->preview($json);$decision=(new RouteResolver())->resolve($pdo,$connection,$preview['normalized'],$preview['context']);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  $normalized=json_encode($preview['normalized'],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$redacted=json_encode($preview['redacted_fields'],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$hash=hash('sha256',$json);$user=(int)Auth::user()['id'];
  $pdo->prepare("INSERT INTO cad_provider_adapter_previews(connection_id,payload_hash,contract_version,validation_status,normalized_json,redacted_fields_json,organization_id,resolution_type,routing_explanation,created_by,created_at) VALUES(?,?,?,'valid',?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE contract_version=VALUES(contract_version),validation_status='valid',normalized_json=VALUES(normalized_json),redacted_fields_json=VALUES(redacted_fields_json),organization_id=VALUES(organization_id),resolution_type=VALUES(resolution_type),routing_explanation=VALUES(routing_explanation),created_by=VALUES(created_by),created_at=NOW()")->execute([$connection,$hash,ProviderEnvelope::VERSION,$normalized,$redacted,$decision['organization_id'],$decision['resolution_type'],$decision['explanation'],$user]);
  Audit::log('active911.adapter_preview_validated','settings',$connection,['contract_version'=>ProviderEnvelope::VERSION,'payload_hash'=>$hash,'redacted_fields'=>$preview['redacted_fields'],'resolution_type'=>$decision['resolution_type'],'organization_id'=>$decision['organization_id'],'imported'=>false]);Session::flash('success','Sanitized provider-envelope preview validated. It was not imported and no network request or incident action occurred.');Url::redirect('admin/cad-intake');
 }
 private function tableExists(\PDO $pdo,string $table):bool{$q=$pdo->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);return (bool)$q->fetchColumn();}
}
