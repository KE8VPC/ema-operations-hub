<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;

final class CadIngest
{
    public function fixture(string $payload,string $format,int $userId,?int $connectionId=null,array $context=[]):array
    {
        $parsed=(new CadParser())->parse($payload,$format);$pdo=Database::connection();
        if($connectionId){$location=$pdo->prepare('SELECT coordinate_source FROM cad_provider_connections WHERE id=?');$location->execute([$connectionId]);$parsed=DispatchCoordinates::apply($parsed,(string)($location->fetchColumn()?:'provider'));}
        $profile=$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911' LIMIT 1")->fetchColumn();
        if(!$profile)throw new \RuntimeException('The Active911/CAD provider profile is missing. Apply module migrations.');
        $decision=null;if($connectionId){$decision=(new RouteResolver())->resolve($pdo,$connectionId,$parsed,$context);$organizationId=$decision['organization_id'];}
        elseif($parsed['external_agency_key']){$map=$pdo->prepare('SELECT organization_id FROM cad_agency_mappings WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND is_active=1');$map->execute([$profile,$parsed['external_agency_key']]);$organizationId=$map->fetchColumn()?:null;$decision=['organization_id'=>$organizationId? (int)$organizationId:null,'resolution_type'=>$organizationId?'legacy_mapping':'unmatched','explanation'=>$organizationId?'Matched the legacy agency mapping.':'No legacy agency mapping matched.','matched_route_id'=>null,'matched_member_id'=>null,'context'=>['agency'=>$parsed['external_agency_key']]];}else{$organizationId=null;$decision=['organization_id'=>null,'resolution_type'=>'unmatched','explanation'=>'No connection or agency mapping was supplied.','matched_route_id'=>null,'matched_member_id'=>null,'context'=>[]];}
        $decision['participant_organization_ids']=array_values(array_filter($decision['participant_organization_ids']??[],static fn($org)=>\App\Core\AgencyModules::allows('active911-cad',(int)$org)));
        if($organizationId&&!\App\Core\AgencyModules::allows('active911-cad',(int)$organizationId)){
            $organizationId=null;
            foreach($decision['participant_organization_ids'] as $participant){$q=$pdo->prepare('SELECT 1 FROM organizations WHERE id=? AND is_active=1 AND allow_shared_dispatch_incident_creation=1');$q->execute([(int)$participant]);if($q->fetchColumn()){$organizationId=(int)$participant;break;}}
            $decision['organization_id']=$organizationId;$decision['explanation'].=' The original agency has opted out of Active911; only enabled, consenting route participants remain eligible.';
        }
        $canonical=json_encode($parsed,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$hash=hash('sha256',$payload);
        $existing=$pdo->prepare('SELECT id FROM cad_events WHERE provider_profile_id=? AND payload_hash=?');$existing->execute([$profile,$hash]);$id=$existing->fetchColumn();
        if($id){
            // A repeated provider payload can still need a fresh local routing decision after an administrator corrects a rule. Keep source payload immutable, but refresh local routing and coordinates, including an unmatched decision.
            $pdo->prepare('UPDATE cad_events SET organization_id=?,latitude=?,longitude=?,normalized_json=?,last_seen_at=NOW() WHERE id=?')->execute([$organizationId,$parsed['latitude'],$parsed['longitude'],$canonical,(int)$id]);
            $this->syncAgencyProposals($pdo,(int)$id,(int)$profile,(string)($parsed['external_agency_key']??''),$organizationId?(int)$organizationId:null);
            $this->syncRouteParticipants($pdo,(int)$id,$decision);
            $this->recordSourceAndDecision($pdo,(int)$id,$connectionId,$parsed,$hash,$decision);
            return ['id'=>(int)$id,'state'=>'duplicate','parsed'=>$parsed,'decision'=>$decision];
        }
        $identity=null;
        if($parsed['provider_event_id']||$parsed['cad_number']){
            $identity=DispatchIdentity::find($pdo,(int)$profile,$parsed['provider_event_id'],$parsed['cad_number']);
        }
        $pdo->beginTransaction();
        try{
            if($identity){
                $id=(int)$identity['id'];$review=$identity['review_state']==='linked'?'linked':(($identity['review_state']==='dismissed'&&($identity['review_note']??'')==='Site Administrator deleted linked incident')?'dismissed':'pending');
                $sql='UPDATE cad_events SET provider_event_id=COALESCE(?,provider_event_id),cad_number=COALESCE(?,cad_number),external_agency_key=COALESCE(?,external_agency_key),organization_id=?,event_type=COALESCE(?,event_type),priority=COALESCE(?,priority),place_name=COALESCE(?,place_name),address=COALESCE(?,address),city=COALESCE(?,city),map_reference=COALESCE(?,map_reference),unit_text=COALESCE(?,unit_text),details=COALESCE(?,details),latitude=COALESCE(?,latitude),longitude=COALESCE(?,longitude),dispatched_at=COALESCE(?,dispatched_at),lifecycle_state=?,review_state=?,parse_status=?,payload_hash=?,normalized_json=?,raw_payload=?,last_seen_at=NOW() WHERE id=?';
                $pdo->prepare($sql)->execute([$parsed['provider_event_id'],$parsed['cad_number'],$parsed['external_agency_key'],$organizationId,$parsed['event_type'],$parsed['priority'],$parsed['place_name'],$parsed['address'],$parsed['city'],$parsed['map_reference'],$parsed['unit_text'],$parsed['details'],$parsed['latitude'],$parsed['longitude'],$parsed['dispatched_at'],$parsed['lifecycle_state']==='new'?'updated':$parsed['lifecycle_state'],$review,$parsed['parse_status'],$hash,$canonical,$payload,$id]);$state='updated';
            }else{
                $sql='INSERT INTO cad_events(provider_profile_id,provider_event_id,cad_number,external_agency_key,organization_id,event_type,priority,place_name,address,city,map_reference,unit_text,details,latitude,longitude,dispatched_at,lifecycle_state,review_state,parse_status,payload_hash,normalized_json,raw_payload,first_seen_at,last_seen_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())';
                $pdo->prepare($sql)->execute([$profile,$parsed['provider_event_id'],$parsed['cad_number'],$parsed['external_agency_key'],$organizationId,$parsed['event_type'],$parsed['priority'],$parsed['place_name'],$parsed['address'],$parsed['city'],$parsed['map_reference'],$parsed['unit_text'],$parsed['details'],$parsed['latitude'],$parsed['longitude'],$parsed['dispatched_at'],$parsed['lifecycle_state'],'pending',$parsed['parse_status'],$hash,$canonical,$payload]);
                $id=(int)$pdo->lastInsertId();$state='imported';
            }
            $pdo->prepare('INSERT INTO cad_event_revisions(cad_event_id,payload_hash,normalized_json,raw_payload,observed_at) VALUES(?,?,?,?,NOW())')->execute([$id,$hash,$canonical,$payload]);
            $this->syncAgencyProposals($pdo,$id,(int)$profile,(string)($parsed['external_agency_key']??''),$organizationId? (int)$organizationId:null);$this->syncRouteParticipants($pdo,$id,$decision);
            $this->recordSourceAndDecision($pdo,$id,$connectionId,$parsed,$hash,$decision);
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        return ['id'=>$id,'state'=>$state,'parsed'=>$parsed,'decision'=>$decision];
    }

    private function syncAgencyProposals(\PDO $pdo,int $eventId,int $profileId,string $external,?int $ownerOrganizationId):void
    {
        $keys=preg_split('/\s*(?:\+|,|\||\/|\band\b)\s*/i',trim($external))?:[];$keys=array_values(array_unique(array_filter(array_map('trim',$keys))));
        if(!$keys&&$external!=='')$keys=[$external];$lookup=$pdo->prepare('SELECT organization_id FROM cad_agency_mappings WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND is_active=1');
        $insert=$pdo->prepare("INSERT INTO cad_event_agency_proposals(cad_event_id,external_agency_key,organization_id,proposal_role,proposal_state) VALUES(?,?,?,?,'pending') ON DUPLICATE KEY UPDATE organization_id=VALUES(organization_id),proposal_role=VALUES(proposal_role)");
        foreach($keys as $index=>$key){$lookup->execute([$profileId,$key]);$organization=$lookup->fetchColumn()?:null;$role=($ownerOrganizationId&&$organization&&(int)$organization===$ownerOrganizationId)||(!$ownerOrganizationId&&$index===0)?'owner':'participant';$insert->execute([$eventId,$key,$organization,$role]);}
    }

    private function syncRouteParticipants(\PDO $pdo,int $eventId,array $decision):void
    {
        $ids=array_values(array_unique(array_filter(array_map('intval',(array)($decision['participant_organization_ids']??[])))));
        $retired=$pdo->prepare("UPDATE cad_event_agency_proposals SET proposal_state='rejected',reviewed_by=NULL,reviewed_at=NULL WHERE cad_event_id=? AND external_agency_key='Shared route' AND proposal_state='pending'".($ids?' AND organization_id NOT IN ('.implode(',',array_fill(0,count($ids),'?')).')':''));$retired->execute([$eventId,...$ids]);
        if(!$ids)return;
        $valid=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');
        $insert=$pdo->prepare("INSERT INTO cad_event_agency_proposals(cad_event_id,external_agency_key,organization_id,proposal_role,proposal_state) VALUES(?,?,?,'participant','pending') ON DUPLICATE KEY UPDATE proposal_state=CASE WHEN proposal_state='accepted' THEN 'accepted' WHEN proposal_state='rejected' AND reviewed_by IS NOT NULL THEN 'rejected' ELSE 'pending' END");
        foreach($ids as $organizationId){$valid->execute([$organizationId]);if($valid->fetchColumn())$insert->execute([$eventId,'Shared route',(int)$organizationId]);}
    }
    private function recordSourceAndDecision(\PDO $pdo,int $eventId,?int $connectionId,array $parsed,string $hash,array $decision):void
    {
        if($connectionId){$identity=trim((string)($parsed['provider_event_id']??''));if($identity==='')$identity='fixture-'.$hash;$pdo->prepare('INSERT INTO cad_event_sources(connection_id,cad_event_id,provider_event_id,external_agency_id,payload_hash,first_seen_at,last_seen_at) VALUES(?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE cad_event_id=VALUES(cad_event_id),payload_hash=VALUES(payload_hash),last_seen_at=NOW()')->execute([$connectionId,$eventId,$identity,$parsed['external_agency_key']??null,$hash]);}
        $pdo->prepare('INSERT INTO cad_event_routing_decisions(cad_event_id,connection_id,organization_id,matched_route_id,matched_member_id,resolution_type,explanation,context_json,created_at) VALUES(?,?,?,?,?,?,?,?,NOW())')->execute([$eventId,$connectionId,$decision['organization_id'],$decision['matched_route_id'],$decision['matched_member_id'],$decision['resolution_type'],$decision['explanation'],json_encode($decision['context'],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)]);
    }
}
