<?php
declare(strict_types=1);
namespace App\Core;

final class Scheduler
{
    public const RELEASE_CHECK_INTERVAL = 900;
    private const LEGACY_RELEASE_CHECK_INTERVAL = 43200;
    private const MODULE_JOBS=['wind_observation_poll'=>'wind-conditions','utility_outage_poll'=>'utility-outages','cocorahs_daily_poll'=>'cocorahs','river_gauge_poll'=>'river-gauges','gis_snapshot_step'=>'operational-map','ohgo_traffic_poll'=>'operational-map','weather_alert_poll'=>'weather-alerts','active911_alert_poll'=>'active911-cad','pager_audio_scan'=>'pager-audio','pager_audio_purge'=>'pager-audio','pager_audio_reconcile'=>'pager-audio','gpims_inventory_sync'=>'gpims'];
    public static function visible(string $jobKey):bool
    {
        $module = self::MODULE_JOBS[$jobKey] ?? null;
        return $module === null || (isset(ModuleRegistry::enabled()[$module]) && (SingleAgencyMode::enabled()?AgencyModules::allows($module,SingleAgencyMode::organizationId()):AgencyModules::forUser($module)));
    }

    public static function settingsPath(string $jobKey):?string
    {
        return match($jobKey) {
            'wind_observation_poll'=>'agency-admin/weather/wind-conditions',
            'utility_outage_poll'=>'admin/utility-outages',
            'cocorahs_daily_poll'=>'agency-admin/weather/cocorahs',
            'river_gauge_poll'=>SingleAgencyMode::enabled()?'admin/river-gauges':'agency-admin/weather/river-gauges',
            'weather_alert_poll'=>'agency-admin/weather/alerts',
            'ohgo_traffic_poll'=>'admin/operational-map/ohgo',
            'active911_alert_poll'=>'admin/cad-intake',
            'pager_audio_scan','pager_audio_reconcile','pager_audio_purge'=>'admin/pager-audio',
            'gis_snapshot_step'=>'admin/operational-map/gis',
            'email_queue_delivery'=>'admin/email',
            'core_weekly_backup'=>'admin/backups',
            'application_update_check'=>'admin/application-updates',
            'gpims_inventory_sync'=>'admin/gpims',
            default=>null,
        };
    }

    /** One administrator's monitoring choice is also the job switch in single-agency installs. */
    public static function syncSingleAgencyMonitoring(string $jobKey,bool $enabled,int $organizationId,?bool $pseudo=null):void
    {
        if (!SingleAgencyMode::enabled() || !Auth::isSystemAdmin()) return;
        Auth::requirePermission('scheduler.manage');
        SingleAgencyMode::requireOrganization($organizationId);
        $automation = match($jobKey) {
            'wind_observation_poll'=>'wind', 'utility_outage_poll'=>'utility',
            'river_gauge_poll'=>'river', 'weather_alert_poll','cocorahs_daily_poll'=>null,
            default=>throw new \InvalidArgumentException('Unsupported monitoring job.'),
        };
        $pdo=Database::connection();
        $exists=$pdo->prepare('SELECT 1 FROM scheduled_jobs WHERE job_key=?');$exists->execute([$jobKey]);
        if(!$exists->fetchColumn())throw new HttpException(409,'Apply pending module updates before configuring automatic checks.');
        $q=$pdo->prepare('UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=IF(? IS NULL,allow_pseudo_cron,?),next_run_at=IF(?=1,COALESCE(next_run_at,NOW()),NULL),updated_at=NOW() WHERE job_key=?');
        $q->execute([(int)$enabled,$pseudo===null?null:(int)$pseudo,$pseudo===null?null:(int)$pseudo,(int)$enabled,$jobKey]);
        if($automation!==null && AgencyAutomation::ready()) {
            $pdo->prepare('UPDATE agency_automation_preferences SET is_enabled=?,updated_at=NOW() WHERE organization_id=? AND automation_key=?')->execute([(int)$enabled,$organizationId,$automation]);
            AgencyAutomation::reset();
        }
    }
    public static function pauseReason(string $jobKey): ?string
    {
        if($jobKey==='application_update_check'&&(!class_exists(\App\Updates\Service::class)||!\App\Updates\Service::remoteEnabled()))return 'Release-server checks are off; use the local signed update package workflow.';
        if ($jobKey === 'gpims_inventory_sync' && (!self::visible($jobKey) || SingleAgencyMode::organizationId() <= 0)) {
            return 'GPIMS is unavailable for the configured agency. Scheduled checks are paused.';
        }
        $id=self::MODULE_JOBS[$jobKey]??null;
        if($id===null)return null;
        $module=ModuleRegistry::get($id);
        return isset(ModuleRegistry::enabled()[$id])?null:($module['name']??$id).' is disabled or unavailable; scheduled checks are paused.';
    }
    public static function eligibilitySql(): string
    {
        $blocked=[];foreach(array_merge(array_keys(self::MODULE_JOBS),['application_update_check']) as $key)if(self::pauseReason($key)!==null)$blocked[]=Database::connection()->quote($key);
        return $blocked?' AND job_key NOT IN ('.implode(',',$blocked).')':'';
    }
    public static function due(int $limit = 1, bool $pseudoOnly = true): array
    {
        $limit = min(10, max(1, $limit));
        $stmt = Database::connection()->prepare("SELECT job_key FROM scheduled_jobs WHERE is_enabled=1" . self::eligibilitySql() . ($pseudoOnly ? " AND allow_pseudo_cron=1" : "") . " AND (next_run_at IS NULL OR next_run_at<=NOW()) AND (lease_expires_at IS NULL OR lease_expires_at<NOW()) ORDER BY COALESCE(next_run_at,'1970-01-01') LIMIT " . $limit);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_COLUMN);
    }

    public static function runDue(string $source = 'pseudo_cron', int $limit = 1): array
    {
        if (!in_array($source, ['pseudo_cron', 'cron'], true)) throw new \InvalidArgumentException('Invalid due-job trigger source.');
        self::refreshReleaseCheckSchedule($source === 'pseudo_cron');
        $results = [];
        foreach (self::due($limit, $source === 'pseudo_cron') as $jobKey) $results[$jobKey] = self::run((string) $jobKey, $source, null);
        return $results;
    }

    private static function refreshReleaseCheckSchedule(bool $pseudoOnly): void
    {
        if (self::pauseReason('application_update_check') !== null || \App\Updates\Gate::maintenance()) return;
        // Existing enabled sites inherit the shorter cadence on the next dispatcher run.
        $sql = "UPDATE scheduled_jobs SET interval_seconds=?, next_run_at=NOW(), updated_at=NOW()
                WHERE job_key='application_update_check' AND is_enabled=1 AND interval_seconds=?
                AND (lease_expires_at IS NULL OR lease_expires_at<NOW())";
        if ($pseudoOnly) $sql .= ' AND allow_pseudo_cron=1';
        Database::connection()->prepare($sql)->execute([self::RELEASE_CHECK_INTERVAL,self::LEGACY_RELEASE_CHECK_INTERVAL]);
    }

    public static function run(string $jobKey, string $source, ?int $userId): array
    {
        if (!in_array($source, ['pseudo_cron', 'cron', 'manual'], true)) throw new \InvalidArgumentException('Invalid scheduler trigger source.');
        if(($reason=self::pauseReason($jobKey))!==null)return ['status'=>'skipped','message'=>$reason];
        $pdo = Database::connection();
        $intervalQuery=$pdo->prepare('SELECT interval_seconds FROM scheduled_jobs WHERE job_key=?');$intervalQuery->execute([$jobKey]);$configuredInterval=max(1,(int)($intervalQuery->fetchColumn()?:300));
        $token = bin2hex(random_bytes(16));
        $claim = $pdo->prepare('UPDATE scheduled_jobs SET lease_token=?,lease_expires_at=DATE_ADD(NOW(),INTERVAL 10 MINUTE),last_started_at=NOW(),updated_at=NOW() WHERE job_key=? AND is_enabled=1 AND (lease_expires_at IS NULL OR lease_expires_at<NOW())');
        $claim->execute([$token, $jobKey]);
        if ($claim->rowCount() !== 1) return ['status' => 'busy', 'message' => 'The job is disabled or already running.'];
        $pdo->prepare("INSERT INTO scheduled_job_runs(job_key,trigger_source,started_by,started_at,status) VALUES(?,?,?,NOW(),'running')")->execute([$jobKey, $source, $userId]);
        $runId = (int) $pdo->lastInsertId();
        $started = microtime(true);
        try {
            $result = self::execute($jobKey);
            $status = !empty($result['errors']) ? 'completed_with_errors' : 'success';
            $summary = self::summary($result);
            $runtime = (int) round((microtime(true) - $started) * 1000);
            $pdo->prepare('UPDATE scheduled_job_runs SET completed_at=NOW(),status=?,result_summary=?,result_data=?,runtime_ms=? WHERE id=?')->execute([$status, $summary, json_encode($result, JSON_UNESCAPED_SLASHES), $runtime, $runId]);
            $nextDelay=$jobKey==='cocorahs_daily_poll'&&isset($result['next_delay_seconds'])?max(60,min(86400,(int)$result['next_delay_seconds'])):$configuredInterval;
            $pdo->prepare("UPDATE scheduled_jobs SET next_run_at=DATE_ADD(NOW(),INTERVAL ? SECOND),last_completed_at=NOW(),last_success_at=IF(?='success',NOW(),last_success_at),last_result=?,consecutive_failures=IF(?='success',0,consecutive_failures+1),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=? AND lease_token=?")->execute([$nextDelay, $status, $summary, $status, $jobKey, $token]);
            return ['status' => $status, 'message' => $summary, 'result' => $result];
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'scheduler-' . $jobKey);
            if ($jobKey === 'weather_alert_poll') {
                Settings::set('weather_alerts.last_status', 'failed', null);
                Settings::set('weather_alerts.last_message', 'The latest NWS poll failed. Review the protected application log.', null);
                Settings::set('weather_alerts.last_checked_at', date('Y-m-d H:i:s'), null);
            }
            if ($jobKey === 'ohgo_traffic_poll') {
                Settings::set('mapping.ohgo.last_status', 'failed', null);
                Settings::set('mapping.ohgo.last_message', 'The latest OHGO synchronization failed. Review the protected application log.', null);
                Settings::set('mapping.ohgo.last_checked_at', date('Y-m-d H:i:s'), null);
            }
            $runtime = (int) round((microtime(true) - $started) * 1000);
            $pdo->prepare("UPDATE scheduled_job_runs SET completed_at=NOW(),status='failed',result_summary=?,runtime_ms=? WHERE id=?")->execute(['Background job failed. Review the protected application log.', $runtime, $runId]);
            $pdo->prepare('UPDATE scheduled_jobs SET next_run_at=DATE_ADD(NOW(),INTERVAL LEAST(3600,GREATEST(60,interval_seconds)) SECOND),last_completed_at=NOW(),last_result=?,consecutive_failures=consecutive_failures+1,lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=? AND lease_token=?')->execute(['Background job failed. Review the protected application log.', $jobKey, $token]);
            return ['status' => 'failed', 'message' => 'Background job failed. Review the protected application log.'];
        }
    }

    private static function execute(string $jobKey): array
    {
        ModuleRegistry::boot();
        if ($jobKey === 'gpims_inventory_sync') return \Plugins\GpimsInventory\Connection::poll();
        if ($jobKey === 'cocorahs_daily_poll') return (new \Modules\CoCoRaHS\CoCoRaHSImporter())->poll();
        if ($jobKey === 'wind_observation_poll') return (new \Modules\WindConditions\Store())->poll();
        if ($jobKey === 'utility_outage_poll') return (new \Modules\UtilityOutages\Store())->poll();
        if ($jobKey === 'river_gauge_poll') return (new \Modules\RiverGauges\Poller())->poll();
        if ($jobKey === 'gis_snapshot_step') {
            $module = ModuleRegistry::get('operational-map');
            if (!$module || !$module['enabled']) throw new \RuntimeException('Operational Mapping is not enabled.');
            return (new \Modules\OperationalMap\GisImporter())->tick();
        }
        if ($jobKey === 'weather_alert_poll') {
            $module = ModuleRegistry::get('weather-alerts');
            if (!$module || !$module['enabled']) throw new \RuntimeException('Weather and Alerts is not enabled.');
            $lock = @fopen(ROOT_PATH . '/storage/cache/weather-alert-poll.lock', 'c');
            if (!$lock) throw new \RuntimeException('The Weather and Alerts lock file could not be opened.');
            if (!flock($lock, LOCK_EX | LOCK_NB)) { fclose($lock); throw new \RuntimeException('Another weather alert poll is already running.'); }
            try { return (new \Modules\WeatherAlerts\NwsAlertImporter())->poll(); }
            finally { flock($lock, LOCK_UN); fclose($lock); }
        }
        if ($jobKey === 'ohgo_traffic_poll') {
            $module = ModuleRegistry::get('operational-map');
            if (!$module || !$module['enabled']) throw new \RuntimeException('Operational Mapping is not enabled.');
            $lock = @fopen(ROOT_PATH . '/storage/cache/ohgo-traffic-poll.lock', 'c');
            if (!$lock) throw new \RuntimeException('The OHGO synchronization lock file could not be opened.');
            if (!flock($lock, LOCK_EX | LOCK_NB)) { fclose($lock); throw new \RuntimeException('Another OHGO synchronization is already running.'); }
            try { return (new \Modules\OperationalMap\OhgoImporter())->poll(); }
            finally { flock($lock, LOCK_UN); fclose($lock); }
        }
        if ($jobKey === 'active911_alert_poll') {
            $module = ModuleRegistry::get('active911-cad');
            if (!$module || !$module['enabled']) throw new \RuntimeException('Active911 / CAD Intake is not enabled.');
            $lock = @fopen(ROOT_PATH . '/storage/cache/active911-alert-poll.lock', 'c');
            if (!$lock) throw new \RuntimeException('The Active911 poll lock file could not be opened.');
            if (!flock($lock, LOCK_EX | LOCK_NB)) { fclose($lock); throw new \RuntimeException('Another Active911 poll is already running.'); }
            try { return (new \Modules\Active911Cad\Active911Importer())->poll(); }
            finally { flock($lock, LOCK_UN); fclose($lock); }
        }
        if ($jobKey === 'application_update_check') {
            // Older signed-updater installations treat an empty CLI document root
            // as the current directory. Cron commonly starts in the hosting home.
            // Keep their private-storage check in the installation directory while
            // retaining the configured and request document-root protections.
            $workingDirectory = getcwd();
            if ($workingDirectory === false || !chdir(ROOT_PATH)) {
                throw new \RuntimeException('The application directory is unavailable for release checking.');
            }
            try {
                $offer = \App\Updates\Service::check();
                return ['message'=>'Release check completed. Next compatible build: '.$offer['build'].'. Installation requires administrator approval.','scanned'=>1,'errors'=>0];
            } finally {
                if (!chdir($workingDirectory)) throw new \RuntimeException('The scheduler working directory could not be restored.');
            }
        }
        if ($jobKey === 'core_weekly_backup') return BackupVault::tick();
        if ($jobKey === 'email_queue_delivery') return EmailManager::deliver(5);
        if (!in_array($jobKey, ['pager_audio_scan', 'pager_audio_purge', 'pager_audio_reconcile'], true)) throw new \RuntimeException('The scheduled job is not registered in this application version.');
        $module = ModuleRegistry::get('pager-audio');
        if (!$module || !$module['enabled']) throw new \RuntimeException('Pager Audio is not enabled.');
        $lock = @fopen(ROOT_PATH . '/storage/cache/pager-audio-maintenance.lock', 'c');
        if (!$lock) throw new \RuntimeException('The Pager Audio lock file could not be opened.');
        if (!flock($lock, LOCK_EX | LOCK_NB)) { fclose($lock); throw new \RuntimeException('Another Pager Audio maintenance task is already running.'); }
        try {
            return match($jobKey){
                'pager_audio_scan'=>(new \Plugins\PagerAudio\PagerScanner())->scan(),
                'pager_audio_purge'=>(new \Plugins\PagerAudio\PagerRetention())->purge(),
                default=>(new \Plugins\PagerAudio\PagerReconciler())->reconcile(),
            };
        }
        finally { flock($lock, LOCK_UN); fclose($lock); }
    }

    private static function summary(array $result): string
    {
        if (array_key_exists('sent', $result)) return sprintf('%s Sent: %d; waiting: %d; errors: %d.', (string)($result['message']??'Completed.'),(int)($result['sent']??0),(int)($result['waiting']??0),(int)($result['errors']??0));
        if (array_key_exists('updated', $result)) return sprintf('%s Scanned: %d; imported: %d; updated: %d; unchanged: %d; expired: %d; errors: %d.', (string) ($result['message'] ?? 'Completed.'), (int) ($result['scanned'] ?? 0), (int) ($result['imported'] ?? 0), (int) ($result['updated'] ?? 0), (int) ($result['unchanged'] ?? 0), (int) ($result['expired'] ?? 0), (int) ($result['errors'] ?? 0));
        if (array_key_exists('deleted', $result)) return sprintf('%s Eligible: %d; deleted: %d; already missing: %d; errors: %d.', (string) ($result['message'] ?? 'Completed.'), (int) ($result['eligible'] ?? 0), (int) ($result['deleted'] ?? 0), (int) ($result['missing'] ?? 0), (int) ($result['errors'] ?? 0));
        if (array_key_exists('checked', $result)) return sprintf('%s Checked: %d; missing: %d; unlinked: %d; errors: %d.', (string)($result['message']??'Completed.'),(int)($result['checked']??0),(int)($result['missing']??0),(int)($result['unlinked']??0),(int)($result['errors']??0));
        return sprintf('%s Scanned: %d; imported: %d; waiting: %d; errors: %d.', (string) ($result['message'] ?? 'Completed.'), (int) ($result['scanned'] ?? 0), (int) ($result['imported'] ?? 0), (int) ($result['waiting'] ?? 0), (int) ($result['errors'] ?? 0));
    }
}
