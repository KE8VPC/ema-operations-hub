<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;
use App\Core\Auth;
final class AudioAccess
{
    public static function sql(): array
    {
        if (Auth::isSystemAdmin()) return ['1=1',[]];
        return ['EXISTS (SELECT 1 FROM user_organizations audio_membership JOIN organizations audio_org ON audio_org.id=audio_membership.organization_id AND audio_org.is_active=1 WHERE audio_membership.organization_id=p.organization_id AND audio_membership.user_id=:audio_user AND audio_membership.is_active=1)', [':audio_user'=>(int)(Auth::user()['id']??0)]];
    }
}
