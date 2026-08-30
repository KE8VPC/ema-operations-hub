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

final class IncidentConfigController
{
    private const DEFINITIONS = [
        'type' => ['table'=>'incident_types','incident_column'=>'type_id','max_name'=>120],
        'status' => ['table'=>'incident_statuses','incident_column'=>'status_id','max_name'=>80],
        'priority' => ['table'=>'incident_priorities','incident_column'=>'priority_id','max_name'=>80],
        'response' => ['table'=>'incident_response_categories','incident_column'=>null,'max_name'=>60],
    ];

    public function index(): void
    {
        Auth::requirePermission('incident_config.manage');
        $pdo = Database::connection();
        $types = $pdo->query('SELECT * FROM incident_types ORDER BY sort_order,name')->fetchAll();
        $statuses = $pdo->query('SELECT * FROM incident_statuses ORDER BY sort_order,name')->fetchAll();
        $priorities = $pdo->query('SELECT * FROM incident_priorities ORDER BY level,name')->fetchAll();
        $responses = $pdo->query('SELECT * FROM incident_response_categories ORDER BY sort_order,name')->fetchAll();
        View::render('admin/incident-config', compact('types', 'statuses', 'priorities', 'responses'));
    }

    public function save(): void
    {
        Auth::requirePermission('incident_config.manage');
        Csrf::verify();
        $kind = (string) Request::input('kind');
        if (!isset(self::DEFINITIONS[$kind])) throw new HttpException(422, 'Select a valid incident classification type.');
        $action = (string) Request::input('action', 'create');
        if (!in_array($action, ['create','update','delete'], true)) throw new HttpException(422, 'Select a valid configuration action.');
        $id = (int) Request::input('id');
        if ($action === 'delete') { $this->delete($kind, $id); return; }
        $this->write($kind, $action, $id);
    }

    private function write(string $kind, string $action, int $id): void
    {
        $definition = self::DEFINITIONS[$kind];
        $name = trim((string) Request::input('name'));
        $requestedColor = (string) Request::input('color');
        $color = preg_match('/^#[0-9a-fA-F]{6}$/', $requestedColor) ? strtolower($requestedColor) : '';
        if ($name === '' || mb_strlen($name) > $definition['max_name']) $this->fail('Enter a valid name within the field limit.');
        if ($color === '') $this->fail('Choose a valid six-digit color.');
        if ($action === 'update' && $id < 1) throw new HttpException(404, 'Configuration value not found.');
        $pdo = Database::connection();
        $table = $definition['table'];
        $current = $action === 'update' ? $this->find($table, $id, true) : null;
        $duplicate = $pdo->prepare("SELECT id FROM $table WHERE LOWER(name)=LOWER(?) AND id<>? LIMIT 1");
        $duplicate->execute([$name, $action === 'update' ? $id : 0]);
        if ($duplicate->fetchColumn()) $this->fail('That classification name already exists.');
        $active = Request::input('is_active') ? 1 : 0;
        if ($action === 'update' && !$active && !empty($current['is_active'])) {
            $activeCount = (int) $pdo->query("SELECT COUNT(*) FROM $table WHERE is_active=1")->fetchColumn();
            if ($activeCount <= 1) $this->fail('At least one active value must remain in each incident configuration category.');
        }

        if ($kind === 'type') {
            if ($action === 'create') $pdo->prepare('INSERT INTO incident_types(name,color,is_active,sort_order) VALUES(?,?,1,999)')->execute([$name,$color]);
            else $pdo->prepare('UPDATE incident_types SET name=?,color=?,is_active=? WHERE id=?')->execute([$name,$color,$active,$id]);
        } elseif ($kind === 'status') {
            $closed = Request::input('is_closed') ? 1 : 0;
            if ($action === 'create') {
                $slug = strtolower(trim((string) preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
                if ($slug === '') $this->fail('The status name must contain letters or numbers.');
                $slugCheck = $pdo->prepare('SELECT id FROM incident_statuses WHERE slug=?');
                $slugCheck->execute([$slug]);
                if ($slugCheck->fetchColumn()) $slug .= '-'.strtolower(substr(bin2hex(random_bytes(3)),0,6));
                $pdo->prepare('INSERT INTO incident_statuses(name,slug,color,is_closed,is_active,sort_order) VALUES(?,?,?,?,1,999)')->execute([$name,$slug,$color,$closed]);
            } else {
                $pdo->prepare('UPDATE incident_statuses SET name=?,color=?,is_closed=?,is_active=? WHERE id=?')->execute([$name,$color,$closed,$active,$id]);
            }
        } elseif ($kind === 'priority') {
            $level = (int) Request::input('level');
            if ($action === 'create' && $level < 1) {
                $highest = (int) $pdo->query('SELECT COALESCE(MAX(level),0) FROM incident_priorities')->fetchColumn();
                $level = $highest + 1;
            }
            if ($level < 1 || $level > 32767) $this->fail('Priority level must be between 1 and 32,767.');
            $levelCheck = $pdo->prepare('SELECT id FROM incident_priorities WHERE level=? AND id<>?');
            $levelCheck->execute([$level,$action === 'update' ? $id : 0]);
            if ($levelCheck->fetchColumn()) $this->fail('That priority level is already assigned.');
            if ($action === 'create') $pdo->prepare('INSERT INTO incident_priorities(name,level,color,is_active) VALUES(?,?,?,1)')->execute([$name,$level,$color]);
            else $pdo->prepare('UPDATE incident_priorities SET name=?,level=?,color=?,is_active=? WHERE id=?')->execute([$name,$level,$color,$active,$id]);
        } else {
            if ($action === 'create') $pdo->prepare('INSERT INTO incident_response_categories(name,color,is_active,sort_order) VALUES(?,?,1,999)')->execute([$name,$color]);
            else {
                $oldName = (string) $current['name'];
                $pdo->beginTransaction();
                try {
                    $pdo->prepare('UPDATE incident_response_categories SET name=?,color=?,is_active=? WHERE id=?')->execute([$name,$color,$active,$id]);
                    if ($oldName !== $name) $pdo->prepare('UPDATE pager_mp3_rules SET response_category=?,updated_at=NOW() WHERE response_category=?')->execute([$name,$oldName]);
                    $pdo->commit();
                } catch (\Throwable $error) {
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    throw $error;
                }
            }
        }

        $entityId = $action === 'create' ? (int) $pdo->lastInsertId() : $id;
        Audit::log('incident.configuration_'.$action, $kind, $entityId, ['name'=>$name,'color'=>$color]);
        Session::flash('success', $action === 'create' ? 'Incident configuration value added.' : 'Incident configuration value updated.');
        Url::redirect('admin/incident-config');
    }

    private function delete(string $kind, int $id): void
    {
        if ($id < 1) throw new HttpException(404, 'Configuration value not found.');
        $definition = self::DEFINITIONS[$kind];
        $pdo = Database::connection();
        $table = $definition['table'];
        $pdo->beginTransaction();
        try {
            $row = $this->find($table, $id, true);
            $count = count($pdo->query("SELECT id FROM $table FOR UPDATE")->fetchAll());
            if ($count <= 1) { $pdo->rollBack(); $this->fail('At least one value must remain in each incident configuration category.'); }
            if ($kind === 'response') {
                $inUse = $pdo->prepare('SELECT COUNT(*) FROM pager_mp3_rules WHERE response_category=?');
                $inUse->execute([$row['name']]);
                if ((int) $inUse->fetchColumn() > 0) { $pdo->rollBack(); $this->fail('That response category cannot be deleted because one or more Pager Audio rules use it. Make it inactive instead.'); }
            } else {
                $column = $definition['incident_column'];
                $inUse = $pdo->prepare("SELECT COUNT(*) FROM incidents WHERE $column=?");
                $inUse->execute([$id]);
                if ((int) $inUse->fetchColumn() > 0) { $pdo->rollBack(); $this->fail('That value cannot be deleted because one or more incidents use it. Make it inactive instead.'); }
                $pagerColumn = ['type'=>'default_type_id','status'=>'default_status_id','priority'=>'default_priority_id'][$kind];
                $pagerUse = $pdo->prepare("SELECT COUNT(*) FROM pager_mp3_rules WHERE $pagerColumn=?");
                $pagerUse->execute([$id]);
                if ((int) $pagerUse->fetchColumn() > 0) { $pdo->rollBack(); $this->fail('That value cannot be deleted because one or more Pager Audio rules use it as a default. Make it inactive instead.'); }
            }
            $delete = $pdo->prepare("DELETE FROM $table WHERE id=?");
            $delete->execute([$id]);
            if ($delete->rowCount() !== 1) throw new HttpException(409, 'The configuration value changed before it could be deleted.');
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('incident.configuration_deleted', $kind, $id, ['name'=>$row['name']]);
        Session::flash('success', 'Incident configuration value deleted.');
        Url::redirect('admin/incident-config');
    }

    private function find(string $table, int $id, bool $forUpdate = false): array
    {
        $statement = Database::connection()->prepare("SELECT * FROM $table WHERE id=?".($forUpdate ? ' FOR UPDATE' : ''));
        $statement->execute([$id]);
        $row = $statement->fetch();
        if (!$row) throw new HttpException(404, 'Configuration value not found.');
        return $row;
    }

    private function fail(string $message): never
    {
        Session::flash('error', $message);
        Url::redirect('admin/incident-config');
    }
}
