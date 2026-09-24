<?php
use App\Core\Database;

$pdo=Database::connection();
$settingCount=(int)$pdo->query("SELECT COUNT(*) FROM app_settings WHERE setting_key IN ('mapping.basemap_enabled','mapping.openfreemap_style','mapping.max_zoom','mapping.default_latitude','mapping.default_longitude','mapping.default_zoom')")->fetchColumn();
$permissionCount=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('mapping.view','mapping.manage','mapping.import','mapping.export','mapping.workspaces.create','mapping.workspaces.share','mapping.workspaces.collaborate','mapping.workspaces.print')")->fetchColumn();
$tableCount=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('operational_map_imports','operational_map_import_rows','operational_map_collections','operational_map_features')")->fetchColumn();
$gisTables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('gis_snapshot_sources','gis_snapshot_runs','gis_snapshot_features')")->fetchColumn();
$gisBounds=$gisTables===3?(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='gis_snapshot_features' AND COLUMN_NAME IN ('min_longitude','min_latitude','max_longitude','max_latitude')")->fetchColumn():0;
$ohgoTable=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='ohgo_provider_records'")->fetchColumn();
$ohgoJob=(int)$pdo->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key='ohgo_traffic_poll'")->fetchColumn();
$workspaceTables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('operational_map_workspaces','operational_map_workspace_shares','operational_map_workspace_events','operational_map_workspace_features')")->fetchColumn();
$healthy=$settingCount===6&&$permissionCount===8&&$tableCount===4&&$workspaceTables===4&&$gisTables===3&&$gisBounds===4&&$ohgoTable===1&&$ohgoJob===1&&extension_loaded('curl')&&\App\Core\SecretBox::available();
return [
 'status'=>$healthy?'healthy':'error',
 'message'=>$healthy?'Operational mapping, agency-owned workspace access, bounded viewport GIS indexes, and protected OHGO provider storage ready; external connectivity requires separate acceptance':'Apply all module migrations, enable PHP cURL and Sodium, and reactivate the module',
];
