<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;
use App\Core\{Auth,Audit,Database,HttpException};
final class EocDeletion
{
    public static function requireAdmin():void{Auth::requirePermission('eoc.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Permanent EOC deletion requires Site Administrator access.');\App\Core\ModuleRegistry::requireActive('eoc-coordination');}
    public static function available():bool{return (bool)Database::connection()->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_activations' AND TABLE_TYPE='BASE TABLE'")->fetchColumn();}
    private static function where(array $filters):string{return '('.implode(' OR ',array_map(static fn(string $filter):string=>'('.$filter.')',array_unique($filters))).')';}
    public static function preview(int $id):array
    {
        self::requireAdmin();if(!self::available())throw new HttpException(409,'EOC storage has not been installed.');$pdo=Database::connection();$q=$pdo->prepare('SELECT a.*,o.name organization_name FROM eoc_activations a JOIN organizations o ON o.id=a.organization_id WHERE a.id=?');$q->execute([$id]);$activation=$q->fetch();if(!$activation)throw new HttpException(404,'Activation not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$activation['organization_id']);
        $columns=[];foreach($pdo->query("SELECT c.TABLE_NAME,c.COLUMN_NAME,c.DATA_TYPE FROM information_schema.COLUMNS c JOIN information_schema.TABLES t ON t.TABLE_SCHEMA=c.TABLE_SCHEMA AND t.TABLE_NAME=c.TABLE_NAME WHERE c.TABLE_SCHEMA=DATABASE() AND t.TABLE_TYPE='BASE TABLE'")->fetchAll() as $row)if(preg_match('/^[A-Za-z0-9_]+$/',$row['TABLE_NAME'].$row['COLUMN_NAME']))$columns[$row['TABLE_NAME']][$row['COLUMN_NAME']]=$row['DATA_TYPE'];
        $links=$pdo->query("SELECT k.TABLE_NAME,k.COLUMN_NAME,k.CONSTRAINT_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE()")->fetchAll();$sizes=[];foreach($links as $link){$key=$link['TABLE_NAME'].'.'.$link['CONSTRAINT_NAME'];$sizes[$key]=($sizes[$key]??0)+1;}$children=[];$known=[];
        foreach($links as $link){if(!isset($columns[$link['TABLE_NAME']][$link['COLUMN_NAME']],$columns[$link['REFERENCED_TABLE_NAME']][$link['REFERENCED_COLUMN_NAME']]))continue;$link['size']=$sizes[$link['TABLE_NAME'].'.'.$link['CONSTRAINT_NAME']];$children[$link['REFERENCED_TABLE_NAME']][]=$link;$known[$link['TABLE_NAME'].'.'.$link['COLUMN_NAME']]=true;}
        $remove=['eoc_activations'=>['id='.(int)$id]];$keep=[];$blocked=[];
        $walk=function(string $parent,string $filter,array $path)use(&$walk,&$remove,&$keep,&$blocked,$children,$pdo):void{
            foreach($children[$parent]??[] as $link){$table=$link['TABLE_NAME'];$where='`'.$link['COLUMN_NAME'].'` IN(SELECT `'.$link['REFERENCED_COLUMN_NAME'].'` FROM `'.$parent.'` WHERE '.$filter.')';if(!(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.$where)->fetchColumn())continue;
                if($link['size']>1){$blocked[$table][]=$where;continue;}
                if($link['DELETE_RULE']==='SET NULL'){$keep[$table][]=$where;continue;}
                if($link['DELETE_RULE']!=='CASCADE'){$blocked[$table][]=$where;continue;}
                if(in_array($table,$path,true)||count($path)>=14)throw new HttpException(409,'A custom EOC dependency needs review before removal.');$remove[$table][]=$where;$walk($table,$where,[...$path,$table]);
            }
        };$walk('eoc_activations',$remove['eoc_activations'][0],['eoc_activations']);
        foreach($columns as $table=>$fields)foreach($fields as $column=>$type)if(in_array($type,['int','bigint','smallint','mediumint'],true)&&in_array($column,['activation_id','eoc_activation_id'],true)&&!isset($known[$table.'.'.$column])){$where='`'.$column.'`='.(int)$id;if((int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.$where)->fetchColumn())$blocked[$table][]=$where;}
        $rows=[];foreach(['remove'=>$remove,'keep'=>$keep,'blocked'=>$blocked] as $action=>$tables)foreach($tables as $table=>$filters){$where=self::where($filters);if($action!=='remove'&&isset($remove[$table]))$where.=' AND NOT '.self::where($remove[$table]);$count=(int)$pdo->query('SELECT COUNT(*) FROM `'.$table.'` WHERE '.$where)->fetchColumn();if($count)$rows[]=['table'=>$table,'count'=>$count,'action'=>$table==='eoc_status_states'&&$action==='keep'?'hide':$action];}
        $states=[];if(isset($columns['eoc_status_states'])){$q=$pdo->prepare('SELECT * FROM eoc_status_states WHERE activation_id=? ORDER BY id');$q->execute([$id]);$states=$q->fetchAll();}
        $hasHistory=isset($columns['eoc_status_history']);$fingerprint=hash('sha256',json_encode([$activation,$rows,$states],JSON_THROW_ON_ERROR));$blocked=(bool)array_filter($rows,static fn(array $row):bool=>$row['action']==='blocked');return compact('activation','rows','states','hasHistory','blocked','fingerprint');
    }
    public static function delete(int $id,string $confirmation,string $reason,string $fingerprint):array
    {
        self::requireAdmin();$reason=trim($reason);if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to permanently remove the reviewed activation.');if(mb_strlen($reason)<5||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a correction reason between 5 and 1000 characters.');$pdo=Database::connection();$pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT id FROM eoc_activations WHERE id=? FOR UPDATE');$q->execute([$id]);$q->fetchAll();if($pdo->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_status_states'")->fetchColumn()){$q=$pdo->prepare('SELECT id FROM eoc_status_states WHERE activation_id=? ORDER BY id FOR UPDATE');$q->execute([$id]);$q->fetchAll();}$preview=self::preview($id);if($preview['blocked'])throw new HttpException(409,'Resolve the linked items marked Needs correction first. Nothing was removed.');if(!hash_equals($preview['fingerprint'],$fingerprint))throw new HttpException(409,'The activation, linked counts or operational status changed. Preview the deletion again.');
            foreach($preview['states'] as $state){$note=mb_substr('Activation '.$preview['activation']['activation_number'].' deleted; public status hidden for review. '.$reason,0,500);$pdo->prepare("UPDATE eoc_status_states SET activation_id=NULL,public_mode='hidden',source_kind='manual',review_at=NOW(),change_reason=?,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$note,Auth::user()['id'],$state['id']]);
                if($preview['hasHistory']){$q=$pdo->prepare('SELECT * FROM eoc_status_states WHERE id=?');$q->execute([$state['id']]);$snapshot=$q->fetch();$snapshot['administrative_previous_activation_id']=$id;$pdo->prepare('INSERT INTO eoc_status_history(organization_id,state_snapshot_json,change_reason,changed_by,created_at) VALUES(?,?,?,?,NOW())')->execute([$state['organization_id'],json_encode($snapshot,JSON_THROW_ON_ERROR|JSON_UNESCAPED_UNICODE),$note,Auth::user()['id']]);}
            }
            $pdo->prepare('DELETE FROM eoc_activations WHERE id=?')->execute([$id]);Audit::log('admin.eoc_activation_deleted','eoc_activation',$id,['activation_number'=>$preview['activation']['activation_number'],'organization_id'=>$preview['activation']['organization_id'],'reason'=>$reason,'linked_items'=>$preview['rows'],'public_states_hidden'=>count($preview['states'])]);$pdo->commit();return $preview;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1205,1213,1451,1452],true))throw new HttpException(409,'A linked item changed or another correction is running. Nothing was removed. Refresh the preview and retry.');throw $error;}
    }
}
