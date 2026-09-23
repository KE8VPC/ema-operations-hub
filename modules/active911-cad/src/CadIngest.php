<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;

final class CadIngest
{
    public function fixture(string $payload,string $format,int $userId):array
    {
        $parsed=(new CadParser())->parse($payload,$format);$pdo=Database::connection();
        $profile=$pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911' LIMIT 1")->fetchColumn();
        if(!$profile)throw new \RuntimeException('The Active911/CAD provider profile is missing. Apply module migrations.');
        if($parsed['external_agency_key']){$map=$pdo->prepare('SELECT organization_id FROM cad_agency_mappings WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND is_active=1');$map->execute([$profile,$parsed['external_agency_key']]);$organizationId=$map->fetchColumn()?:null;}else$organizationId=null;
        $canonical=json_encode($parsed,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$hash=hash('sha256',$payload);
        $existing=$pdo->prepare('SELECT id FROM cad_events WHERE provider_profile_id=? AND payload_hash=?');$existing->execute([$profile,$hash]);$id=$existing->fetchColumn();
        if($id)return ['id'=>(int)$id,'state'=>'duplicate','parsed'=>$parsed];
        $identity=null;
        if($parsed['provider_event_id']||$parsed['cad_number']){
            $same=$pdo->prepare('SELECT id,review_state FROM cad_events WHERE provider_profile_id=? AND ((provider_event_id IS NOT NULL AND provider_event_id=?) OR (cad_number IS NOT NULL AND cad_number=?)) ORDER BY id DESC LIMIT 1');
            $same->execute([$profile,$parsed['provider_event_id'],$parsed['cad_number']]);$identity=$same->fetch()?:null;
        }
        $pdo->beginTransaction();
        try{
            if($identity){
                $id=(int)$identity['id'];$review=$identity['review_state']==='linked'?'linked':'pending';
                $sql='UPDATE cad_events SET provider_event_id=COALESCE(?,provider_event_id),cad_number=COALESCE(?,cad_number),external_agency_key=COALESCE(?,external_agency_key),organization_id=COALESCE(?,organization_id),event_type=COALESCE(?,event_type),priority=COALESCE(?,priority),place_name=COALESCE(?,place_name),address=COALESCE(?,address),city=COALESCE(?,city),map_reference=COALESCE(?,map_reference),unit_text=COALESCE(?,unit_text),details=COALESCE(?,details),latitude=COALESCE(?,latitude),longitude=COALESCE(?,longitude),dispatched_at=COALESCE(?,dispatched_at),lifecycle_state=?,review_state=?,parse_status=?,payload_hash=?,normalized_json=?,raw_payload=?,last_seen_at=NOW() WHERE id=?';
                $pdo->prepare($sql)->execute([$parsed['provider_event_id'],$parsed['cad_number'],$parsed['external_agency_key'],$organizationId,$parsed['event_type'],$parsed['priority'],$parsed['place_name'],$parsed['address'],$parsed['city'],$parsed['map_reference'],$parsed['unit_text'],$parsed['details'],$parsed['latitude'],$parsed['longitude'],$parsed['dispatched_at'],$parsed['lifecycle_state']==='new'?'updated':$parsed['lifecycle_state'],$review,$parsed['parse_status'],$hash,$canonical,$payload,$id]);$state='updated';
            }else{
                $sql='INSERT INTO cad_events(provider_profile_id,provider_event_id,cad_number,external_agency_key,organization_id,event_type,priority,place_name,address,city,map_reference,unit_text,details,latitude,longitude,dispatched_at,lifecycle_state,review_state,parse_status,payload_hash,normalized_json,raw_payload,first_seen_at,last_seen_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())';
                $pdo->prepare($sql)->execute([$profile,$parsed['provider_event_id'],$parsed['cad_number'],$parsed['external_agency_key'],$organizationId,$parsed['event_type'],$parsed['priority'],$parsed['place_name'],$parsed['address'],$parsed['city'],$parsed['map_reference'],$parsed['unit_text'],$parsed['details'],$parsed['latitude'],$parsed['longitude'],$parsed['dispatched_at'],$parsed['lifecycle_state'],'pending',$parsed['parse_status'],$hash,$canonical,$payload]);
                $id=(int)$pdo->lastInsertId();$state='imported';
            }
            $pdo->prepare('INSERT INTO cad_event_revisions(cad_event_id,payload_hash,normalized_json,raw_payload,observed_at) VALUES(?,?,?,?,NOW())')->execute([$id,$hash,$canonical,$payload]);
            $this->syncAgencyProposals($pdo,$id,(int)$profile,(string)($parsed['external_agency_key']??''),$organizationId? (int)$organizationId:null);
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        return ['id'=>$id,'state'=>$state,'parsed'=>$parsed];
    }

    private function syncAgencyProposals(\PDO $pdo,int $eventId,int $profileId,string $external,?int $ownerOrganizationId):void
    {
        $keys=preg_split('/\s*(?:\+|,|\||\/|\band\b)\s*/i',trim($external))?:[];$keys=array_values(array_unique(array_filter(array_map('trim',$keys))));
        if(!$keys&&$external!=='')$keys=[$external];$lookup=$pdo->prepare('SELECT organization_id FROM cad_agency_mappings WHERE provider_profile_id=? AND LOWER(external_agency_key)=LOWER(?) AND is_active=1');
        $insert=$pdo->prepare("INSERT INTO cad_event_agency_proposals(cad_event_id,external_agency_key,organization_id,proposal_role,proposal_state) VALUES(?,?,?,?,'pending') ON DUPLICATE KEY UPDATE organization_id=VALUES(organization_id),proposal_role=VALUES(proposal_role)");
        foreach($keys as $index=>$key){$lookup->execute([$profileId,$key]);$organization=$lookup->fetchColumn()?:null;$role=($ownerOrganizationId&&$organization&&(int)$organization===$ownerOrganizationId)||(!$ownerOrganizationId&&$index===0)?'owner':'participant';$insert->execute([$eventId,$key,$organization,$role]);}
    }
}
