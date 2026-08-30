<?php
declare(strict_types=1);
namespace App\Core;

final class AgencyScope
{
    public static function organizationIds(?int $userId = null, string $capability = 'view'): array
    {
        $userId ??= (int) (Auth::user()['id'] ?? 0);
        if (!$userId) return [];
        $column = match ($capability) {
            'create' => 'can_create_incidents',
            'update' => 'can_update_incidents',
            'restricted' => 'can_view_restricted',
            default => 'can_view_incidents',
        };
        try {
            $stmt = Database::connection()->prepare("SELECT organization_id FROM user_organizations WHERE user_id=? AND is_active=1 AND $column=1");
            $stmt->execute([$userId]);
            $ids = array_map('intval', $stmt->fetchAll(\PDO::FETCH_COLUMN));
            if ($ids) return array_values(array_unique($ids));
        } catch (\Throwable) {
        }
        $user = Auth::user();
        return $user && (int) $user['id'] === $userId && !empty($user['organization_id']) ? [(int) $user['organization_id']] : [];
    }

    public static function incidentSql(string $alias = 'i'): array
    {
        if (Auth::isSystemAdmin()) return ['1=1', []];
        $userId = (int) Auth::user()['id'];
        $sql = "(EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=? AND uo.organization_id=$alias.organization_id AND uo.is_active=1 AND uo.can_view_incidents=1) OR EXISTS(SELECT 1 FROM incident_shares ish JOIN user_organizations uo ON uo.organization_id=ish.organization_id WHERE ish.incident_id=$alias.id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 AND ish.revoked_at IS NULL AND (ish.expires_at IS NULL OR ish.expires_at>NOW())))";
        return [$sql, [$userId, $userId]];
    }

    public static function incidentAccess(int $incidentId): ?string
    {
        if (Auth::isSystemAdmin()) return 'manager';
        $stmt = Database::connection()->prepare("SELECT MAX(level_value) FROM (SELECT CASE WHEN uo.can_update_incidents=1 THEN 4 ELSE 1 END level_value FROM incidents i JOIN user_organizations uo ON uo.organization_id=i.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE i.id=? UNION ALL SELECT CASE ish.access_level WHEN 'manager' THEN 4 WHEN 'collaborate' THEN 3 WHEN 'participate' THEN 2 ELSE 1 END FROM incident_shares ish JOIN user_organizations uo ON uo.organization_id=ish.organization_id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE ish.incident_id=? AND ish.revoked_at IS NULL AND (ish.expires_at IS NULL OR ish.expires_at>NOW())) access_levels");
        $userId = (int) Auth::user()['id'];
        $stmt->execute([$userId, $incidentId, $userId, $incidentId]);
        return match ((int) $stmt->fetchColumn()) {4 => 'manager', 3 => 'collaborate', 2 => 'participate', 1 => 'view', default => null};
    }

    public static function incidentCan(int $incidentId, string $required): bool
    {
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
        if (Auth::isSystemAdmin()) return ['1=1', []];
        $userId = (int) Auth::user()['id'];
        $sql = "EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=? AND uo.organization_id=$alias.organization_id AND uo.is_active=1 AND uo.can_view_incidents=1)";
        return [$sql, [$userId]];
    }

    public static function ownsOrganization(int $organizationId, string $capability = 'update'): bool
    {
        if (Auth::isSystemAdmin()) return true;
        return in_array($organizationId, self::organizationIds(null, $capability), true);
    }

    public static function canViewRestricted(int $organizationId): bool
    {
        return Auth::isSystemAdmin() || Auth::can('incidents.view_restricted') && in_array($organizationId, self::organizationIds(null, 'restricted'), true);
    }
}
