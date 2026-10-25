<?php
declare(strict_types=1);
namespace App\Core;

final class IncidentSharing
{
    public static function applyAutomatic(int $incidentId, int $ownerOrganizationId, bool $restricted, int $sharedBy, ?string $sourceModule=null): int
    {
        if (SingleAgencyMode::enabled()) return 0;
        $pdo = Database::connection();
        $rules = $pdo->prepare('SELECT partner_organization_id,default_access_level FROM agency_relationships WHERE owner_organization_id=? AND automatic_share=1 AND is_active=1 AND (starts_at IS NULL OR starts_at<=NOW()) AND (ends_at IS NULL OR ends_at>NOW()) AND (?=0 OR allows_restricted=1)');
        $rules->execute([$ownerOrganizationId, $restricted ? 1 : 0]);
        $insert = $pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at) VALUES(?,?,?,'agency_relationship','Automatically shared by configured agency relationship',?,NOW(),NOW()) ON DUPLICATE KEY UPDATE access_level=VALUES(access_level),share_source=VALUES(share_source),reason=VALUES(reason),shared_by=VALUES(shared_by),shared_at=NOW(),expires_at=NULL,revoked_by=NULL,revoked_at=NULL,revocation_reason=NULL,updated_at=NOW()");
        $count = 0;
        foreach ($rules->fetchAll() as $rule) {
            if(!IncidentAvailability::forAgency((int)$rule['partner_organization_id']))continue;
            if($sourceModule&&!AgencyModules::allows($sourceModule,(int)$rule['partner_organization_id']))continue;
            $insert->execute([$incidentId, $rule['partner_organization_id'], $rule['default_access_level'], $sharedBy]);
            OperationalNotifications::incidentSharedToOrganization($incidentId, (int) $rule['partner_organization_id'], $sharedBy);
            $count++;
        }
        return $count;
    }
}
