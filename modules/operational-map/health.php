<?php
use App\Core\Database;

$pdo=Database::connection();
$settingCount=(int)$pdo->query("SELECT COUNT(*) FROM app_settings WHERE setting_key IN ('mapping.basemap_enabled','mapping.openfreemap_style','mapping.max_zoom','mapping.default_latitude','mapping.default_longitude','mapping.default_zoom')")->fetchColumn();
$permissionCount=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('mapping.view','mapping.manage','mapping.import','mapping.export')")->fetchColumn();
$tableCount=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('operational_map_imports','operational_map_import_rows','operational_map_collections','operational_map_features')")->fetchColumn();
$healthy=$settingCount===6&&$permissionCount===4&&$tableCount===4;
return [
 'status'=>$healthy?'healthy':'error',
 'message'=>$healthy?'OpenFreeMap selectors, agency facility editing, and clearly labeled primary-facility incident fallback ready':'Apply all module migrations and reactivate the module',
];
