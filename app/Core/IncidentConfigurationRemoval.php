<?php
declare(strict_types=1);
namespace App\Core;

/** Replace current references before deleting an invalid classification. Historical snapshots stay unchanged. */
final class IncidentConfigurationRemoval
{
    private const TABLES=['type'=>'incident_types','status'=>'incident_statuses','priority'=>'incident_priorities','response'=>'incident_response_categories'];
    public static function table(string $kind):string {return self::TABLES[$kind]??throw new HttpException(422,'Choose an incident configuration category.');}
    private static function exists(\PDO $pdo,string $table):bool
    {
        $q=$pdo->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);return (bool)$q->fetchColumn();
    }
    public static function preview(string $kind,int $id,int $replacement=0):array
    {
        $pdo=Database::connection();$table=self::table($kind);$q=$pdo->prepare('SELECT * FROM `'.$table.'` WHERE id=?');$q->execute([$id]);$value=$q->fetch();if(!$value)throw new HttpException(404,'Configuration value not found.');
        $q=$pdo->prepare('SELECT * FROM `'.$table.'` WHERE id<>? AND is_active=1 ORDER BY name');$q->execute([$id]);$choices=$q->fetchAll();$target=null;
        foreach($choices as $choice)if((int)$choice['id']===$replacement)$target=$choice;
        if($replacement&&!$target)throw new HttpException(422,'Choose another active value as the replacement.');
        $preserveOpen=$kind==='status'&&$value['slug']==='open';
        if($preserveOpen&&$target&&!empty($target['is_closed']))throw new HttpException(422,'The default Open status must be replaced with an active, non-closed status.');
        $q=$pdo->prepare("SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME=? AND REFERENCED_COLUMN_NAME='id'");$q->execute([$table]);$references=[];$seen=[];
        foreach($q->fetchAll() as $link){$name=$link['TABLE_NAME'];$column=$link['COLUMN_NAME'];if(!preg_match('/^[a-zA-Z0-9_]+$/',$name.$column))throw new HttpException(503,'Unsupported configuration reference.');if(isset($seen[$name.'.'.$column]))continue;$seen[$name.'.'.$column]=true;$count=$pdo->prepare('SELECT COUNT(*) FROM `'.$name.'` WHERE `'.$column.'`=?');$count->execute([$id]);$total=(int)$count->fetchColumn();if($total)$references[]=['table'=>$name,'column'=>$column,'count'=>$total,'old'=>$id,'new'=>$replacement];}
        if($kind==='response'&&self::exists($pdo,'pager_mp3_rules')){$q=$pdo->prepare('SELECT COUNT(*) FROM pager_mp3_rules WHERE response_category=?');$q->execute([$value['name']]);$total=(int)$q->fetchColumn();if($total)$references[]=['table'=>'pager_mp3_rules','column'=>'response_category','count'=>$total,'old'=>$value['name'],'new'=>$target['name']??null];}
        $mergeCount=0;
        if($kind==='type'&&$replacement&&self::exists($pdo,'neris_type_suggestions')){$q=$pdo->prepare('SELECT COUNT(*) FROM neris_type_suggestions old_value JOIN neris_type_suggestions new_value ON new_value.organization_id=old_value.organization_id AND new_value.local_type_id=? WHERE old_value.local_type_id=?');$q->execute([$replacement,$id]);$mergeCount=(int)$q->fetchColumn();}
        $statusChange=$kind==='status'&&$target&&(bool)$value['is_closed']!==(bool)$target['is_closed'];
        $canDelete=count($choices)>0;return compact('kind','id','value','choices','target','references','mergeCount','statusChange','canDelete','preserveOpen');
    }
    public static function remove(string $kind,int $id,int $replacement,string $confirmation,bool $acknowledge=false):array
    {
        Auth::requirePermission('incident_config.manage');if($replacement&&!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administrators may replace values across records.');
        if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to remove this configuration value.');
        $pdo=Database::connection();$table=self::table($kind);$pdo->beginTransaction();
        try{
            $pdo->query('SELECT id FROM `'.$table.'` ORDER BY id FOR UPDATE')->fetchAll();$preview=self::preview($kind,$id,$replacement);
            if(!$preview['canDelete'])throw new HttpException(422,'At least one active configuration value must remain.');
            if($preview['references']&&!$replacement)throw new HttpException(422,'This value is in use. Select an active replacement before deleting it.');
            if($preview['preserveOpen']&&!$replacement)throw new HttpException(422,'Choose a replacement for the default Open status. Its internal key must remain available.');
            if($preview['statusChange']&&!$acknowledge)throw new HttpException(422,'Confirm the change between active and closed status before replacing it.');
            if($kind!=='response'&&$replacement&&self::exists($pdo,'neris_reports')){
                $column=['type'=>'type_id','status'=>'status_id','priority'=>'priority_id'][$kind];
                $q=$pdo->prepare("UPDATE neris_reports n JOIN incidents i ON i.id=n.incident_id SET n.workflow_status='draft',n.validation_errors=NULL,n.validated_at=NULL,n.validated_by=NULL,n.approved_at=NULL,n.approved_by=NULL,n.updated_by=?,n.updated_at=NOW() WHERE i.`$column`=?");$q->execute([Auth::user()['id'],$id]);
            }
            if($preview['mergeCount']){$q=$pdo->prepare('DELETE old_value FROM neris_type_suggestions old_value JOIN neris_type_suggestions new_value ON new_value.organization_id=old_value.organization_id AND new_value.local_type_id=? WHERE old_value.local_type_id=?');$q->execute([$replacement,$id]);}
            foreach($preview['references'] as $link){$extra=$link['table']==='incidents'?',updated_by='.(int)Auth::user()['id'].',updated_at=NOW()':'';$q=$pdo->prepare('UPDATE `'.$link['table'].'` SET `'.$link['column'].'`=?'.$extra.' WHERE `'.$link['column'].'`=?');$q->execute([$link['new'],$link['old']]);}
            $pdo->prepare('DELETE FROM `'.$table.'` WHERE id=?')->execute([$id]);
            if($preview['preserveOpen'])$pdo->prepare("UPDATE incident_statuses SET slug='open' WHERE id=?")->execute([$replacement]);
            Audit::log('incident.configuration_replaced_deleted',$kind,$id,['old_name'=>$preview['value']['name'],'replacement_id'=>$replacement?:null,'replacement_name'=>$preview['target']['name']??null,'references'=>$preview['references'],'neris_duplicate_suggestions_removed'=>$preview['mergeCount'],'closed_status_interpretation_changed'=>$preview['statusChange']]);
            $pdo->commit();return $preview;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1062,1451,1452],true))throw new HttpException(409,'A dependent setting conflicts with this replacement. No changes were saved. Review its configuration before retrying.');throw $error;}
    }
}
