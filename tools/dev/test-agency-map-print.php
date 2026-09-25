<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$manifest=json_decode(file_get_contents($root.'/modules/operational-map/module.json'),true,512,JSON_THROW_ON_ERROR);$routes=file_get_contents($root.'/modules/operational-map/routes.php');$migration=file_get_contents($root.'/modules/operational-map/migrations/034_workspace_print_permission.sql');$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceController.php');$screen=file_get_contents($root.'/modules/operational-map/Views/workspace-view.php');$print=file_get_contents($root.'/modules/operational-map/Views/workspace-print.php');$count=0;
function mapPrintCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
mapPrintCheck(version_compare((string)($manifest['version']??'0'),'1.24.0-alpha','>='),'Module version retains printable workspaces');
mapPrintCheck(in_array('mapping.workspaces.print',array_column($manifest['permissions']??[],'slug'),true),'Print permission is declared in the module manifest');
mapPrintCheck(str_contains($migration,"mapping.workspaces.print")&&str_contains($migration,"r.slug='agency-admin'")&&str_contains($migration,"r.slug='system-admin'"),'Migration assigns print permission to administrative defaults');
mapPrintCheck(str_contains($routes,"'/operational-map/workspaces/print'")&&str_contains($routes,"'mapping.workspaces.print'"),'Printable route is permission-gated');
mapPrintCheck(str_contains($controller,"workspace((int)Request::input('id'),'view')")&&str_contains($controller,"Auth::requirePermission('mapping.workspaces.print')"),'Print requires both record access and print permission');
mapPrintCheck(str_contains($controller,"mapping.workspace_printed")&&str_contains($controller,"'features'=>count(\$features)"),'Print action is audited with feature count');
mapPrintCheck(str_contains($screen,'Printable map')&&str_contains($screen,"Auth::can('mapping.workspaces.print')"),'Screen exposes print only to permitted users');
mapPrintCheck(str_contains($print,'preserveDrawingBuffer:true')&&str_contains($print,"map.once('idle',ready)")&&str_contains($print,'button.disabled=false'),'Print waits for a preserved map render');
mapPrintCheck(str_contains($print,'report-agency-logo')&&str_contains($print,'report_header_text')&&str_contains($print,'report_footer_text'),'Organization print branding is included');
mapPrintCheck(str_contains($print,'Map legend and feature index')&&str_contains($print,'@page{size:landscape'),'Legend and landscape print treatment are included');
echo "$count agency-map print checks passed. Static/local evidence only; hosted browser print-preview acceptance remains required.\n";
