<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$manifest=json_decode(file_get_contents($root.'/modules/operational-map/module.json'),true,512,JSON_THROW_ON_ERROR);$migration=file_get_contents($root.'/modules/operational-map/migrations/033_workspace_point_features.sql');$routes=file_get_contents($root.'/modules/operational-map/routes.php');$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceFeatureController.php');$workspaceController=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceController.php');$view=file_get_contents($root.'/modules/operational-map/Views/workspace-view.php');$form=file_get_contents($root.'/modules/operational-map/Views/workspace-feature-form.php');$count=0;
function agencyPointCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
agencyPointCheck(version_compare((string)($manifest['version']??'0'),'1.22.0-alpha','>='),'Module version retains the point-feature foundation');
agencyPointCheck(str_contains($migration,'operational_map_workspace_features')&&str_contains($migration,"geometry_type VARCHAR(20) NOT NULL DEFAULT 'Point'"),'Migration stores workspace-owned point geometry');
agencyPointCheck(str_contains($migration,'removed_by')&&str_contains($migration,'removed_at'),'Point removal retains recoverability metadata');
agencyPointCheck(str_contains($routes,"'/operational-map/workspaces/features/edit'")&&str_contains($routes,"'/operational-map/workspaces/features/remove'"),'Edit and removal routes are registered');
agencyPointCheck(str_contains($controller,"workspace(\$workspaceId,'collaborate')")&&str_contains($controller,'WorkspaceAccess::can($id,$required)'),'Every mutation requires current collaboration access');
agencyPointCheck(str_contains($controller,'MapData::validateGeometry')&&str_contains($controller,"['Point','LineString','Polygon']"),'Point, line, and polygon geometry is validated server-side');
agencyPointCheck(str_contains($controller,'feature_created')&&str_contains($controller,'feature_updated')&&str_contains($controller,'feature_removed'),'Point lifecycle writes auditable events');
agencyPointCheck(str_contains($workspaceController,"f.is_active=1 AND f.removed_at IS NULL"),'Removed points are excluded from active workspace reads');
agencyPointCheck(str_contains($view,"\$access==='owner'||\$access==='collaborate'")&&str_contains($view,"Auth::can('mapping.workspaces.collaborate')"),'View-only users receive no point mutation controls');
agencyPointCheck(str_contains($view,'maplibregl.Marker')&&str_contains($view,"id:'workspace-lines'")&&str_contains($form,'geometry-polygon')&&str_contains($form,'Use current location'),'Point, line, and polygon editing with field geolocation is present');
echo "$count agency-map point checks passed. Static/local evidence only; hosted role-boundary acceptance remains required.\n";
