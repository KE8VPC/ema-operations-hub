<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$manifest=json_decode(file_get_contents($root.'/modules/operational-map/module.json'),true,512,JSON_THROW_ON_ERROR);$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceFeatureController.php');$form=file_get_contents($root.'/modules/operational-map/Views/workspace-feature-form.php');$view=file_get_contents($root.'/modules/operational-map/Views/workspace-view.php');$count=0;
require_once $root.'/modules/operational-map/src/WorkspaceFeatureOverlap.php';
function fieldEditorCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
fieldEditorCheck(version_compare((string)($manifest['version']??'0'),'1.23.0-alpha','>='),'Module version retains the interactive field editor');
fieldEditorCheck(str_contains($form,'geometry-point')&&str_contains($form,'geometry-line'),'Editor offers explicit point and line modes');
fieldEditorCheck(str_contains($form,"map.on('click'")&&str_contains($form,'geometry.coordinates.push(point)'),'Map clicks place points and append line vertices');
fieldEditorCheck(str_contains($form,'undo-vertex')&&str_contains($form,'clear-geometry'),'Undo and clear controls are available');
fieldEditorCheck(str_contains($form,'navigator.geolocation.getCurrentPosition')&&str_contains($form,'enableHighAccuracy:true'),'Mobile geolocation is permission-based and requests high accuracy');
fieldEditorCheck(str_contains($form,'position.coords.accuracy')&&str_contains($form,'Location permission was denied'),'Accuracy and denial states are communicated');
fieldEditorCheck(str_contains($controller,"['Point','LineString','Polygon']")&&str_contains($controller,'count($coordinates)>500')&&str_contains($controller,'closed boundary'),'Server limits point, line, and closed polygon geometry');
fieldEditorCheck(str_contains($controller,'MapData::validateGeometry($geometry)'),'Server applies shared GeoJSON coordinate validation');
fieldEditorCheck(str_contains($view,"id:'workspace-lines'")&&str_contains($view,'maplibregl.Marker'),'Workspace view renders lines and point markers');
fieldEditorCheck(str_contains($view,"Auth::can('mapping.workspaces.collaborate')"),'Mutation controls remain permission-gated');
fieldEditorCheck(version_compare((string)($manifest['version']??'0'),'1.25.0-alpha','>='),'Module version includes visible-entry and overlap safeguards');
fieldEditorCheck(str_contains($form,"workspace-existing")&&str_contains($form,'existingCollection()'),'Editor renders existing authorized workspace entries');
fieldEditorCheck(str_contains($form,'overlap-confirmed')&&str_contains($controller,"Request::input('overlap_confirmed')"),'Potential overlaps require an explicit confirmation in the browser and server');
$features=[['id'=>1,'name'=>'Existing staging','category'=>'staging','geometry'=>['type'=>'Point','coordinates'=>[-84.2,40.6]]]];
$exact=\Modules\OperationalMap\WorkspaceFeatureOverlap::warnings(['geometry'=>['type'=>'Point','coordinates'=>[-84.2,40.6]]],$features,'Existing staging','staging');
$near=\Modules\OperationalMap\WorkspaceFeatureOverlap::warnings(['geometry'=>['type'=>'Point','coordinates'=>[-84.2001,40.6]]],$features,'Second point','reference');
$clear=\Modules\OperationalMap\WorkspaceFeatureOverlap::warnings(['geometry'=>['type'=>'Point','coordinates'=>[-84.21,40.61]]],$features,'Remote point','reference');
fieldEditorCheck(count($exact)===1&&in_array('same geometry',$exact[0]['reasons'],true),'Exact geometry is flagged as a duplicate candidate');
fieldEditorCheck(count($near)===1,'Nearby point is flagged for overlap review');
fieldEditorCheck($clear===[],'Separated point does not produce a false overlap warning');
$polygon=['type'=>'Polygon','coordinates'=>[[[-84.201,40.599],[-84.199,40.599],[-84.199,40.601],[-84.201,40.601],[-84.201,40.599]]]];
$inside=\Modules\OperationalMap\WorkspaceFeatureOverlap::warnings(['geometry'=>['type'=>'Point','coordinates'=>[-84.2,40.6]]],[['id'=>2,'name'=>'Area','category'=>'hazard','geometry'=>$polygon]],'Inside point','reference');
fieldEditorCheck(count($inside)===1,'Point inside an existing polygon is flagged for overlap review');
echo "$count interactive field-editor checks passed. Static/local evidence only; hosted mobile GPS acceptance remains required.\n";
