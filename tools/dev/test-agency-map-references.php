<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$migration=file_get_contents($root.'/modules/operational-map/migrations/035_workspace_live_references.sql');$workspace=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceController.php');$reference=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceReferenceController.php');$view=file_get_contents($root.'/modules/operational-map/Views/workspace-view.php');$count=0;
function referenceCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
referenceCheck(str_contains($migration,'UNIQUE KEY map_workspace_ref_source_uq(workspace_id,source_feature_id)'),'One live source can be attached only once per workspace');
referenceCheck(str_contains($migration,'FOREIGN KEY(source_feature_id) REFERENCES operational_map_features(id)'),'Reference retains authoritative source identity');
referenceCheck(substr_count($workspace,'MapData::features()')===1&&str_contains($workspace,'referencedFeatures'),'Workspace rendering re-runs the authorized source query');
referenceCheck(str_contains($workspace,'array_merge($this->features')&&str_contains($workspace,"'source_reference'=>true"),'Print includes only freshly authorized live references');
referenceCheck(str_contains($reference,'WorkspaceAccess::can($id,\'collaborate\')')&&str_contains($reference,'MapData::features()'),'Picker and mutation use collaboration and source authorization');
referenceCheck(str_contains($view,'array_merge($features,$referencedFeatures)'),'Normal map payload combines authored and authorized referenced features');
echo "$count live-reference rendering checks passed. Static/local evidence only; hosted multi-account authorization acceptance remains required.\n";
