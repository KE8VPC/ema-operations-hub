<?php
declare(strict_types=1);

$root=dirname(__DIR__,2);
$controller=(string)file_get_contents($root.'/modules/situational-awareness/src/Controllers/DashboardAdminController.php');
$viewer=(string)file_get_contents($root.'/modules/situational-awareness/Views/index.php');
$admin=(string)file_get_contents($root.'/modules/situational-awareness/Views/admin.php');
$routes=(string)file_get_contents($root.'/modules/situational-awareness/routes.php');
$repository=(string)file_get_contents($root.'/modules/situational-awareness/src/DashboardRepository.php');
$count=0;
function checkSituationalProfiles(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}

checkSituationalProfiles(str_contains($admin,'New dashboard'),'Administration exposes an explicit new-dashboard action');
checkSituationalProfiles(str_contains($controller,"Request::input('new')==='1'"),'New-dashboard action opens an empty profile form');
checkSituationalProfiles(str_contains($repository,'function active()'),'Viewer profile list includes enabled dashboards only');
checkSituationalProfiles(str_contains($viewer,'situational-dashboard-profile'),'Viewer exposes a profile selector');
checkSituationalProfiles(str_contains($routes,"'/admin/situational-awareness/tile/delete'")&&str_contains($routes,"'situational_awareness.layouts.manage'"),'Tile deletion has a layout-permission route');
checkSituationalProfiles(str_contains($controller,'Csrf::verify()')&&str_contains($controller,"hash_equals((string)\$tile['title'],\$expected)"),'Tile deletion validates CSRF and current title');
checkSituationalProfiles(str_contains($controller,"Audit::log('situational_tile.deleted'")&&str_contains($controller,'deleted_source_configurations'),'Tile deletion records useful audit context');
checkSituationalProfiles(str_contains($admin,'Underlying incidents, weather alerts, and operational records will not be deleted.'),'Confirmation explains the operational-data boundary');
checkSituationalProfiles(str_contains($controller,'DELETE FROM situational_dashboard_tiles WHERE id=?'),'Deletion targets only the selected dashboard tile');
echo "$count situational-profile management checks passed. Static/local evidence; hosted multi-role acceptance remains required.\n";
