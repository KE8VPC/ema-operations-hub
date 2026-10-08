<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{Audit,HttpException};

final class NerisAgencyIdentity
{
    /** Caller must authorize this organization; IDs never come from submitted ownership. */
    public static function save(\PDO $pdo,array $organization,int $user,array $input):void
    {
        $id=(int)$organization['id'];$fdid=trim((string)($input['fire_department_id']??''));$state=strtoupper(trim((string)($input['fire_department_state']??'')));$entity=strtoupper(trim((string)($input['neris_entity_id']??'')));
        if($entity!==''&&!preg_match('/\A[A-Z0-9]{10}\z/',$entity))throw new HttpException(422,'Enter the ten-character NERIS Entity ID assigned to your agency.');
        if($fdid!==''&&(!preg_match('/\A[0-9]{5}\z/',$fdid)||!preg_match('/\A[A-Z]{2}\z/',$state)))throw new HttpException(422,'Enter a two-letter state code and five-digit FDID, including leading zeros.');
        if($fdid==='')$state='';
        $pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT id FROM organizations WHERE id=? FOR UPDATE');$q->execute([$id]);if(!$q->fetchColumn())throw new HttpException(404,'Agency not found.');
            if($fdid!==''){
                $q=$pdo->prepare("SELECT COUNT(*) FROM organization_capability_assignments a JOIN organization_capabilities c ON c.id=a.capability_id WHERE a.organization_id=? AND c.slug='fire-suppression'");$q->execute([$id]);
                if(!in_array($organization['type']??'', ['Fire Department','Combined Fire and EMS'],true)&&!(int)$q->fetchColumn())throw new HttpException(422,'Ask the Site Administrator to configure your agency for fire suppression before entering an FDID.');
                $q=$pdo->prepare('SELECT id FROM organizations WHERE fire_department_state=? AND fire_department_id=? AND id<>?');$q->execute([$state,$fdid,$id]);if($q->fetchColumn())throw new HttpException(409,'Another agency already uses that state and FDID.');
            }
            $q=$pdo->prepare("SELECT id FROM reporting_system_entities WHERE reporting_system='neris' AND external_entity_id=? AND organization_id<>?");$q->execute([$entity,$id]);if($entity!==''&&$q->fetchColumn())throw new HttpException(409,'Another agency already uses that NERIS Entity ID.');
            $q=$pdo->prepare("SELECT * FROM reporting_system_entities WHERE organization_id=? AND reporting_system='neris' FOR UPDATE");$q->execute([$id]);$current=$q->fetch(\PDO::FETCH_ASSOC);
            $pdo->prepare('UPDATE organizations SET fire_department_state=?,fire_department_id=?,updated_at=NOW() WHERE id=?')->execute([$state?:null,$fdid?:null,$id]);
            if($current){
                $changed=($current['external_entity_id']??'')!==$entity;
                if($changed)$pdo->prepare("UPDATE reporting_system_entities SET external_entity_id=?,reporting_enabled=0,enrollment_status='not_enrolled',integration_status='not_configured',updated_by=?,updated_at=NOW() WHERE id=?")->execute([$entity?:null,$user,$current['id']]);
            }elseif($entity!=='')$pdo->prepare("INSERT INTO reporting_system_entities(organization_id,reporting_system,external_entity_id,reporting_enabled,enrollment_status,integration_status,created_by,updated_by,created_at,updated_at) VALUES(?,'neris',?,0,'not_enrolled','not_configured',?,?,NOW(),NOW())")->execute([$id,$entity,$user,$user]);
            Audit::log('agency.neris_identity_saved','organization',$id,['fdid'=>$fdid?:null,'state'=>$state?:null,'entity_id'=>$entity?:null,'enrollment_reset'=>$current&&($current['external_entity_id']??'')!==$entity]);
            $pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
    }
}
