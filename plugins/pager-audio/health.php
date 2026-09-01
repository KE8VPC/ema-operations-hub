<?php
use App\Core\Database;
use App\Core\ErrorHandler;

try {
    $pdo = Database::connection();
    $settings = $pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();
    if (!$settings) return ['status' => 'error', 'message' => 'Plugin migration has not initialized settings.'];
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
    return ['status' => 'healthy', 'message' => $source . ' audio folder is readable.' . $scan . $recording];
} catch (Throwable $e) {
    ErrorHandler::log($e, 'pager-audio-health');
    return ['status' => 'error', 'message' => 'Pager Audio health check failed. Review the protected application log for details.'];
}
