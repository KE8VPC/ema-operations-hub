<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class DispatchIdentity
{
    /** A run number relates dispatches; it must not merge distinct provider alerts. */
    public static function find(\PDO $pdo,int $profile,?string $eventId,?string $runNumber):?array
    {
        $eventId=trim((string)$eventId);$runNumber=trim((string)$runNumber);
        if($eventId!==''){
            $query=$pdo->prepare('SELECT id,review_state,review_note FROM cad_events WHERE provider_profile_id=? AND provider_event_id=? ORDER BY id DESC LIMIT 1');
            $query->execute([$profile,$eventId]);
        }elseif($runNumber!==''){
            // Legacy records without an alert ID can still receive updates.
            $query=$pdo->prepare("SELECT id,review_state,review_note FROM cad_events WHERE provider_profile_id=? AND (provider_event_id IS NULL OR provider_event_id='') AND cad_number=? ORDER BY id DESC LIMIT 1");
            $query->execute([$profile,$runNumber]);
        }else{return null;}
        return $query->fetch(\PDO::FETCH_ASSOC)?:null;
    }
}
