<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;

final class WorkspaceAccess
{
    public static function access(int $workspaceId): ?string
    {
        \App\Core\ModuleRegistry::requireActive('operational-map');
        if (Auth::isSystemAdmin()) {
            if(!\App\Core\SingleAgencyMode::enabled())return 'owner';
            $organizationId=\App\Core\SingleAgencyMode::organizationId();if($organizationId<1)return null;
            $q=Database::connection()->prepare('SELECT owner_organization_id,is_active FROM operational_map_workspaces WHERE id=?');$q->execute([$workspaceId]);$workspace=$q->fetch();if(!$workspace||empty($workspace['is_active']))return null;
            if((int)$workspace['owner_organization_id']===$organizationId)return 'owner';
            $q=Database::connection()->prepare('SELECT access_level FROM operational_map_workspace_shares WHERE workspace_id=? AND organization_id=? AND revoked_at IS NULL AND (expires_at IS NULL OR expires_at>NOW())');$q->execute([$workspaceId,$organizationId]);$level=$q->fetchColumn();return $level==='collaborate'?'collaborate':($level==='view'?'view':null);
        }
        if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){
            $ids=AgencyScope::organizationIds();if(!$ids)return null;$org=$ids[0];$q=Database::connection()->prepare('SELECT owner_organization_id,is_active FROM operational_map_workspaces WHERE id=?');$q->execute([$workspaceId]);$w=$q->fetch();if(!$w)return null;if((int)$w['owner_organization_id']===$org)return AgencyScope::ownsOrganization($org,'update')?'owner':'view';if(!$w['is_active'])return null;
            $q=Database::connection()->prepare('SELECT access_level FROM operational_map_workspace_shares WHERE workspace_id=? AND organization_id=? AND revoked_at IS NULL AND (expires_at IS NULL OR expires_at>NOW())');$q->execute([$workspaceId,$org]);$level=$q->fetchColumn();if(!$level)return null;return $level==='collaborate'&&AgencyScope::ownsOrganization($org,'update')&&Auth::can('mapping.workspaces.collaborate')?'collaborate':'view';
        }
        $userId=(int)(Auth::user()['id']??0);if(!$userId)return null;
        $statement=Database::connection()->prepare("SELECT MAX(level_value) FROM (SELECT CASE WHEN uo.can_update_incidents=1 THEN 3 ELSE 1 END level_value FROM operational_map_workspaces w JOIN user_organizations uo ON uo.organization_id=w.owner_organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE w.id=? UNION ALL SELECT CASE WHEN s.access_level='collaborate' AND uo.can_update_incidents=1 THEN 2 ELSE 1 END FROM operational_map_workspace_shares s JOIN operational_map_workspaces w ON w.id=s.workspace_id AND w.is_active=1 JOIN user_organizations uo ON uo.organization_id=s.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE s.workspace_id=? AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW())) access_levels");
        $statement->execute([$userId,$workspaceId,$userId,$workspaceId]);
        $level=(int)$statement->fetchColumn();
        if($level===2&&!Auth::can('mapping.workspaces.collaborate'))$level=1;
        return match($level){3=>'owner',2=>'collaborate',1=>'view',default=>null};
    }

    public static function can(int $workspaceId,string $required):bool
    {
        $levels=['view'=>1,'collaborate'=>2,'owner'=>3];$actual=self::access($workspaceId);
        return $actual!==null&&($levels[$actual]??0)>=($levels[$required]??PHP_INT_MAX);
    }

    public static function canOwn(int $organizationId):bool
    {
        \App\Core\ModuleRegistry::requireActive('operational-map');
        return Auth::can('mapping.workspaces.create')&&AgencyScope::ownsOrganization($organizationId,'update');
    }
}
