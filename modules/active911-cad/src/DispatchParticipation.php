<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

/** Compatibility entry points: outside-agency access grants are retired. */
final class DispatchParticipation
{
    public static function addReviewed(\PDO $pdo,int $event,int $incident,int $agency,int $user):void
    {
        throw new \App\Core\HttpException(410,'Record participating agencies manually on the incident. Local agency access grants are retired.');
    }
    public static function shareNewParticipants(\PDO $pdo,int $incident,int $owner,array $participants,int $user):void {}
    public static function review(\PDO $pdo,int $incident,array $proposals,int $callOwner=0):array {return [];}
}
