<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;

use App\Core\Audit;
use App\Core\Config;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\EmailManager;
use App\Core\ErrorHandler;
use App\Core\IncidentSharing;
use App\Core\OperationalNotifications;
use App\Core\Url;

final class PagerScanner
{
    private ?bool $candidateSchema = null;
    private array $filenameProfiles = [];
    private string $filenameStatus = 'unmatched';
    private array $filenameRules = [];

    public function scan(): array
    {
        $pdo = Database::connection();
        $settings = $pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();
        if (!$settings || !$settings['enabled']) return ['scanned' => 0, 'imported' => 0, 'waiting' => 0, 'errors' => 0, 'message' => 'Importer is disabled.'];
        $this->filenameProfiles = FilenameProfiles::load();
        $this->filenameRules = $pdo->query('SELECT * FROM pager_mp3_rules WHERE is_active=1')->fetchAll();
        $pdo->exec('UPDATE pager_audio_settings SET last_scan_started_at=NOW() WHERE id=1');
        $path = $this->path((string) $settings['audio_path']);
        $limit = min(1000, max(1, (int) $settings['scan_limit']));
        $age = min(3600, max(10, (int) $settings['minimum_file_age_seconds']));
        $result = ['scanned' => 0, 'imported' => 0, 'waiting' => 0, 'errors' => 0, 'message' => 'Scan completed.'];
        foreach (new \DirectoryIterator($path) as $file) {
            if ($result['scanned'] >= $limit) break;
            if (!$file->isFile() || $file->isLink() || strtolower($file->getExtension()) !== 'mp3') continue;
            // Agency opt-outs must not use the scan budget needed by enabled agencies.
            try{$preview=$this->parse($file->getFilename(),(string)($settings['source_timezone']??Config::get('app.timezone','America/New_York')));$rules=$preview?FilenameProfiles::matchingRules($preview['agency_key'],$this->filenameRules):[];if($rules&&!array_filter($rules,static fn($r)=>\App\Core\AgencyModules::allows('pager-audio',(int)$r['organization_id'])&&\App\Core\AgencyAutomation::allows('audio',(int)$r['organization_id']))){$result['waiting']++;continue;}}catch(\Throwable){}
            $result['scanned']++;
            try {
                if (time() - $file->getMTime() < $age) {
                    $result['waiting']++;
                    continue;
                }
                $fingerprint = hash('sha256', $file->getFilename() . '|' . $file->getSize() . '|' . $file->getMTime());
                $stmt = $pdo->prepare('SELECT id FROM pager_audio_files WHERE source_fingerprint=?');
                $stmt->execute([$fingerprint]);
                if ($stmt->fetchColumn()) continue;
                if($this->import($file, $fingerprint, $settings))$result['imported']++;else $result['waiting']++;
            } catch (\Throwable $e) {
                $result['errors']++;
                \App\Core\ErrorHandler::log($e, 'pager-audio');
            }
        }
        $pdo->prepare('UPDATE pager_audio_settings SET last_scan_completed_at=NOW(),last_scan_result=? WHERE id=1')->execute([json_encode($result, JSON_UNESCAPED_SLASHES)]);
        return $result;
    }

    public function reprocessCandidate(int $candidateId, int $ruleId): array
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM pager_mp3_rules WHERE id=? AND is_active=1');
        $stmt->execute([$ruleId]);
        $rule = $stmt->fetch();
        if($rule&&!\App\Core\AgencyModules::allows('pager-audio',(int)$rule['organization_id']))return ['scanned'=>0,'imported'=>0,'waiting'=>1,'errors'=>0,'message'=>'Audio intake is off for this agency.'];
        if (!$rule) throw new \RuntimeException('The approved Pager Audio rule is missing or inactive.');
        $stmt = $pdo->prepare("SELECT * FROM pager_audio_files WHERE agency_candidate_id=? AND incident_id IS NULL AND status<>'duplicate' ORDER BY COALESCE(paged_at,detected_at),id");
        $stmt->execute([$candidateId]);
        $result = ['reviewed' => 0, 'linked' => 0, 'created' => 0, 'ignored' => 0, 'errors' => 0];
        foreach ($stmt->fetchAll() as $record) {
            if($record['status']==='ignored'&&($record['decision_reason']??'')==='Site Administrator deleted linked incident'){$result['ignored']++;continue;}
            try {
                if (!$record['paged_at']) throw new \RuntimeException('The recording does not contain a valid page timestamp.');
                $pagedAt = PagerTimestamp::operationalFromStorage((string) $record['paged_at']);
                $schedule = $this->schedule((int) $rule['id'], $pagedAt);
                if ($schedule) {
                    $status = $schedule['schedule_action'] === 'ignore' ? 'ignored' : 'review';
                    $reason = 'Recurring schedule: ' . $schedule['name'];
                } else {
                    $status = match ($rule['page_action']) {
                        'ignore' => 'ignored',
                        'review' => 'review',
                        'create_candidate' => 'candidate',
                        'attach_existing' => 'pending_match',
                        'auto_create' => 'pending_create',
                        default => 'review',
                    };
                    $reason = 'Reprocessed with rule: ' . $rule['display_name'];
                }
                $pdo->prepare('UPDATE pager_audio_files SET pager_rule_id=?,organization_id=?,ignore_schedule_id=?,status=?,decision_reason=?,resolved_by=NULL,resolved_at=NULL,updated_at=NOW() WHERE id=? AND incident_id IS NULL')->execute([$rule['id'], $rule['organization_id'], $schedule['id'] ?? null, $status, $reason, $record['id']]);
                if (!$schedule && in_array($status, ['pending_match', 'pending_create'], true)) $status = $this->resolve((int) $record['id'], $rule, $pagedAt, $status);
                if ($status === 'linked') $result['linked']++;
                elseif ($status === 'created') $result['created']++;
                elseif ($status === 'ignored') $result['ignored']++;
                else $result['reviewed']++;
            } catch (\Throwable $error) {
                $result['errors']++;
                \App\Core\ErrorHandler::log($error, 'pager-audio-reprocess');
            }
        }
        return $result;
    }

    private function import(\DirectoryIterator $file, string $fingerprint, array $settings): bool
    {
        $pdo = Database::connection();
        $parsed = $this->parse($file->getFilename(), (string) ($settings['source_timezone'] ?? Config::get('app.timezone', 'America/New_York')));
        $rule = null;
        $schedule = null;
        $candidate = null;
        $status = 'review';
        $reason = null;
        $matchedRules = $parsed ? FilenameProfiles::matchingRules($parsed['agency_key'], $this->filenameRules) : [];
        if($parsed&&$matchedRules&&count(array_filter($matchedRules,static fn($r)=>\App\Core\AgencyModules::allows('pager-audio',(int)$r['organization_id'])&&\App\Core\AgencyAutomation::allows('audio',(int)$r['organization_id'])))===0)return false;
        $matchedRules=array_values(array_filter($matchedRules,static fn($r)=>\App\Core\AgencyModules::allows('pager-audio',(int)$r['organization_id'])&&\App\Core\AgencyAutomation::allows('audio',(int)$r['organization_id'])));
        if (!$parsed) {
            $status = $this->filenameStatus === 'unmatched' ? 'malformed' : 'review';
            $reason = match ($this->filenameStatus) {
                'ambiguous' => 'Filename matches multiple enabled decoder profiles; administrator review required.',
                'ambiguous_time' => 'Recording time falls in a repeated daylight-saving hour; administrator review required.',
                default => 'No enabled filename profile matches a valid recording timestamp.',
            };
        } elseif (count($matchedRules)>1) {
            $status = 'review';
            $reason = 'Multiple active agency rules match the normalized filename agency; administrator review required.';
        } else {
            $rule = $matchedRules[0] ?? null;
            if (!$rule) {
                if ($this->candidateSchemaAvailable()) {
                    $candidate = $this->candidate($parsed['agency_key'], $parsed['paged_at']);
                    if (in_array($candidate['status'], ['ignored', 'rejected', 'test_identifier'], true)) {
                        $status = 'ignored';
                        $reason = 'Agency key disposition: ' . str_replace('_', ' ', $candidate['status']) . '.';
                    } else {
                        $status = 'agency_review';
                        $reason = 'Unknown agency key; candidate #' . $candidate['id'] . ' is pending administrator review.';
                    }
                } else {
                    $status = 'unmapped';
                    $reason = 'No active filename rule matches the agency key; apply the pending Pager Audio plugin migration to enable agency review.';
                }
            } else {
                $schedule = $this->schedule((int) $rule['id'], (new \DateTimeImmutable('@'.$file->getMTime()))->setTimezone(new \DateTimeZone((string)($settings['source_timezone'] ?? Config::get('app.timezone', 'America/New_York')))));
                if ($schedule) {
                    $status = $schedule['schedule_action'] === 'ignore' ? 'ignored' : 'review';
                    $reason = 'Recurring schedule: ' . $schedule['name'];
                } else {
                    $status = match ($rule['page_action']) {
                        'ignore' => 'ignored',
                        'review' => 'review',
                        'create_candidate' => 'candidate',
                        'attach_existing' => 'pending_match',
                        'auto_create' => 'pending_create',
                        default => 'pending_match',
                    };
                    $reason = 'Applied rule: ' . $rule['display_name'];
                }
            }
        }
        $sha = hash_file('sha256', $file->getPathname());
        if (!is_string($sha) || strlen($sha) !== 64) throw new \RuntimeException('Could not hash completed pager audio.');
        $duplicate = $pdo->prepare('SELECT id,file_name FROM pager_audio_files WHERE content_sha256=? LIMIT 1');
        $duplicate->execute([$sha]);
        $same = $duplicate->fetch();
        if ($same) {
            $status = 'duplicate';
            $reason = 'Same audio content as record #' . $same['id'] . ' (' . $same['file_name'] . ').';
        }
        if ($this->candidateSchemaAvailable()) {
            $stmt = $pdo->prepare('INSERT INTO pager_audio_files(file_name,source_fingerprint,source_identifier,content_sha256,file_size,file_modified_at,agency_key,source_paged_at,source_timezone,paged_at,pager_rule_id,agency_candidate_id,organization_id,ignore_schedule_id,status,decision_reason,detected_at,processed_at,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW(),NOW(),NOW())');
            $stmt->execute([$file->getFilename(), $fingerprint, $settings['source_identifier'] ?? null, $sha, $file->getSize(), date('Y-m-d H:i:s', $file->getMTime()), $parsed['agency_key'] ?? null, isset($parsed['source_paged_at']) ? $parsed['source_paged_at']->format('Y-m-d H:i:s') : null, $parsed['source_timezone'] ?? null, isset($parsed['paged_at']) ? $parsed['paged_at']->format('Y-m-d H:i:s') : null, $rule['id'] ?? null, $candidate['id'] ?? null, $rule['organization_id'] ?? null, $schedule['id'] ?? null, $status, $reason]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO pager_audio_files(file_name,source_fingerprint,source_identifier,content_sha256,file_size,file_modified_at,agency_key,source_paged_at,source_timezone,paged_at,pager_rule_id,organization_id,ignore_schedule_id,status,decision_reason,detected_at,processed_at,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW(),NOW(),NOW())');
            $stmt->execute([$file->getFilename(), $fingerprint, $settings['source_identifier'] ?? null, $sha, $file->getSize(), date('Y-m-d H:i:s', $file->getMTime()), $parsed['agency_key'] ?? null, isset($parsed['source_paged_at']) ? $parsed['source_paged_at']->format('Y-m-d H:i:s') : null, $parsed['source_timezone'] ?? null, isset($parsed['paged_at']) ? $parsed['paged_at']->format('Y-m-d H:i:s') : null, $rule['id'] ?? null, $rule['organization_id'] ?? null, $schedule['id'] ?? null, $status, $reason]);
        }
        $id = (int) $pdo->lastInsertId();
        if ($candidate && !$candidate['sample_audio_id']) $pdo->prepare('UPDATE pager_agency_candidates SET sample_audio_id=?,updated_at=NOW() WHERE id=?')->execute([$id, $candidate['id']]);
        if (!$same && $rule && $parsed && in_array($status, ['pending_match', 'pending_create'], true)) $status = $this->resolve($id, $rule, $parsed['paged_at'], $status);
        Audit::log('pager_audio.detected', 'pager_audio', $id, ['agency_key' => $parsed['agency_key'] ?? null, 'status' => $status, 'source_paged_at' => isset($parsed['source_paged_at']) ? $parsed['source_paged_at']->format(DATE_ATOM) : null, 'operational_paged_at' => isset($parsed['paged_at']) ? $parsed['paged_at']->format(DATE_ATOM) : null]);
        EventBus::publish('pager.audio_detected', 'pager_audio', $id, $rule ? (int) $rule['organization_id'] : null, ['file_name' => $file->getFilename(), 'agency_key' => $parsed['agency_key'] ?? null, 'paged_at' => isset($parsed['paged_at']) ? $parsed['paged_at']->format(DATE_ATOM) : null, 'status' => $status]);
        if ($rule) $this->queueDetectionNotices($id, (int) $rule['organization_id'], (string) $rule['display_name'], $file->getFilename(), $status, (string)($settings['source_public_url'] ?? ''));
        return true;
    }

    private function queueDetectionNotices(int $audioId, int $organizationId, string $ruleName, string $fileName, string $status, string $sourcePublicUrl): void
    {
        try {
            $sql = "SELECT DISTINCT u.id,u.name,u.email FROM users u WHERE u.is_active=1 AND u.email_verified_at IS NOT NULL AND ".\App\Core\AgencyWorkspace::permissionSql('u.id',(string)$organizationId,'pager_audio.view')." AND (EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=u.id AND uo.organization_id=? AND uo.is_active=1) OR EXISTS(SELECT 1 FROM user_roles sur JOIN roles sr ON sr.id=sur.role_id WHERE sur.user_id=u.id AND sr.slug='system-admin'))";
            $stmt = Database::connection()->prepare($sql);
            $stmt->execute([$organizationId]);
            $agencyQuery = Database::connection()->prepare('SELECT name FROM organizations WHERE id=?');
            $agencyQuery->execute([$organizationId]);
            $agencyName = trim((string)($agencyQuery->fetchColumn() ?: $ruleName));
            $sourcePublicUrl = rtrim(trim($sourcePublicUrl), '/');$url = $sourcePublicUrl !== '' ? $sourcePublicUrl . '/' . rawurlencode($fileName) : Url::to('pager-audio');
            foreach ($stmt->fetchAll() as $recipient) {
                $text = "New pager audio was detected for {$ruleName}.\n\nFile: {$fileName}\nReview status: {$status}\n\n{$url}";
                $html = '<p>New pager audio was detected for <strong>' . htmlspecialchars($ruleName, ENT_QUOTES, 'UTF-8') . '.</strong></p><p>File: ' . htmlspecialchars($fileName, ENT_QUOTES, 'UTF-8') . '<br>Review status: ' . htmlspecialchars($status, ENT_QUOTES, 'UTF-8') . '</p><p><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Open Pager Audio</a></p>';
                EmailManager::queue((int) $recipient['id'], (string) $recipient['email'], (string) $recipient['name'], $agencyName . ' paged', $text, $html, 'pager_detected', 'pager-detected-' . $audioId . '-' . (int) $recipient['id'], ['agency'=>$agencyName,'rule_name'=>$ruleName,'file_name'=>$fileName,'status'=>$status,'url'=>$url,'link_label'=>'Open Pager Audio']);
            }
        } catch (\Throwable $e) {
            ErrorHandler::log($e, 'pager-audio-email');
        }
    }

    private function candidate(string $key, \DateTimeImmutable $pagedAt): array
    {
        $pdo = Database::connection();
        $normalized = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '_', $key), '_'));
        $suggested = trim((string) preg_replace('/\s+/', ' ', str_replace(['_', '-'], ' ', $key)));
        $stmt = $pdo->prepare("INSERT INTO pager_agency_candidates(filename_key,normalized_key,suggested_name,status,first_detected_at,last_detected_at,detection_count,created_at,updated_at) VALUES(?,?,?,'pending',?,?,1,NOW(),NOW()) ON DUPLICATE KEY UPDATE last_detected_at=VALUES(last_detected_at),detection_count=detection_count+1,updated_at=NOW(),id=LAST_INSERT_ID(id)");
        $timestamp = $pagedAt->format('Y-m-d H:i:s');
        $stmt->execute([$key, $normalized, $suggested, $timestamp, $timestamp]);
        $id = (int) $pdo->lastInsertId();
        $stmt = $pdo->prepare('SELECT * FROM pager_agency_candidates WHERE id=?');
        $stmt->execute([$id]);
        $candidate = $stmt->fetch();
        if (!$candidate) throw new \RuntimeException('Could not load pending agency candidate.');
        if ((int) $candidate['detection_count'] === 1) {
            Audit::log('pager_audio.agency_candidate_created', 'pager_agency_candidate', $id, ['filename_key' => $key]);
            EventBus::publish('pager.agency_candidate_created', 'pager_agency_candidate', $id, null, ['filename_key' => $key, 'suggested_name' => $suggested]);
        }
        return $candidate;
    }

    private function candidateSchemaAvailable(): bool
    {
        if ($this->candidateSchema !== null) return $this->candidateSchema;
        $stmt = Database::connection()->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_files' AND COLUMN_NAME='agency_candidate_id'");
        return $this->candidateSchema = (int) $stmt->fetchColumn() === 1;
    }

    private function resolve(int $audioId, array $rule, \DateTimeImmutable $pagedAt, string $requested): string
    {
        $pdo = Database::connection();
        if(!\App\Core\IncidentAvailability::forAgency((int)$rule['organization_id'])){$pdo->prepare("UPDATE pager_audio_files SET status='review',decision_reason='Incidents is turned off for this agency; audio retained without incident actions',updated_at=NOW() WHERE id=?")->execute([$audioId]);return 'review';}
        $window = max(1, (int) $rule['extended_window_minutes']);
        $cutoff = $pagedAt->modify('-' . $window . ' minutes')->format('Y-m-d H:i:s');
        $through = $pagedAt->modify('+' . $window . ' minutes')->format('Y-m-d H:i:s');
        $activeClause = $rule['active_incident_no_cutoff'] ? ' OR s.is_closed=0' : '';
        $sql = "SELECT i.id,i.incident_number FROM incidents i JOIN incident_statuses s ON s.id=i.status_id WHERE i.voided_at IS NULL AND (i.organization_id=? OR EXISTS(SELECT 1 FROM incident_organizations io WHERE io.incident_id=i.id AND io.organization_id=?)) AND ((i.opened_at BETWEEN ? AND ?)$activeClause) ORDER BY s.is_closed ASC,ABS(TIMESTAMPDIFF(SECOND,i.opened_at,?)) ASC LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$rule['organization_id'], $rule['organization_id'], $cutoff, $through, $pagedAt->format('Y-m-d H:i:s')]);
        $incident = $stmt->fetch();
        $settings = $pdo->query('SELECT service_user_id FROM pager_audio_settings WHERE id=1')->fetch();
        $userId = (int) ($settings['service_user_id'] ?? 0);
        if ($incident) {
            $pdo->prepare('INSERT IGNORE INTO incident_organizations(incident_id,organization_id,role_name,created_at) VALUES(?,?,?,NOW())')->execute([$incident['id'], $rule['organization_id'], $rule['response_category']]);
            if ($userId) $pdo->prepare('INSERT INTO incident_activity(incident_id,activity_type,content,is_significant,is_pinned,created_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$incident['id'], 'Pager Alert', $rule['display_name'] . ' paged at ' . $pagedAt->format('Y-m-d H:i:s'), 0, 0, $userId]);
            $pdo->prepare("UPDATE pager_audio_files SET incident_id=?,status='linked',decision_reason=?,updated_at=NOW() WHERE id=?")->execute([$incident['id'], 'Matched incident ' . $incident['incident_number'], $audioId]);
            return 'linked';
        }
        if ($requested !== 'pending_create') {
            $pdo->prepare("UPDATE pager_audio_files SET status='review',decision_reason='No matching incident found',updated_at=NOW() WHERE id=?")->execute([$audioId]);
            return 'review';
        }
        if (!$userId || !$rule['default_type_id'] || !$rule['default_status_id'] || !$rule['default_priority_id']) {
            $pdo->prepare("UPDATE pager_audio_files SET status='candidate',decision_reason='Automatic creation requires a service user and all default incident classifications',updated_at=NOW() WHERE id=?")->execute([$audioId]);
            return 'candidate';
        }
        $number = 'PAGER-' . $pagedAt->format('Ymd-His') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,is_restricted,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,0,?,?,?,?,NOW(),NOW())')->execute([$rule['organization_id'], $number, $rule['display_name'] . ' Pager Dispatch', $rule['default_type_id'], $rule['default_status_id'], $rule['default_priority_id'], 'Automatically created from pager audio.', $pagedAt->format('Y-m-d H:i:s'), $pagedAt->format('Y-m-d H:i:s'), $userId, $userId]);
            $incidentId = (int) $pdo->lastInsertId();
            IncidentSharing::applyAutomatic($incidentId, (int) $rule['organization_id'], false, $userId,'pager-audio');
            $pdo->prepare("UPDATE pager_audio_files SET incident_id=?,status='created',decision_reason=?,updated_at=NOW() WHERE id=?")->execute([$incidentId, 'Automatically created incident ' . $number, $audioId]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        EventBus::publish('incident.created', 'incident', $incidentId, (int) $rule['organization_id'], ['incident_number' => $number, 'source' => 'pager_audio', 'creation_mode' => 'automatic', 'pager_audio_id' => $audioId]);
        // The recording sends its own pager notification once; do not send a second
        // incident-created email for the same automatic pager action.
        return 'created';
    }

    private function parse(string $name, string $timezoneName): ?array
    {
        $result=FilenameProfiles::evaluate($name,$this->filenameProfiles,$timezoneName,(string)Config::get('app.timezone','America/New_York'));
        $this->filenameStatus=$result['status'];
        return $result['parsed'];
    }

    private function schedule(int $ruleId, \DateTimeImmutable $pagedAt): ?array
    {
        $rows = Database::connection()->query('SELECT s.*,EXISTS(SELECT 1 FROM pager_ignore_schedule_rules sr WHERE sr.schedule_id=s.id AND sr.pager_rule_id=' . (int) $ruleId . ') rule_match FROM pager_ignore_schedules s WHERE s.is_active=1')->fetchAll();
        foreach ($rows as $row) {
            if (!$row['applies_to_all'] && !$row['rule_match']) continue;
            $local = $pagedAt->setTimezone(new \DateTimeZone($row['timezone']));
            $day = (int) $local->format('w');
            $time = $local->format('H:i:s');
            $start = $row['start_time'];
            $end = $row['end_time'];
            $matches = $start <= $end ? ($day === (int) $row['day_of_week'] && $time >= $start && $time <= $end) : (($day === (int) $row['day_of_week'] && $time >= $start) || ($day === (((int) $row['day_of_week'] + 1) % 7) && $time <= $end));
            if ($matches) return $row;
        }
        return null;
    }

    private function path(string $configured): string
    {
        $configured = trim($configured);
        $unix = str_starts_with(str_replace('\\', '/', $configured), '/');
        $windows = preg_match('/^[A-Za-z]:[\\\\\/]/', $configured) === 1;
        if ($configured === '' || (!$unix && !$windows)) throw new \RuntimeException('Pager audio path must be an absolute directory.');
        $path = realpath($configured);
        if (!$path || !is_dir($path) || !is_readable($path)) throw new \RuntimeException('Pager audio directory does not exist or is not readable.');
        return $path;
    }
}
