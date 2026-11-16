<?php
declare(strict_types=1);
namespace Plugins\PagerAudio\Controllers;

use App\Core\Audit;
use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Config;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\HttpException;
use App\Core\IncidentSharing;
use App\Core\OperationalNotifications;
use App\Core\Request;
use App\Core\Scheduler;
use App\Core\Session;
use App\Core\SingleAgencyMode;
use App\Core\Url;
use App\Core\View;
use Plugins\PagerAudio\PagerRetention;
use Plugins\PagerAudio\AudioAccess;
use Plugins\PagerAudio\PagerTimestamp;

final class PagerAudioController
{
    public function index(): void
    {
        Auth::requirePermission('pager_audio.view');
        $pdo = Database::connection();
        $perPage = 25;
        [$where,$whereArgs] = AudioAccess::sql();
        $removalReady=\Plugins\PagerAudio\MissingEntryRemoval::available($pdo);
        $showRemoved=Request::input('removed')==='1';
        if($showRemoved&&!Auth::isSystemAdmin())throw new HttpException(403,'Removed entries are available only to System Administrators.');
        if($showRemoved&&!$removalReady)throw new HttpException(503,'Apply the Pager Audio missing-entry migration first.');
        if($removalReady)$where.=$showRemoved?' AND EXISTS (SELECT 1 FROM pager_audio_removed_entries removed WHERE removed.audio_id=p.id)':' AND NOT EXISTS (SELECT 1 FROM pager_audio_removed_entries removed WHERE removed.audio_id=p.id)';
        $count = $pdo->prepare("SELECT COUNT(*) FROM pager_audio_files p WHERE $where");
        foreach ($whereArgs as $key => $organizationId) $count->bindValue($key, $organizationId, \PDO::PARAM_INT);
        $count->execute();
        $total = (int) $count->fetchColumn();
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, (int) Request::input('page', 1)), $lastPage);
        $offset = ($page - 1) * $perPage;
        $stmt = $pdo->prepare("SELECT p.*,o.name organization_name,r.display_name rule_name,i.incident_number FROM pager_audio_files p LEFT JOIN organizations o ON o.id=p.organization_id LEFT JOIN pager_mp3_rules r ON r.id=p.pager_rule_id LEFT JOIN incidents i ON i.id=p.incident_id WHERE $where ORDER BY COALESCE(p.paged_at,p.detected_at) DESC,p.id DESC LIMIT :limit OFFSET :offset");
        foreach ($whereArgs as $key => $organizationId) $stmt->bindValue($key, $organizationId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $records = $stmt->fetchAll();
        foreach ($records as &$record) {
            $record['link_hidden'] = false;
            $record['can_unlink'] = !$record['incident_id'] || AgencyScope::incidentCan((int)$record['incident_id'], 'collaborate');
            if (!Auth::isSystemAdmin()) {
                $record['decision_reason'] = null;
                if ($record['incident_id']) {
                    $s=$pdo->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=?');
                    $s->execute([$record['incident_id']]); $linked=$s->fetch();
                    if (!$linked || !AgencyScope::incidentCan((int)$record['incident_id'],'view') || ($linked['is_restricted'] && !AgencyScope::canViewRestricted((int)$linked['organization_id']))) {
                        $record['incident_id']=null; $record['incident_number']=null; $record['can_unlink']=false; $record['link_hidden']=true;
                    }
                }
            }
        }
        unset($record);
        $source = $pdo->query('SELECT source_display_name,source_location,source_coverage,source_identifier,source_timezone,stale_warning_hours,last_scan_completed_at FROM pager_audio_settings WHERE id=1')->fetch() ?: [];
        $incidents = [];
        if (Auth::can('pager_audio.manage')) {
            [$incidentScope, $incidentArgs] = AgencyScope::incidentSql('i');
            $available = $pdo->prepare("SELECT i.id,i.organization_id,i.is_restricted,i.incident_number,i.name FROM incidents i JOIN incident_statuses s ON s.id=i.status_id WHERE i.voided_at IS NULL AND s.is_closed=0 AND $incidentScope ORDER BY i.opened_at DESC LIMIT 100");
            $available->execute($incidentArgs);
            $incidents = array_values(array_filter($available->fetchAll(), fn($incident) => !$incident['is_restricted'] || AgencyScope::canViewRestricted((int) $incident['organization_id'])));
        }
        View::renderModule('pager-audio', 'index', compact('records', 'page', 'lastPage', 'total', 'incidents', 'source','removalReady','showRemoved'));
    }

    public function settings(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global Pager Audio administration requires a System Administrator.');
        $settings = Database::connection()->query('SELECT s.*,TIMESTAMPDIFF(SECOND,UTC_TIMESTAMP(),NOW()) database_utc_offset_seconds FROM pager_audio_settings s WHERE id=1')->fetch();
        $databaseOffset = (int) ($settings['database_utc_offset_seconds'] ?? 0);
        foreach (['last_scan_started_at','last_scan_completed_at','last_purge_completed_at','last_reconcile_completed_at'] as $field) {
            if (!empty($settings[$field])) $settings[$field] = $this->displayDatabaseTime((string) $settings[$field], $databaseOffset);
        }
        $users = Database::connection()->query('SELECT id,name,email FROM users WHERE is_active=1 ORDER BY name')->fetchAll();
        $reconcileJob = Database::connection()->query("SELECT interval_seconds,allow_pseudo_cron FROM scheduled_jobs WHERE job_key='pager_audio_reconcile'")->fetch() ?: ['interval_seconds' => 86400, 'allow_pseudo_cron' => 0];
        $eligibleForPurge = (new PagerRetention())->eligibleCount();
        View::renderModule('pager-audio', 'settings', compact('settings', 'users', 'eligibleForPurge', 'reconcileJob'));
    }

    public function saveSettings(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global Pager Audio administration requires a System Administrator.');
        Csrf::verify();
        $user = Auth::user();
        if (!password_verify((string) Request::input('current_password'), $user['password_hash'])) $this->settingsFail('Your current password was not accepted.');
        $enabled = Request::input('enabled') ? 1 : 0;
        $path = trim((string) Request::input('audio_path'));
        $sourcePublicUrl = rtrim(trim((string) Request::input('source_public_url')), '/');
        if ($sourcePublicUrl !== '' && !filter_var($sourcePublicUrl, FILTER_VALIDATE_URL)) $this->settingsFail('Enter a complete public recorder URL, including https://, or leave it blank.');
        $age = min(3600, max(10, (int) Request::input('minimum_file_age_seconds', 60)));
        $limit = min(1000, max(1, (int) Request::input('scan_limit', 100)));
        $service = (int) Request::input('service_user_id') ?: null;
        $sourceName = trim((string) Request::input('source_display_name'));
        $sourceLocation = trim((string) Request::input('source_location')) ?: null;
        $sourceCoverage = trim((string) Request::input('source_coverage')) ?: null;
        $sourceIdentifier = strtolower(trim((string) Request::input('source_identifier')));
        $sourceTimezone = trim((string) Request::input('source_timezone'));
        $staleHours = max(0, (int) Request::input('stale_warning_hours', 0));
        $retentionPolicy = (string) Request::input('retention_policy', 'disabled');
        $retentionDays = min(3650, max(1, (int) Request::input('retention_days', 90)));
        $retentionLimit = min(1000, max(1, (int) Request::input('retention_limit', 100)));
        $reconcileLimit = min(5000, max(10, (int) Request::input('reconcile_limit', 500)));
        $reconcileIntervalHours = (int) Request::input('reconcile_interval_hours', 24);
        $reconcileAllowPseudoCron = Request::input('reconcile_allow_pseudo_cron') ? 1 : 0;
        if ($sourceName === '' || mb_strlen($sourceName) > 120) $this->settingsFail('Enter a recorder source name no longer than 120 characters.');
        if ($sourceLocation !== null && mb_strlen($sourceLocation) > 190) $this->settingsFail('The recorder location cannot exceed 190 characters.');
        if ($sourceCoverage !== null && mb_strlen($sourceCoverage) > 500) $this->settingsFail('The coverage description cannot exceed 500 characters.');
        if (!preg_match('/^[a-z0-9][a-z0-9._-]{0,99}$/', $sourceIdentifier)) $this->settingsFail('The source identifier must begin with a letter or number and use only letters, numbers, dots, underscores, or hyphens.');
        try { new \DateTimeZone($sourceTimezone); } catch (\Throwable) { $this->settingsFail('Enter a valid PHP timezone, such as America/New_York.'); }
        if ($staleHours > 720) $this->settingsFail('The stale-source warning cannot exceed 720 hours.');
        if (!in_array($retentionPolicy, ['disabled','fixed_age','incident_closed'], true)) $this->settingsFail('Select a valid recording-retention policy.');
        if (!in_array($reconcileIntervalHours, [6, 12, 24, 48, 168], true)) $this->settingsFail('Select a valid missing-file reconciliation interval.');
        if ($enabled) {
            $real = realpath($path);
            if (!$real || !is_dir($real) || !is_readable($real)) $this->settingsFail('The enabled importer requires an existing readable absolute audio directory.');
        }
        if ($service) {
            $stmt = Database::connection()->prepare('SELECT id FROM users WHERE id=? AND is_active=1');
            $stmt->execute([$service]);
            if (!$stmt->fetchColumn()) $this->settingsFail('Select a valid active service user.');
        }
        if ($retentionPolicy !== 'disabled') {
            $real = realpath($path);
            if (!$real || !is_dir($real) || !is_writable($real)) $this->settingsFail('Automated retention requires an existing writable Pager Audio source directory.');
        }
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE pager_audio_settings SET enabled=?,audio_path=?,source_public_url=?,minimum_file_age_seconds=?,scan_limit=?,service_user_id=?,source_display_name=?,source_location=?,source_coverage=?,source_identifier=?,source_timezone=?,stale_warning_hours=?,retention_policy=?,retention_days=?,retention_limit=?,reconcile_limit=?,updated_by=?,updated_at=NOW() WHERE id=1')->execute([$enabled, $path, $sourcePublicUrl ?: null, $age, $limit, $service, $sourceName, $sourceLocation, $sourceCoverage, $sourceIdentifier, $sourceTimezone, $staleHours, $retentionPolicy, $retentionDays, $retentionLimit, $reconcileLimit, $user['id']]);
            $pdo->prepare("UPDATE scheduled_jobs SET interval_seconds=?,next_run_at=CASE WHEN ?=1 AND allow_pseudo_cron=0 THEN DATE_ADD(NOW(),INTERVAL ? SECOND) ELSE next_run_at END,allow_pseudo_cron=?,updated_at=NOW() WHERE job_key='pager_audio_reconcile'")->execute([$reconcileIntervalHours * 3600, $reconcileAllowPseudoCron, $reconcileIntervalHours * 3600, $reconcileAllowPseudoCron]);
            if (Config::get('app.clock_policy') === \App\Core\Clock::POLICY) {
                // Fresh installs start disabled; an explicit settings save enables only configured jobs.
                $pdo->prepare("UPDATE scheduled_jobs SET is_enabled=?,updated_at=NOW() WHERE job_key IN ('pager_audio_scan','pager_audio_reconcile')")->execute([$enabled]);
                $pdo->prepare("UPDATE scheduled_jobs SET is_enabled=?,updated_at=NOW() WHERE job_key='pager_audio_purge'")->execute([$retentionPolicy !== 'disabled' ? 1 : 0]);
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('pager_audio.settings_updated', 'pager_audio_settings', 1, ['enabled' => (bool) $enabled, 'minimum_age' => $age, 'scan_limit' => $limit, 'source_identifier' => $sourceIdentifier, 'retention_policy' => $retentionPolicy, 'retention_days' => $retentionDays, 'reconcile_limit' => $reconcileLimit, 'reconcile_interval_hours' => $reconcileIntervalHours, 'reconcile_allow_pseudo_cron' => (bool) $reconcileAllowPseudoCron]);
        Session::flash('success', 'Pager Audio settings saved.');
        Url::redirect('admin/pager-audio');
    }

    public function scanNow(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global Pager Audio administration requires a System Administrator.');
        Csrf::verify();
        $returnTo = Request::input('return_to') === 'settings' ? 'admin/pager-audio' : 'pager-audio';
        $result = Scheduler::run('pager_audio_scan', 'manual', (int) Auth::user()['id']);
        Audit::log('pager_audio.manual_scan', 'pager_audio_settings', 1, ['status' => $result['status']]);
        Session::flash($result['status'] === 'success' ? 'success' : 'error', (string) $result['message']);
        Url::redirect($returnTo);
    }

    public function purgeNow(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global Pager Audio administration requires a System Administrator.');
        Csrf::verify();
        if (Request::input('confirm_purge') !== '1') $this->settingsFail('Confirm that you understand eligible source MP3 files will be permanently deleted.');
        $result = Scheduler::run('pager_audio_purge', 'manual', (int) Auth::user()['id']);
        Audit::log('pager_audio.manual_purge', 'pager_audio_settings', 1, ['status' => $result['status']]);
        Session::flash($result['status'] === 'success' ? 'success' : 'error', (string) $result['message']);
        Url::redirect('admin/pager-audio');
    }

    public function reconcileNow(): void
    {
        Auth::requirePermission('pager_audio.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Global Pager Audio administration requires a System Administrator.');
        Csrf::verify();
        $result = Scheduler::run('pager_audio_reconcile', 'manual', (int) Auth::user()['id']);
        Audit::log('pager_audio.manual_reconcile', 'pager_audio_settings', 1, ['status' => $result['status']]);
        Session::flash($result['status'] === 'success' ? 'success' : 'error', (string) $result['message']);
        Url::redirect('admin/pager-audio');
    }

    private function displayDatabaseTime(string $value, int $databaseOffsetSeconds): string
    {
        if (Config::get('app.clock_policy') === \App\Core\Clock::POLICY) {
            $zone=\App\Core\Clock::timezone((string)Config::get('app.timezone','America/New_York'));
            $date=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$value,$zone);
            return $date && $date->format('Y-m-d H:i:s')===$value ? $date->format('Y-m-d H:i:s T') : $value;
        }
        $databaseOffsetSeconds = max(-50400, min(50400, $databaseOffsetSeconds));
        $sign = $databaseOffsetSeconds < 0 ? '-' : '+';
        $absolute = abs($databaseOffsetSeconds);
        $databaseTimezone = new \DateTimeZone(sprintf('%s%02d:%02d', $sign, intdiv($absolute, 3600), intdiv($absolute % 3600, 60)));
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, $databaseTimezone);
        if (!$date || $date->format('Y-m-d H:i:s') !== $value) return $value;
        try { $applicationTimezone = new \DateTimeZone((string) Config::get('app.timezone', 'America/New_York')); }
        catch (\Throwable) { return $value; }
        return $date->setTimezone($applicationTimezone)->format('Y-m-d H:i:s T');
    }

    public function link(): void
    {
        Auth::requirePermission('pager_audio.manage');
        Csrf::verify();
        $record = $this->manageableRecord((int) Request::input('id'));
        if ($record['incident_id']) $this->queueFail('Unlink this recording from its current incident before linking it elsewhere.');
        $incidentId = (int) Request::input('incident_id');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT id,organization_id,is_restricted,incident_number FROM incidents WHERE id=? AND voided_at IS NULL');
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        if (!$incident || !AgencyScope::incidentCan($incidentId, 'collaborate') || $incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id'])) $this->queueFail('Select an incident you are authorized to collaborate on.');
        $pdo->beginTransaction();
        try {
            if ($record['organization_id']) $pdo->prepare('INSERT IGNORE INTO incident_organizations(incident_id,organization_id,role_name,created_at) VALUES(?,?,?,NOW())')->execute([$incidentId, $record['organization_id'], 'Pager response']);
            $pdo->prepare("UPDATE pager_audio_files SET incident_id=?,status='linked',decision_reason='Manually linked by administrator',resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE id=?")->execute([$incidentId, Auth::user()['id'], $record['id']]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        Audit::log('pager_audio.manually_linked', 'pager_audio', $record['id'], ['incident_id' => $incidentId]);
        EventBus::publish('pager.audio_linked', 'pager_audio', (int) $record['id'], $record['organization_id'] ? (int) $record['organization_id'] : null, ['incident_id' => $incidentId, 'manual' => true]);
        Session::flash('success', 'Pager audio linked to ' . $incident['incident_number'] . '.');
        Url::redirect('pager-audio');
    }

    public function ignore(): void
    {
        Auth::requirePermission('pager_audio.manage');
        Csrf::verify();
        $record = $this->manageableRecord((int) Request::input('id'));
        if ($record['incident_id']) $this->queueFail('Use Unlink from incident before marking a linked recording ignored.');
        $reason = trim((string) Request::input('reason'));
        if (mb_strlen($reason) < 5) $this->queueFail('Enter an ignore reason of at least five characters.');
        Database::connection()->prepare("UPDATE pager_audio_files SET incident_id=NULL,status='ignored',decision_reason=?,resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE id=?")->execute([$reason, Auth::user()['id'], $record['id']]);
        Audit::log('pager_audio.ignored', 'pager_audio', $record['id'], ['reason' => $reason]);
        Session::flash('success', 'Pager audio marked ignored.');
        Url::redirect('pager-audio');
    }

    public function unlink(): void
    {
        Auth::requirePermission('pager_audio.manage');
        Csrf::verify();
        $record = $this->manageableRecord((int) Request::input('id'));
        $incidentId = (int) ($record['incident_id'] ?? 0);
        if (!$incidentId) $this->queueFail('This recording is not currently linked to an incident.');
        if (!AgencyScope::incidentCan($incidentId, 'collaborate')) throw new HttpException(403, 'You cannot change Pager Audio links for that incident.');
        $reason = trim((string) Request::input('reason'));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) $this->queueFail('Enter an unlink reason between 5 and 500 characters.');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT incident_number,organization_id,is_restricted FROM incidents WHERE id=?');
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        if (!$incident || ($incident['is_restricted'] && !AgencyScope::canViewRestricted((int)$incident['organization_id']))) throw new HttpException(403, 'You cannot change Pager Audio links for that incident.');
        $incidentNumber = (string)$incident['incident_number'];
        $update = $pdo->prepare("UPDATE pager_audio_files SET incident_id=NULL,status='review',decision_reason=?,resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE id=? AND incident_id=?");
        $update->execute(['Unlinked from ' . $incidentNumber . ': ' . $reason, Auth::user()['id'], $record['id'], $incidentId]);
        if ($update->rowCount() !== 1) throw new HttpException(409, 'The recording link changed before this request completed. Reload the page and try again.');
        Audit::log('pager_audio.unlinked', 'pager_audio', $record['id'], ['incident_id' => $incidentId, 'previous_status' => $record['status'], 'reason' => $reason]);
        EventBus::publish('pager.audio_unlinked', 'pager_audio', (int) $record['id'], $record['organization_id'] ? (int) $record['organization_id'] : null, ['incident_id' => $incidentId, 'reason' => $reason]);
        Session::flash('success', 'Pager audio unlinked from ' . $incidentNumber . ' and returned to review.');
        if (Request::input('return_to') === 'incident') Url::redirect('incidents/view?id=' . $incidentId);
        Url::redirect('pager-audio');
    }

    public function createIncident(): void
    {
        Auth::requirePermission('pager_audio.manage');
        Csrf::verify();
        $record = $this->manageableRecord((int) Request::input('id'));
        if ($record['incident_id']) $this->queueFail('Unlink this recording before using it to create another incident.');
        if (!$record['pager_rule_id'] || !$record['organization_id'] || !$record['paged_at']) $this->queueFail('Map this recording to an active agency rule before creating an incident.');
        \App\Core\IncidentAvailability::requireAgency((int)$record['organization_id']);
        if (!AgencyScope::ownsOrganization((int) $record['organization_id'], 'create')) throw new HttpException(403, 'You cannot create incidents for this agency.');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM pager_mp3_rules WHERE id=?');
        $stmt->execute([$record['pager_rule_id']]);
        $rule = $stmt->fetch();
        if (!$rule || !$rule['default_type_id'] || !$rule['default_status_id'] || !$rule['default_priority_id']) $this->queueFail('The pager rule needs default incident type, status, and priority values.');
        $paged = PagerTimestamp::operationalFromStorage((string) $record['paged_at']);
        $number = 'PAGER-' . $paged->format('Ymd-His') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $userId = (int) Auth::user()['id'];
        $pdo->beginTransaction();
        try {
            $operationalTime = $paged->format('Y-m-d H:i:s');
            $pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,is_restricted,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,0,?,?,?,?,NOW(),NOW())')->execute([$record['organization_id'], $number, $rule['display_name'] . ' Pager Dispatch', $rule['default_type_id'], $rule['default_status_id'], $rule['default_priority_id'], 'Created from pager audio review.', $operationalTime, $operationalTime, $userId, $userId]);
            $incidentId = (int) $pdo->lastInsertId();
            IncidentSharing::applyAutomatic($incidentId, (int) $record['organization_id'], false, $userId);
            $pdo->prepare("UPDATE pager_audio_files SET incident_id=?,status='created',decision_reason='Manually created incident',resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE id=?")->execute([$incidentId, $userId, $record['id']]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        Audit::log('pager_audio.incident_created', 'pager_audio', $record['id'], ['incident_id' => $incidentId, 'source_paged_at' => $record['source_paged_at'] ?? null, 'source_timezone' => $record['source_timezone'] ?? null, 'operational_paged_at' => $operationalTime]);
        EventBus::publish('incident.created', 'incident', $incidentId, (int) $record['organization_id'], ['incident_number' => $number, 'source' => 'pager_audio', 'creation_mode' => 'reviewed', 'pager_audio_id' => $record['id']]);
        OperationalNotifications::incidentCreated($incidentId, (int) $record['organization_id'], $number, (string) $rule['display_name'] . ' Pager Dispatch', false, $userId);
        Session::flash('success', 'Incident ' . $number . ' created.');
        Url::redirect('incidents/view?id=' . $incidentId);
    }

    public function play(): void
    {
        Auth::requirePermission('pager_audio.view');
        $record = $this->visibleRecord((int) Request::input('id'), true);
        $root = realpath((string) $record['audio_path']);
        $file = $root ? realpath($root . DIRECTORY_SEPARATOR . basename($record['file_name'])) : false;
        if (!$root || !$file || dirname($file) !== $root || !is_file($file) || strtolower(pathinfo($file, PATHINFO_EXTENSION)) !== 'mp3') throw new HttpException(404, 'Audio file is no longer available.');
        $size = filesize($file);
        if (!is_int($size) || $size < 1) throw new HttpException(404, 'Audio file is empty or unavailable.');
        $start = 0;
        $end = $size - 1;
        if (isset($_SERVER['HTTP_RANGE']) && preg_match('/^bytes=(\d*)-(\d*)$/', $_SERVER['HTTP_RANGE'], $match)) {
            if ($match[1] !== '') $start = (int) $match[1];
            if ($match[2] !== '') $end = (int) $match[2];
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header('Content-Range: bytes */' . $size);
                exit;
            }
            $end = min($end, $size - 1);
            http_response_code(206);
            header("Content-Range: bytes $start-$end/$size");
        }
        $downloadName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($record['file_name']));
        header('Content-Type: audio/mpeg');
        header('Accept-Ranges: bytes');
        header('Content-Length: ' . ($end - $start + 1));
        header('Content-Disposition: inline; filename="' . $downloadName . '"');
        $handle = fopen($file, 'rb');
        if (!$handle) throw new HttpException(404, 'Audio file could not be opened.');
        fseek($handle, $start);
        $remaining = $end - $start + 1;
        while ($remaining > 0 && !feof($handle)) {
            $chunk = fread($handle, min(8192, $remaining));
            if ($chunk === false || $chunk === '') break;
            echo $chunk;
            $remaining -= strlen($chunk);
        }
        fclose($handle);
        exit;
    }

    public function incidentLinks(): void
    {
        Auth::requirePermission('pager_audio.view');
        Auth::requirePermission('incidents.view');
        $incidentId = (int) Request::input('incident_id');
        if (!$incidentId || !AgencyScope::incidentCan($incidentId, 'view')) throw new HttpException(404, 'Incident not found.');
        $stmt = Database::connection()->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=?');
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        if (!$incident || $incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id'])) throw new HttpException(404, 'Incident not found.');
        [$scope,$args] = AudioAccess::sql();
        $ownership = SingleAgencyMode::enabled() ? '1' : 'CASE WHEN ('.$scope.') THEN 1 ELSE 0 END';
        $boundary = SingleAgencyMode::enabled() ? ' AND ('.$scope.')' : '';
        $stmt = Database::connection()->prepare('SELECT '.$ownership.' AS audio_owned,p.id,p.file_name,p.agency_key,p.source_paged_at,p.source_timezone,p.paged_at,p.detected_at,p.status,p.decision_reason,p.resolved_at,p.created_at,o.name organization_name,r.display_name rule_name FROM pager_audio_files p LEFT JOIN organizations o ON o.id=p.organization_id LEFT JOIN pager_mp3_rules r ON r.id=p.pager_rule_id WHERE p.incident_id=:incident_id'.$boundary.' ORDER BY COALESCE(p.paged_at,p.detected_at) ASC,p.id ASC');
        $stmt->execute([':incident_id'=>$incidentId]+$args);
        $recordings = $stmt->fetchAll();
        if (!Auth::isSystemAdmin()) foreach ($recordings as &$recording) $recording['decision_reason']=null;
        unset($recording);
        $canUnlink = Auth::can('pager_audio.manage') && AgencyScope::incidentCan($incidentId, 'collaborate');
        View::renderModulePartial('pager-audio', 'incident-links', compact('incidentId', 'recordings', 'canUnlink'));
    }

    private function visibleRecord(int $id, bool $linkedPlayback = false): array
    {
        [$scope,$args] = $linkedPlayback ? AudioAccess::playbackSql() : AudioAccess::sql();
        $stmt = Database::connection()->prepare('SELECT p.*,s.audio_path FROM pager_audio_files p JOIN pager_audio_settings s ON s.id=1 WHERE p.id=:record_id AND '.$scope);
        $stmt->execute([':record_id'=>$id]+$args);
        $record = $stmt->fetch();
        if (!$record) throw new HttpException(404, 'Pager audio record not found.');
        return $record;
    }

    private function manageableRecord(int $id): array
    {
        $record = $this->visibleRecord($id);
        if (!Auth::isSystemAdmin() && !Auth::can('pager_audio.manage')) throw new HttpException(403, 'You cannot manage this recording.');
        return $record;
    }

    private function settingsFail(string $message): never
    {
        Session::flash('error', $message);
        Url::redirect('admin/pager-audio');
    }

    private function queueFail(string $message): never
    {
        Session::flash('error', $message);
        Url::redirect('pager-audio');
    }
}
