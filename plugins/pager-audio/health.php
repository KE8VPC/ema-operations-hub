<?php
use App\Core\Database;
use App\Core\ErrorHandler;

try {
    $pdo = Database::connection();
    $settings = $pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();
    if (!$settings) return ['status' => 'error', 'message' => 'Plugin migration has not initialized settings.'];
    \Plugins\PagerAudio\FilenameProfiles::load();
    if(!\Plugins\PagerAudio\MissingEntryRemoval::available($pdo))return ['status'=>'error','message'=>'Apply the Pager Audio removed-missing-entries migration and reactivate the plugin.'];
    $reconcileColumns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_settings' AND COLUMN_NAME IN('reconcile_limit','reconcile_cursor_id','last_reconcile_completed_at','last_reconcile_result')")->fetchColumn();
    $reconcileJob=(int)$pdo->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key='pager_audio_reconcile'")->fetchColumn();
    if($reconcileColumns!==4||$reconcileJob!==1)return ['status'=>'error','message'=>'Apply the Pager Audio missing-file reconciliation migration and reactivate the plugin.'];
    $source = trim((string) ($settings['source_display_name'] ?? '')) ?: 'Pager audio recorder';
    if (!$settings['enabled']) return ['status' => 'healthy', 'message' => $source . ' profile ready; importer disabled until configured.'];
    $path = realpath((string) $settings['audio_path']);
    if (!$path || !is_dir($path) || !is_readable($path)) return ['status' => 'warning', 'message' => $source . ' audio folder is not readable.'];
    if (!$settings['service_user_id']) return ['status' => 'warning', 'message' => $source . ' folder is readable; service user is not configured.'];
    $last = $pdo->query('SELECT MAX(detected_at) last_recording,TIMESTAMPDIFF(HOUR,MAX(detected_at),NOW()) hours_since_recording FROM pager_audio_files')->fetch() ?: [];
    $staleHours = (int) ($settings['stale_warning_hours'] ?? 0);
    if ($staleHours > 0 && (!$last['last_recording'] || (int) $last['hours_since_recording'] >= $staleHours)) {
        $detail = $last['last_recording'] ? 'Last recording: ' . $last['last_recording'] . '.' : 'No recording has been imported.';
        return ['status' => 'warning', 'message' => $source . ' has exceeded the configured ' . $staleHours . '-hour no-recording threshold. ' . $detail];
    }
    $scan = $settings['last_scan_completed_at'] ? ' Last scan: ' . $settings['last_scan_completed_at'] . '.' : ' No completed scan recorded.';
    $recording = $last['last_recording'] ? ' Last recording: ' . $last['last_recording'] . '.' : '';
    $reconcile=$settings['last_reconcile_completed_at']?' Last missing-file check: '.$settings['last_reconcile_completed_at'].'.':' No missing-file reconciliation recorded.';
    return ['status' => 'healthy', 'message' => $source . ' audio folder is readable.' . $scan . $recording.$reconcile];
} catch (Throwable $e) {
    ErrorHandler::log($e, 'pager-audio-health');
    return ['status' => 'error', 'message' => 'Pager Audio health check failed. Review the protected application log for details.'];
}
