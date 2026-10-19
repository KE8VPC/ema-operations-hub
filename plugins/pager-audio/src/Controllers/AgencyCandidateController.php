<?php
declare(strict_types=1);
namespace Plugins\PagerAudio\Controllers;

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
use Plugins\PagerAudio\PagerScanner;

final class AgencyCandidateController
{
    public function index(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global agency mapping requires a System Administrator.');
        $pdo = Database::connection();
        $filter=(string)Request::input('filter','pending');
        $filters=['pending'=>['pending'],'approved'=>['approved','mapped'],'closed'=>['alert_group','test_identifier','ignored','rejected'],'all'=>['pending','approved','mapped','alert_group','test_identifier','ignored','rejected']];
        if(!isset($filters[$filter]))$filter='pending';
        $marks=implode(',',array_fill(0,count($filters[$filter]),'?'));
        $stmt=$pdo->prepare("SELECT c.*,o.name approved_organization_name,r.display_name approved_rule_name,(SELECT COUNT(*) FROM pager_audio_files p WHERE p.agency_candidate_id=c.id AND p.incident_id IS NULL AND p.status<>'duplicate') unresolved_count FROM pager_agency_candidates c LEFT JOIN organizations o ON o.id=c.approved_organization_id LEFT JOIN pager_mp3_rules r ON r.id=c.approved_rule_id WHERE c.status IN ($marks) ORDER BY FIELD(c.status,'pending','approved','mapped','alert_group','test_identifier','ignored','rejected'),c.last_detected_at DESC");
        $stmt->execute($filters[$filter]);$candidates=$stmt->fetchAll();
        $counts=['pending'=>0,'approved'=>0,'closed'=>0,'all'=>0];foreach($pdo->query('SELECT status,COUNT(*) total FROM pager_agency_candidates GROUP BY status')->fetchAll() as $row){$count=(int)$row['total'];$counts['all']+=$count;if($row['status']==='pending')$counts['pending']+=$count;elseif(in_array($row['status'],['approved','mapped'],true))$counts['approved']+=$count;else $counts['closed']+=$count;}
        $organizations = \App\Core\SingleAgencyMode::organizations('id,name,type');
        View::renderModule('pager-audio', 'candidates', compact('candidates', 'organizations','filter','counts'));
    }

    public function approve(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global agency mapping requires a System Administrator.');
        Csrf::verify();
        $candidate = $this->candidate((int) Request::input('id'));
        if ($candidate['status'] !== 'pending') $this->fail('Only pending candidates can be approved.');
        $mode = (string) Request::input('mode');
        if(\App\Core\SingleAgencyMode::enabled()&&$mode==='new')$this->fail('A single-agency installation cannot create another organization. Map this identifier to the installation agency or save another disposition.');
        $name = trim((string) Request::input('organization_name', $candidate['suggested_name']));
        $type = trim((string) Request::input('organization_type', 'Other'));
        $notes = trim((string) Request::input('review_notes'));
        if (mb_strlen($notes) > 500) $this->fail('Review notes must be 500 characters or fewer.');
        $pdo = Database::connection();
        $userId = (int) Auth::user()['id'];
        if ($mode === 'existing') {
            $organizationId = (int) Request::input('organization_id');
            if(\App\Core\SingleAgencyMode::enabled())$organizationId=\App\Core\SingleAgencyMode::organizationId();
            $stmt = $pdo->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');
            $stmt->execute([$organizationId]);
            $organization = $stmt->fetch();
            if (!$organization) $this->fail('Select a valid active organization.');
            $name = $organization['name'];
            $status = 'mapped';
        } elseif ($mode === 'new') {
            if ($name === '' || mb_strlen($name) > 190 || $type === '' || mb_strlen($type) > 80) $this->fail('Enter a valid organization name and type.');
            $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
            if (!$slug) $this->fail('The organization name must contain letters or numbers.');
            $stmt = $pdo->prepare('SELECT id FROM organizations WHERE slug=?');
            $stmt->execute([$slug]);
            if ($stmt->fetchColumn()) $this->fail('An organization with that generated name already exists; map this key to the existing organization instead.');
            $status = 'approved';
        } else $this->fail('Select whether to create a new organization or map an existing one.');

        $pdo->beginTransaction();
        try {
            if ($mode === 'new') {
                $pdo->prepare('INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,?,1,NOW(),NOW())')->execute([$name, $slug, $type]);
                $organizationId = (int) $pdo->lastInsertId();
            }
            $stmt = $pdo->prepare('SELECT id FROM pager_mp3_rules WHERE LOWER(filename_key)=LOWER(?)');
            $stmt->execute([$candidate['filename_key']]);
            $ruleId = (int) ($stmt->fetchColumn() ?: 0);
            if ($ruleId) $pdo->prepare("UPDATE pager_mp3_rules SET organization_id=?,display_name=?,page_action='review',is_active=1,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$organizationId, $name, $userId, $ruleId]);
            else {
                $pdo->prepare("INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,page_action,response_category,immediate_window_minutes,extended_window_minutes,active_incident_no_cutoff,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,'review','Primary Response',15,720,1,1,?,?,NOW(),NOW())")->execute([$candidate['filename_key'], $name, $organizationId, $userId, $userId]);
                $ruleId = (int) $pdo->lastInsertId();
            }
            $update = $pdo->prepare('UPDATE pager_agency_candidates SET status=?,candidate_type="agency",approved_organization_id=?,approved_rule_id=?,reviewed_by=?,reviewed_at=NOW(),review_notes=?,updated_at=NOW() WHERE id=? AND status="pending"');
            $update->execute([$status, $organizationId, $ruleId, $userId, $notes, $candidate['id']]);
            if ($update->rowCount() !== 1) throw new HttpException(409, 'This candidate was reviewed by another administrator. Reload the page to see its current status.');
            $pdo->prepare("UPDATE pager_audio_files SET pager_rule_id=?,organization_id=?,status='review',decision_reason='Agency candidate approved; review incident action',resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE agency_candidate_id=? AND incident_id IS NULL")->execute([$ruleId, $organizationId, $userId, $candidate['id']]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('pager_audio.agency_candidate_approved', 'pager_agency_candidate', $candidate['id'], ['organization_id' => $organizationId, 'rule_id' => $ruleId, 'mode' => $mode]);
        EventBus::publish('pager.agency_candidate_approved', 'pager_agency_candidate', (int) $candidate['id'], $organizationId, ['rule_id' => $ruleId, 'mode' => $mode]);
        Session::flash('success', 'Agency candidate approved. Configure the Pager MP3 rule, then reprocess its waiting recordings.');
        Url::redirect('admin/pager-rules?rule_id=' . $ruleId . '#rule-form');
    }

    public function ignore(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global agency mapping requires a System Administrator.');
        Csrf::verify();
        $candidate = $this->candidate((int) Request::input('id'));
        if ($candidate['status'] !== 'pending') $this->fail('Only pending candidates can receive a new disposition.');
        $disposition = (string) Request::input('disposition');
        if (!in_array($disposition, ['ignored', 'rejected', 'test_identifier', 'alert_group'], true)) $this->fail('Select a valid disposition.');
        $reason = trim((string) Request::input('reason'));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) $this->fail('Enter a review reason between 5 and 500 characters.');
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $update = $pdo->prepare('UPDATE pager_agency_candidates SET status=?,candidate_type=?,reviewed_by=?,reviewed_at=NOW(),review_notes=?,updated_at=NOW() WHERE id=? AND status="pending"');
            $update->execute([$disposition, $disposition, Auth::user()['id'], $reason, $candidate['id']]);
            if ($update->rowCount() !== 1) throw new HttpException(409, 'This candidate was reviewed by another administrator. Reload the page to see its current status.');
            if ($disposition !== 'alert_group') $pdo->prepare("UPDATE pager_audio_files SET status='ignored',decision_reason=?,resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE agency_candidate_id=? AND incident_id IS NULL")->execute([$reason, Auth::user()['id'], $candidate['id']]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('pager_audio.agency_candidate_disposition', 'pager_agency_candidate', $candidate['id'], ['disposition' => $disposition, 'reason' => $reason]);
        Session::flash('success', 'Pending agency disposition saved.');
        Url::redirect('admin/pager-audio/agencies');
    }

    public function reprocess(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global agency mapping requires a System Administrator.');
        Csrf::verify();
        $candidate = $this->candidate((int) Request::input('id'));
        $ruleId = (int) ($candidate['approved_rule_id'] ?? 0);
        if (!in_array($candidate['status'], ['approved', 'mapped'], true) || !$ruleId) $this->fail('Approve or map this candidate before reprocessing its recordings.');
        $result = (new PagerScanner())->reprocessCandidate((int) $candidate['id'], $ruleId);
        Audit::log('pager_audio.agency_candidate_reprocessed', 'pager_agency_candidate', $candidate['id'], $result);
        Session::flash('success', 'Reprocessing complete: ' . $result['linked'] . ' linked, ' . $result['created'] . ' created, ' . $result['ignored'] . ' ignored, ' . $result['reviewed'] . ' left for review, ' . $result['errors'] . ' errors.');
        Url::redirect('admin/pager-audio/agencies');
    }

    private function candidate(int $id): array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM pager_agency_candidates WHERE id=?');
        $stmt->execute([$id]);
        $candidate = $stmt->fetch();
        if (!$candidate) throw new HttpException(404, 'Pending agency candidate not found.');
        return $candidate;
    }

    private function fail(string $message): never
    {
        Session::flash('error', $message);
        Url::redirect('admin/pager-audio/agencies');
    }
}
