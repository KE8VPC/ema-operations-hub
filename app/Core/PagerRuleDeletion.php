<?php
declare(strict_types=1);
namespace App\Core;
final class PagerRuleDeletion
{
    private static function requireAccess():void{Auth::requirePermission('pager_config.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can remove stored pager rules.');ModuleRegistry::requireActive('pager-audio');}
    public static function preview(int $id,bool $lock=false):array
    {
        self::requireAccess();
        $pdo=Database::connection();$q=$pdo->prepare('SELECT r.*,o.name organization_name FROM pager_mp3_rules r JOIN organizations o ON o.id=r.organization_id WHERE r.id=?'.($lock?' FOR UPDATE':''));$q->execute([$id]);$rule=$q->fetch();if(!$rule)throw new HttpException(404,'Pager rule not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$rule['organization_id']);
        $q=$pdo->prepare('SELECT s.id,s.name,s.applies_to_all FROM pager_ignore_schedules s JOIN pager_ignore_schedule_rules sr ON sr.schedule_id=s.id WHERE sr.pager_rule_id=?');$q->execute([$id]);$schedules=$q->fetchAll();return compact('rule','schedules');
    }
    public static function delete(int $id,string $confirmation):void
    {
        self::requireAccess();
        if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove this pager rule.');
        $pdo=Database::connection();$pdo->beginTransaction();try{
            $preview=self::preview($id,true);$pdo->prepare('DELETE FROM pager_mp3_rules WHERE id=?')->execute([$id]);
            foreach($preview['schedules'] as $schedule)if(!$schedule['applies_to_all'])$pdo->prepare('UPDATE pager_ignore_schedules SET is_active=0,updated_at=NOW() WHERE id=? AND NOT EXISTS(SELECT 1 FROM pager_ignore_schedule_rules WHERE schedule_id=?)')->execute([$schedule['id'],$schedule['id']]);
            Audit::log('pager.rule_deleted','pager_mp3_rule',$id,['organization_id'=>$preview['rule']['organization_id'],'filename_key'=>$preview['rule']['filename_key']]);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
}
