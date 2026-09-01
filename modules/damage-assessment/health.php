<?php
use App\Core\Database;

$pdo = Database::connection();
$tableCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.TABLES
     WHERE TABLE_SCHEMA=DATABASE()
       AND TABLE_NAME IN ('damage_assessments','damage_assessment_photos','damage_assessment_reviews','field_devices','damage_sync_receipts','damage_assessment_conflicts')"
)->fetchColumn();
$lifecycleColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessments'
       AND COLUMN_NAME IN ('deleted_at','deleted_by','delete_reason','restored_at','restored_by')"
)->fetchColumn();
$photoAuditColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos'
       AND COLUMN_NAME IN ('metadata_updated_at','metadata_updated_by')"
)->fetchColumn();
$photoLifecycleColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='damage_assessment_photos'
       AND COLUMN_NAME IN ('deleted_at','deleted_by','delete_reason','restored_at','restored_by','duplicate_of_photo_id','duplicate_reason')"
)->fetchColumn();
$locationColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA=DATABASE() AND
       ((TABLE_NAME='damage_assessments' AND COLUMN_NAME IN ('location_source','location_captured_at'))
        OR (TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME IN ('location_source','gps_accuracy_meters')))"
)->fetchColumn();
$exportPermissionCount = (int) $pdo->query("SELECT COUNT(*) FROM permissions WHERE slug='damage_assessment.export'")->fetchColumn();
$photoLifecyclePermissionCount = (int) $pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('damage_assessment.photos.delete','damage_assessment.photos.restore')")->fetchColumn();
$deviceLifecycleColumnCount = (int) $pdo->query(
    "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='field_devices'
       AND COLUMN_NAME IN ('description','revoked_reason')"
)->fetchColumn();
$healthy = $tableCount === 6 && $lifecycleColumnCount === 5 && $photoAuditColumnCount === 2
    && $photoLifecycleColumnCount === 7 && $locationColumnCount === 4
    && $exportPermissionCount === 1 && $photoLifecyclePermissionCount === 2 && $deviceLifecycleColumnCount === 2;

return [
    'status' => $healthy ? 'healthy' : 'error',
    'message' => $healthy ? 'Field capture, photo lifecycle and duplicate evidence controls, GPS/EXIF provenance, review, reports, and exports ready' : 'Apply all Damage Assessment module migrations',
];
