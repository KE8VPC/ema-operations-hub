<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;

use App\Core\{AgencyScope, Auth, Database, HttpException, SingleAgencyMode};

/** Account lookup is limited to the manager's agencies; external people remain manual entries. */
final class StaffingDirectory
{
    public static function organizationIds():?array
    {
        if (SingleAgencyMode::enabled()) {
            $id = SingleAgencyMode::organizationId();
            return $id > 0 && (Auth::isSystemAdmin() || in_array($id, AgencyScope::organizationIds(), true)) ? [$id] : [];
        }
        return Auth::isSystemAdmin() ? null : AgencyScope::organizationIds();
    }

    public static function users():array
    {
        $ids = self::organizationIds();
        if ($ids === []) return [];
        $where = $ids === null ? '1=1' : 'uo.organization_id IN ('.implode(',', array_fill(0, count($ids), '?')).')';
        $q = Database::connection()->prepare('SELECT u.id,u.name,uo.organization_id,o.name organization_name FROM users u JOIN user_organizations uo ON uo.user_id=u.id AND uo.is_active=1 JOIN organizations o ON o.id=uo.organization_id AND o.is_active=1 WHERE u.is_active=1 AND '.$where.' ORDER BY u.name,o.name');
        $q->execute($ids ?? []);
        return $q->fetchAll();
    }

    public static function accountName(int $organizationId, int $userId):string
    {
        $ids = self::organizationIds();
        if ($ids !== null && !in_array($organizationId, $ids, true)) {
            throw new HttpException(422, 'Choose an account from your authorized agencies, or enter the external person manually.');
        }
        $q = Database::connection()->prepare('SELECT u.name FROM users u JOIN user_organizations m ON m.user_id=u.id AND m.organization_id=? AND m.is_active=1 JOIN organizations o ON o.id=m.organization_id AND o.is_active=1 WHERE u.id=? AND u.is_active=1');
        $q->execute([$organizationId, $userId]);
        $name = $q->fetchColumn();
        if ($name === false) throw new HttpException(422, 'Select an active user who belongs to the selected organization.');
        return (string)$name;
    }
}
