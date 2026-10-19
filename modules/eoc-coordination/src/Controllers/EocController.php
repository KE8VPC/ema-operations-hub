<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use App\Core\EocStatus;

final class EocController
{
    private function activation(int $id, bool $manage = false): array
    {
        [$scope, $args] = AgencyScope::eocSql('e');
        $stmt = Database::connection()->prepare("SELECT e.*,o.name organization_name FROM eoc_activations e JOIN organizations o ON o.id=e.organization_id WHERE e.id=? AND $scope");
        $stmt->execute([$id, ...$args]);
        $activation = $stmt->fetch();
        if (!$activation) throw new HttpException(404, 'EOC activation not found.');
        if ($manage && !AgencyScope::canManageEoc((int) $activation['organization_id'])) throw new HttpException(403, 'Only an authorized member of the owning organization can change this activation.');
        return $activation;
    }

    public function index(): void
    {
        Auth::requirePermission('eoc.view');
        $showVoided = Request::input('voided') === '1' && Auth::can('eoc.restore');
        [$scope, $args] = AgencyScope::eocSql('e');
        $voidScope = $showVoided ? 'e.voided_at IS NOT NULL' : 'e.voided_at IS NULL';
        $stmt = Database::connection()->prepare("SELECT e.*,o.name organization_name FROM eoc_activations e JOIN organizations o ON o.id=e.organization_id WHERE $voidScope AND $scope ORDER BY e.activated_at DESC");
        $stmt->execute($args);
        $activations = $stmt->fetchAll();
        View::render('eoc/index', compact('activations', 'showVoided'));
    }

    public function create(): void { Auth::requirePermission('eoc.manage'); $this->form(); }
    public function edit(): void { Auth::requirePermission('eoc.manage'); $this->form($this->activation((int) Request::input('id'), true)); }

    private function form(?array $activation = null): void
    {
        $ids = Auth::isSystemAdmin() ? [] : AgencyScope::organizationIds(null, $activation ? 'update' : 'create');
        if (Auth::isSystemAdmin()) {$organizations=\App\Core\SingleAgencyMode::organizations();}
        elseif ($ids) {
            $marks = implode(',', array_fill(0, count($ids), '?'));
            $stmt = Database::connection()->prepare("SELECT id,name FROM organizations WHERE is_active=1 AND id IN ($marks) ORDER BY name");
            $stmt->execute($ids);
            $organizations = $stmt->fetchAll();
        } else $organizations = [];
        if (!$organizations) throw new HttpException(403, 'You do not have an active agency membership that can manage EOC activations.');
        View::render('eoc/form', compact('activation', 'organizations'));
    }

    public function store(): void { $this->save(null); }
    public function update(): void { $this->save((int) Request::input('id')); }

    private function save(?int $id): void
    {
        Auth::requirePermission('eoc.manage');
        Csrf::verify();
        $current = $id ? $this->activation($id, true) : null;
        if ($current && $current['voided_at']) throw new HttpException(409, 'Restore this activation before editing it.');
        $organizationId = \App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int) Request::input('organization_id');
        if(\App\Core\SingleAgencyMode::enabled()&&$current&&(int)$current['organization_id']!==$organizationId)throw new HttpException(409,'This activation belongs to a different agency record. Single-agency mode will not move existing records automatically.');
        if (!$organizationId || !AgencyScope::ownsOrganization($organizationId, $id ? 'update' : 'create')) throw new HttpException(403, 'Select an agency membership you are authorized to manage.');
        $name = trim((string) Request::input('name'));
        $level = trim((string) Request::input('activation_level'));
        $status = (string) Request::input('status', 'Active');
        $classification = (string) Request::input('record_classification', 'Operational');
        if (!in_array($status, ['Active', 'Monitoring', 'Deactivated'], true)) throw new HttpException(422, 'Select a valid activation status.');
        if (!in_array($classification, ['Operational', 'Exercise', 'Training', 'Test'], true)) throw new HttpException(422, 'Select a valid record classification.');
        if (!$name || !$level || mb_strlen($name) > 190 || mb_strlen($level) > 80) throw new HttpException(422, 'Enter a valid activation name and level.');
        $location = trim((string) Request::input('location'));
        $manager = trim((string) Request::input('eoc_manager'));
        $textFields = array_map(static fn($value) => trim((string) $value), [Request::input('objectives'), Request::input('priorities'), Request::input('situation_summary'), Request::input('unmet_needs'), Request::input('planned_actions')]);
        if (mb_strlen($location) > 255 || mb_strlen($manager) > 150 || array_filter($textFields, static fn($value) => mb_strlen($value) > 30000)) throw new HttpException(422, 'One or more EOC detail fields exceed the permitted length.');
        $activatedAt = strtotime((string) Request::input('activated_at'));
        if (!$activatedAt) throw new HttpException(422, 'Enter a valid activation date and time.');
        $pdo = Database::connection();
        $fields = [$organizationId, $name, $level, $status, $classification, $location, $manager, ...$textFields, date('Y-m-d H:i:s', $activatedAt), (int) Auth::user()['id']];
        if ($id) {
            $pdo->prepare("UPDATE eoc_activations SET organization_id=?,name=?,activation_level=?,status=?,record_classification=?,location=?,eoc_manager=?,objectives=?,priorities=?,situation_summary=?,unmet_needs=?,planned_actions=?,activated_at=?,updated_by=?,updated_at=NOW(),deactivated_at=IF(?='Deactivated',COALESCE(deactivated_at,NOW()),NULL) WHERE id=?")->execute([...$fields, $status, $id]);
            $number = $current['activation_number'];
            $event = 'eoc.updated';
        } else {
            $temporary = 'PENDING-' . bin2hex(random_bytes(8));
            $pdo->prepare('INSERT INTO eoc_activations(organization_id,activation_number,name,activation_level,status,record_classification,location,eoc_manager,objectives,priorities,situation_summary,unmet_needs,planned_actions,activated_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$organizationId, $temporary, $name, $level, $status, $classification, $fields[5], $fields[6], $fields[7], $fields[8], $fields[9], $fields[10], $fields[11], $fields[12], Auth::user()['id'], Auth::user()['id']]);
            $id = (int) $pdo->lastInsertId();
            $number = 'EOC-' . date('Y') . '-' . str_pad((string) $id, 4, '0', STR_PAD_LEFT);
            $pdo->prepare('UPDATE eoc_activations SET activation_number=? WHERE id=?')->execute([$number, $id]);
            $event = 'eoc.created';
        }
        Audit::log($event, 'eoc_activation', $id, ['classification' => $classification]);
        EventBus::publish($event, 'eoc_activation', $id, $organizationId, ['activation_number' => $number, 'name' => $name, 'classification' => $classification]);
        Session::flash('success', 'EOC activation saved.');
        Url::redirect('eoc/view?id=' . $id);
    }

    public function show(): void
    {
        Auth::requirePermission('eoc.view');
        $activation = $this->activation((int) Request::input('id'));
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM operational_periods WHERE activation_id=? ORDER BY period_number DESC');
        $stmt->execute([$activation['id']]);
        $periods = $stmt->fetchAll();
        [$incidentScope, $incidentArgs] = AgencyScope::incidentSql('i');
        $stmt = $pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.is_restricted FROM eoc_incidents ei JOIN incidents i ON i.id=ei.incident_id WHERE ei.activation_id=? AND $incidentScope ORDER BY i.opened_at DESC");
        $stmt->execute([$activation['id'], ...$incidentArgs]);
        $incidents = array_values(array_filter($stmt->fetchAll(), fn($incident) => !$incident['is_restricted'] || AgencyScope::canViewRestricted((int) $incident['organization_id'])));
        $stmt = $pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.is_restricted FROM incidents i WHERE i.voided_at IS NULL AND $incidentScope ORDER BY i.opened_at DESC LIMIT 100");
        $stmt->execute($incidentArgs);
        $available = array_values(array_filter($stmt->fetchAll(), fn($incident) => !$incident['is_restricted'] || AgencyScope::canViewRestricted((int) $incident['organization_id'])));
        $formalStatus=Auth::can('eoc_status.view')?EocStatus::internalForOrganization((int)$activation['organization_id']):null;
        $stmt=$pdo->prepare('SELECT eei.*,op.period_number,u.name updated_by_name FROM eoc_essential_information eei LEFT JOIN operational_periods op ON op.id=eei.operational_period_id JOIN users u ON u.id=eei.updated_by WHERE eei.activation_id=? ORDER BY FIELD(eei.status,\'needed\',\'monitoring\',\'verified\',\'not_applicable\'),eei.category,eei.title');
        $stmt->execute([$activation['id']]);
        $eei=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        $editingEei=null;$editingEeiId=(int)Request::input('eei_id');if($editingEeiId&&Auth::can('eoc.manage'))foreach($eei as $item)if((int)$item['id']===$editingEeiId){$editingEei=$item;break;}
        $stmt=$pdo->prepare("SELECT eo.*,op.period_number,u.name updated_by_name FROM eoc_operational_objectives eo LEFT JOIN operational_periods op ON op.id=eo.operational_period_id JOIN users u ON u.id=eo.updated_by WHERE eo.activation_id=? ORDER BY FIELD(eo.status,'in_progress','planned','deferred','completed','cancelled'),FIELD(eo.priority,'high','medium','low'),eo.objective_number");
        $stmt->execute([$activation['id']]);
        $objectives=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        $editingObjective=null;$editingObjectiveId=(int)Request::input('objective_id');if($editingObjectiveId&&Auth::can('eoc.manage'))foreach($objectives as $item)if((int)$item['id']===$editingObjectiveId){$editingObjective=$item;break;}
        $stmt=$pdo->prepare("SELECT rr.*,op.period_number,requester.name requesting_organization_name,supplier.name supplying_organization_name,u.name updated_by_name FROM eoc_resource_requests rr LEFT JOIN operational_periods op ON op.id=rr.operational_period_id JOIN organizations requester ON requester.id=rr.requesting_organization_id LEFT JOIN organizations supplier ON supplier.id=rr.supplying_organization_id JOIN users u ON u.id=rr.updated_by WHERE rr.activation_id=? ORDER BY FIELD(rr.status,'requested','approved','assigned','en_route','on_scene','fulfilled','released','denied','cancelled'),FIELD(rr.priority,'immediate','high','routine','low'),rr.request_number");
        $stmt->execute([$activation['id']]);
        $resourceRequests=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        $editingResourceRequest=null;$editingResourceRequestId=(int)Request::input('resource_id');if($editingResourceRequestId&&Auth::can('eoc.manage'))foreach($resourceRequests as $item)if((int)$item['id']===$editingResourceRequestId){$editingResourceRequest=$item;break;}
        $resourceOrganizations=[];if(Auth::can('eoc.manage'))$resourceOrganizations=\App\Core\SingleAgencyMode::organizations();
        $stmt=$pdo->prepare('SELECT le.*,op.period_number,u.name created_by_name,incident.name incident_name,objective.objective_number,resource.request_number,superseded.entry_number superseded_entry_number FROM eoc_log_entries le LEFT JOIN operational_periods op ON op.id=le.operational_period_id JOIN users u ON u.id=le.created_by LEFT JOIN incidents incident ON incident.id=le.incident_id LEFT JOIN eoc_operational_objectives objective ON objective.id=le.objective_id LEFT JOIN eoc_resource_requests resource ON resource.id=le.resource_request_id LEFT JOIN eoc_log_entries superseded ON superseded.id=le.supersedes_entry_id WHERE le.activation_id=? ORDER BY le.occurred_at DESC,le.entry_number DESC');
        $stmt->execute([$activation['id']]);
        $logEntries=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        $correctionEntry=null;$correctionId=(int)Request::input('correct_log_id');if($correctionId&&Auth::can('eoc.manage'))foreach($logEntries as $item)if((int)$item['id']===$correctionId&&!$item['superseded_at']){$correctionEntry=$item;break;}
        $stmt=$pdo->prepare("SELECT sa.*,op.period_number,o.name organization_name,u.name account_name,updated.name updated_by_name FROM eoc_staffing_assignments sa LEFT JOIN operational_periods op ON op.id=sa.operational_period_id JOIN organizations o ON o.id=sa.organization_id LEFT JOIN users u ON u.id=sa.user_id JOIN users updated ON updated.id=sa.updated_by WHERE sa.activation_id=? ORDER BY FIELD(sa.status,'checked_in','assigned','released','cancelled'),sa.section_name,sa.position_title,sa.person_name");$stmt->execute([$activation['id']]);$staffingAssignments=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        $editingStaffing=null;$staffingId=(int)Request::input('staffing_id');if($staffingId&&Auth::can('eoc.manage'))foreach($staffingAssignments as $item)if((int)$item['id']===$staffingId){$editingStaffing=$item;break;}
        $staffingOrganizations=[];$staffingUsers=[];if(Auth::can('eoc.manage')){$staffingOrganizations=\App\Core\SingleAgencyMode::organizations();if(\App\Core\SingleAgencyMode::enabled()){$q=$pdo->prepare('SELECT u.id,u.name,u.email,uo.organization_id,o.name organization_name FROM users u JOIN user_organizations uo ON uo.user_id=u.id AND uo.is_active=1 JOIN organizations o ON o.id=uo.organization_id AND o.is_active=1 WHERE u.is_active=1 AND uo.organization_id=? ORDER BY u.name,o.name');$q->execute([\App\Core\SingleAgencyMode::organizationId()]);$staffingUsers=$q->fetchAll();}else $staffingUsers=$pdo->query('SELECT u.id,u.name,u.email,uo.organization_id,o.name organization_name FROM users u JOIN user_organizations uo ON uo.user_id=u.id AND uo.is_active=1 JOIN organizations o ON o.id=uo.organization_id AND o.is_active=1 WHERE u.is_active=1 ORDER BY u.name,o.name')->fetchAll();}
        $stmt=$pdo->prepare('SELECT h.*,op.period_number,ack.name acknowledged_by_name FROM eoc_operational_handoffs h LEFT JOIN operational_periods op ON op.id=h.operational_period_id LEFT JOIN users ack ON ack.id=h.acknowledged_by WHERE h.activation_id=? ORDER BY h.handoff_at DESC,h.id DESC');$stmt->execute([$activation['id']]);$handoffs=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
        View::render('eoc/show', compact('activation', 'periods', 'incidents', 'available','formalStatus','eei','editingEei','objectives','editingObjective','resourceRequests','editingResourceRequest','resourceOrganizations','logEntries','correctionEntry','staffingAssignments','editingStaffing','staffingOrganizations','staffingUsers','handoffs'));
    }

    public function linkIncident(): void
    {
        Auth::requirePermission('eoc.manage');
        Csrf::verify();
        $activation = $this->activation((int) Request::input('activation_id'), true);
        if ($activation['voided_at']) throw new HttpException(409, 'Restore this activation before changing it.');
        $incidentId = (int) Request::input('incident_id');
        if (!AgencyScope::incidentCan($incidentId, 'view')) throw new HttpException(404, 'Incident not found.');
        $stmt = Database::connection()->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        if (!$incident || $incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id'])) throw new HttpException(404, 'Incident not found.');
        Database::connection()->prepare('INSERT IGNORE INTO eoc_incidents(activation_id,incident_id) VALUES(?,?)')->execute([$activation['id'], $incidentId]);
        Audit::log('eoc.incident_linked', 'eoc_activation', $activation['id'], ['incident_id' => $incidentId]);
        Url::redirect('eoc/view?id=' . $activation['id']);
    }

    public function addPeriod(): void
    {
        Auth::requirePermission('eoc.manage');
        Csrf::verify();
        $activation = $this->activation((int) Request::input('activation_id'), true);
        if ($activation['voided_at']) throw new HttpException(409, 'Restore this activation before changing it.');
        $start = strtotime((string) Request::input('start_at'));
        $end = strtotime((string) Request::input('end_at'));
        if (!$start || !$end || $end <= $start) throw new HttpException(422, 'Enter a valid operational-period start and end.');
        $details = array_map(static fn($value) => trim((string) $value), [Request::input('objectives'), Request::input('situation_summary'), Request::input('weather_summary'), Request::input('safety_message'), Request::input('shift_notes')]);
        if (array_filter($details, static fn($value) => mb_strlen($value) > 30000)) throw new HttpException(422, 'One or more operational-period fields exceed the permitted length.');
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT id FROM eoc_activations WHERE id=? FOR UPDATE');
            $lock->execute([$activation['id']]);
            $stmt = $pdo->prepare('SELECT COALESCE(MAX(period_number),0)+1 FROM operational_periods WHERE activation_id=?');
            $stmt->execute([$activation['id']]);
            $number = (int) $stmt->fetchColumn();
            $pdo->prepare('INSERT INTO operational_periods(activation_id,period_number,start_at,end_at,objectives,situation_summary,weather_summary,safety_message,shift_notes,created_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$activation['id'], $number, date('Y-m-d H:i:s', $start), date('Y-m-d H:i:s', $end), ...$details, Auth::user()['id']]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('eoc.operational_period_created', 'eoc_activation', $activation['id'], ['period' => $number]);
        EventBus::publish('eoc.operational_period_created', 'eoc_activation', (int) $activation['id'], (int) $activation['organization_id'], ['period' => $number]);
        Url::redirect('eoc/view?id=' . $activation['id']);
    }

    public function saveEei():void
    {
        Auth::requirePermission('eoc.manage');Csrf::verify();$activation=$this->activation((int)Request::input('activation_id'),true);if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');$pdo=Database::connection();$id=(int)Request::input('id');
        if($id){$stmt=$pdo->prepare('SELECT id FROM eoc_essential_information WHERE id=? AND activation_id=?');$stmt->execute([$id,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(404,'Information requirement not found.');}
        $categories=['Command','Operations','Planning','Logistics','Public Information','Safety','Infrastructure','Weather','Other'];$category=trim((string)Request::input('category'));$title=trim((string)Request::input('title'));$value=trim((string)Request::input('current_value'));$source=trim((string)Request::input('source_name'));$owner=trim((string)Request::input('assigned_to'));$notes=trim((string)Request::input('notes'));$status=(string)Request::input('status','needed');$sensitivity=(string)Request::input('sensitivity','internal');
        if(!in_array($category,$categories,true)||!in_array($status,['needed','monitoring','verified','not_applicable'],true)||!in_array($sensitivity,['internal','restricted'],true)||$title===''||mb_strlen($title)>190||mb_strlen($value)>10000||mb_strlen($source)>255||mb_strlen($owner)>190||mb_strlen($notes)>5000)throw new HttpException(422,'Enter a valid EEI category, status, sensitivity, title, and supporting details.');if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted EEIs require restricted-record access for this organization.');
        $periodId=(int)Request::input('operational_period_id')?:null;if($periodId){$stmt=$pdo->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$stmt->execute([$periodId,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $sourceTime=$this->optionalDateTime('source_at');$verifiedAt=$status==='verified'?date('Y-m-d H:i:s'):null;$userId=(int)Auth::user()['id'];
        if($id){$pdo->prepare('UPDATE eoc_essential_information SET operational_period_id=?,category=?,title=?,current_value=?,status=?,source_name=?,source_at=?,verified_at=?,assigned_to=?,sensitivity=?,notes=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$periodId,$category,$title,$value?:null,$status,$source?:null,$sourceTime,$verifiedAt,$owner?:null,$sensitivity,$notes?:null,$userId,$id]);$event='eoc.eei_updated';}
        else{$pdo->prepare('INSERT INTO eoc_essential_information(activation_id,operational_period_id,category,title,current_value,status,source_name,source_at,verified_at,assigned_to,sensitivity,notes,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$activation['id'],$periodId,$category,$title,$value?:null,$status,$source?:null,$sourceTime,$verifiedAt,$owner?:null,$sensitivity,$notes?:null,$userId,$userId]);$id=(int)$pdo->lastInsertId();$event='eoc.eei_created';}
        Audit::log($event,'eoc_essential_information',$id,['activation_id'=>$activation['id'],'status'=>$status,'sensitivity'=>$sensitivity]);Session::flash('success','Essential information requirement saved.');Url::redirect('eoc/view?id='.$activation['id'].'#essential-information');
    }

    public function saveObjective():void
    {
        Auth::requirePermission('eoc.manage');
        Csrf::verify();
        $activation=$this->activation((int)Request::input('activation_id'),true);
        if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');
        $pdo=Database::connection();
        $id=(int)Request::input('id');
        $current=null;
        if($id){
            $stmt=$pdo->prepare('SELECT * FROM eoc_operational_objectives WHERE id=? AND activation_id=?');
            $stmt->execute([$id,$activation['id']]);
            $current=$stmt->fetch();
            if(!$current)throw new HttpException(404,'Operational objective not found.');
        }
        $title=trim((string)Request::input('title'));
        $description=trim((string)Request::input('description'));
        $owner=trim((string)Request::input('assigned_to'));
        $completionNotes=trim((string)Request::input('completion_notes'));
        $priority=(string)Request::input('priority','medium');
        $status=(string)Request::input('status','planned');
        $sensitivity=(string)Request::input('sensitivity','internal');
        if($title===''||mb_strlen($title)>190||mb_strlen($description)>10000||mb_strlen($owner)>190||mb_strlen($completionNotes)>5000||!in_array($priority,['high','medium','low'],true)||!in_array($status,['planned','in_progress','completed','deferred','cancelled'],true)||!in_array($sensitivity,['internal','restricted'],true))throw new HttpException(422,'Enter a valid objective, priority, status, sensitivity, and supporting details.');
        if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted objectives require restricted-record access for this organization.');
        $periodId=(int)Request::input('operational_period_id')?:null;
        if($periodId){$stmt=$pdo->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$stmt->execute([$periodId,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $targetAt=$this->optionalDateTime('target_at');
        $completedAt=$status==='completed'?($current['completed_at']??date('Y-m-d H:i:s')):null;
        $userId=(int)Auth::user()['id'];
        if($id){
            $pdo->prepare('UPDATE eoc_operational_objectives SET operational_period_id=?,title=?,description=?,priority=?,status=?,assigned_to=?,target_at=?,completed_at=?,completion_notes=?,sensitivity=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$periodId,$title,$description?:null,$priority,$status,$owner?:null,$targetAt,$completedAt,$completionNotes?:null,$sensitivity,$userId,$id]);
            $event='eoc.objective_updated';
        }else{
            $pdo->beginTransaction();
            try{
                $lock=$pdo->prepare('SELECT id FROM eoc_activations WHERE id=? FOR UPDATE');$lock->execute([$activation['id']]);$lock->fetch();$lock->closeCursor();
                $stmt=$pdo->prepare('SELECT COALESCE(MAX(objective_number),0)+1 FROM eoc_operational_objectives WHERE activation_id=?');$stmt->execute([$activation['id']]);$number=(int)$stmt->fetchColumn();$stmt->closeCursor();
                $pdo->prepare('INSERT INTO eoc_operational_objectives(activation_id,operational_period_id,objective_number,title,description,priority,status,assigned_to,target_at,completed_at,completion_notes,sensitivity,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$activation['id'],$periodId,$number,$title,$description?:null,$priority,$status,$owner?:null,$targetAt,$completedAt,$completionNotes?:null,$sensitivity,$userId,$userId]);
                $id=(int)$pdo->lastInsertId();
                $pdo->commit();
            }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
            $event='eoc.objective_created';
        }
        Audit::log($event,'eoc_operational_objective',$id,['activation_id'=>$activation['id'],'status'=>$status,'priority'=>$priority,'sensitivity'=>$sensitivity]);
        Session::flash('success','Operational objective saved.');
        Url::redirect('eoc/view?id='.$activation['id'].'#operational-objectives');
    }

    public function saveResourceRequest():void
    {
        Auth::requirePermission('eoc.manage');
        Csrf::verify();
        $activation=$this->activation((int)Request::input('activation_id'),true);
        if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');
        $pdo=Database::connection();
        $id=(int)Request::input('id');
        $current=null;
        if($id){$stmt=$pdo->prepare('SELECT * FROM eoc_resource_requests WHERE id=? AND activation_id=?');$stmt->execute([$id,$activation['id']]);$current=$stmt->fetch();if(!$current)throw new HttpException(404,'Resource request not found.');}
        $resourceName=trim((string)Request::input('resource_name'));
        $description=trim((string)Request::input('description'));
        $unit=trim((string)Request::input('quantity_unit'));
        $requestedBy=trim((string)Request::input('requested_by'));
        $assignedResource=trim((string)Request::input('assigned_resource'));
        $notes=trim((string)Request::input('notes'));
        $quantity=filter_var(Request::input('quantity'),FILTER_VALIDATE_FLOAT);
        $priority=(string)Request::input('priority','routine');
        $status=(string)Request::input('status','requested');
        $sensitivity=(string)Request::input('sensitivity','internal');
        if($resourceName===''||mb_strlen($resourceName)>190||mb_strlen($description)>10000||mb_strlen($unit)>50||mb_strlen($requestedBy)>190||mb_strlen($assignedResource)>255||mb_strlen($notes)>5000||$quantity===false||$quantity<=0||$quantity>9999999999||!in_array($priority,['immediate','high','routine','low'],true)||!in_array($status,['requested','approved','assigned','en_route','on_scene','fulfilled','released','denied','cancelled'],true)||!in_array($sensitivity,['internal','restricted'],true))throw new HttpException(422,'Enter a valid resource, positive quantity, unit, priority, status, sensitivity, and supporting details.');
        if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted resource requests require restricted-record access for this organization.');
        $periodId=(int)Request::input('operational_period_id')?:null;if($periodId){$stmt=$pdo->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$stmt->execute([$periodId,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $requestingOrganizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('requesting_organization_id');
        $supplyingOrganizationId=\App\Core\SingleAgencyMode::enabled()?null:((int)Request::input('supplying_organization_id')?:null);
        $organizationIds=[$requestingOrganizationId];if($supplyingOrganizationId)$organizationIds[]=$supplyingOrganizationId;
        $marks=implode(',',array_fill(0,count($organizationIds),'?'));$stmt=$pdo->prepare("SELECT COUNT(*) FROM organizations WHERE is_active=1 AND id IN ($marks)");$stmt->execute($organizationIds);if((int)$stmt->fetchColumn()!==count(array_unique($organizationIds)))throw new HttpException(422,'Select active requesting and supplying organizations.');
        $neededAt=$this->optionalDateTime('needed_at');
        $fulfilledAt=in_array($status,['fulfilled','released'],true)?($current['fulfilled_at']??date('Y-m-d H:i:s')):null;
        $userId=(int)Auth::user()['id'];
        if($id){
            $pdo->prepare('UPDATE eoc_resource_requests SET operational_period_id=?,requesting_organization_id=?,supplying_organization_id=?,resource_name=?,description=?,quantity=?,quantity_unit=?,priority=?,status=?,requested_by=?,assigned_resource=?,needed_at=?,fulfilled_at=?,notes=?,sensitivity=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$periodId,$requestingOrganizationId,$supplyingOrganizationId,$resourceName,$description?:null,$quantity,$unit?:null,$priority,$status,$requestedBy?:null,$assignedResource?:null,$neededAt,$fulfilledAt,$notes?:null,$sensitivity,$userId,$id]);
            $event='eoc.resource_request_updated';
        }else{
            $pdo->beginTransaction();
            try{
                $lock=$pdo->prepare('SELECT id FROM eoc_activations WHERE id=? FOR UPDATE');$lock->execute([$activation['id']]);$lock->fetch();$lock->closeCursor();
                $stmt=$pdo->prepare('SELECT COALESCE(MAX(request_number),0)+1 FROM eoc_resource_requests WHERE activation_id=?');$stmt->execute([$activation['id']]);$number=(int)$stmt->fetchColumn();$stmt->closeCursor();
                $pdo->prepare('INSERT INTO eoc_resource_requests(activation_id,operational_period_id,request_number,requesting_organization_id,supplying_organization_id,resource_name,description,quantity,quantity_unit,priority,status,requested_by,assigned_resource,needed_at,fulfilled_at,notes,sensitivity,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$activation['id'],$periodId,$number,$requestingOrganizationId,$supplyingOrganizationId,$resourceName,$description?:null,$quantity,$unit?:null,$priority,$status,$requestedBy?:null,$assignedResource?:null,$neededAt,$fulfilledAt,$notes?:null,$sensitivity,$userId,$userId]);
                $id=(int)$pdo->lastInsertId();$pdo->commit();
            }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
            $event='eoc.resource_request_created';
        }
        Audit::log($event,'eoc_resource_request',$id,['activation_id'=>$activation['id'],'status'=>$status,'priority'=>$priority,'sensitivity'=>$sensitivity]);
        Session::flash('success','Resource request saved.');
        Url::redirect('eoc/view?id='.$activation['id'].'#resource-status');
    }

    public function saveLogEntry():void
    {
        Auth::requirePermission('eoc.manage');Csrf::verify();$activation=$this->activation((int)Request::input('activation_id'),true);if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');$pdo=Database::connection();
        $category=(string)Request::input('category','activity');$summary=trim((string)Request::input('summary'));$details=trim((string)Request::input('details'));$responsible=trim((string)Request::input('responsible_party'));$sensitivity=(string)Request::input('sensitivity','internal');$significant=Request::input('is_significant')==='1'?1:0;
        if(!in_array($category,['activity','decision','coordination','notification','command_direction','safety','resource_update'],true)||$summary===''||mb_strlen($summary)>190||mb_strlen($details)>10000||mb_strlen($responsible)>190||!in_array($sensitivity,['internal','restricted'],true))throw new HttpException(422,'Enter a valid log category, summary, sensitivity, and supporting details.');
        if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted log entries require restricted-record access for this organization.');
        $occurredAt=$this->optionalDateTime('occurred_at')??date('Y-m-d H:i:s');
        $periodId=(int)Request::input('operational_period_id')?:null;if($periodId){$stmt=$pdo->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$stmt->execute([$periodId,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $incidentId=(int)Request::input('incident_id')?:null;if($incidentId){$stmt=$pdo->prepare('SELECT i.organization_id,i.is_restricted FROM eoc_incidents ei JOIN incidents i ON i.id=ei.incident_id WHERE ei.activation_id=? AND i.id=? AND i.voided_at IS NULL');$stmt->execute([$activation['id'],$incidentId]);$incident=$stmt->fetch();if(!$incident||!AgencyScope::incidentCan($incidentId,'view')||$incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id']))throw new HttpException(422,'Select a viewable incident linked to this activation.');}
        $objectiveId=(int)Request::input('objective_id')?:null;if($objectiveId){$stmt=$pdo->prepare('SELECT id,sensitivity FROM eoc_operational_objectives WHERE id=? AND activation_id=?');$stmt->execute([$objectiveId,$activation['id']]);$linked=$stmt->fetch();if(!$linked||$linked['sensitivity']==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(422,'Select a viewable objective from this activation.');}
        $resourceId=(int)Request::input('resource_request_id')?:null;if($resourceId){$stmt=$pdo->prepare('SELECT id,sensitivity FROM eoc_resource_requests WHERE id=? AND activation_id=?');$stmt->execute([$resourceId,$activation['id']]);$linked=$stmt->fetch();if(!$linked||$linked['sensitivity']==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(422,'Select a viewable resource request from this activation.');}
        $supersedesId=(int)Request::input('supersedes_entry_id')?:null;$superseded=null;if($supersedesId){$stmt=$pdo->prepare('SELECT id,entry_number,sensitivity,superseded_at FROM eoc_log_entries WHERE id=? AND activation_id=?');$stmt->execute([$supersedesId,$activation['id']]);$superseded=$stmt->fetch();if(!$superseded||$superseded['superseded_at']||$superseded['sensitivity']==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(409,'The selected log entry cannot be corrected.');}
        $userId=(int)Auth::user()['id'];$pdo->beginTransaction();try{$lock=$pdo->prepare('SELECT id FROM eoc_activations WHERE id=? FOR UPDATE');$lock->execute([$activation['id']]);$lock->fetch();$lock->closeCursor();if($supersedesId){$mark=$pdo->prepare('UPDATE eoc_log_entries SET superseded_at=NOW() WHERE id=? AND activation_id=? AND superseded_at IS NULL');$mark->execute([$supersedesId,$activation['id']]);if($mark->rowCount()!==1)throw new HttpException(409,'The selected log entry was already corrected.');}$stmt=$pdo->prepare('SELECT COALESCE(MAX(entry_number),0)+1 FROM eoc_log_entries WHERE activation_id=?');$stmt->execute([$activation['id']]);$number=(int)$stmt->fetchColumn();$stmt->closeCursor();$pdo->prepare('INSERT INTO eoc_log_entries(activation_id,operational_period_id,entry_number,occurred_at,category,summary,details,responsible_party,incident_id,objective_id,resource_request_id,is_significant,sensitivity,supersedes_entry_id,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())')->execute([$activation['id'],$periodId,$number,$occurredAt,$category,$summary,$details?:null,$responsible?:null,$incidentId,$objectiveId,$resourceId,$significant,$sensitivity,$supersedesId,$userId]);$id=(int)$pdo->lastInsertId();$pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        $event=$supersedesId?'eoc.log_entry_corrected':'eoc.log_entry_created';Audit::log($event,'eoc_log_entry',$id,['activation_id'=>$activation['id'],'entry_number'=>$number,'category'=>$category,'significant'=>(bool)$significant,'sensitivity'=>$sensitivity,'supersedes_entry_number'=>$superseded['entry_number']??null]);Session::flash('success',$supersedesId?'Corrected log entry recorded without overwriting the original.':'EOC log entry recorded.');Url::redirect('eoc/view?id='.$activation['id'].'#activity-log');
    }

    public function logReport():void
    {
        Auth::requirePermission('eoc.view');$activation=$this->activation((int)Request::input('id'));$entries=$this->visibleLogEntries($activation);View::render('eoc/activity-log-report',compact('activation','entries'),'print');
    }

    public function logExport():void
    {
        Auth::requirePermission('eoc.view');$activation=$this->activation((int)Request::input('id'));$entries=$this->visibleLogEntries($activation);$out=fopen('php://temp','w+b');if($out===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($out,"\xEF\xBB\xBF");fputcsv($out,['Entry','Occurred at','Category','Summary','Details','Responsible party','Operational period','Significant','Sensitivity','Supersedes entry','Recorded by','Recorded at'],',','"','');foreach($entries as $item)fputcsv($out,[$item['entry_number'],$item['occurred_at'],str_replace('_',' ',$item['category']),$this->csvCell($item['summary']),$this->csvCell($item['details']),$this->csvCell($item['responsible_party']),$item['period_number'],$item['is_significant']?'Yes':'No',$item['sensitivity'],$item['superseded_entry_number'],$this->csvCell($item['created_by_name']),$item['created_at']],',','"','');rewind($out);$csv=stream_get_contents($out);fclose($out);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('eoc.log_exported','eoc_activation',(int)$activation['id'],['records'=>count($entries),'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="eoc-activity-log-'.preg_replace('/[^A-Za-z0-9_-]/','-',(string)$activation['activation_number']).'-'.date('Ymd-His').'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }

    private function visibleLogEntries(array $activation):array
    {
        $stmt=Database::connection()->prepare('SELECT le.*,op.period_number,u.name created_by_name,superseded.entry_number superseded_entry_number FROM eoc_log_entries le LEFT JOIN operational_periods op ON op.id=le.operational_period_id JOIN users u ON u.id=le.created_by LEFT JOIN eoc_log_entries superseded ON superseded.id=le.supersedes_entry_id WHERE le.activation_id=? ORDER BY le.occurred_at,le.entry_number');$stmt->execute([$activation['id']]);return array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));
    }

    private function csvCell(mixed $value):string{return \App\Core\Csv::cell($value);}

    public function saveStaffingAssignment():void
    {
        Auth::requirePermission('eoc.manage');Csrf::verify();$activation=$this->activation((int)Request::input('activation_id'),true);if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');$pdo=Database::connection();$id=(int)Request::input('id');$current=null;if($id){$stmt=$pdo->prepare('SELECT * FROM eoc_staffing_assignments WHERE id=? AND activation_id=?');$stmt->execute([$id,$activation['id']]);$current=$stmt->fetch();if(!$current)throw new HttpException(404,'Staffing assignment not found.');}
        $organizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('organization_id');$userId=(int)Request::input('user_id')?:null;$personName=trim((string)Request::input('person_name'));$position=trim((string)Request::input('position_title'));$section=trim((string)Request::input('section_name'));$contact=trim((string)Request::input('contact_method'));$workLocation=trim((string)Request::input('work_location'));$handoff=trim((string)Request::input('handoff_notes'));$status=(string)Request::input('status','assigned');$locationMode=(string)Request::input('location_mode','physical');$sensitivity=(string)Request::input('sensitivity','internal');
        if(!$organizationId||(!$userId&&$personName==='')||$position===''||mb_strlen($personName)>190||mb_strlen($position)>190||mb_strlen($section)>100||mb_strlen($contact)>255||mb_strlen($workLocation)>255||mb_strlen($handoff)>5000||!in_array($status,['assigned','checked_in','released','cancelled'],true)||!in_array($locationMode,['physical','virtual','field','hybrid'],true)||!in_array($sensitivity,['internal','restricted'],true))throw new HttpException(422,'Enter a valid person, position, organization, status, work mode, sensitivity, and supporting details.');if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted staffing assignments require restricted-record access for this organization.');
        $stmt=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$stmt->execute([$organizationId]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an active organization.');if($userId){$stmt=$pdo->prepare('SELECT u.name FROM users u JOIN user_organizations uo ON uo.user_id=u.id AND uo.organization_id=? AND uo.is_active=1 WHERE u.id=? AND u.is_active=1');$stmt->execute([$organizationId,$userId]);$accountName=$stmt->fetchColumn();if(!$accountName)throw new HttpException(422,'Select an active user who belongs to the selected organization.');$personName=(string)$accountName;}
        $periodId=(int)Request::input('operational_period_id')?:null;if($periodId){$stmt=$pdo->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$stmt->execute([$periodId,$activation['id']]);if(!$stmt->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $checkIn=$this->optionalDateTime('check_in_at');$releaseAt=$this->optionalDateTime('release_at');if($releaseAt&&$checkIn&&$releaseAt<$checkIn)throw new HttpException(422,'Release time cannot be earlier than check-in time.');if($status==='checked_in'&&!$checkIn)$checkIn=date('Y-m-d H:i:s');if($status==='released'&&!$releaseAt)$releaseAt=date('Y-m-d H:i:s');if(!in_array($status,['released'],true))$releaseAt=null;$updatedBy=(int)Auth::user()['id'];
        $values=[$periodId,$organizationId,$userId,$personName,$position,$section?:null,$status,$locationMode,$workLocation?:null,$contact?:null,$checkIn,$releaseAt,$handoff?:null,$sensitivity,$updatedBy];if($id){$pdo->prepare('UPDATE eoc_staffing_assignments SET operational_period_id=?,organization_id=?,user_id=?,person_name=?,position_title=?,section_name=?,status=?,location_mode=?,work_location=?,contact_method=?,check_in_at=?,release_at=?,handoff_notes=?,sensitivity=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$values,$id]);$event='eoc.staffing_updated';}else{$pdo->prepare('INSERT INTO eoc_staffing_assignments(activation_id,operational_period_id,organization_id,user_id,person_name,position_title,section_name,status,location_mode,work_location,contact_method,check_in_at,release_at,handoff_notes,sensitivity,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$activation['id'],...array_slice($values,0,14),$updatedBy,$updatedBy]);$id=(int)$pdo->lastInsertId();$event='eoc.staffing_created';}
        Audit::log($event,'eoc_staffing_assignment',$id,['activation_id'=>$activation['id'],'organization_id'=>$organizationId,'status'=>$status,'location_mode'=>$locationMode,'sensitivity'=>$sensitivity]);Session::flash('success','EOC staffing assignment saved.');Url::redirect('eoc/view?id='.$activation['id'].'#staffing');
    }

    public function staffingReport():void
    {
        Auth::requirePermission('eoc.view');$activation=$this->activation((int)Request::input('id'));$stmt=Database::connection()->prepare("SELECT sa.*,op.period_number,o.name organization_name FROM eoc_staffing_assignments sa LEFT JOIN operational_periods op ON op.id=sa.operational_period_id JOIN organizations o ON o.id=sa.organization_id WHERE sa.activation_id=? ORDER BY FIELD(sa.status,'checked_in','assigned','released','cancelled'),sa.section_name,sa.position_title,sa.person_name");$stmt->execute([$activation['id']]);$assignments=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));View::render('eoc/staffing-report',compact('activation','assignments'),'print');
    }

    public function saveHandoff():void
    {
        Auth::requirePermission('eoc.manage');Csrf::verify();$activation=$this->activation((int)Request::input('activation_id'),true);if($activation['voided_at'])throw new HttpException(409,'Restore this activation before changing it.');
        $periodId=(int)Request::input('operational_period_id')?:null;if($periodId){$s=Database::connection()->prepare('SELECT id FROM operational_periods WHERE id=? AND activation_id=?');$s->execute([$periodId,$activation['id']]);if(!$s->fetchColumn())throw new HttpException(422,'Select an operational period from this activation.');}
        $out=trim((string)Request::input('outgoing_supervisor'));$in=trim((string)Request::input('incoming_supervisor'));$handoffAt=trim((string)Request::input('handoff_at'));$followOwner=trim((string)Request::input('follow_up_owner'));$followDue=trim((string)Request::input('follow_up_due_at'));$sensitivity=(string)Request::input('sensitivity','internal');$fields=[];foreach(['current_situation','priorities','safety_concerns','unmet_needs','outstanding_resources','staffing_changes','facility_equipment_issues','follow_up_actions'] as $key){$fields[$key]=trim((string)Request::input($key));}
        if($out===''||mb_strlen($out)>190||mb_strlen($in)>190||mb_strlen($followOwner)>190||!in_array($sensitivity,['internal','restricted'],true)||($handoffAt!==''&&!strtotime($handoffAt))||($followDue!==''&&!strtotime($followDue)))throw new HttpException(422,'Enter valid supervisor, handoff time, follow-up, and sensitivity values.');foreach($fields as $value)if(mb_strlen($value)>10000)throw new HttpException(422,'Handoff detail fields cannot exceed 10,000 characters.');if($sensitivity==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted handoffs require restricted-record access for this organization.');
        $at=$handoffAt===''?date('Y-m-d H:i:s'):date('Y-m-d H:i:s',strtotime($handoffAt));$due=$followDue===''?null:date('Y-m-d H:i:s',strtotime($followDue));$pdo=Database::connection();$pdo->prepare('INSERT INTO eoc_operational_handoffs(activation_id,operational_period_id,outgoing_supervisor,incoming_supervisor,handoff_at,status,current_situation,priorities,safety_concerns,unmet_needs,outstanding_resources,staffing_changes,facility_equipment_issues,follow_up_actions,follow_up_owner,follow_up_due_at,sensitivity,created_by,created_at,updated_by,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),?,NOW())')->execute([$activation['id'],$periodId,$out,$in?:null,$at,'draft',$fields['current_situation']?:null,$fields['priorities']?:null,$fields['safety_concerns']?:null,$fields['unmet_needs']?:null,$fields['outstanding_resources']?:null,$fields['staffing_changes']?:null,$fields['facility_equipment_issues']?:null,$fields['follow_up_actions']?:null,$followOwner?:null,$due,$sensitivity,Auth::user()['id'],Auth::user()['id']]);$id=(int)$pdo->lastInsertId();Audit::log('eoc.handoff_created','eoc_operational_handoff',$id,['activation_id'=>$activation['id'],'operational_period_id'=>$periodId,'sensitivity'=>$sensitivity]);Session::flash('success','EOC handoff saved.');Url::redirect('eoc/view?id='.$activation['id'].'#handoffs');
    }

    public function acknowledgeHandoff():void
    {
        Auth::requirePermission('eoc.manage');Csrf::verify();$activation=$this->activation((int)Request::input('activation_id'),true);$id=(int)Request::input('id');$pdo=Database::connection();$stmt=$pdo->prepare('SELECT id,status,sensitivity FROM eoc_operational_handoffs WHERE id=? AND activation_id=?');$stmt->execute([$id,$activation['id']]);$handoff=$stmt->fetch();if(!$handoff)throw new HttpException(404,'Handoff not found.');if($handoff['status']!=='draft')throw new HttpException(409,'Only a draft handoff can be acknowledged.');if($handoff['sensitivity']==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id']))throw new HttpException(403,'Restricted handoffs require restricted-record access for this organization.');$notes=trim((string)Request::input('acknowledgement_notes'));if(mb_strlen($notes)>5000)throw new HttpException(422,'Acknowledgement notes cannot exceed 5,000 characters.');$pdo->prepare('UPDATE eoc_operational_handoffs SET status="acknowledged",acknowledgement_notes=?,acknowledged_by=?,acknowledged_at=NOW(),updated_by=?,updated_at=NOW() WHERE id=? AND status="draft"')->execute([$notes?:null,Auth::user()['id'],Auth::user()['id'],$id]);Audit::log('eoc.handoff_acknowledged','eoc_operational_handoff',$id,['activation_id'=>$activation['id'],'sensitivity'=>$handoff['sensitivity']]);Session::flash('success','EOC handoff acknowledged.');Url::redirect('eoc/view?id='.$activation['id'].'#handoffs');
    }

    public function supersedeHandoff():void
    {
        Auth::requirePermission('eoc.manage'); Csrf::verify(); $activation=$this->activation((int)Request::input('activation_id'),true); $id=(int)Request::input('id'); $pdo=Database::connection();
        $s=$pdo->prepare('SELECT id,status,sensitivity FROM eoc_operational_handoffs WHERE id=? AND activation_id=?'); $s->execute([$id,$activation['id']]); $h=$s->fetch();
        if(!$h) throw new HttpException(404,'Handoff not found.'); if($h['status']==='superseded') throw new HttpException(409,'Handoff is already superseded.'); if($h['sensitivity']==='restricted'&&!AgencyScope::canViewRestricted((int)$activation['organization_id'])) throw new HttpException(403,'Restricted handoffs require restricted-record access for this organization.');
        $pdo->prepare('UPDATE eoc_operational_handoffs SET status="superseded",updated_by=?,updated_at=NOW() WHERE id=? AND status<>"superseded"')->execute([Auth::user()['id'],$id]); Audit::log('eoc.handoff_superseded','eoc_operational_handoff',$id,['activation_id'=>$activation['id'],'sensitivity'=>$h['sensitivity']]); Session::flash('success','Handoff marked superseded; its history was preserved.'); Url::redirect('eoc/view?id='.$activation['id'].'#handoffs');
    }

    public function handoffReport():void
    {
        Auth::requirePermission('eoc.view');$activation=$this->activation((int)Request::input('id'));$stmt=Database::connection()->prepare('SELECT h.*,op.period_number,ack.name acknowledged_by_name FROM eoc_operational_handoffs h LEFT JOIN operational_periods op ON op.id=h.operational_period_id LEFT JOIN users ack ON ack.id=h.acknowledged_by WHERE h.activation_id=? ORDER BY h.handoff_at DESC,h.id DESC');$stmt->execute([$activation['id']]);$handoffs=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$activation['organization_id'])));View::render('eoc/handoff-report',compact('activation','handoffs'),'print');
    }

    private function optionalDateTime(string $key):?string{$value=trim((string)Request::input($key));if($value==='')return null;$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);$errors=\DateTimeImmutable::getLastErrors();if(!$date||($errors!==false&&($errors['warning_count']||$errors['error_count']))||$date->format('Y-m-d\TH:i')!==$value)throw new HttpException(422,'Enter a valid date and time.');return $date->format('Y-m-d H:i:s');}
}
