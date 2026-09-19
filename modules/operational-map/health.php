<?php
use App\Core\Database;

$pdo=Database::connection();
$settingCount=(int)$pdo->query("SELECT COUNT(*) FROM app_settings WHERE setting_key IN ('mapping.basemap_enabled','mapping.openfreemap_style','mapping.max_zoom','mapping.default_latitude','mapping.default_longitude','mapping.default_zoom')")->fetchColumn();
$permissionCount=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('mapping.view','mapping.manage','mapping.import','mapping.export')")->fetchColumn();
$tableCount=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('operational_map_imports','operational_map_import_rows','operational_map_collections','operational_map_features')")->fetchColumn();
$gisTables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('gis_snapshot_sources','gis_snapshot_runs','gis_snapshot_features')")->fetchColumn();
$gisBounds=$gisTables===3?(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_features' AND COLUMN_NAME IN ('min_longitude','min_latitude','max_longitude','max_latitude')")->fetchColumn():0;
$healthy=$settingCount===6&&$permissionCount===4&&$tableCount===4&&$gisTables===3&&$gisBounds===4&&extension_loaded('curl');
return [
 'status'=>$healthy?'healthy':'error',
 'message'=>$healthy?'Operational mapping and bounded viewport GIS indexes ready; county connectivity and reuse permission require separate acceptance':'Apply all module migrations, enable the PHP cURL extension, and reactivate the module',
];
