<?php
use App\Core\Database;

$pdo = Database::connection();
$tableCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.TABLES
     WHERE TABLE_SCHEMA=DATABASE()
       AND TABLE_NAME IN ('damage_assessments','damage_assessment_photos','field_devices','damage_sync_receipts','damage_assessment_conflicts')"
)->fetchColumn();
$lifecycleColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessments'
       AND COLUMN_NAME IN ('deleted_at','deleted_by','delete_reason','restored_at','restored_by')"
)->fetchColumn();
$healthy = $tableCount === 5 && $lifecycleColumnCount === 5;

return [
    'status' => $healthy ? 'healthy' : 'error',
    'message' => $healthy ? 'Online, offline, and recoverable-lifecycle fields ready' : 'Apply the module migration',
];
