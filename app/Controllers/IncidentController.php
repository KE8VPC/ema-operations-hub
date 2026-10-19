<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\HttpException;
use App\Core\OperationalNotifications;
use App\Core\Request;
use App\Core\ProtectedFileResponse;
use App\Core\Session;
use App\Core\UploadStorage;
use App\Core\Url;
use App\Core\View;

final class IncidentController
{
    private function incident(int $id): array
    {
        [$scope, $args] = AgencyScope::incidentSql('i');
        [$restriction, $restrictionArgs] = AgencyScope::restrictionSql('i');
        $sql = "SELECT i.*,t.name type_name,t.color type_color,s.name status_name,s.slug status_slug,s.color status_color,s.is_closed,p.name priority_name,p.color priority_color,o.name organization_name FROM incidents i JOIN incident_types t ON t.id=i.type_id JOIN incident_statuses s ON s.id=i.status_id JOIN incident_priorities p ON p.id=i.priority_id JOIN organizations o ON o.id=i.organization_id WHERE i.id=? AND $scope AND $restriction";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$id, ...$args, ...$restrictionArgs]);
        $incident = $stmt->fetch();
        if (!$incident) throw new HttpException(404, 'Incident not found.');
        return $incident;
    }

    private function requireAccess(array $incident, string $level): void
    {
        if (!AgencyScope::incidentCan((int) $incident['id'], $level)) throw new HttpException(403, 'Your agency does not have the required access to this incident.');
    }

    private function requireWritable(array $incident, string $level = 'collaborate'): void
    {
        $this->requireAccess($incident, $level);
        if (in_array($incident['status_slug'], ['closed', 'archived'], true) && !Auth::can('incidents.close') && !Auth::isSystemAdmin()) throw new HttpException(403, 'This incident is closed and requires elevated permission to modify.');
    }

    private function requireOwner(array $incident): void
    {
        $this->requireAccess($incident, 'manager');
        if (!AgencyScope::ownsOrganization((int) $incident['organization_id'], 'update')) throw new HttpException(403, 'Only an authorized member of the owning organization can modify the incident record.');
    }

    public function index(): void
    {
        Auth::requirePermission('incidents.view');
        $pdo=Database::connection();
        [$where,$args]=AgencyScope::incidentSql('i');
        [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        $where.=' AND i.voided_at IS NULL AND '.$restriction;
        array_push($args,...$restrictionArgs);
        $status=(int)Request::input('status');$search=trim((string)Request::input('q'));
        $source=(string)Request::input('source','');if(!in_array($source,['','audio','active911'],true))$source='';
        $perPage=(int)Request::input('per_page',10);if(!in_array($perPage,[10,25,50,100],true))$perPage=10;
        [$audioSql,$activeSql]=\App\Core\IncidentSources::expressions($pdo);
        $where.=' AND '.\App\Core\IncidentSources::filter($source,$audioSql,$activeSql);
        if($status){$where.=' AND i.status_id=?';$args[]=$status;}
        if($search!==''){$where.=' AND (i.incident_number LIKE ? OR i.name LIKE ? OR i.address LIKE ? OR o.name LIKE ?)';$term='%'.$search.'%';array_push($args,$term,$term,$term,$term);}
        $joins='FROM incidents i JOIN incident_types t ON t.id=i.type_id JOIN incident_statuses s ON s.id=i.status_id JOIN incident_priorities p ON p.id=i.priority_id JOIN organizations o ON o.id=i.organization_id';
        $count=$pdo->prepare("SELECT COUNT(*) $joins WHERE $where");$count->execute($args);$total=(int)$count->fetchColumn();
        $lastPage=max(1,(int)ceil($total/$perPage));$page=min($lastPage,max(1,(int)Request::input('page',1)));$offset=($page-1)*$perPage;
        $stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.address,i.location_description,i.is_restricted,i.record_classification,i.opened_at,t.name type_name,s.name status_name,s.color status_color,p.name priority_name,p.color priority_color,o.name organization_name,($audioSql) has_audio,($activeSql) has_active911 $joins WHERE $where ORDER BY i.opened_at DESC,i.id DESC LIMIT $perPage OFFSET $offset");
        $stmt->execute($args);$incidents=$stmt->fetchAll();
        $linkedLocations = [];
        if (Auth::can('active911.view') && isset(\App\Core\ModuleRegistry::enabled()['active911-cad'])) {
            $missingAddressIds = array_map(static fn(array $row): int => (int) $row['id'], array_filter($incidents, static fn(array $row): bool => trim((string) ($row['address'] ?? '')) === ''));
            $linkedLocations = \App\Core\IncidentLocation::linkedCadMany($pdo, $missingAddressIds);
        }
        foreach ($incidents as &$row) {
            $row['display_location'] = $linkedLocations[(int) $row['id']] ?? \App\Core\IncidentLocation::saved($row);
        }
        unset($row);
        $statuses=$pdo->query('SELECT id,name FROM incident_statuses WHERE is_active=1 ORDER BY sort_order')->fetchAll();
        $from=$total?$offset+1:0;$to=min($offset+count($incidents),$total);
        View::render('incidents/index',compact('incidents','statuses','status','search','source','perPage','page','lastPage','total','from','to'));
    }

    public function create(): void { Auth::requirePermission('incidents.create'); $this->form(); }
    public function edit(): void
    {
        Auth::requirePermission('incidents.update');
        $incident = $this->incident((int) Request::input('id'));
        $this->requireOwner($incident);
        $this->form($incident);
    }

    private function form(?array $incident = null): void
    {
        $pdo = Database::connection();
        $types = $pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();
        $statuses = $pdo->query('SELECT id,name FROM incident_statuses WHERE is_active=1 ORDER BY sort_order')->fetchAll();
        $priorities = $pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level')->fetchAll();
        if (Auth::isSystemAdmin()&&\App\Core\SingleAgencyMode::enabled()) { $organizations=\App\Core\SingleAgencyMode::organizations(); }
        elseif (Auth::isSystemAdmin()) { $stmt=$pdo->prepare('SELECT id,name FROM organizations WHERE (is_active=1 AND can_own_incidents=1) OR id=? ORDER BY name');$stmt->execute([(int)($incident['organization_id']??0)]);$organizations=$stmt->fetchAll(); }
        else {
            $ids = AgencyScope::organizationIds(null, $incident ? 'update' : 'create');
            if (!$ids) throw new HttpException(403, 'You do not have an active agency membership that can own this incident.');
            $marks = implode(',', array_fill(0, count($ids), '?'));
            $stmt = $pdo->prepare("SELECT id,name FROM organizations WHERE is_active=1 AND (can_own_incidents=1 OR id=?) AND id IN ($marks) ORDER BY name");
            $stmt->execute([(int)($incident['organization_id']??0),...$ids]);
            $organizations = $stmt->fetchAll();
        }
        $organizations=array_values(array_filter($organizations,static fn($org)=>\App\Core\IncidentAvailability::forAgency((int)$org['id'])));
        View::render('incidents/form', compact('incident', 'types', 'statuses', 'priorities', 'organizations'));
    }

    public function store(): void { $this->save(null); }
    public function update(): void { $this->save((int) Request::input('id')); }

    private function save(?int $id): void
    {
        Auth::requirePermission($id ? 'incidents.update' : 'incidents.create');
        Csrf::verify();
        $pdo = Database::connection();
        $current = $id ? $this->incident($id) : null;
        if ($current) $this->requireOwner($current);
        $organizationId = \App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int) Request::input('organization_id');
        if($current&&$organizationId!==(int)$current['organization_id'])throw new HttpException(409,'Use Correct owning agency on the incident page. A Site Administrator must preview the linked records and sharing changes before moving this incident.');
        \App\Core\IncidentAvailability::requireAgency($organizationId);
        $capability = $id ? 'update' : 'create';
        if (!$organizationId || !AgencyScope::ownsOrganization($organizationId, $capability)) throw new HttpException(403, 'Select an agency membership authorized to own this incident.');
        $eligibleOwner=$pdo->prepare('SELECT can_own_incidents FROM organizations WHERE id=? AND is_active=1');$eligibleOwner->execute([$organizationId]);if(!(int)$eligibleOwner->fetchColumn() && (!$current || $organizationId!==(int)$current['organization_id']))throw new HttpException(422,'The selected organization is not eligible to own new incidents.');
        $name = trim((string) Request::input('name'));
        $typeId = (int) Request::input('type_id');
        $statusId = (int) Request::input('status_id');
        $priorityId = (int) Request::input('priority_id');
        $classification = (string) Request::input('record_classification', 'Operational');
        if (!$name || mb_strlen($name) > 190 || !in_array($classification, ['Operational', 'Exercise', 'Training', 'Test'], true)) throw new HttpException(422, 'Enter a valid incident name and classification.');
        $stmt = $pdo->prepare('SELECT is_closed,slug FROM incident_statuses WHERE id=? AND is_active=1');
        $stmt->execute([$statusId]);
        $newStatus = $stmt->fetch();
        if (!$newStatus) throw new HttpException(422, 'Select a valid active incident status.');
        foreach ([['incident_types', $typeId], ['incident_priorities', $priorityId]] as [$table, $recordId]) {
            $stmt = $pdo->prepare("SELECT id FROM $table WHERE id=? AND is_active=1");
            $stmt->execute([$recordId]);
            if (!$stmt->fetchColumn()) throw new HttpException(422, 'Select valid active incident type and priority values.');
        }
        if (($current && in_array($current['status_slug'], ['closed', 'archived'], true) || $newStatus['is_closed']) && !Auth::can('incidents.close') && !Auth::isSystemAdmin()) throw new HttpException(403, 'Closing or modifying a closed incident requires elevated permission.');
        $reportedAt = $this->date(Request::input('reported_at'));
        $openedAt = $this->date(Request::input('opened_at')) ?: date('Y-m-d H:i:s');
        $latitude = $this->coordinate(Request::input('latitude'), -90, 90, 'latitude');
        $longitude = $this->coordinate(Request::input('longitude'), -180, 180, 'longitude');
        $restricted = Request::input('is_restricted') ? 1 : 0;
        if ($restricted && !AgencyScope::canViewRestricted($organizationId)) throw new HttpException(403, 'You cannot create or retain a restricted incident for this agency.');
        $fields = [$organizationId, $name, $typeId, $statusId, $priorityId, trim((string) Request::input('description')), trim((string) Request::input('address')), trim((string) Request::input('location_description')), $latitude, $longitude, trim((string) Request::input('incident_commander')), $restricted, $classification, $reportedAt, $openedAt, (int) Auth::user()['id']];
        if ($id) {
            $pdo->prepare('UPDATE incidents SET organization_id=?,name=?,type_id=?,status_id=?,priority_id=?,description=?,address=?,location_description=?,latitude=?,longitude=?,incident_commander=?,is_restricted=?,record_classification=?,reported_at=?,opened_at=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$fields, $id]);
            $number = $current['incident_number'];
            $event = 'incident.updated';
        } else {
            $temporary = 'PENDING-' . bin2hex(random_bytes(8));
            $pdo->beginTransaction();
            try {
                $pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,address,location_description,latitude,longitude,incident_commander,is_restricted,record_classification,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$organizationId, $temporary, $name, $typeId, $statusId, $priorityId, $fields[5], $fields[6], $fields[7], $latitude, $longitude, $fields[10], $restricted, $classification, $reportedAt, $openedAt, Auth::user()['id'], Auth::user()['id']]);
                $id = (int) $pdo->lastInsertId();
                $number = 'INC-' . date('Y') . '-' . str_pad((string) $id, 5, '0', STR_PAD_LEFT);
                $pdo->prepare('UPDATE incidents SET incident_number=? WHERE id=?')->execute([$number, $id]);
                $this->applyAutomaticShares($id, $organizationId, (bool) $restricted);
                $pdo->commit();
            } catch (\Throwable $error) {
                if ($pdo->inTransaction()) $pdo->rollBack();
                throw $error;
            }
            $event = 'incident.created';
        }
        $this->syncClosedDates($id, (string) $newStatus['slug']);
        Audit::log($event, 'incident', $id, ['organization_id' => $organizationId]);
        EventBus::publish($event, 'incident', $id, $organizationId, ['incident_number' => $number, 'name' => $name, 'classification' => $classification], $restricted ? 'restricted' : 'internal');
        if ($event === 'incident.created') OperationalNotifications::incidentCreated($id, $organizationId, $number, $name, (bool) $restricted, (int) Auth::user()['id']);
        Session::flash('success', 'Incident saved.');
        Url::redirect('incidents/view?id=' . $id);
    }

    private function syncClosedDates(int $id, string $slug): void
    {
        if ($slug === 'contained') Database::connection()->prepare('UPDATE incidents SET contained_at=COALESCE(contained_at,NOW()) WHERE id=?')->execute([$id]);
        if ($slug === 'closed') Database::connection()->prepare('UPDATE incidents SET closed_at=COALESCE(closed_at,NOW()) WHERE id=?')->execute([$id]);
        if ($slug === 'archived') Database::connection()->prepare('UPDATE incidents SET archived_at=COALESCE(archived_at,NOW()) WHERE id=?')->execute([$id]);
    }

    private function applyAutomaticShares(int $incidentId, int $ownerId, bool $restricted): void
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT partner_organization_id,default_access_level FROM agency_relationships WHERE owner_organization_id=? AND automatic_share=1 AND is_active=1 AND (starts_at IS NULL OR starts_at<=NOW()) AND (ends_at IS NULL OR ends_at>NOW()) AND (?=0 OR allows_restricted=1)');
        $stmt->execute([$ownerId, $restricted ? 1 : 0]);
        $insert = $pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at) VALUES(?,?,?,'agency_relationship','Automatically shared by configured agency relationship',?,NOW(),NOW()) ON DUPLICATE KEY UPDATE access_level=VALUES(access_level),share_source=VALUES(share_source),reason=VALUES(reason),shared_by=VALUES(shared_by),shared_at=NOW(),expires_at=NULL,revoked_by=NULL,revoked_at=NULL,revocation_reason=NULL,updated_at=NOW()");
        foreach ($stmt->fetchAll() as $relationship) {
            $insert->execute([$incidentId, $relationship['partner_organization_id'], $relationship['default_access_level'], Auth::user()['id']]);
            OperationalNotifications::incidentSharedToOrganization($incidentId, (int) $relationship['partner_organization_id'], (int) Auth::user()['id']);
            Audit::log('incident.share_granted', 'incident', $incidentId, ['organization_id' => (int) $relationship['partner_organization_id'], 'access_level' => $relationship['default_access_level'], 'source' => 'agency_relationship']);
        }
    }

    private function date(mixed $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') return null;
        $time = strtotime($value);
        if (!$time) throw new HttpException(422, 'Enter valid incident dates and times.');
        return date('Y-m-d H:i:s', $time);
    }

    private function coordinate(mixed $value, float $minimum, float $maximum, string $label): ?string
    {
        $value = trim((string) $value);
        if ($value === '') return null;
        if (!is_numeric($value) || (float) $value < $minimum || (float) $value > $maximum) throw new HttpException(422, 'Enter a valid ' . $label . '.');
        return number_format((float) $value, 7, '.', '');
    }

    public function show(): void
    {
        Auth::requirePermission('incidents.view');
        $incident = $this->incident((int) Request::input('id'));
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT a.*,u.name author_name FROM incident_activity a JOIN users u ON u.id=a.created_by WHERE a.incident_id=? ORDER BY a.is_pinned DESC,a.created_at DESC');
        $stmt->execute([$incident['id']]);
        $activity = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT io.*,o.name organization_name FROM incident_organizations io JOIN organizations o ON o.id=io.organization_id WHERE io.incident_id=? ORDER BY o.name');
        $stmt->execute([$incident['id']]);
        $participants = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT ish.*,o.name organization_name,u.name shared_by_name FROM incident_shares ish JOIN organizations o ON o.id=ish.organization_id JOIN users u ON u.id=ish.shared_by WHERE ish.incident_id=? ORDER BY ish.revoked_at IS NOT NULL,o.name');
        $stmt->execute([$incident['id']]);
        $shares = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT a.*,u.name user_name,o.name organization_name FROM incident_assignments a LEFT JOIN users u ON u.id=a.user_id JOIN organizations o ON o.id=a.organization_id WHERE a.incident_id=? ORDER BY a.created_at DESC');
        $stmt->execute([$incident['id']]);
        $assignments = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT up.*,u.name uploader_name FROM uploads up JOIN users u ON u.id=up.uploaded_by WHERE up.incident_id=? ORDER BY up.created_at DESC');
        $stmt->execute([$incident['id']]);
        $uploads = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT n.*,o.name organization_name,u.name author_name FROM incident_narratives n JOIN organizations o ON o.id=n.organization_id JOIN users u ON u.id=n.author_id WHERE n.incident_id=? ORDER BY n.created_at DESC');
        $stmt->execute([$incident['id']]);
        $memberIds = AgencyScope::organizationIds();
        $narratives = array_values(array_filter($stmt->fetchAll(), fn($narrative) => !$narrative['is_restricted'] || Auth::isSystemAdmin() || (int) $narrative['author_id'] === (int) Auth::user()['id'] || in_array((int) $narrative['organization_id'], $memberIds, true) && AgencyScope::canViewRestricted((int) $narrative['organization_id'])));
        $stmt=$pdo->prepare('SELECT id,name FROM organizations WHERE is_active=1 AND (can_participate=1 OR EXISTS(SELECT 1 FROM incident_organizations existing WHERE existing.organization_id=organizations.id AND existing.incident_id=?)) ORDER BY name');$stmt->execute([$incident['id']]);$organizations=$stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT DISTINCT u.id,u.name,u.organization_id FROM users u LEFT JOIN user_organizations uo ON uo.user_id=u.id AND uo.is_active=1 WHERE u.is_active=1 AND (u.organization_id=? OR uo.organization_id=? OR EXISTS(SELECT 1 FROM incident_organizations io WHERE io.incident_id=? AND (io.organization_id=u.organization_id OR io.organization_id=uo.organization_id))) ORDER BY u.name');
        $stmt->execute([$incident['organization_id'], $incident['organization_id'], $incident['id']]);
        $users = $stmt->fetchAll();
        $incidentAccess = AgencyScope::incidentAccess((int) $incident['id']);
        $stmt = $pdo->prepare('SELECT ir.id,ir.relationship_type,ir.notes,CASE WHEN ir.incident_id=? THEN related.id ELSE source.id END related_id,CASE WHEN ir.incident_id=? THEN related.organization_id ELSE source.organization_id END related_organization_id,CASE WHEN ir.incident_id=? THEN related.is_restricted ELSE source.is_restricted END related_restricted,CASE WHEN ir.incident_id=? THEN related.incident_number ELSE source.incident_number END related_number,CASE WHEN ir.incident_id=? THEN related.name ELSE source.name END related_name FROM incident_relationships ir JOIN incidents source ON source.id=ir.incident_id JOIN incidents related ON related.id=ir.related_incident_id WHERE ir.incident_id=? OR ir.related_incident_id=? ORDER BY ir.created_at');
        $stmt->execute([$incident['id'], $incident['id'], $incident['id'], $incident['id'], $incident['id'], $incident['id'], $incident['id']]);
        $relatedIncidents = array_values(array_filter($stmt->fetchAll(), fn($related) => AgencyScope::incidentCan((int) $related['related_id'], 'view') && (!$related['related_restricted'] || AgencyScope::canViewRestricted((int) $related['related_organization_id']))));
        [$relatedScope, $relatedArgs] = AgencyScope::incidentSql('i');
        $stmt = $pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.is_restricted FROM incidents i WHERE i.id<>? AND i.voided_at IS NULL AND $relatedScope AND NOT EXISTS(SELECT 1 FROM incident_relationships ir WHERE (ir.incident_id=? AND ir.related_incident_id=i.id) OR (ir.related_incident_id=? AND ir.incident_id=i.id)) ORDER BY i.opened_at DESC LIMIT 100");
        $stmt->execute([$incident['id'], ...$relatedArgs, $incident['id'], $incident['id']]);
        $availableRelated = array_values(array_filter($stmt->fetchAll(), fn($related) => !$related['is_restricted'] || AgencyScope::canViewRestricted((int) $related['organization_id'])));
        $incidentLocation = \App\Core\IncidentLocation::saved($incident);
        if (trim((string) ($incident['address'] ?? '')) === '' && Auth::can('active911.view') && isset(\App\Core\ModuleRegistry::enabled()['active911-cad'])) {
            $incidentLocation = \App\Core\IncidentLocation::linkedCad($pdo, (int) $incident['id']) ?: $incidentLocation;
        }
        View::render('incidents/show', compact('incident', 'incidentAccess', 'activity', 'participants', 'shares', 'assignments', 'uploads', 'narratives', 'organizations', 'users', 'relatedIncidents', 'availableRelated'));
    }

    public function addActivity(): void
    {
        Auth::requirePermission('incident_activity.create');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'collaborate');
        $content = trim((string) Request::input('content'));
        $type = (string) Request::input('activity_type', 'Operational Note');
        $types = ['Operational Note', 'Significant Event', 'Decision', 'Request', 'Safety Message', 'Public Information'];
        if (!$content || mb_strlen($content) > 20000 || !in_array($type, $types, true)) throw new HttpException(422, 'Enter valid incident activity content and type.');
        Database::connection()->prepare('INSERT INTO incident_activity(incident_id,activity_type,content,is_significant,is_pinned,created_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$incident['id'], $type, $content, Request::input('is_significant') ? 1 : 0, Request::input('is_pinned') ? 1 : 0, Auth::user()['id']]);
        Audit::log('incident.activity_created', 'incident', $incident['id']);
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function addParticipant(): void
    {
        Auth::requirePermission('incidents.assign');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'manager');
        $organizationId = (int) Request::input('organization_id');
        $role = trim((string) Request::input('role_name'));
        $participationType = (string) Request::input('participation_type','participating');
        $participationStatus = (string) Request::input('participation_status','assigned');
        $level = (string) Request::input('access_level', 'participate');
        $participationTypes=['participating','mutual_aid','supporting','notified','requested','cancelled'];$participationStatuses=['assigned','dispatched','enroute','on_scene','released','cancelled'];
        if (!in_array($level, ['view', 'participate', 'collaborate'], true) || !in_array($participationType,$participationTypes,true) || !in_array($participationStatus,$participationStatuses,true) || mb_strlen($role)>120) throw new HttpException(422, 'Select valid participation, status, role, and access values.');
        $dispatchedAt=$this->date(Request::input('dispatched_at'));$arrivedAt=$this->date(Request::input('arrived_at'));$releasedAt=$this->date(Request::input('released_at'));
        if($dispatchedAt&&$arrivedAt&&strtotime($arrivedAt)<strtotime($dispatchedAt) || $arrivedAt&&$releasedAt&&strtotime($releasedAt)<strtotime($arrivedAt))throw new HttpException(422,'Participation timestamps must follow dispatch, arrival, and release order.');
        $pdo = Database::connection();
        $valid = $pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1 AND (can_participate=1 OR EXISTS(SELECT 1 FROM incident_organizations existing WHERE existing.organization_id=organizations.id AND existing.incident_id=?))');
        $valid->execute([$organizationId,$incident['id']]);
        if (!$organizationId || !$valid->fetchColumn() || $organizationId === (int) $incident['organization_id']) throw new HttpException(422, 'Select a valid participating agency other than the owner.');
        $grant = $participationType==='notified' ? false : (bool) Request::input('grant_access');
        if (!$grant) {
            $relationship = $pdo->prepare('SELECT default_access_level,participant_grants_access,allows_restricted FROM agency_relationships WHERE owner_organization_id=? AND partner_organization_id=? AND is_active=1 AND (starts_at IS NULL OR starts_at<=NOW()) AND (ends_at IS NULL OR ends_at>NOW())');
            $relationship->execute([$incident['organization_id'], $organizationId]);
            $default = $relationship->fetch();
            if ($default && $default['participant_grants_access'] && (!$incident['is_restricted'] || $default['allows_restricted'])) { $grant = true; $level = $default['default_access_level']; }
        }
        if ($grant && !Auth::can('incidents.share')) throw new HttpException(403, 'You do not have permission to share incidents.');
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO incident_organizations(incident_id,organization_id,role_name,participation_type,participation_status,dispatched_at,arrived_at,released_at,updated_by,updated_at,created_at) VALUES(?,?,?,?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE role_name=VALUES(role_name),participation_type=VALUES(participation_type),participation_status=VALUES(participation_status),dispatched_at=VALUES(dispatched_at),arrived_at=VALUES(arrived_at),released_at=VALUES(released_at),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$incident['id'],$organizationId,$role?:null,$participationType,$participationStatus,$dispatchedAt,$arrivedAt,$releasedAt,(int)Auth::user()['id']]);
            if ($grant) {
                $reason = trim((string) Request::input('share_reason'));
                $pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at) VALUES(?,?,?,'participant',?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE access_level=VALUES(access_level),share_source='participant',reason=VALUES(reason),shared_by=VALUES(shared_by),shared_at=NOW(),expires_at=NULL,revoked_by=NULL,revoked_at=NULL,revocation_reason=NULL,updated_at=NOW()")->execute([$incident['id'], $organizationId, $level, $reason, Auth::user()['id']]);
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        if ($grant) { Audit::log('incident.share_granted', 'incident', $incident['id'], ['organization_id' => $organizationId, 'access_level' => $level, 'source' => 'participant']); OperationalNotifications::incidentSharedToOrganization((int) $incident['id'], $organizationId, (int) Auth::user()['id']); }
        Audit::log('incident.participant_saved', 'incident', $incident['id'], ['organization_id' => $organizationId, 'participation_type'=>$participationType, 'participation_status'=>$participationStatus, 'access_granted' => $grant]);
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function addAssignment(): void
    {
        Auth::requirePermission('incidents.assign');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'collaborate');
        $organizationId = (int) Request::input('organization_id');
        $userId = Request::input('user_id') ? (int) Request::input('user_id') : null;
        $function = trim((string) Request::input('function_name'));
        if (!$organizationId || !$function || mb_strlen($function) > 150) throw new HttpException(422, 'Organization and a valid assignment function are required.');
        $stmt = Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1 AND (id=? OR EXISTS(SELECT 1 FROM incident_organizations WHERE incident_id=? AND organization_id=?))');
        $stmt->execute([$organizationId, $incident['organization_id'], $incident['id'], $organizationId]);
        if (!$stmt->fetchColumn()) throw new HttpException(422, 'Assignments must use the owning or a participating agency.');
        if ($userId) {
            $stmt = Database::connection()->prepare('SELECT u.id FROM users u LEFT JOIN user_organizations uo ON uo.user_id=u.id AND uo.organization_id=? AND uo.is_active=1 WHERE u.id=? AND u.is_active=1 AND (u.organization_id=? OR uo.organization_id IS NOT NULL) LIMIT 1');
            $stmt->execute([$organizationId, $userId, $organizationId]);
            if (!$stmt->fetchColumn()) throw new HttpException(422, 'The selected user is not an active member of that agency.');
        }
        Database::connection()->prepare('INSERT INTO incident_assignments(incident_id,user_id,organization_id,function_name,status,started_at,created_by,created_at) VALUES(?,?,?,?,?,?,?,NOW())')->execute([$incident['id'], $userId, $organizationId, $function, 'Assigned', date('Y-m-d H:i:s'), Auth::user()['id']]);
        Audit::log('incident.assignment_created', 'incident', $incident['id']);
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function revokeShare(): void
    {
        Auth::requirePermission('incidents.share');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'manager');
        $organizationId = (int) Request::input('organization_id');
        $reason = trim((string) Request::input('reason'));
        if (!$organizationId || mb_strlen($reason) < 5 || mb_strlen($reason) > 500) throw new HttpException(422, 'Select a shared agency and enter a revocation reason of at least five characters.');
        $stmt = Database::connection()->prepare('UPDATE incident_shares SET revoked_by=?,revoked_at=NOW(),revocation_reason=?,updated_at=NOW() WHERE incident_id=? AND organization_id=? AND revoked_at IS NULL');
        $stmt->execute([Auth::user()['id'], $reason, $incident['id'], $organizationId]);
        if ($stmt->rowCount() !== 1) throw new HttpException(409, 'That incident share is not currently active.');
        Audit::log('incident.share_revoked', 'incident', $incident['id'], ['organization_id' => $organizationId, 'reason' => $reason]);
        Session::flash('success', 'Incident access revoked. The participating-agency history was retained.');
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function completeAssignment(): void
    {
        Auth::requirePermission('incidents.assign_complete');
        Csrf::verify();
        $id = (int) Request::input('id');
        $stmt = Database::connection()->prepare('SELECT a.*,i.organization_id incident_org FROM incident_assignments a JOIN incidents i ON i.id=a.incident_id WHERE a.id=?');
        $stmt->execute([$id]);
        $assignment = $stmt->fetch();
        if (!$assignment) throw new HttpException(404, 'Assignment not found.');
        $incident = $this->incident((int) $assignment['incident_id']);
        $this->requireWritable($incident, 'collaborate');
        Database::connection()->prepare("UPDATE incident_assignments SET status='Completed',ended_at=COALESCE(ended_at,NOW()) WHERE id=?")->execute([$id]);
        Audit::log('incident.assignment_completed', 'incident', (int) $assignment['incident_id'], ['assignment_id' => $id]);
        EventBus::publish('incident.assignment_completed', 'incident_assignment', $id, (int) $assignment['incident_org'], ['incident_id' => $assignment['incident_id']]);
        Url::redirect('incidents/view?id=' . $assignment['incident_id']);
    }

    public function addRelationship(): void
    {
        Auth::requirePermission('incidents.relate');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'manager');
        $relatedId = (int) Request::input('related_incident_id');
        $type = (string) Request::input('relationship_type', 'same_event');
        $notes = trim((string) Request::input('notes'));
        $types = ['same_event', 'mutual_aid', 'parent_child', 'follow_up', 'duplicate', 'other'];
        if (!$relatedId || $relatedId === (int) $incident['id'] || !in_array($type, $types, true) || mb_strlen($notes) > 500) throw new HttpException(422, 'Select a valid related incident and relationship type.');
        $this->incident($relatedId);
        $stmt = Database::connection()->prepare('SELECT id FROM incident_relationships WHERE (incident_id=? AND related_incident_id=?) OR (incident_id=? AND related_incident_id=?)');
        $stmt->execute([$incident['id'], $relatedId, $relatedId, $incident['id']]);
        if ($stmt->fetchColumn()) throw new HttpException(409, 'These incidents are already related.');
        Database::connection()->prepare('INSERT INTO incident_relationships(incident_id,related_incident_id,relationship_type,notes,created_by,created_at) VALUES(?,?,?,?,?,NOW())')->execute([$incident['id'], $relatedId, $type, $notes, Auth::user()['id']]);
        Audit::log('incident.relationship_created', 'incident', $incident['id'], ['related_incident_id' => $relatedId, 'relationship_type' => $type]);
        Session::flash('success', 'Related incident added. Both records remain separate.');
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function correctActivity(): void
    {
        Auth::requirePermission('incident_activity.correct');
        Csrf::verify();
        $id = (int) Request::input('id');
        $content = trim((string) Request::input('content'));
        $reason = trim((string) Request::input('reason'));
        if (!$content || mb_strlen($content) > 20000 || mb_strlen($reason) < 5 || mb_strlen($reason) > 500) throw new HttpException(422, 'Corrected content and a correction reason are required.');
        $stmt = Database::connection()->prepare('SELECT a.*,i.organization_id incident_org FROM incident_activity a JOIN incidents i ON i.id=a.incident_id WHERE a.id=?');
        $stmt->execute([$id]);
        $activity = $stmt->fetch();
        if (!$activity) throw new HttpException(404, 'Activity entry not found.');
        $incident = $this->incident((int) $activity['incident_id']);
        $this->requireWritable($incident, 'collaborate');
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO incident_activity_revisions(activity_id,previous_content,correction_reason,corrected_by,created_at) VALUES(?,?,?,?,NOW())')->execute([$id, $activity['content'], $reason, Auth::user()['id']]);
            $pdo->prepare('UPDATE incident_activity SET content=?,corrected_by=?,corrected_at=NOW(),correction_note=? WHERE id=?')->execute([$content, Auth::user()['id'], $reason, $id]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('incident.activity_corrected', 'incident', (int) $activity['incident_id'], ['activity_id' => $id, 'reason' => $reason]);
        EventBus::publish('incident.activity_corrected', 'incident_activity', $id, (int) $activity['incident_org'], ['incident_id' => $activity['incident_id']]);
        Url::redirect('incidents/view?id=' . $activity['incident_id']);
    }

    public function classify(): void
    {
        Auth::requirePermission('incidents.update');
        Csrf::verify();
        $id = (int) Request::input('id');
        $incident = $this->incident($id);
        $this->requireOwner($incident);
        $classification = (string) Request::input('record_classification');
        if (!in_array($classification, ['Operational', 'Exercise', 'Training', 'Test'], true)) throw new HttpException(422, 'Select a valid record classification.');
        Database::connection()->prepare('UPDATE incidents SET record_classification=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$classification, Auth::user()['id'], $id]);
        Audit::log('incident.classification_changed', 'incident', $id, ['classification' => $classification]);
        EventBus::publish('incident.classification_changed', 'incident', $id, (int) $incident['organization_id'], ['incident_number' => $incident['incident_number'], 'classification' => $classification], $incident['is_restricted'] ? 'restricted' : 'internal');
        Session::flash('success', 'Incident classification updated.');
        Url::redirect('incidents/view?id=' . $id);
    }

    public function upload(): void
    {
        Auth::requirePermission('incident_files.upload');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $this->requireWritable($incident, 'collaborate');
        UploadStorage::store($_FILES['attachment'] ?? [], $incident['id'], (string) Request::input('caption'));
        Session::flash('success', 'Incident attachment uploaded.');
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    public function download(): never
    {
        Auth::requirePermission('incidents.view');
        $id = (int) Request::input('id');
        $stmt = Database::connection()->prepare('SELECT * FROM uploads WHERE id=? AND incident_id IS NOT NULL');
        $stmt->execute([$id]);
        $file = $stmt->fetch();
        if (!$file) $this->notFound();
        $this->incident((int) $file['incident_id']);
        $root = realpath(ROOT_PATH . '/storage/uploads');
        $path = $root ? realpath($root . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string) $file['stored_name'])) : false;
        if (!$root || !$path || !str_starts_with(str_replace('\\', '/', $path), rtrim(str_replace('\\', '/', $root), '/') . '/') || !is_file($path)) $this->notFound();
        $downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename((string) $file['original_name'])) ?: 'incident-attachment';
        $inline = Request::input('inline') === '1' && in_array($file['mime_type'], ['image/jpeg','image/png','video/mp4'], true);
        if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
        ProtectedFileResponse::send($path, (string) $file['mime_type'], $downloadName, $inline, $file['mime_type'] === 'video/mp4');
    }

    private function notFound(): never { throw new HttpException(404, 'File not found.'); }
}
