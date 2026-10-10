<?php
declare(strict_types=1);
namespace App\Core;
final class CapabilityRemoval
{
    public static function preview(int $id,int $replacement=0):array
    {
        Auth::requirePermission('organizations.manage');
        $pdo=Database::connection();$q=$pdo->prepare('SELECT * FROM organization_capabilities WHERE id=?');$q->execute([$id]);$value=$q->fetch();if(!$value)throw new HttpException(404,'Capability not found.');
        $q=$pdo->prepare('SELECT * FROM organization_capabilities WHERE id<>? AND is_active=1 ORDER BY name');$q->execute([$id]);$choices=$q->fetchAll();$target=null;foreach($choices as $choice)if((int)$choice['id']===$replacement)$target=$choice;
        if($replacement&&!$target)throw new HttpException(422,'Choose a different active capability.');
        $q=$pdo->prepare('SELECT a.*,o.name organization_name FROM organization_capability_assignments a JOIN organizations o ON o.id=a.organization_id WHERE a.capability_id=? ORDER BY o.name');$q->execute([$id]);$assignments=$q->fetchAll();
        $q=$pdo->prepare("SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME='organization_capabilities'");$q->execute();
        $unknown=[];foreach($q->fetchAll() as $ref)if($ref['TABLE_NAME']!=='organization_capability_assignments'||$ref['COLUMN_NAME']!=='capability_id')$unknown[]=$ref;
        return compact('value','choices','target','assignments','unknown');
    }
    public static function remove(int $id,int $replacement,string $confirmation,string $reason):void
    {
        Auth::requirePermission('organizations.manage');
        if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to confirm.');
        if($replacement&&!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can replace agency assignments.');
        $reason=trim($reason);if($reason===''||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a reason, up to 1000 characters.');
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $pdo->query('SELECT id FROM organization_capabilities ORDER BY id FOR UPDATE')->fetchAll();
            $pdo->query('SELECT organization_id,capability_id FROM organization_capability_assignments WHERE capability_id IN ('.(int)$id.','.(int)$replacement.') ORDER BY organization_id,capability_id FOR UPDATE')->fetchAll();
            $p=self::preview($id,$replacement);
            if($p['unknown'])throw new HttpException(409,'An additional capability dependency needs review. No changes were saved.');
            if($p['assignments']&&!$replacement)throw new HttpException(422,'Choose a replacement for the assigned agencies.');
            if($replacement){
                // Destination metadata stays intact; retain primary designation if either assignment has it.
                $q=$pdo->prepare('INSERT INTO organization_capability_assignments(organization_id,capability_id,is_primary,created_by,created_at) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE is_primary=GREATEST(is_primary,VALUES(is_primary))');
                foreach($p['assignments'] as $assignment)$q->execute([$assignment['organization_id'],$replacement,$assignment['is_primary'],$assignment['created_by'],$assignment['created_at']]);
            }
            $pdo->prepare('DELETE FROM organization_capability_assignments WHERE capability_id=?')->execute([$id]);
            $pdo->prepare('DELETE FROM organization_capabilities WHERE id=?')->execute([$id]);
            Audit::log('admin.organization_capability_replaced_deleted','organization_capability',$id,['old_name'=>$p['value']['name'],'replacement_id'=>$replacement?:null,'replacement_name'=>$p['target']['name']??null,'agency_count'=>count($p['assignments']),'reason'=>$reason]);
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
}
