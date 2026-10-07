<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;
use App\Core\Auth;
use App\Core\AgencyScope;
final class AudioAccess
{
    /** Read-only access to a recording attached to an accessible incident. */
    public static function playbackSql(): array
    {
        [$owned,$args]=self::sql();
        if(Auth::isSystemAdmin()||!Auth::can('incidents.view'))return [$owned,$args];
        [$incident,$incidentArgs]=AgencyScope::incidentSql('audio_incident');
        [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('audio_incident');
        $linked='EXISTS (SELECT 1 FROM incidents audio_incident WHERE audio_incident.id=p.incident_id AND '.$incident.' AND '.$restriction.')';
        foreach(array_merge($incidentArgs,$restrictionArgs) as $index=>$value){$name=':audio_link_'.$index;$position=strpos($linked,'?');$linked=substr_replace($linked,$name,$position,1);$args[$name]=$value;}
        return ['('.$owned.' OR '.$linked.')',$args];
    }
    public static function sql(): array
    {
        if (Auth::isSystemAdmin()) return ['1=1',[]];
        return ['EXISTS (SELECT 1 FROM user_organizations audio_membership JOIN organizations audio_org ON audio_org.id=audio_membership.organization_id AND audio_org.is_active=1 WHERE audio_membership.organization_id=p.organization_id AND audio_membership.user_id=:audio_user AND audio_membership.is_active=1)', [':audio_user'=>(int)(Auth::user()['id']??0)]];
    }
}
