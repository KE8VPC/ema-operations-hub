<?php
declare(strict_types=1);
namespace App\Core;

final class OrganizationDeletion
{
    private const METADATA=['wind_agency_stations','wind_forecasts','utility_agency_settings','agency_automation_preferences','agency_module_preferences','agency_google_export_settings','agency_google_export_folders','agency_google_sheets_connections','organization_capability_assignments','organization_facilities','reporting_system_entities'];
    public static function preview(int $id): array
    {
        $pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT * FROM organizations WHERE id=?');$stmt->execute([$id]);
        $organization=$stmt->fetch();
        if(!$organization)throw new HttpException(404,'Organization not found.');
        // Include nullable and cascading relationships, not just restrictive FKs.
        // Disabled modules still retain tables and must be included in this check.
        $stmt=$pdo->query("SELECT k.TABLE_NAME,k.COLUMN_NAME,r.DELETE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_NAME='organizations' AND k.REFERENCED_COLUMN_NAME='id' ORDER BY k.TABLE_NAME,k.COLUMN_NAME");
        $links=[];$blocked=false;
        foreach($stmt->fetchAll() as $reference){
            $table=$reference['TABLE_NAME'];$column=$reference['COLUMN_NAME'];
            if(!preg_match('/^[a-zA-Z0-9_]+$/',$table.$column))throw new \RuntimeException('Invalid organization relationship.');
            $count=$pdo->prepare('SELECT COUNT(*) FROM `'.$table.'` WHERE `'.$column.'`=?');$count->execute([$id]);$total=(int)$count->fetchColumn();
            if(!$total)continue;
            $removable=(in_array($table,self::METADATA,true)&&$reference['DELETE_RULE']==='CASCADE')||($table==='audit_logs'&&$reference['DELETE_RULE']==='SET NULL');
            $links[]=['table'=>$table,'column'=>$column,'count'=>$total,'removable'=>$removable];
            if(!$removable)$blocked=true;
        }
        // Module ownership columns can exist without an FK; these still block deletion.
        $known=[];foreach($links as $link)$known[$link['table'].'.'.$link['column']]=true;
        foreach($pdo->query("SELECT c.TABLE_NAME,c.COLUMN_NAME FROM information_schema.COLUMNS c JOIN information_schema.TABLES t ON t.TABLE_SCHEMA=c.TABLE_SCHEMA AND t.TABLE_NAME=c.TABLE_NAME WHERE c.TABLE_SCHEMA=DATABASE() AND t.TABLE_TYPE='BASE TABLE' AND c.DATA_TYPE IN ('bigint','int','smallint','mediumint') AND c.COLUMN_NAME LIKE '%organization_id'")->fetchAll() as $reference){
            $table=$reference['TABLE_NAME'];$column=$reference['COLUMN_NAME'];if(isset($known[$table.'.'.$column])||in_array($column,['approved_organization_id','reviewed_organization_id'],true)||$table==='organizations')continue;
            if(!preg_match('/^[a-zA-Z0-9_]+$/',$table.$column))continue;$q=$pdo->prepare('SELECT COUNT(*) FROM `'.$table.'` WHERE `'.$column.'`=?');$q->execute([$id]);$total=(int)$q->fetchColumn();
            if($total){$links[]=['table'=>$table,'column'=>$column,'count'=>$total,'removable'=>false];$blocked=true;}
        }
        $pagerRules=[];foreach($links as $link)if($link['table']==='pager_mp3_rules'){$q=$pdo->prepare('SELECT id,display_name,filename_key FROM pager_mp3_rules WHERE organization_id=? ORDER BY display_name');$q->execute([$id]);$pagerRules=$q->fetchAll();break;}
        return compact('organization','links','blocked','pagerRules');
    }
    public static function delete(int $id,string $confirmation): void
    {
        if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove this organization.');
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $lock=$pdo->prepare('SELECT id FROM organizations WHERE id=? FOR UPDATE');$lock->execute([$id]);
            if(!$lock->fetchColumn())throw new HttpException(404,'Organization not found.');
            $preview=self::preview($id);
            if($preview['blocked'])throw new HttpException(409,'This organization still has linked accounts, settings or records. Reassign or remove the items shown on the delete page, then try again.');
            $pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([$id]);
            $pdo->prepare('DELETE FROM app_settings WHERE setting_key LIKE ? OR setting_key=?')->execute(['appearance.agency.'.$id.'.%','backup.password.'.$id]);
            $pdo->prepare("UPDATE app_settings SET setting_value='0',updated_at=NOW() WHERE setting_key='public_home.organization_id' AND setting_value=?")->execute([(string)$id]);
            Audit::log('admin.organization_deleted','organization',$id,['name'=>$preview['organization']['name'],'removed_links'=>$preview['links']]);
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();if($e instanceof \PDOException&&(int)($e->errorInfo[1]??0)===1451)throw new HttpException(409,'A linked record was added or remains attached. Refresh the delete page and resolve it before retrying.');throw $e;}
    }
}
