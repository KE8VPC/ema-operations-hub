<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class UnitTimeSuggestions
{
    public static function forIncident(\PDO $pdo,int $incident,int $agency):array
    {
        if($agency!==\App\Core\SingleAgencyMode::organizationId()||!UnitAgencyDirectory::ready($pdo))return [];
        [$scope,$args]=EventScope::sql('e');
        $q=$pdo->prepare('SELECT e.id,e.details,e.dispatched_at,e.payload_hash,s.connection_id FROM cad_incident_links l JOIN cad_events e ON e.id=l.cad_event_id JOIN cad_event_sources s ON s.cad_event_id=e.id WHERE l.incident_id=? AND l.unlinked_at IS NULL AND '.$scope.' ORDER BY e.id,s.id');$q->execute([$incident,...$args]);$result=[];
        foreach($q->fetchAll(\PDO::FETCH_ASSOC) as $event){
            $rules=UnitAgencyDirectory::rows($pdo,(int)$event['connection_id']);
            foreach(ExplicitUnitTimes::parse((string)$event['details']) as $record){
                $assignment=UnitAgencyDirectory::inspect($record['unit'],$rules)[0]??null;
                if(!$assignment||$assignment['state']!=='matched'||$assignment['outside']||$assignment['organization_id']!==$agency)continue;
                $times=ExplicitUnitTimes::dated($record,$event['dispatched_at']);if(!$times)continue;
                $candidate=['event_id'=>(int)$event['id'],'unit'=>$record['unit'],'organization_id'=>$agency,'times'=>$times,'date_basis'=>$event['dispatched_at'],'block'=>implode("\n",$record['blocks']),'conflicts'=>array_keys($record['conflicts']),'payload_hash'=>$event['payload_hash']];
                $candidate['hash']=hash('sha256',json_encode($candidate,JSON_THROW_ON_ERROR));$key=$event['id'].':'.mb_strtolower($record['unit']);
                // Different source connections with conflicting ownership/times must not silently win.
                if(isset($result[$key])&&$result[$key]['hash']!==$candidate['hash']){$result[$key]=null;continue;}
                if(!array_key_exists($key,$result))$result[$key]=$candidate;
            }
        }
        return array_values(array_filter($result));
    }
    public static function selected(array $suggestions,int $eventId,string $unit):?array
    {
        foreach($suggestions as $suggestion)if($suggestion['event_id']===$eventId&&mb_strtolower($suggestion['unit'])===mb_strtolower(trim($unit)))return $suggestion;
        return null;
    }
}
