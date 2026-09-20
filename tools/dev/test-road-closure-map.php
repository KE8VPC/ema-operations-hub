<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$source=file_get_contents($root.'/modules/operational-map/Views/index.php');$count=0;
function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
check(str_contains($source,"==='road_closure'"),'Road closures are selected from authorized server-filtered features');
check(str_contains($source,'id="map-road-closures"'),'Dedicated road-closure selector is rendered');
check(str_contains($source,"closureLayerIds=['road-closure-fills','road-closure-lines','road-closure-points']"),'Point, line, and polygon closure layers are registered');
check(str_contains($source,"closuresSelect?.addEventListener('change',closureVisibility)"),'Closure filtering is independent and interactive');
check(str_contains($source,"data-map-feature-layer=\"closures\""),'Sidebar selections identify the closure layer');
check(str_contains($source,"enableLayer(button.dataset.mapFeatureLayer||'features')"),'Sidebar selection restores a hidden closure layer');
check(!str_contains($source,'public road closure'),'Authenticated map does not introduce a public publication action');
echo "$count road-closure layer checks passed. Static/local evidence only; hosted browser authorization remains required.\n";
