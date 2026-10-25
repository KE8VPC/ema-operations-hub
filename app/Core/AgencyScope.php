<?php
declare(strict_types=1);
namespace App\Core;

final class AgencyScope
{
    private static array $organizationCache = [];
    private static array $incidentAccessCache = [];

    public static function resetCaches():void{self::$organizationCache=[];self::$incidentAccessCache=[];}

    public static function organizationIds(?int $userId = null, string $capability = 'view'): array
    {
        $userId ??= (int) (Auth::user()['id'] ?? 0);
        if (!$userId) return [];
        $cacheKey = $userId . ':' . $capability . ':' . AgencyWorkspace::id();
        if(SingleAgencyMode::enabled()){
            $agencyId=SingleAgencyMode::organizationId();if($agencyId<1)return [];
            if($capability==='restricted' && $userId===(int)(Auth::user()['id']??0) && !Auth::isSystemAdmin() && !Auth::can('incidents.view_restricted'))return [];
            if(Auth::isSystemAdmin()&&$userId===(int)(Auth::user()['id']??0))return [$agencyId];
            $column=match($capability){'create'=>'can_create_incidents','update'=>'can_update_incidents','restricted'=>'can_view_incidents',default=>'can_view_incidents'};
            $q=Database::connection()->prepare("SELECT organization_id FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND $column=1");$q->execute([$userId,$agencyId]);if($q->fetchColumn())return [$agencyId];
            $membership=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? LIMIT 1');$membership->execute([$userId]);if($membership->fetchColumn())return [];
            $user=Auth::user();return $user&&$userId===(int)$user['id']&&(int)($user['organization_id']??0)===$agencyId?[$agencyId]:[];
        }
        if(AgencyWorkspace::ready()&&$userId===(int)(Auth::user()['id']??0)){
            $id=(int)(Auth::user()['organization_id']??0);if(!$id)return [];if(AgencyWorkspace::support())return [$id];
            $column=match($capability){'create'=>'can_create_incidents','update'=>'can_update_incidents','restricted'=>'can_view_restricted',default=>'can_view_incidents'};
            $q=Database::connection()->prepare("SELECT organization_id FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND $column=1");$q->execute([$userId,$id]);return array_map('intval',$q->fetchAll(\PDO::FETCH_COLUMN));
        }
        if (array_key_exists($cacheKey, self::$organizationCache)) return self::$organizationCache[$cacheKey];
        $column = match ($capability) {
            'create' => 'can_create_incidents',
            'update' => 'can_update_incidents',
            'restricted' => 'can_view_restricted',
            default => 'can_view_incidents',
        };
        try {
            $pdo=Database::connection();
            $stmt = $pdo->prepare("SELECT organization_id FROM user_organizations WHERE user_id=? AND is_active=1 AND $column=1");
            $stmt->execute([$userId]);
            $ids = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            if ($ids) return self::$organizationCache[$cacheKey] = array_values(array_unique($ids));
            // Explicit memberships override the legacy primary-agency fallback, including denials.
            $membership=$pdo->prepare('SELECT 1 FROM user_organizations WHERE user_id=? LIMIT 1');$membership->execute([$userId]);
            if($membership->fetchColumn())return self::$organizationCache[$cacheKey]=[];
        } catch (\PDOException $error) {
            // Compatibility fallback is only for installations without the membership table.
            if((int)($error->errorInfo[1]??0)!==1146&&!str_contains($error->getMessage(),'no such table: user_organizations'))throw new HttpException(503,'Agency access could not be verified. Please retry after the database is available.');
        }
        $user = Auth::user();
        return self::$organizationCache[$cacheKey] = ($user && (int) $user['id'] === $userId && !empty($user['organization_id']) ? [(int) $user['organization_id']] : []);
    }

    public static function incidentSql(string $alias = 'i'): array
    {
        if(!IncidentAvailability::forUser())return ['1=0',[]];
        if (SingleAgencyMode::enabled()) {
            $ids=self::organizationIds();
            return $ids?["$alias.organization_id=?",[$ids[0]]]:['1=0',[]];
        }
        if (Auth::isSystemAdmin()) return ['1=1', []];
        if(AgencyWorkspace::ready()){
            $ids=self::organizationIds();if(!$ids)return ['1=0',[]];$id=$ids[0];return ["($alias.organization_id=? OR EXISTS(SELECT 1 FROM incident_shares ish WHERE ish.incident_id=$alias.id AND ish.organization_id=? AND ish.revoked_at IS NULL AND (ish.expires_at IS NULL OR ish.expires_at>NOW())))",[$id,$id]];
        }
        $userId = (int) Auth::user()['id'];
        $sql = "(EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=? AND uo.organization_id=$alias.organization_id AND uo.is_active=1 AND uo.can_view_incidents=1) OR EXISTS(SELECT 1 FROM incident_shares ish JOIN user_organizations uo ON uo.organization_id=ish.organization_id WHERE ish.incident_id=$alias.id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 AND ish.revoked_at IS NULL AND (ish.expires_at IS NULL OR ish.expires_at>NOW())))";
        return [$sql, [$userId, $userId]];
    }

    public static function incidentAccess(int $incidentId): ?string
    {
        if(!IncidentAvailability::forUser())return null;
        if(SingleAgencyMode::enabled()) {
            $q=Database::connection()->prepare('SELECT organization_id FROM incidents WHERE id=?');$q->execute([$incidentId]);$owner=$q->fetchColumn();
            if($owner===false||!SingleAgencyMode::allowsOrganization((int)$owner)||!in_array((int)$owner,self::organizationIds(),true))return null;
            return self::ownsOrganization((int)$owner,'update')?'manager':'view';
        }
        if(Auth::isSystemAdmin()) return 'manager';
        if(AgencyWorkspace::ready()){
            $ids=self::organizationIds();if(!$ids)return null;$id=$ids[0];$q=Database::connection()->prepare("SELECT organization_id FROM incidents WHERE id=?");$q->execute([$incidentId]);$owner=$q->fetchColumn();if($owner===false)return null;if((int)$owner===$id)return self::ownsOrganization($id,'update')?'manager':'view';
            $q=Database::connection()->prepare("SELECT access_level FROM incident_shares WHERE incident_id=? AND organization_id=? AND revoked_at IS NULL AND (expires_at IS NULL OR expires_at>NOW())");$q->execute([$incidentId,$id]);return $q->fetchColumn()?:null;
        }
        if (array_key_exists($incidentId, self::$incidentAccessCache)) return self::$incidentAccessCache[$incidentId];
        $stmt = Database::connection()->prepare("SELECT MAX(level_value) FROM (SELECT CASE WHEN uo.can_update_incidents=1 THEN 4 ELSE 1 END level_value FROM incidents i JOIN user_organizations uo ON uo.organization_id=i.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE i.id=? UNION ALL SELECT CASE ish.access_level WHEN 'manager' THEN 4 WHEN 'collaborate' THEN 3 WHEN 'participate' THEN 2 ELSE 1 END FROM incident_shares ish JOIN user_organizations uo ON uo.organization_id=ish.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE ish.incident_id=? AND ish.revoked_at IS NULL AND (ish.expires_at IS NULL OR ish.expires_at>NOW())) access_levels");
        $userId = (int) Auth::user()['id'];
        $stmt->execute([$userId, $incidentId, $userId, $incidentId]);
        return self::$incidentAccessCache[$incidentId] = match ((int) $stmt->fetchColumn()) {4 => 'manager', 3 => 'collaborate', 2 => 'participate', 1 => 'view', default => null};
    }

    public static function incidentCan(int $incidentId, string $required): bool
    {
        // Ownership/share access alone does not authorize restricted incident content.
        $q=Database::connection()->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=?');
        $q->execute([$incidentId]);$incident=$q->fetch();
        if(!$incident||(!empty($incident['is_restricted'])&&!self::canViewRestricted((int)$incident['organization_id'])))return false;
        if($required!=='view'&&!IncidentAvailability::forAgency((int)$incident['organization_id']))return false;
        $levels = ['view' => 1, 'participate' => 2, 'collaborate' => 3, 'manager' => 4];
        $actual = self::incidentAccess($incidentId);
        return $actual !== null && ($levels[$actual] ?? 0) >= ($levels[$required] ?? PHP_INT_MAX);
    }

    public static function canManageEoc(int $organizationId): bool
    {
        return self::ownsOrganization($organizationId, 'update');
    }

    public static function eocSql(string $alias = 'e'): array
    {
        if(SingleAgencyMode::enabled()){
            $id=SingleAgencyMode::organizationId();if($id<1)return ['1=0',[]];
            if(Auth::isSystemAdmin())return ["$alias.organization_id=?",[$id]];
            $ids=self::organizationIds();return $ids?["$alias.organization_id=? AND EXISTS(SELECT 1 FROM user_organizations eoc_uo WHERE eoc_uo.user_id=? AND eoc_uo.organization_id=$alias.organization_id AND eoc_uo.is_active=1 AND eoc_uo.can_view_incidents=1)",[$id,(int)Auth::user()['id']]]:['1=0',[]];
        }
        if (Auth::isSystemAdmin()) return ['1=1', []];
        if(AgencyWorkspace::ready()){$ids=self::organizationIds();return $ids?["$alias.organization_id=?",[$ids[0]]]:['1=0',[]];}
        $userId = (int) Auth::user()['id'];
        $sql = "EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=? AND uo.organization_id=$alias.organization_id AND uo.is_active=1 AND uo.can_view_incidents=1)";
        return [$sql, [$userId]];
    }

    public static function restrictionSql(string $alias = 'i'): array
    {
        if (Auth::isSystemAdmin()) {
            if(SingleAgencyMode::enabled()){$id=SingleAgencyMode::organizationId();return $id>0?["$alias.organization_id=?",[$id]]:['1=0',[]];}
            return ['1=1', []];
        }
        if (!Auth::can('incidents.view_restricted')) return ["$alias.is_restricted=0", []];
        $ids = self::organizationIds(null, 'restricted');
        if (!$ids) return ["$alias.is_restricted=0", []];
        return ["($alias.is_restricted=0 OR $alias.organization_id IN (" . implode(',', array_fill(0, count($ids), '?')) . '))', $ids];
    }

    public static function ownsOrganization(int $organizationId, string $capability = 'update'): bool
    {
        if (Auth::isSystemAdmin()) return !SingleAgencyMode::enabled()||$organizationId===SingleAgencyMode::organizationId();
        return in_array($organizationId, self::organizationIds(null, $capability), true);
    }

    public static function canViewRestricted(int $organizationId): bool
    {
        if(SingleAgencyMode::enabled())return $organizationId===SingleAgencyMode::organizationId()&&(Auth::isSystemAdmin()||Auth::can('incidents.view_restricted')&&in_array($organizationId,self::organizationIds(null,'view'),true));
        return Auth::isSystemAdmin() || Auth::can('incidents.view_restricted') && in_array($organizationId, self::organizationIds(null, 'restricted'), true);
    }
}
