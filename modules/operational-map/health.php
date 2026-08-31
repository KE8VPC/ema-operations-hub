<?php
use App\Core\Database;

$pdo=Database::connection();
$settingCount=(int)$pdo->query("SELECT COUNT(*) FROM app_settings WHERE setting_key IN ('mapping.basemap_enabled','mapping.openfreemap_style','mapping.max_zoom','mapping.default_latitude','mapping.default_longitude','mapping.default_zoom')")->fetchColumn();
$permissionCount=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('mapping.view','mapping.manage')")->fetchColumn();
$healthy=$settingCount===6&&$permissionCount===2;
return [
 'status'=>$healthy?'healthy':'error',
 'message'=>$healthy?'OpenFreeMap facility layer and continuity mode ready':'Apply all module migrations and reactivate the module',
];
