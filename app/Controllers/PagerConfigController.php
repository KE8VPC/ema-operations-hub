<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;

final class PagerConfigController
{
    private const ACTIONS = ['auto_create', 'create_candidate', 'attach_existing', 'review', 'ignore'];

    public function deleteRule():void
    {
        \App\Core\ModuleRegistry::requireActive('pager-audio');\App\Core\AgencyModules::requireForUser('pager-audio');
        Auth::requireLogin();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can remove stored pager rules.');
        if(Request::isPost()){Csrf::verify();\App\Core\PagerRuleDeletion::delete((int)Request::input('id'),trim((string)Request::input('confirmation')));Session::flash('success','Pager rule permanently deleted.');Url::redirect('admin/organizations/form?id='.(int)Request::input('organization_id'));}
        $preview=\App\Core\PagerRuleDeletion::preview((int)Request::input('id'));View::render('admin/pager-rule-delete',$preview);
    }

    public function index(): void
    {
        Auth::requirePermission('pager_config.manage');
        \App\Core\ModuleRegistry::requireActive('pager-audio');\App\Core\AgencyModules::requireForUser('pager-audio');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global pager rules require a System Administrator.');
        $pdo = Database::connection();
        $rules = $pdo->query('SELECT r.*,o.name organization_name,t.name type_name,s.name status_name,p.name priority_name FROM pager_mp3_rules r JOIN organizations o ON o.id=r.organization_id LEFT JOIN incident_types t ON t.id=r.default_type_id LEFT JOIN incident_statuses s ON s.id=r.default_status_id LEFT JOIN incident_priorities p ON p.id=r.default_priority_id ORDER BY r.display_name')->fetchAll();
        $schedules = $pdo->query("SELECT s.*,GROUP_CONCAT(r.display_name ORDER BY r.display_name SEPARATOR ', ') rule_names FROM pager_ignore_schedules s LEFT JOIN pager_ignore_schedule_rules sr ON sr.schedule_id=s.id LEFT JOIN pager_mp3_rules r ON r.id=sr.pager_rule_id GROUP BY s.id ORDER BY s.day_of_week,s.start_time")->fetchAll();
        $rule = null;
        $schedule = null;
        $selectedRules = [];
        $ruleId = (int) Request::input('rule_id');
        $scheduleId = (int) Request::input('schedule_id');
        if ($ruleId) {
            $stmt = $pdo->prepare('SELECT * FROM pager_mp3_rules WHERE id=?');
            $stmt->execute([$ruleId]);
            $rule = $stmt->fetch();
            if (!$rule) throw new HttpException(404, 'Pager MP3 rule not found.');
        }
        if ($scheduleId) {
            $stmt = $pdo->prepare('SELECT * FROM pager_ignore_schedules WHERE id=?');
            $stmt->execute([$scheduleId]);
            $schedule = $stmt->fetch();
            if (!$schedule) throw new HttpException(404, 'Pager test schedule not found.');
            $stmt = $pdo->prepare('SELECT pager_rule_id FROM pager_ignore_schedule_rules WHERE schedule_id=?');
            $stmt->execute([$scheduleId]);
            $selectedRules = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
        }
        $organizations = \App\Core\SingleAgencyMode::organizations();
        $types = $pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();
        $statuses = $pdo->query('SELECT id,name FROM incident_statuses WHERE is_active=1 ORDER BY sort_order')->fetchAll();
        $priorities = $pdo->query('SELECT id,name FROM incident_priorities WHERE is_active=1 ORDER BY level')->fetchAll();
        $categories = $pdo->query('SELECT name FROM incident_response_categories WHERE is_active=1 ORDER BY sort_order,name')->fetchAll(\PDO::FETCH_COLUMN);
        View::render('admin/pager-rules', compact('rules', 'schedules', 'rule', 'schedule', 'selectedRules', 'organizations', 'types', 'statuses', 'priorities', 'categories'));
    }

    public function saveRule(): void
    {
        Auth::requirePermission('pager_config.manage');
        \App\Core\ModuleRegistry::requireActive('pager-audio');\App\Core\AgencyModules::requireForUser('pager-audio');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global pager rules require a System Administrator.');
        Csrf::verify();
        $pdo = Database::connection();
        $id = (int) Request::input('id');
        if ($id && !$this->exists('pager_mp3_rules', $id)) throw new HttpException(404, 'Pager MP3 rule not found.');
        $key = trim((string) Request::input('filename_key'));
        $name = trim((string) Request::input('display_name'));
        $organizationId = \App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int) Request::input('organization_id');
        $action = (string) Request::input('page_action');
        $category = (string) Request::input('response_category', 'Primary Response');
        if (!preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]{0,188}$/', $key) || $name === '' || mb_strlen($name) > 190 || !$organizationId || !in_array($action, self::ACTIONS, true) || !$this->activeNamedReference('incident_response_categories', $category)) $this->fail('Enter a valid filename key, display name, organization, action, and response category.');
        if (!$this->activeReference('organizations', $organizationId)) $this->fail('Select a valid active organization.');
        $typeId = $this->nullableInt('default_type_id');
        $statusId = $this->nullableInt('default_status_id');
        $priorityId = $this->nullableInt('default_priority_id');
        if ($typeId && !$this->activeReference('incident_types', $typeId) || $statusId && !$this->activeReference('incident_statuses', $statusId) || $priorityId && !$this->activeReference('incident_priorities', $priorityId)) $this->fail('One or more default incident classifications are invalid or inactive.');
        if ($action === 'auto_create' && (!$typeId || !$statusId || !$priorityId)) $this->fail('Automatic incident creation requires a default type, status, and priority.');
        $duplicate = $pdo->prepare('SELECT id FROM pager_mp3_rules WHERE LOWER(filename_key)=LOWER(?) AND id<>?');
        $duplicate->execute([$key, $id]);
        if ($duplicate->fetchColumn()) $this->fail('That filename agency key already has a rule.');
        $values = [$key, $name, $organizationId, $action, $category, $typeId, $statusId, $priorityId, min(1440, max(1, (int) Request::input('immediate_window_minutes', 15))), min(10080, max(1, (int) Request::input('extended_window_minutes', 720))), Request::input('active_incident_no_cutoff') ? 1 : 0, Request::input('is_active') ? 1 : 0, (int) Auth::user()['id']];
        if ($id) $pdo->prepare('UPDATE pager_mp3_rules SET filename_key=?,display_name=?,organization_id=?,page_action=?,response_category=?,default_type_id=?,default_status_id=?,default_priority_id=?,immediate_window_minutes=?,extended_window_minutes=?,active_incident_no_cutoff=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$values, $id]);
        else {
            $pdo->prepare('INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,page_action,response_category,default_type_id,default_status_id,default_priority_id,immediate_window_minutes,extended_window_minutes,active_incident_no_cutoff,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([...$values, (int) Auth::user()['id']]);
            $id = (int) $pdo->lastInsertId();
        }
        Audit::log('pager.rule_saved', 'pager_mp3_rule', $id, ['filename_key' => $key, 'action' => $action]);
        Session::flash('success', 'Pager MP3 rule saved.');
        Url::redirect('admin/pager-rules');
    }

    public function saveSchedule(): void
    {
        Auth::requirePermission('pager_config.manage');
        \App\Core\ModuleRegistry::requireActive('pager-audio');\App\Core\AgencyModules::requireForUser('pager-audio');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global pager rules require a System Administrator.');
        Csrf::verify();
        $pdo = Database::connection();
        $id = (int) Request::input('id');
        if ($id && !$this->exists('pager_ignore_schedules', $id)) throw new HttpException(404, 'Pager test schedule not found.');
        $name = trim((string) Request::input('name'));
        $notes = trim((string) Request::input('notes'));
        $day = (int) Request::input('day_of_week');
        $start = (string) Request::input('start_time');
        $end = (string) Request::input('end_time');
        $startDate = \DateTimeImmutable::createFromFormat('!H:i', $start);
        $endDate = \DateTimeImmutable::createFromFormat('!H:i', $end);
        $action = (string) Request::input('schedule_action');
        $all = Request::input('applies_to_all') ? 1 : 0;
        $ruleIds = array_values(array_unique(array_filter(array_map('intval', (array) Request::input('rule_ids', [])))));
        if ($name === '' || mb_strlen($name) > 190 || mb_strlen($notes) > 500 || $day < 0 || $day > 6 || !$startDate || $startDate->format('H:i') !== $start || !$endDate || $endDate->format('H:i') !== $end || !in_array($action, ['ignore', 'review_only'], true) || (!$all && !$ruleIds)) $this->fail('Complete the schedule with valid values and select at least one pager rule or All MP3 pages.');
        if ($ruleIds) {
            $marks = implode(',', array_fill(0, count($ruleIds), '?'));
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM pager_mp3_rules WHERE id IN ($marks)");
            $stmt->execute($ruleIds);
            if ((int) $stmt->fetchColumn() !== count($ruleIds)) $this->fail('One or more selected Pager MP3 rules no longer exist.');
        }
        $values = [$name, $all, $day, $start . ':00', $end . ':00', 'America/New_York', $action, $notes, Request::input('is_active') ? 1 : 0, (int) Auth::user()['id']];
        $pdo->beginTransaction();
        try {
            if ($id) $pdo->prepare('UPDATE pager_ignore_schedules SET name=?,applies_to_all=?,day_of_week=?,start_time=?,end_time=?,timezone=?,schedule_action=?,notes=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$values, $id]);
            else {
                $pdo->prepare('INSERT INTO pager_ignore_schedules(name,applies_to_all,day_of_week,start_time,end_time,timezone,schedule_action,notes,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([...$values, (int) Auth::user()['id']]);
                $id = (int) $pdo->lastInsertId();
            }
            $pdo->prepare('DELETE FROM pager_ignore_schedule_rules WHERE schedule_id=?')->execute([$id]);
            if (!$all) {
                $insert = $pdo->prepare('INSERT INTO pager_ignore_schedule_rules(schedule_id,pager_rule_id) VALUES(?,?)');
                foreach ($ruleIds as $ruleId) $insert->execute([$id, $ruleId]);
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('pager.schedule_saved', 'pager_ignore_schedule', $id, ['day' => $day, 'action' => $action]);
        Session::flash('success', 'Recurring pager schedule saved.');
        Url::redirect('admin/pager-rules');
    }

    private function activeReference(string $table, int $id): bool
    {
        if (!in_array($table, ['organizations', 'incident_types', 'incident_statuses', 'incident_priorities'], true)) return false;
        $stmt = Database::connection()->prepare("SELECT id FROM $table WHERE id=? AND is_active=1");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    private function exists(string $table, int $id): bool
    {
        if (!in_array($table, ['pager_mp3_rules', 'pager_ignore_schedules'], true)) return false;
        $stmt = Database::connection()->prepare("SELECT id FROM $table WHERE id=?");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    private function activeNamedReference(string $table, string $name): bool
    {
        if ($table !== 'incident_response_categories' || $name === '') return false;
        $stmt = Database::connection()->prepare('SELECT id FROM incident_response_categories WHERE name=? AND is_active=1');
        $stmt->execute([$name]);
        return (bool) $stmt->fetchColumn();
    }

    private function nullableInt(string $key): ?int { $value = (int) Request::input($key); return $value ?: null; }
    private function fail(string $message): never { Session::flash('error', $message); Url::redirect('admin/pager-rules'); }
}
