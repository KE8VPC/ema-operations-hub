<?php
declare(strict_types=1);
namespace Modules\Active911Cad\Controllers;
use App\Core\AgencyScope;use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\EventBus;use App\Core\HttpException;use App\Core\OperationalNotifications;use App\Core\Request;use App\Core\Session;use App\Core\Url;use App\Core\View;use Modules\Active911Cad\EventScope;use Modules\Active911Cad\CadParser;
final class CadController
{
 public function index():void{[$scope,$args]=EventScope::sql('e');$state=(string)Request::input('state','pending');if(!in_array($state,['pending','linked','dismissed','all'],true))$state='pending';$where=$scope;if($state!=='all'){$where.=' AND e.review_state=?';$args[]=$state;}$stmt=Database::connection()->prepare("SELECT e.*,o.name organization_name,c.connection_name,c.adapter_mode,(SELECT COUNT(*) FROM cad_incident_links l WHERE l.cad_event_id=e.id AND l.unlinked_at IS NULL) link_count FROM cad_events e LEFT JOIN organizations o ON o.id=e.organization_id LEFT JOIN cad_event_sources es ON es.cad_event_id=e.id LEFT JOIN cad_provider_connections c ON c.id=es.connection_id WHERE $where ORDER BY COALESCE(e.dispatched_at,e.last_seen_at) DESC LIMIT 250");$stmt->execute($args);$events=$stmt->fetchAll();View::renderModule('active911-cad','index',compact('events','state'));}
 public function show():void
 {
  $event=$this->event((int)Request::input('id'));$pdo=Database::connection();$q=$pdo->prepare('SELECT l.*,i.incident_number,i.name incident_name,i.organization_id incident_owner,i.is_restricted FROM cad_incident_links l JOIN incidents i ON i.id=l.incident_id WHERE l.cad_event_id=? AND l.unlinked_at IS NULL ORDER BY l.linked_at DESC');$q->execute([$event['id']]);$links=array_values(array_filter($q->fetchAll(),fn($row)=>AgencyScope::incidentCan((int)$row['incident_id'],'view')&&(!$row['is_restricted']||AgencyScope::canViewRestricted((int)$row['incident_owner']))));
  [$incidentScope,$incidentArgs]=AgencyScope::incidentSql('i');[$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');$q=$pdo->prepare("SELECT i.id,i.incident_number,i.name,i.opened_at,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.voided_at IS NULL AND $incidentScope AND $restriction ORDER BY i.opened_at DESC LIMIT 150");$q->execute([...$incidentArgs,...$restrictionArgs]);$incidents=$q->fetchAll();
  $types=$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();$priorities=$pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level')->fetchAll();$suggestedIncidentName=mb_substr(trim(($event['organization_name']?:'Active911').' · '.($event['event_type']?:'Active911 dispatch')),0,190);$classificationSuggestion=$this->classificationSuggestion($event);$typeId=$this->mappedValue((int)$event['provider_profile_id'],'call_type',(string)$event['event_type']);if(!$typeId&&$classificationSuggestion){foreach($types as $candidate){if(strcasecmp((string)$candidate['name'],(string)$classificationSuggestion['label'])===0){$typeId=(int)$candidate['id'];break;}}}$typeId=!empty($classificationSuggestion['type_id'])?(int)$classificationSuggestion['type_id']:($typeId?:($types[0]['id']??0));if(!empty($classificationSuggestion['type_id']))$suggestedIncidentName=mb_substr(trim(($event['organization_name']?:'Active911').' · '.$classificationSuggestion['label']),0,190);$classificationDecision=\Modules\Active911Cad\KeywordClassifier::latest((int)$event['id']);$priorityId=\Modules\Active911Cad\IncidentPriority::resolve($pdo,(int)$event['provider_profile_id'],$event['priority']??null);
  $q=$pdo->prepare('SELECT p.*,o.name organization_name FROM cad_event_agency_proposals p LEFT JOIN organizations o ON o.id=p.organization_id WHERE p.cad_event_id=? ORDER BY p.proposal_role,p.external_agency_key');$q->execute([$event['id']]);$proposals=$q->fetchAll();$duplicates=$this->duplicateCandidates($event);$q=$pdo->prepare('SELECT id,payload_hash,observed_at FROM cad_event_revisions WHERE cad_event_id=? ORDER BY observed_at DESC,id DESC');$q->execute([$event['id']]);$revisions=$q->fetchAll();$q=$pdo->prepare('SELECT a.*,u.name actor_name,i.incident_number FROM cad_event_actions a JOIN users u ON u.id=a.acted_by LEFT JOIN incidents i ON i.id=a.incident_id WHERE a.cad_event_id=? ORDER BY a.acted_at DESC,a.id DESC');$q->execute([$event['id']]);$actions=$q->fetchAll();$canRaw=Auth::can('active911.raw');View::renderModule('active911-cad','show',compact('event','links','incidents','canRaw','types','priorities','typeId','priorityId','proposals','duplicates','revisions','actions','classificationSuggestion','classificationDecision','suggestedIncidentName'));
 }
 public function link():void
 {
  Csrf::verify();
  $event=$this->event((int)Request::input('event_id'));
  $incidentId=(int)Request::input('incident_id');
  if(!$incidentId||!AgencyScope::incidentCan($incidentId,'collaborate'))throw new HttpException(403,'Select an incident you are authorized to update.');
  $note=trim((string)Request::input('note'));
  $this->reviewTransaction(function(\PDO $pdo)use($event,$incidentId,$note):void{
   $this->lockEvent($pdo,(int)$event['id']);
   $pdo->prepare("INSERT INTO cad_incident_links(cad_event_id,incident_id,link_type,linked_by,linked_at) VALUES(?,?,'primary',?,NOW()) ON DUPLICATE KEY UPDATE unlinked_by=NULL,unlinked_at=NULL,unlink_reason=NULL,linked_by=VALUES(linked_by),linked_at=NOW()")->execute([$event['id'],$incidentId,(int)Auth::user()['id']]);
   $pdo->prepare("UPDATE cad_events SET review_state='linked',reviewed_by=?,reviewed_at=NOW(),review_note=? WHERE id=?")->execute([(int)Auth::user()['id'],$note?:null,$event['id']]);
   $this->action((int)$event['id'],$incidentId,'linked',$note);
  });
  Audit::log('active911.event_linked','incident',$incidentId,['cad_event_id'=>(int)$event['id']]);
  Session::flash('success','CAD event linked to the incident. No incident fields were overwritten.');
  Url::redirect('cad-intake/view?id='.$event['id']);
 }
 public function unlink():void
 {
  Csrf::verify();
  $event=$this->event((int)Request::input('event_id'));
  $incidentId=(int)Request::input('incident_id');
  $reason=trim((string)Request::input('reason'));
  if(!$incidentId||!AgencyScope::incidentCan($incidentId,'collaborate'))throw new HttpException(403,'You cannot unlink this incident.');
  if(mb_strlen($reason)<5||mb_strlen($reason)>500)throw new HttpException(422,'Enter an unlink reason between 5 and 500 characters.');
  $this->reviewTransaction(function(\PDO $pdo)use($event,$incidentId,$reason):void{
   $this->lockEvent($pdo,(int)$event['id']);
   $q=$pdo->prepare('UPDATE cad_incident_links SET unlinked_by=?,unlinked_at=NOW(),unlink_reason=? WHERE cad_event_id=? AND incident_id=? AND unlinked_at IS NULL');
   $q->execute([(int)Auth::user()['id'],$reason,$event['id'],$incidentId]);
   if(!$q->rowCount())throw new HttpException(409,'That active link no longer exists.');
   $q=$pdo->prepare('SELECT COUNT(*) FROM cad_incident_links WHERE cad_event_id=? AND unlinked_at IS NULL');$q->execute([$event['id']]);
   if(!(int)$q->fetchColumn())$pdo->prepare("UPDATE cad_events SET review_state='pending' WHERE id=?")->execute([$event['id']]);
   $this->action((int)$event['id'],$incidentId,'unlinked',$reason);
  });
  Audit::log('active911.event_unlinked','incident',$incidentId,['cad_event_id'=>(int)$event['id'],'reason'=>$reason]);
  Session::flash('success','CAD event unlinked and retained in its audit history.');
  Url::redirect('cad-intake/view?id='.$event['id']);
 }
 public function createIncident():void
 {
  Csrf::verify();Auth::requirePermission('incidents.create');$event=$this->event((int)Request::input('event_id'));$organization=(int)$event['organization_id'];\App\Core\IncidentAvailability::requireAgency($organization);if(!$organization||!AgencyScope::ownsOrganization($organization,'create'))throw new HttpException(403,'Map this CAD agency to an organization you may use to create incidents.');$duplicates=$this->duplicateCandidates($event);if($duplicates&&Request::input('confirm_duplicate_review')!=='1')throw new HttpException(409,'Review and acknowledge the possible duplicate incidents before creating a new record.');
  $type=(int)Request::input('type_id');$priority=(int)Request::input('priority_id');$pdo=Database::connection();$source=$pdo->prepare('SELECT c.organization_id FROM cad_event_sources s JOIN cad_provider_connections c ON c.id=s.connection_id WHERE s.cad_event_id=? ORDER BY s.id DESC LIMIT 1');$source->execute([$event['id']]);$connectionOwner=(int)$source->fetchColumn();if($connectionOwner&&$connectionOwner!==$organization){$policy=$pdo->prepare('SELECT allow_shared_dispatch_incident_creation FROM organizations WHERE id=?');$policy->execute([$organization]);if(!(int)$policy->fetchColumn())throw new HttpException(403,'This agency has not allowed another agency shared dispatch connection to create incidents for it. The call remains available for review.');}$source=$pdo->prepare('SELECT c.organization_id FROM cad_event_sources s JOIN cad_provider_connections c ON c.id=s.connection_id WHERE s.cad_event_id=? ORDER BY s.id DESC LIMIT 1');$source->execute([$event['id']]);$connectionOwner=(int)$source->fetchColumn();if($connectionOwner&&$connectionOwner!==$organization){$policy=$pdo->prepare('SELECT allow_shared_dispatch_incident_creation FROM organizations WHERE id=?');$policy->execute([$organization]);if(!(int)$policy->fetchColumn())throw new HttpException(403,'This agency has not allowed another agency shared dispatch connection to create incidents for it. The call remains available for review.');}foreach([['incident_types',$type],['incident_priorities',$priority]] as [$table,$id]){$q=$pdo->prepare("SELECT id FROM $table WHERE id=? AND is_active=1");$q->execute([$id]);if(!$q->fetchColumn())throw new HttpException(422,'Select valid active incident type and priority values.');}$status=(int)$pdo->query("SELECT id FROM incident_statuses WHERE slug='open' AND is_active=1 LIMIT 1")->fetchColumn();if(!$status)$status=(int)$pdo->query('SELECT id FROM incident_statuses WHERE is_active=1 ORDER BY sort_order,id LIMIT 1')->fetchColumn();if(!$status)throw new HttpException(409,'No active incident status is available.');
  $name=trim((string)Request::input('name'));if($name===''||mb_strlen($name)>190)throw new HttpException(422,'Enter an incident name no longer than 190 characters.');
  $opened=$event['dispatched_at']?:date('Y-m-d H:i:s');
  $descriptionParts=[(string)$event['details'],$event['unit_text']?'Dispatched units: '.$event['unit_text']:null];
  $description=trim(implode("\n",array_filter($descriptionParts)));
  $address=mb_substr((string)$event['address'],0,255);
  $locationParts=[(string)$event['place_name'],(string)$event['city']];
  $location=mb_substr(trim(implode(', ',array_filter($locationParts))),0,255);
  $user=(int)Auth::user()['id'];$selected=Request::input('participant_proposals',[]);if(!is_array($selected))$selected=[];$selected=array_values(array_unique(array_map('intval',$selected)));if($selected&&!Auth::can('incidents.assign'))throw new HttpException(403,'Adding proposed participants requires incident assignment permission.');
  $pdo->beginTransaction();try{$eventLock=$pdo->prepare('SELECT id FROM cad_events WHERE id=? FOR UPDATE');$eventLock->execute([$event['id']]);if(!$eventLock->fetchColumn())throw new HttpException(404,'Saved dispatch is unavailable.');$existing=$pdo->prepare('SELECT i.id FROM cad_incident_links l JOIN incidents i ON i.id=l.incident_id WHERE l.cad_event_id=? AND l.unlinked_at IS NULL AND i.organization_id=? AND i.voided_at IS NULL LIMIT 1');$existing->execute([$event['id'],$organization]);if($existing->fetchColumn())throw new HttpException(409,'This dispatch already has a linked incident for this agency. Open that incident or review its link first.');$temporary='PENDING-'.bin2hex(random_bytes(8));$pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,address,location_description,latitude,longitude,is_restricted,record_classification,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$organization,$temporary,$name,$type,$status,$priority,$description,$address,$location,$event['latitude'],$event['longitude'],0,'Operational',$event['dispatched_at'],$opened,$user,$user]);$incidentId=(int)$pdo->lastInsertId();$number='INC-'.date('Y').'-'.str_pad((string)$incidentId,5,'0',STR_PAD_LEFT);$pdo->prepare('UPDATE incidents SET incident_number=? WHERE id=?')->execute([$number,$incidentId]);$pdo->prepare("INSERT INTO cad_incident_links(cad_event_id,incident_id,link_type,linked_by,linked_at) VALUES(?,?,'primary',?,NOW())")->execute([$event['id'],$incidentId,$user]);
   if($selected)throw new HttpException(422,'Record outside agencies manually on the incident; routed participant grants are retired.');

   \App\Core\IncidentSharing::applyAutomatic($incidentId,$organization,false,$user);$participants=$pdo->prepare('SELECT organization_id FROM incident_organizations WHERE incident_id=?');$participants->execute([$incidentId]);\Modules\Active911Cad\DispatchParticipation::shareNewParticipants($pdo,$incidentId,$organization,array_map('intval',$participants->fetchAll(\PDO::FETCH_COLUMN)),$user);
   $pdo->prepare("UPDATE cad_events SET review_state='linked',reviewed_by=?,reviewed_at=NOW(),review_note='Created reviewed incident' WHERE id=?")->execute([$user,$event['id']]);$pdo->prepare('INSERT INTO cad_event_actions(cad_event_id,incident_id,action_type,action_note,action_snapshot,acted_by,acted_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$event['id'],$incidentId,'incident_created','Reviewed creation',json_encode(['incident_number'=>$number,'name'=>$name,'type_id'=>$type,'priority_id'=>$priority,'duplicate_candidates'=>array_column($duplicates,'id')],JSON_UNESCAPED_SLASHES),$user]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('active911.incident_created','incident',$incidentId,['cad_event_id'=>(int)$event['id'],'duplicate_candidates_reviewed'=>array_column($duplicates,'id')]);EventBus::publish('incident.created','incident',$incidentId,$organization,['incident_number'=>$number,'name'=>$name,'source'=>'reviewed_active911'],'internal');OperationalNotifications::incidentCreated($incidentId,$organization,$number,$name,false,$user);Session::flash('success','Incident created from the reviewed Active911 call. No data was sent to Active911.');Url::redirect('incidents/view?id='.$incidentId);
 }
 public function addRoutedParticipant():void
 {
  Auth::requirePermission('incidents.assign');Auth::requirePermission('incidents.share');Csrf::verify();$event=$this->event((int)Request::input('event_id'));$incident=(int)Request::input('incident_id');$agency=(int)Request::input('organization_id');if(!$incident||!AgencyScope::incidentCan($incident,'manager'))throw new HttpException(403,'Only an incident manager can add routed agency participation.');
  try{\Modules\Active911Cad\DispatchParticipation::addReviewed(Database::connection(),(int)$event['id'],$incident,$agency,(int)Auth::user()['id']);}catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
  $this->action((int)$event['id'],$incident,'agency_participation_reviewed','Added/reviewed routed agency '.$agency.' as dispatched; existing access restrictions retained.');Audit::log('active911.agency_participation_reviewed','incident',$incident,['cad_event_id'=>(int)$event['id'],'organization_id'=>$agency]);Session::flash('success','Routed agency participation reviewed. Existing access restrictions were retained; no agency report was created.');Url::redirect('cad-intake/view?id='.$event['id']);
 }
 public function applyCoordinates():void
 {
  Auth::requirePermission('incidents.update');Csrf::verify();$event=$this->event((int)Request::input('event_id'));$incidentId=(int)Request::input('incident_id');if(!$incidentId||!AgencyScope::incidentCan($incidentId,'manager'))throw new HttpException(403,'Only an incident manager can correct its map location.');
  $latitude=filter_var($event['latitude'],FILTER_VALIDATE_FLOAT);$longitude=filter_var($event['longitude'],FILTER_VALIDATE_FLOAT);if($latitude===false||$longitude===false||abs($latitude)>90||abs($longitude)>180)throw new HttpException(422,'Recheck this call with a valid coordinate source first.');
  $pdo=Database::connection();$pdo->beginTransaction();try{$q=$pdo->prepare('SELECT i.organization_id,i.is_restricted,i.latitude,i.longitude FROM incidents i JOIN cad_incident_links l ON l.incident_id=i.id WHERE i.id=? AND i.voided_at IS NULL AND l.cad_event_id=? AND l.unlinked_at IS NULL FOR UPDATE');$q->execute([$incidentId,$event['id']]);$before=$q->fetch();if(!$before||($before['is_restricted']&&!AgencyScope::canViewRestricted((int)$before['organization_id'])))throw new HttpException(404,'Linked incident not found.');$pdo->prepare('UPDATE incidents SET latitude=?,longitude=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$latitude,$longitude,Auth::user()['id'],$incidentId]);$this->action((int)$event['id'],$incidentId,'coordinates_applied','Reviewed selected dispatch coordinates: '.$latitude.', '.$longitude);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Audit::log('active911.coordinates_applied','incident',$incidentId,['cad_event_id'=>(int)$event['id'],'previous'=>[$before['latitude'],$before['longitude']],'selected'=>[$latitude,$longitude]]);Session::flash('success','Reviewed dispatch coordinates applied to the incident map.');Url::redirect('incidents/view?id='.$incidentId);
 }
 public function applyUpdate():void
 {
  Csrf::verify();Auth::requirePermission('incident_activity.create');
  $event=$this->event((int)Request::input('event_id'));
  $incidentId=(int)Request::input('incident_id');
  if(!$incidentId||!AgencyScope::incidentCan($incidentId,'collaborate'))throw new HttpException(403,'You cannot add an update to that incident.');
  $event=$this->reviewTransaction(function(\PDO $pdo)use($event,$incidentId):array{
   $event=$this->lockEvent($pdo,(int)$event['id']);
   $q=$pdo->prepare('SELECT 1 FROM cad_incident_links WHERE cad_event_id=? AND incident_id=? AND unlinked_at IS NULL');$q->execute([$event['id'],$incidentId]);
   if(!$q->fetchColumn())throw new HttpException(409,'The CAD event is not actively linked to that incident.');
   $label=$event['lifecycle_state']==='cancelled'?'CAD cancellation received':'CAD update reviewed';
   $content=$label.': '.trim(implode(' | ',array_filter([(string)$event['event_type'],(string)$event['details'],$event['unit_text']?'Units: '.$event['unit_text']:null])));
   $pdo->prepare('INSERT INTO incident_activity(incident_id,activity_type,content,is_significant,is_pinned,created_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$incidentId,$event['lifecycle_state']==='cancelled'?'Significant Event':'Operational Note',$content,$event['lifecycle_state']==='cancelled'?1:0,0,(int)Auth::user()['id']]);
   $this->action((int)$event['id'],$incidentId,'update_appended',$label);
   return $event;
  });
  Audit::log('active911.update_appended','incident',$incidentId,['cad_event_id'=>(int)$event['id'],'lifecycle_state'=>$event['lifecycle_state']]);
  Session::flash('success','Reviewed CAD information appended to the incident timeline. Existing incident fields were not overwritten.');
  Url::redirect('incidents/view?id='.$incidentId);
 }
 public function reprocess():void
 {
  Auth::requirePermission('active911.manage');Csrf::verify();$event=$this->event((int)Request::input('event_id'));$pdo=Database::connection();$source=$pdo->prepare('SELECT connection_id FROM cad_event_sources WHERE cad_event_id=? ORDER BY id DESC LIMIT 1');$source->execute([(int)$event['id']]);$connection=(int)$source->fetchColumn();if(!$connection)throw new HttpException(422,'This saved call has no Active911 connection to reprocess against.');try{$result=(new \Modules\Active911Cad\CadIngest())->fixture((string)$event['raw_payload'],'active911',(int)Auth::user()['id'],$connection,['pagegroup'=>$this->pagegroup((string)$event['details'])]);}catch(\Throwable $e){throw new HttpException(422,'This saved call cannot be reprocessed: '.$e->getMessage());}Audit::log('active911.event_reprocessed','cad_event',(int)$event['id'],['parse_status'=>$result['parsed']['parse_status'],'connection_id'=>$connection,'shared_participants'=>$result['decision']['participant_organization_ids']??[]]);Session::flash('success','Saved call reprocessed with the current routing rule. No provider request was made.');Url::redirect('cad-intake/view?id='.$event['id']);
 } public function dismiss():void
 {
  Csrf::verify();$event=$this->event((int)Request::input('event_id'));
  $reason=trim((string)Request::input('reason'));
  if(mb_strlen($reason)<5||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a dismissal reason between 5 and 1,000 characters.');
  $this->reviewTransaction(function(\PDO $pdo)use($event,$reason):void{
   $this->lockEvent($pdo,(int)$event['id']);
   $pdo->prepare("UPDATE cad_events SET review_state='dismissed',reviewed_by=?,reviewed_at=NOW(),review_note=? WHERE id=?")->execute([(int)Auth::user()['id'],$reason,$event['id']]);
   $this->action((int)$event['id'],null,'dismissed',$reason);
  });
  Audit::log('active911.event_dismissed','cad_event',(int)$event['id'],['reason'=>$reason]);
  Session::flash('success','CAD event dismissed from the pending queue.');
  Url::redirect('cad-intake');
 }
 public function incidentLinks():void{$incidentId=(int)Request::input('incident_id');if(!$incidentId||!AgencyScope::incidentCan($incidentId,'view'))throw new HttpException(404,'Incident not found.');$q=Database::connection()->prepare('SELECT e.*,l.linked_at FROM cad_incident_links l JOIN cad_events e ON e.id=l.cad_event_id WHERE l.incident_id=? AND l.unlinked_at IS NULL ORDER BY COALESCE(e.dispatched_at,e.first_seen_at) DESC');$q->execute([$incidentId]);$events=$q->fetchAll();View::renderModulePartial('active911-cad','incident-links',compact('events'));}
 // Match incident creation's event-first lock order for reviewed link changes.
 private function lockEvent(\PDO $pdo,int $id):array
 {
  $lock=$pdo->prepare('SELECT id FROM cad_events WHERE id=? FOR UPDATE');$lock->execute([$id]);
  if(!$lock->fetchColumn())throw new HttpException(404,'CAD event not found.');
  return $this->event($id);
 }
 private function reviewTransaction(callable $action):mixed
 {
  $pdo=Database::connection();$pdo->beginTransaction();
  try{$result=$action($pdo);$pdo->commit();return $result;}
  catch(\Throwable $error){
   if($pdo->inTransaction())$pdo->rollBack();
   if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1205,1213],true))throw new HttpException(409,'Another request changed this call. Reopen it before trying again.');
   throw $error;
  }
 }
 private function event(int $id):array{[$scope,$args]=EventScope::sql('e');$q=Database::connection()->prepare("SELECT e.*,o.name organization_name,p.display_name provider_name,c.connection_name,c.adapter_mode FROM cad_events e LEFT JOIN organizations o ON o.id=e.organization_id JOIN cad_provider_profiles p ON p.id=e.provider_profile_id LEFT JOIN cad_event_sources es ON es.cad_event_id=e.id LEFT JOIN cad_provider_connections c ON c.id=es.connection_id WHERE e.id=? AND $scope");$q->execute([$id,...$args]);$event=$q->fetch();if(!$event)throw new HttpException(404,'CAD event not found.');return $event;}
 private function pagegroup(string $details):?string{if(preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i',$details,$match)){return mb_substr(trim($match[1]),0,190)?:null;}return null;}
 private function mappedValue(int $profile,string $kind,string $external):int{$q=Database::connection()->prepare('SELECT COALESCE(incident_type_id,incident_priority_id) FROM cad_value_mappings WHERE provider_profile_id=? AND mapping_kind=? AND LOWER(external_value)=LOWER(?) AND is_active=1');$q->execute([$profile,$kind,$external]);return (int)$q->fetchColumn();}
 private function classificationSuggestion(array $event):?array{$rules=\Modules\Active911Cad\KeywordClassifier::rules((int)($event['organization_id']??0));$keyword=\Modules\Active911Cad\KeywordClassifier::evaluate($event,$rules);if($keyword['winner'])return $keyword['winner'];foreach($rules as $rule)if(!empty($rule['is_active'])&&!empty($rule['type_active']))return null;$text=\Modules\Active911Cad\KeywordClassifier::normalize(implode(' ',[(string)($event['event_type']??''),\Modules\Active911Cad\KeywordClassifier::narrative((string)($event['details']??''))]));foreach(['EMS request'=>['short of breath','dialysis','lift assist','blood pressure','oxygen','medical','ems'],'Fire'=>['structure fire','brush fire','smoke','flames'],'Severe weather'=>['tornado','severe thunderstorm','weather warning'],'Hazardous Materials'=>['hazmat','chemical spill','gas leak']] as $label=>$terms){foreach($terms as $term)if(\Modules\Active911Cad\KeywordClassifier::contains($text,$term))return ['label'=>$label,'term'=>$term];}return null;}
 private function duplicateCandidates(array $event):array{if(empty($event['organization_id']))return [];$sql="SELECT DISTINCT i.id,i.incident_number,i.name,i.opened_at FROM incidents i LEFT JOIN cad_incident_links l ON l.incident_id=i.id LEFT JOIN cad_events linked ON linked.id=l.cad_event_id WHERE i.voided_at IS NULL AND i.organization_id=? AND ((linked.cad_number IS NOT NULL AND linked.cad_number=?) OR (?<>'' AND i.address<>'' AND LOWER(i.address)=LOWER(?) AND ABS(TIMESTAMPDIFF(HOUR,i.opened_at,?))<=12)) ORDER BY i.opened_at DESC LIMIT 10";$q=Database::connection()->prepare($sql);$stamp=$event['dispatched_at']?:$event['first_seen_at'];$q->execute([$event['organization_id'],$event['cad_number'],(string)$event['address'],(string)$event['address'],$stamp]);return $q->fetchAll();}
 private function action(int $eventId,?int $incidentId,string $type,string $note):void{Database::connection()->prepare('INSERT INTO cad_event_actions(cad_event_id,incident_id,action_type,action_note,acted_by,acted_at) VALUES(?,?,?,?,?,NOW())')->execute([$eventId,$incidentId,$type,$note?:null,(int)Auth::user()['id']]);}
}
