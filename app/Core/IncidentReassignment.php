<?php
declare(strict_types=1);
namespace App\Core;

/** Changes incident accountability, preserving source and agency-specific operational records. */
final class IncidentReassignment
{
    public static function requireAdmin():void
    {
        Auth::requirePermission('incidents.update');if(!Auth::isSystemAdmin())throw new HttpException(403,'Incident reassignment requires Site Administrator access.');
    }
    public static function preview(int $id,int $destinationId,bool $keepPrevious=false):array
    {
        self::requireAdmin();if(SingleAgencyMode::enabled())throw new HttpException(409,'Agency reassignment is unavailable in a single-agency installation.');IncidentAvailability::requireAgency($destinationId);$pdo=Database::connection();$q=$pdo->prepare('SELECT i.*,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.id=?');$q->execute([$id]);$incident=$q->fetch();if(!$incident)throw new HttpException(404,'Incident not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$incident['organization_id']);
        $q=$pdo->prepare('SELECT * FROM organizations WHERE id=?');$q->execute([$destinationId]);$destination=$q->fetch();if(!$destination||!$destination['is_active']||!$destination['can_own_incidents'])throw new HttpException(422,'Choose an active agency allowed to own incidents.');if($destinationId===(int)$incident['organization_id'])throw new HttpException(422,'Choose a different owning agency.');
        $q=$pdo->prepare('SELECT s.*,o.name organization_name FROM incident_shares s JOIN organizations o ON o.id=s.organization_id WHERE s.incident_id=? ORDER BY s.organization_id');$q->execute([$id]);$shares=$q->fetchAll();$existing=[];foreach($shares as $share)$existing[(int)$share['organization_id']]=$share;
        $q=$pdo->prepare('SELECT r.*,o.name organization_name FROM agency_relationships r JOIN organizations o ON o.id=r.partner_organization_id WHERE r.owner_organization_id=? AND r.automatic_share=1 AND r.is_active=1 AND o.is_active=1 AND (r.starts_at IS NULL OR r.starts_at<=NOW()) AND (r.ends_at IS NULL OR r.ends_at>NOW()) AND (?=0 OR r.allows_restricted=1) ORDER BY r.partner_organization_id');$q->execute([$destinationId,(int)$incident['is_restricted']]);$rules=$q->fetchAll();
        $actions=[];
        foreach($shares as $share){$org=(int)$share['organization_id'];
            $action=$org===$destinationId?'owner':($org===(int)$incident['organization_id']||$share['share_source']==='agency_relationship'?'revoke':'keep');
            $actions[$org]=['organization_id'=>$org,'name'=>$share['organization_name'],'action'=>$action,'access_level'=>$share['access_level']];
        }
        foreach($rules as $rule){$org=(int)$rule['partner_organization_id'];if($org===$destinationId||$org===(int)$incident['organization_id'])continue;
            // Existing deliberate/manual grants and revocations take priority over automatic sharing.
            if(isset($existing[$org])&&$existing[$org]['share_source']!=='agency_relationship')continue;
            $actions[$org]=['organization_id'=>$org,'name'=>$rule['organization_name'],'action'=>'automatic','access_level'=>$rule['default_access_level']];
        }
        $sourceId=(int)$incident['organization_id'];$actions[$sourceId]=['organization_id'=>$sourceId,'name'=>$incident['organization_name'],'action'=>$keepPrevious?'previous':'revoke','access_level'=>'view'];
        $columns=[];foreach($pdo->query("SELECT c.TABLE_NAME,c.COLUMN_NAME,c.DATA_TYPE FROM information_schema.COLUMNS c JOIN information_schema.TABLES t ON t.TABLE_SCHEMA=c.TABLE_SCHEMA AND t.TABLE_NAME=c.TABLE_NAME WHERE c.TABLE_SCHEMA=DATABASE() AND t.TABLE_TYPE='BASE TABLE' AND c.COLUMN_NAME IN ('incident_id','primary_incident_id','organization_id')")->fetchAll() as $row){if(preg_match('/^[A-Za-z0-9_]+$/',$row['TABLE_NAME'].$row['COLUMN_NAME']))$columns[$row['TABLE_NAME']][$row['COLUMN_NAME']]=$row['DATA_TYPE'];}
        $retained=[];foreach($columns as $table=>$fields){$column=isset($fields['incident_id'])?'incident_id':(isset($fields['primary_incident_id'])?'primary_incident_id':null);if(!$column)continue;$q=$pdo->prepare('SELECT COUNT(*) FROM `'.$table.'` WHERE `'.$column.'`=?');$q->execute([$id]);$count=(int)$q->fetchColumn();if($count)$retained[]=['table'=>$table,'count'=>$count,'agency_owned'=>isset($fields['organization_id'])];}
        $fingerprint=hash('sha256',json_encode([$incident,$destination,$shares,$rules,$retained,$keepPrevious],JSON_THROW_ON_ERROR));return compact('incident','destination','shares','actions','retained','keepPrevious','fingerprint');
    }
    public static function reassign(int $id,int $destinationId,bool $keepPrevious,string $confirmation,string $reason,string $fingerprint):array
    {
        self::requireAdmin();$reason=trim($reason);if($confirmation!=='MOVE')throw new HttpException(422,'Type MOVE after reviewing the new agency and access changes.');if(mb_strlen($reason)<5||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a correction reason between 5 and 1000 characters.');$pdo=Database::connection();$pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT id,organization_id FROM incidents WHERE id=? FOR UPDATE');$q->execute([$id]);$locked=$q->fetch();if(!$locked)throw new HttpException(404,'Incident not found.');
            $q=$pdo->prepare('SELECT id FROM organizations WHERE id IN (?,?) ORDER BY id FOR UPDATE');$q->execute([(int)$locked['organization_id'],$destinationId]);$q->fetchAll();
            $q=$pdo->prepare('SELECT organization_id FROM incident_shares WHERE incident_id=? ORDER BY organization_id FOR UPDATE');$q->execute([$id]);$q->fetchAll();
            $preview=self::preview($id,$destinationId,$keepPrevious);if(!hash_equals($preview['fingerprint'],$fingerprint))throw new HttpException(409,'The incident, agencies, sharing rules or linked counts changed. Preview the move again.');
            $user=(int)Auth::user()['id'];$pdo->prepare('UPDATE incidents SET organization_id=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$destinationId,$user,$id]);
            $grant=$pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,access_level,share_source,reason,shared_by,shared_at,updated_at) VALUES(?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE access_level=VALUES(access_level),share_source=VALUES(share_source),reason=VALUES(reason),shared_by=VALUES(shared_by),shared_at=NOW(),expires_at=NULL,revoked_at=NULL,revoked_by=NULL,revocation_reason=NULL,updated_at=NOW()");
            foreach($preview['actions'] as $action){$org=$action['organization_id'];
                if(in_array($action['action'],['revoke','owner'],true))$pdo->prepare('UPDATE incident_shares SET revoked_at=NOW(),revoked_by=?,revocation_reason=?,updated_at=NOW() WHERE incident_id=? AND organization_id=? AND revoked_at IS NULL')->execute([$user,'Site Administrator corrected incident ownership',$id,$org]);
                elseif($action['action']==='automatic')$grant->execute([$id,$org,$action['access_level'],'agency_relationship','Automatically shared after Site Administrator corrected ownership',$user]);
                elseif($action['action']==='previous')$grant->execute([$id,$org,'view','manual','Site Administrator retained previous owning agency as viewer: '.$reason,$user]);
            }
            Audit::log('admin.incident_reassigned','incident',$id,['incident_number'=>$preview['incident']['incident_number'],'previous_organization_id'=>$preview['incident']['organization_id'],'destination_organization_id'=>$destinationId,'reason'=>$reason,'keep_previous'=>$keepPrevious,'access_changes'=>$preview['actions'],'retained_agency_records'=>$preview['retained']]);
            $pdo->commit();return $preview;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1205,1213,1451,1452],true))throw new HttpException(409,'A linked record changed or another correction is running. Nothing was moved. Refresh the preview and retry.');throw $error;}
    }
}
