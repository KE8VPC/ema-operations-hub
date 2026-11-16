<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;
use App\Core\{AgencyScope, Auth, SingleAgencyMode};
final class AudioAccess
{
    /** Read-only access to a recording attached to an accessible incident. */
    public static function playbackSql(): array
    {
        [$owned,$args]=self::sql();
        if(SingleAgencyMode::enabled()||Auth::isSystemAdmin()||!Auth::can('incidents.view'))return [$owned,$args];
        [$incident,$incidentArgs]=AgencyScope::incidentSql('audio_incident');
        [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('audio_incident');
        $linked='EXISTS (SELECT 1 FROM incidents audio_incident WHERE audio_incident.id=p.incident_id AND '.$incident.' AND '.$restriction.')';
        foreach(array_merge($incidentArgs,$restrictionArgs) as $index=>$value){$name=':audio_link_'.$index;$position=strpos($linked,'?');$linked=substr_replace($linked,$name,$position,1);$args[$name]=$value;}
        return ['('.$owned.' OR '.$linked.')',$args];
    }
    public static function sql(): array
    {
        if (SingleAgencyMode::enabled()) {
            $agency = SingleAgencyMode::organizationId();
            $userId = (int)(Auth::user()['id'] ?? 0);
            if ($agency < 1 || !SingleAgencyMode::allowsUser($userId)) {
                return ['1=0', []];
            }
            $scope = 'p.organization_id=:audio_agency';
            if (Auth::isSystemAdmin()) {
                $scope = '(' . $scope . ' OR (p.organization_id IS NULL AND p.incident_id IS NULL))';
            }
            return [$scope, [':audio_agency'=>$agency]];
        }
        if (Auth::isSystemAdmin()) return ['1=1',[]];
        return ['EXISTS (SELECT 1 FROM user_organizations audio_membership JOIN organizations audio_org ON audio_org.id=audio_membership.organization_id AND audio_org.is_active=1 WHERE audio_membership.organization_id=p.organization_id AND audio_membership.user_id=:audio_user AND audio_membership.is_active=1)', [':audio_user'=>(int)(Auth::user()['id']??0)]];
    }
}
