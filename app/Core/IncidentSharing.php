<?php
declare(strict_types=1);
namespace App\Core;

final class IncidentSharing
{
    public static function applyAutomatic(int $incidentId,int $ownerOrganizationId,bool $restricted,int $sharedBy,?string $sourceModule=null):int
    {
        return 0; // Historical grants are retained as records; new local grants are retired.
    }
}
