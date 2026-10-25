<?php
declare(strict_types=1);
namespace App\Core;
final class RelationshipDeletion
{
    public static function requireManagement():void
    {
        Auth::requireLogin();
        if(SingleAgencyMode::enabled())throw new HttpException(409,'Local agency sharing relationships are unavailable in a single-agency installation.');
        if(!Auth::can('agency_relationships.manage')&&!Auth::can('agency_admin.manage'))throw new HttpException(403,'You cannot manage sharing relationships.');
    }
    public static function preview(int $id,bool $lock=false):array
    {
        self::requireManagement();$pdo=Database::connection();
        $q=$pdo->prepare('SELECT r.*,a.name owner_name,b.name partner_name FROM agency_relationships r JOIN organizations a ON a.id=r.owner_organization_id JOIN organizations b ON b.id=r.partner_organization_id WHERE r.id=?'.($lock?' FOR UPDATE':''));$q->execute([$id]);$relationship=$q->fetch();
        if(!$relationship||!AgencyScope::ownsOrganization((int)$relationship['owner_organization_id'],'update'))throw new HttpException(404,'Sharing relationship not found.');
        $q=$pdo->prepare("SELECT COUNT(*) FROM incident_shares s JOIN incidents i ON i.id=s.incident_id WHERE i.organization_id=? AND s.organization_id=? AND s.share_source='agency_relationship' AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW())");$q->execute([$relationship['owner_organization_id'],$relationship['partner_organization_id']]);$shareCount=(int)$q->fetchColumn();return compact('relationship','shareCount');
    }
    public static function delete(int $id,string $confirmation,string $access):void
    {
        self::requireManagement();if($confirmation!=='DELETE'||!in_array($access,['keep','revoke'],true))throw new HttpException(422,'Type DELETE and choose what happens to existing automatic shares.');
        $pdo=Database::connection();$pdo->beginTransaction();try{
            $preview=self::preview($id,true);$r=$preview['relationship'];$revoked=0;
            if($access==='revoke'){$q=$pdo->prepare("UPDATE incident_shares s JOIN incidents i ON i.id=s.incident_id SET s.revoked_by=?,s.revoked_at=NOW(),s.revocation_reason='Sharing relationship deleted; automatic access removed',s.updated_at=NOW() WHERE i.organization_id=? AND s.organization_id=? AND s.share_source='agency_relationship' AND s.revoked_at IS NULL");$q->execute([Auth::user()['id'],$r['owner_organization_id'],$r['partner_organization_id']]);$revoked=$q->rowCount();}
            $pdo->prepare('DELETE FROM agency_relationships WHERE id=?')->execute([$id]);Audit::log('agency.relationship_deleted','agency_relationship',$id,['owner_organization_id'=>$r['owner_organization_id'],'partner_organization_id'=>$r['partner_organization_id'],'existing_access'=>$access,'automatic_shares_revoked'=>$revoked]);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
}
