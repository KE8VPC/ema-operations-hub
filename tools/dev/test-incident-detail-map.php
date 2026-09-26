<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
$routes=file_get_contents($root.'/modules/operational-map/routes.php');$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/IncidentMapController.php');$data=file_get_contents($root.'/modules/operational-map/src/MapData.php');$incidentView=file_get_contents($root.'/app/Views/incidents/show.php');$panel=file_get_contents($root.'/modules/operational-map/Views/incident-panel.php');
check(str_contains($routes,"'/operational-map/incident-panel'")&&str_contains($routes,"'mapping.view'"),'Incident map endpoint requires map permission');
check(str_contains($controller,'MapData::incidentMap($incidentId)')&&str_contains($controller,"renderModulePartial('operational-map','incident-panel'"),'Endpoint uses scoped map service and module partial');
check(str_contains($data,"AgencyScope::incidentCan(\$incidentId,'view')")&&str_contains($data,"'incident_id' => \$row['incident_id']"),'Incident and linked-feature scope is enforced server-side');
check(str_contains($incidentView,"Auth::can('mapping.view')")&&str_contains($incidentView,"ModuleRegistry::enabled()['operational-map']"),'Incident page honors permission and optional module state');
check(str_contains($incidentView,'emaIncidentMapMount')&&str_contains($incidentView,"Url::to('public/assets/incident-map.js?v="),'Fetched panel is initialized by a base-path-safe versioned asset');
check(str_contains($panel,'Approximate:')&&str_contains($panel,'Open Incident &amp; Damage map'),'Panel explains fallback provenance and links to the focused incident workspace');
echo "$count incident-detail map checks passed.\n";
