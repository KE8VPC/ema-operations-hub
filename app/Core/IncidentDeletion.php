<?php
declare(strict_types=1);
namespace App\Core;

/** Explicit administrative removal; independent source records and operational documents remain. */
final class IncidentDeletion
{
    private const RESTRICTED_OWNED=['neris_reports','neris_unit_responses','neris_report_reviews','damage_assessments','damage_assessment_google_exports'];
    public static function requireAdmin():void
    {
        Auth::requirePermission('incidents.update');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Permanent incident deletion requires Site Administrator access.');
    }
    public static function preview(int $id):array
    {
        self::requireAdmin();$pdo=Database::connection();$q=$pdo->prepare('SELECT i.*,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.id=?');$q->execute([$id]);$incident=$q->fetch();
        if(!$incident)throw new HttpException(404,'Incident not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$incident['organization_id']);
        $columns=[];foreach($pdo->query("SELECT c.TABLE_NAME,c.COLUMN_NAME,c.DATA_TYPE,c.IS_NULLABLE FROM information_schema.COLUMNS c JOIN information_schema.TABLES t ON t.TABLE_SCHEMA=c.TABLE_SCHEMA AND t.TABLE_NAME=c.TABLE_NAME WHERE c.TABLE_SCHEMA=DATABASE() AND t.TABLE_TYPE='BASE TABLE' ORDER BY c.TABLE_NAME,c.ORDINAL_POSITION")->fetchAll() as $row){if(preg_match('/^[A-Za-z0-9_]+$/',$row['TABLE_NAME'].$row['COLUMN_NAME']))$columns[$row['TABLE_NAME']][$row['COLUMN_NAME']]=$row;}
        $links=$pdo->query("SELECT k.TABLE_NAME,k.COLUMN_NAME,k.CONSTRAINT_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE() ORDER BY k.TABLE_NAME,k.CONSTRAINT_NAME,k.ORDINAL_POSITION")->fetchAll();
        $constraintCounts=[];foreach($links as $link){$key=$link['TABLE_NAME'].'.'.$link['CONSTRAINT_NAME'];$constraintCounts[$key]=($constraintCounts[$key]??0)+1;}foreach($links as &$link)$link['key_columns']=$constraintCounts[$link['TABLE_NAME'].'.'.$link['CONSTRAINT_NAME']];unset($link);
        $known=[];$children=[];
        foreach($links as $link){if(!isset($columns[$link['TABLE_NAME']][$link['COLUMN_NAME']],$columns[$link['REFERENCED_TABLE_NAME']][$link['REFERENCED_COLUMN_NAME']]))continue;$known[$link['TABLE_NAME'].'.'.$link['COLUMN_NAME']]=true;$children[$link['REFERENCED_TABLE_NAME']][]=$link;}
        // Preparation packages intentionally lack an FK, but belong to their reporting draft.
        if(isset($columns['neris_report_packages']['neris_report_id'])&&!isset($known['neris_report_packages.neris_report_id'])){$children['neris_reports'][]=['TABLE_NAME'=>'neris_report_packages','COLUMN_NAME'=>'neris_report_id','REFERENCED_TABLE_NAME'=>'neris_reports','REFERENCED_COLUMN_NAME'=>'id','DELETE_RULE'=>'CASCADE'];$known['neris_report_packages.neris_report_id']=true;}
        $remove=['incidents'=>['id='.(int)$id]];$detach=[];$blocked=[];$edges=[];
        $walk=function(string $parent,string $where,array $path)use(&$walk,&$remove,&$detach,&$blocked,&$edges,$children,$pdo):void{
            foreach($children[$parent]??[] as $link){$table=$link['TABLE_NAME'];$column=$link['COLUMN_NAME'];$filter='`'.$column.'` IN (SELECT `'.$link['REFERENCED_COLUMN_NAME'].'` FROM `'.$parent.'` WHERE '.$where.')';
                if(!(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.$filter)->fetchColumn())continue;
                if((int)($link['key_columns']??1)>1){$blocked[$table][]=$filter;continue;}
                if($link['DELETE_RULE']==='SET NULL'){$detach[$table][$column][]=$filter;continue;}
                if($link['DELETE_RULE']!=='CASCADE'&&!in_array($table,self::RESTRICTED_OWNED,true)){$blocked[$table][]=$filter;continue;}
                if(in_array($table,$path,true)||count($path)>20)throw new HttpException(409,'A custom dependency cycle needs review before deletion.');
                $remove[$table][]=$filter;$edges[$parent][$table]=true;$walk($table,$filter,[...$path,$table]);
            }
        };
        $walk('incidents',$remove['incidents'][0],['incidents']);
        // Unconstrained incident references must never be left pointing to a removed record.
        foreach($columns as $table=>$fields)foreach($fields as $column=>$meta){if(!in_array($meta['DATA_TYPE'],['int','bigint','smallint','mediumint'],true)||!preg_match('/(?:^|_)incident_id$/',$column)||isset($known[$table.'.'.$column]))continue;$filter='`'.$column.'`='.(int)$id;if((int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.$filter)->fetchColumn())$blocked[$table][]=$filter;}
        $order=[];$seen=[];$sort=function(string $table)use(&$sort,&$order,&$seen,$edges):void{if(isset($seen[$table]))return;$seen[$table]=true;foreach(array_keys($edges[$table]??[]) as $child)$sort($child);$order[]=$table;};$sort('incidents');
        $rows=[];foreach($remove as $table=>$filters){$filters=array_values(array_unique($filters));$remove[$table]=$filters;$rows[]=['table'=>$table,'action'=>'remove','count'=>(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.self::where($filters))->fetchColumn()];}
        foreach($detach as $table=>$fields){$filters=[];foreach($fields as $values)array_push($filters,...$values);$rows[]=['table'=>$table,'action'=>'keep','count'=>(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.self::where($filters))->fetchColumn()];}
        foreach($blocked as $table=>$filters)$rows[]=['table'=>$table,'action'=>'blocked','count'=>(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.self::where($filters))->fetchColumn()];
        $jobs=[];foreach($pdo->query("SELECT display_name FROM scheduled_jobs WHERE job_key IN ('active911_alert_poll','pager_audio_scan','pager_audio_reconcile','pager_audio_purge') AND lease_token IS NOT NULL AND lease_expires_at>NOW()")->fetchAll() as $job)$jobs[]=$job['display_name'];
        $fingerprint=hash('sha256',json_encode([$incident,$rows],JSON_THROW_ON_ERROR));return compact('incident','remove','detach','blocked','order','rows','jobs','fingerprint');
    }
    private static function where(array $filters):string{return '('.implode(' OR ',array_map(static fn(string $filter):string=>'('.$filter.')',array_unique($filters))).')';}
    public static function delete(int $id,string $confirmation,string $reason,string $fingerprint):array
    {
        self::requireAdmin();$reason=trim($reason);if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove this incident.');if(mb_strlen($reason)<5||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a correction reason between 5 and 1000 characters.');
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT id FROM incidents WHERE id=? FOR UPDATE');$q->execute([$id]);$q->fetchAll();$pdo->query("SELECT job_key FROM scheduled_jobs WHERE job_key IN ('active911_alert_poll','pager_audio_scan','pager_audio_reconcile','pager_audio_purge') ORDER BY job_key FOR UPDATE")->fetchAll();
            $preview=self::preview($id);if($preview['blocked'])throw new HttpException(409,'Resolve the linked items marked Needs correction before deletion. Nothing was removed.');if($preview['jobs'])throw new HttpException(409,'An intake job is running. Retry after it finishes.');if(!hash_equals($preview['fingerprint'],$fingerprint))throw new HttpException(409,'This incident or its linked counts changed. Preview the deletion again.');
            // Preserve source identities and their review history; do not re-create deleted calls automatically.
            if(isset($preview['detach']['pager_audio_files']))$pdo->prepare("UPDATE pager_audio_files SET status='ignored',decision_reason='Site Administrator deleted linked incident',resolved_by=?,resolved_at=NOW(),updated_at=NOW() WHERE incident_id=?")->execute([Auth::user()['id'],$id]);
            if(isset($preview['remove']['cad_incident_links']))$pdo->prepare("UPDATE cad_events e JOIN cad_incident_links l ON l.cad_event_id=e.id SET e.review_state='dismissed',e.review_note='Site Administrator deleted linked incident',e.reviewed_by=?,e.reviewed_at=NOW() WHERE l.incident_id=? AND l.unlinked_at IS NULL AND NOT EXISTS(SELECT 1 FROM cad_incident_links other_link WHERE other_link.cad_event_id=e.id AND other_link.incident_id<>? AND other_link.unlinked_at IS NULL)")->execute([Auth::user()['id'],$id,$id]);
            foreach($preview['detach'] as $table=>$fields)foreach($fields as $column=>$filters)$pdo->exec('UPDATE `'.$table.'` SET `'.$column.'`=NULL WHERE '.self::where($filters));
            foreach($preview['order'] as $table)$pdo->exec('DELETE FROM `'.$table.'` WHERE '.self::where($preview['remove'][$table]));
            Audit::log('admin.incident_deleted','incident',$id,['incident_number'=>$preview['incident']['incident_number'],'name'=>$preview['incident']['name'],'organization_id'=>$preview['incident']['organization_id'],'reason'=>$reason,'linked_items'=>$preview['rows'],'files_removed'=>false]);
            $pdo->commit();return $preview;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1451,1452],true))throw new HttpException(409,'A linked item needs correction. Nothing was removed; refresh the preview.');throw $error;}
    }
}
