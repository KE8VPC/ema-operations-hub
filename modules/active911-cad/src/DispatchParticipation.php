<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class DispatchParticipation
{
    public static function addReviewed(\PDO $pdo,int $event,int $incident,int $agency,int $user):void
    {
        \App\Core\IncidentAvailability::requireAgency($agency);
        $pdo->beginTransaction();
        try{
            $lock=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='mysql'?' FOR UPDATE':'';
            $q=$pdo->prepare('SELECT i.organization_id,i.is_restricted,e.organization_id call_owner,e.dispatched_at FROM incidents i JOIN cad_incident_links l ON l.incident_id=i.id JOIN cad_events e ON e.id=l.cad_event_id WHERE i.id=? AND e.id=? AND i.voided_at IS NULL AND l.unlinked_at IS NULL'.$lock);$q->execute([$incident,$event]);$row=$q->fetch(\PDO::FETCH_ASSOC);
            if(!$row||$row['is_restricted'])throw new \InvalidArgumentException('Use the incident sharing controls for restricted or unavailable incidents.');
            if($agency===(int)$row['organization_id'])throw new \InvalidArgumentException('This agency already owns the incident.');
            $q=$pdo->prepare("SELECT 1 FROM cad_event_agency_proposals WHERE cad_event_id=? AND organization_id=? AND proposal_state IN('pending','accepted')");$q->execute([$event,$agency]);$proposed=(bool)$q->fetchColumn();
            if(!$proposed&&$agency!==(int)$row['call_owner'])throw new \InvalidArgumentException('This agency is not in the current call routing.');
            $q=$pdo->prepare('SELECT 1 FROM organizations WHERE id=? AND is_active=1');$q->execute([$agency]);if(!$q->fetchColumn())throw new \InvalidArgumentException('Select an active routed agency.');
            $q=$pdo->prepare('SELECT 1 FROM incident_organizations WHERE incident_id=? AND organization_id=?');$q->execute([$incident,$agency]);
            if(!$q->fetchColumn())$pdo->prepare("INSERT INTO incident_organizations(incident_id,organization_id,role_name,participation_type,participation_status,dispatched_at,updated_by,updated_at,created_at) VALUES(?,?,'Reviewed Active911 dispatch','mutual_aid','dispatched',?,?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)")->execute([$incident,$agency,$row['dispatched_at'],$user]);
            self::shareNewParticipants($pdo,$incident,(int)$row['organization_id'],[$agency],$user);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    /** Called inside incident creation after the configured participants are added. */
    public static function shareNewParticipants(\PDO $pdo,int $incident,int $owner,array $participants,int $user):void
    {
        $ids=array_values(array_unique(array_filter(array_map('intval',$participants),static fn($id)=>$id>0&&$id!==$owner)));
        $exists=$pdo->prepare('SELECT 1 FROM incident_shares WHERE incident_id=? AND organization_id=?');
        $member=$pdo->prepare('SELECT 1 FROM incident_organizations io JOIN organizations o ON o.id=io.organization_id WHERE io.incident_id=? AND io.organization_id=? AND o.is_active=1');
        $insert=$pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at) VALUES(?,?,'participate','active911_route','Participation access from reviewed/configured Active911 dispatch',?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)");
        foreach($ids as $id){if(!\App\Core\IncidentAvailability::forAgency($id))continue;$member->execute([$incident,$id]);if(!$member->fetchColumn())continue;$exists->execute([$incident,$id]);if($exists->fetchColumn())continue;$insert->execute([$incident,$id,$user]);}
    }
    public static function review(\PDO $pdo,int $incident,array $proposals,int $callOwner=0):array
    {
        $q=$pdo->prepare('SELECT organization_id FROM incidents WHERE id=? AND voided_at IS NULL');$q->execute([$incident]);$owner=(int)$q->fetchColumn();if(!$owner)return [];
        $q=$pdo->prepare('SELECT organization_id,participation_status FROM incident_organizations WHERE incident_id=?');$q->execute([$incident]);$participation=[];foreach($q->fetchAll(\PDO::FETCH_ASSOC) as $row)$participation[(int)$row['organization_id']]=$row['participation_status'];
        $q=$pdo->prepare('SELECT organization_id,access_level,revoked_at,expires_at FROM incident_shares WHERE incident_id=?');$q->execute([$incident]);$shares=[];foreach($q->fetchAll(\PDO::FETCH_ASSOC) as $row)$shares[(int)$row['organization_id']]=$row;
        $routed=[$owner=>'Incident owner'];if($callOwner)$routed[$callOwner]='Call owner';foreach($proposals as $proposal)if(!empty($proposal['organization_id'])&&in_array($proposal['proposal_state']??'pending',['pending','accepted'],true))$routed[(int)$proposal['organization_id']]=$proposal['proposal_role']==='owner'?'Call owner':'Routed/shared call';
        $ids=array_values(array_unique(array_merge([$owner],array_keys($routed),array_keys($participation))));$q=$pdo->prepare('SELECT id,name FROM organizations WHERE id IN ('.implode(',',array_fill(0,count($ids),'?')).') ORDER BY name');$q->execute($ids);$result=[];
        foreach($q->fetchAll(\PDO::FETCH_ASSOC) as $agency){$id=(int)$agency['id'];$share=$shares[$id]??null;
            $access=$id===$owner?'owner':(!$share?'missing':(!empty($share['revoked_at'])?'revoked':(!empty($share['expires_at'])&&strtotime($share['expires_at'])<=time()?'expired':$share['access_level'])));
            $result[]=['organization_id'=>$id,'name'=>$agency['name'],'routing'=>$routed[$id]??'Incident participant','participation'=>$id===$owner?'Owner':($participation[$id]??'Not added'),'access'=>$access,'can_report'=>in_array($access,['owner','participate','collaborate','manager'],true)];
        }
        return $result;
    }
}
