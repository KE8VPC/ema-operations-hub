<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$manifest=json_decode(file_get_contents($root.'/modules/operational-map/module.json'),true,512,JSON_THROW_ON_ERROR);$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceFeatureController.php');$form=file_get_contents($root.'/modules/operational-map/Views/workspace-feature-form.php');$view=file_get_contents($root.'/modules/operational-map/Views/workspace-view.php');$count=0;
function fieldEditorCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
fieldEditorCheck(version_compare((string)($manifest['version']??'0'),'1.23.0-alpha','>='),'Module version retains the interactive field editor');
fieldEditorCheck(str_contains($form,'geometry-point')&&str_contains($form,'geometry-line'),'Editor offers explicit point and line modes');
fieldEditorCheck(str_contains($form,"map.on('click'")&&str_contains($form,'geometry.coordinates.push(point)'),'Map clicks place points and append line vertices');
fieldEditorCheck(str_contains($form,'undo-vertex')&&str_contains($form,'clear-geometry'),'Undo and clear controls are available');
fieldEditorCheck(str_contains($form,'navigator.geolocation.getCurrentPosition')&&str_contains($form,'enableHighAccuracy:true'),'Mobile geolocation is permission-based and requests high accuracy');
fieldEditorCheck(str_contains($form,'position.coords.accuracy')&&str_contains($form,'Location permission was denied'),'Accuracy and denial states are communicated');
fieldEditorCheck(str_contains($controller,"['Point','LineString']")&&str_contains($controller,'count($coordinates)>500'),'Server limits geometry types and line vertex count');
fieldEditorCheck(str_contains($controller,'MapData::validateGeometry($geometry)'),'Server applies shared GeoJSON coordinate validation');
fieldEditorCheck(str_contains($view,"id:'workspace-lines'")&&str_contains($view,'maplibregl.Marker'),'Workspace view renders lines and point markers');
fieldEditorCheck(str_contains($view,"Auth::can('mapping.workspaces.collaborate')"),'Mutation controls remain permission-gated');
echo "$count interactive field-editor checks passed. Static/local evidence only; hosted mobile GPS acceptance remains required.\n";
