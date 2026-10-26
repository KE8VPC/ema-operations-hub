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
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;

final class NarrativeController
{
    private function incident(int $id): array
    {
        [$scope, $args] = AgencyScope::incidentSql('i');
        $stmt = Database::connection()->prepare("SELECT i.* FROM incidents i WHERE i.id=? AND $scope");
        $stmt->execute([$id, ...$args]);
        $incident = $stmt->fetch();
        if (!$incident || $incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id'])) throw new HttpException(404, 'Incident not found.');
        if (!AgencyScope::incidentCan($id, 'participate')) throw new HttpException(403, 'Your agency has read-only access to this incident.');
        return $incident;
    }

    private function organizations(): array
    {
        $ids = AgencyScope::organizationIds();
        $userId = (int) Auth::user()['id'];
        if (Auth::isSystemAdmin()) {
            $stmt = Database::connection()->prepare('SELECT o.id,o.name,uo.unit_identifier FROM organizations o LEFT JOIN user_organizations uo ON uo.organization_id=o.id AND uo.user_id=? AND uo.is_active=1 WHERE o.is_active=1 AND o.id='.(int)\App\Core\SingleAgencyMode::organizationId().' ORDER BY o.name');
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        }
        if (!$ids) return [];
        $marks = implode(',', array_fill(0, count($ids), '?'));
        $stmt = Database::connection()->prepare("SELECT o.id,o.name,uo.unit_identifier FROM organizations o LEFT JOIN user_organizations uo ON uo.organization_id=o.id AND uo.user_id=? AND uo.is_active=1 WHERE o.is_active=1 AND o.id IN ($marks) ORDER BY o.name");
        $stmt->execute([$userId, ...$ids]);
        return $stmt->fetchAll();
    }

    public function form(): void
    {
        Auth::requirePermission('incident_narratives.create');
        $incident = $this->incident((int) Request::input('incident_id'));
        $narrative = null;
        $id = (int) Request::input('id');
        if ($id) {
            $stmt = Database::connection()->prepare('SELECT * FROM incident_narratives WHERE id=? AND incident_id=?');
            $stmt->execute([$id, $incident['id']]);
            $narrative = $stmt->fetch();
            if (!$narrative) throw new HttpException(404, 'Narrative not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$narrative['organization_id']);
            $own = (int) $narrative['author_id'] === (int) Auth::user()['id'];
            if (!$own && !Auth::can('incident_narratives.review')) throw new HttpException(403, 'You cannot edit this narrative.');
            if (!Auth::isSystemAdmin() && !in_array((int) $narrative['organization_id'], AgencyScope::organizationIds(), true)) throw new HttpException(403, 'You no longer have an active membership in the reporting agency.');
            if (!$own && !AgencyScope::ownsOrganization((int) $narrative['organization_id'], 'update')) throw new HttpException(403, 'You cannot review another agency’s narrative.');
        }
        $narrativeOrganizations = $this->organizations();
        $defaultUnitIdentifier = '';
        if (!$narrative) foreach ($narrativeOrganizations as $organization) if ((int) $organization['id'] === (int) (Auth::user()['organization_id'] ?? 0)) $defaultUnitIdentifier = (string) ($organization['unit_identifier'] ?? '');
        View::render('incidents/narrative-form', compact('incident', 'narrative', 'narrativeOrganizations', 'defaultUnitIdentifier'));
    }

    public function save(): void
    {
        Auth::requirePermission('incident_narratives.create');
        Csrf::verify();
        $incident = $this->incident((int) Request::input('incident_id'));
        $id = (int) Request::input('id');
        $text = trim((string) Request::input('narrative_text'));
        $status = (string) Request::input('status', 'draft');
        if (!$text || mb_strlen($text) > 100000 || !in_array($status, ['draft', 'submitted'], true)) throw new HttpException(422, 'Narrative text and a valid status are required.');
        $pdo = Database::connection();
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM incident_narratives WHERE id=? AND incident_id=?');
            $stmt->execute([$id, $incident['id']]);
            $old = $stmt->fetch();
            if (!$old) throw new HttpException(404, 'Narrative not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$old['organization_id']);
            $own = (int) $old['author_id'] === (int) Auth::user()['id'];
            if (!$own && !Auth::can('incident_narratives.review')) throw new HttpException(403, 'You cannot edit this narrative.');
            if (!Auth::isSystemAdmin() && !in_array((int) $old['organization_id'], AgencyScope::organizationIds(), true)) throw new HttpException(403, 'You no longer have an active membership in the reporting agency.');
            if (!$own && !AgencyScope::ownsOrganization((int) $old['organization_id'], 'update')) throw new HttpException(403, 'You cannot review another agency’s narrative.');
            if ($old['status'] !== 'draft') {
                $reason = trim((string) Request::input('change_reason'));
                if (!Auth::can('incident_narratives.review') || mb_strlen($reason) < 5) throw new HttpException(422, 'Submitted narratives require review permission and an amendment reason.');
                $stmt = $pdo->prepare('SELECT COALESCE(MAX(revision_number),0)+1 FROM incident_narrative_revisions WHERE narrative_id=?');
                $stmt->execute([$id]);
                $revision = (int) $stmt->fetchColumn();
                $pdo->prepare('INSERT INTO incident_narrative_revisions(narrative_id,revision_number,narrative_text,change_reason,changed_by,created_at) VALUES(?,?,?,?,?,NOW())')->execute([$id, $revision, $old['narrative_text'], $reason, Auth::user()['id']]);
            }
            $unitName = $this->unitName((int) $old['organization_id'], false);
            $pdo->prepare('UPDATE incident_narratives SET unit_name=?,response_at=?,arrival_at=?,clear_at=?,narrative_text=?,is_restricted=?,status=?,submitted_at=IF(?="submitted",COALESCE(submitted_at,NOW()),submitted_at),updated_at=NOW() WHERE id=?')->execute([$unitName, $this->date('response_at'), $this->date('arrival_at'), $this->date('clear_at'), $text, Request::input('is_restricted') ? 1 : 0, $status, $status, $id]);
            $organizationId = (int) $old['organization_id'];
        } else {
            $organizationId = (int) Request::input('organization_id');\App\Core\SingleAgencyMode::requireOrganization($organizationId);
            if (!in_array($organizationId, AgencyScope::organizationIds(), true) && !Auth::isSystemAdmin()) throw new HttpException(403, 'Select one of your active agency memberships.');
            $valid = $pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');
            $valid->execute([$organizationId]);
            if (!$organizationId || !$valid->fetchColumn()) throw new HttpException(422, 'Select a valid agency for this narrative.');
            $unitName = $this->unitName($organizationId, true);
            $pdo->prepare('INSERT INTO incident_narratives(incident_id,organization_id,author_id,unit_name,status,response_at,arrival_at,clear_at,narrative_text,is_restricted,submitted_at,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,IF(?="submitted",NOW(),NULL),NOW(),NOW())')->execute([$incident['id'], $organizationId, Auth::user()['id'], $unitName, $status, $this->date('response_at'), $this->date('arrival_at'), $this->date('clear_at'), $text, Request::input('is_restricted') ? 1 : 0, $status]);
            $id = (int) $pdo->lastInsertId();
        }
        Audit::log('incident.narrative_saved', 'incident_narrative', $id, ['incident_id' => $incident['id'], 'organization_id' => $organizationId, 'status' => $status]);
        EventBus::publish('incident.narrative_saved', 'incident_narrative', $id, (int) $incident['organization_id'], ['incident_id' => $incident['id'], 'status' => $status], $incident['is_restricted'] ? 'restricted' : 'internal');
        Session::flash('success', 'Unit narrative saved.');
        Url::redirect('incidents/view?id=' . $incident['id']);
    }

    private function date(string $key): ?string
    {
        $value = trim((string) Request::input($key));
        if ($value === '') return null;
        $time = strtotime($value);
        if (!$time) throw new HttpException(422, 'Enter valid narrative response, arrival, and clear times.');
        return date('Y-m-d H:i:s', $time);
    }

    private function unitName(int $organizationId, bool $useMembershipDefault): ?string
    {
        $submitted = Request::input('unit_name');
        if (is_array($submitted) || is_object($submitted)) throw new HttpException(422, 'The unit, member ID, or apparatus value must be text.');
        $value = trim((string) $submitted);
        if (mb_strlen($value) > 150) throw new HttpException(422, 'The unit, member ID, or apparatus value must not exceed 150 characters.');
        if ($value !== '' || !$useMembershipDefault) return $value !== '' ? $value : null;
        $stmt = Database::connection()->prepare('SELECT unit_identifier FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 LIMIT 1');
        $stmt->execute([(int) Auth::user()['id'], $organizationId]);
        $identifier = trim((string) $stmt->fetchColumn());
        return $identifier !== '' ? $identifier : null;
    }
}
