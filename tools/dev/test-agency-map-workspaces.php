<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);$routes=file_get_contents($root.'/modules/operational-map/routes.php');$manifest=json_decode(file_get_contents($root.'/modules/operational-map/module.json'),true,512,JSON_THROW_ON_ERROR);$migration=file_get_contents($root.'/modules/operational-map/migrations/032_organization_map_workspaces.sql');$access=file_get_contents($root.'/modules/operational-map/src/WorkspaceAccess.php');$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/WorkspaceController.php');$views=implode("\n",array_map('file_get_contents',glob($root.'/modules/operational-map/Views/workspace*.php')));$count=0;
function agencyMapCheck(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
agencyMapCheck(version_compare((string)($manifest['version']??'0'),'1.21.0-alpha','>='),'Module version retains the agency workspace foundation');
agencyMapCheck(str_contains($migration,'operational_map_workspaces')&&str_contains($migration,'operational_map_workspace_shares')&&str_contains($migration,'operational_map_workspace_events'),'Migration creates ownership, sharing, and history tables');
agencyMapCheck(str_contains($migration,'UNIQUE KEY map_workspace_share_org_uq(workspace_id,organization_id)'),'A workspace has one authoritative share record per organization');
agencyMapCheck(str_contains($access,'s.revoked_at IS NULL')&&str_contains($access,'s.expires_at IS NULL OR s.expires_at>NOW()'),'Access excludes revoked and expired shares');
agencyMapCheck(str_contains($access,'uo.is_active=1')&&str_contains($access,'uo.can_view_incidents=1'),'Access requires an active viewing membership');
agencyMapCheck(str_contains($controller,"['view','collaborate']")&&str_contains($access,"2=>'collaborate'")&&str_contains($access,"1=>'view'"),'Controller distinguishes view and collaborate shares');
agencyMapCheck(str_contains($controller,'WorkspaceAccess::canOwn')&&str_contains($controller,'WorkspaceAccess::can($id,$required)'),'Ownership and direct-ID access are server-authorized');
agencyMapCheck(str_contains($controller,'workspace_share_granted')&&str_contains($controller,'workspace_share_revoked')&&str_contains($controller,'operational_map_workspace_events'),'Sharing actions write workspace and system audit history');
agencyMapCheck(str_contains($routes,"'/operational-map/workspaces/sharing/revoke'")&&str_contains($views,'Revoke this organization’s workspace access?'),'Revocation is a confirmation-protected POST workflow');
agencyMapCheck(str_contains($views,'Points and lines can be placed'),'UI exposes the accepted foundation and current feature boundary honestly');
echo "$count agency-map workspace checks passed. Static/local evidence only; hosted multi-account acceptance remains required.\n";
