<?php
declare(strict_types=1);
namespace Modules\Active911Cad;
use App\Core\HttpException;

final class IncidentPriority
{
    public static function resolve(\PDO $pdo,int $profileId,?string $externalPriority):int
    {
        $value=trim((string)$externalPriority);
        if($value!==''){
            $q=$pdo->prepare("SELECT p.id FROM cad_value_mappings m JOIN incident_priorities p ON p.id=m.incident_priority_id AND p.is_active=1 WHERE m.provider_profile_id=? AND m.mapping_kind='priority' AND LOWER(m.external_value)=LOWER(?) AND m.is_active=1 ORDER BY m.id LIMIT 1");
            $q->execute([$profileId,$value]);$mapped=(int)$q->fetchColumn();if($mapped)return $mapped;
        }
        $q=$pdo->query("SELECT id FROM incident_priorities WHERE is_active=1 AND LOWER(TRIM(name))='normal' ORDER BY id LIMIT 1");
        $normal=(int)$q->fetchColumn();if(!$normal)throw new HttpException(409,'Enable an incident priority named Normal before creating an Active911 incident without a mapped priority.');
        return $normal;
    }
}
