<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;
use App\Core\Audit;use App\Core\Database;use App\Core\EventBus;
final class PagerReconciler
{
 public function reconcile():array
 {
  $pdo=Database::connection();$settings=$pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();if(!$settings)return ['checked'=>0,'missing'=>0,'unlinked'=>0,'errors'=>1,'message'=>'Pager Audio settings are unavailable.'];
  $root=realpath((string)$settings['audio_path']);if(!$root||!is_dir($root)||!is_readable($root))throw new \RuntimeException('The Pager Audio source folder must exist and be readable before reconciliation can run.');
  $limit=min(5000,max(10,(int)($settings['reconcile_limit']??500)));$cursor=max(0,(int)($settings['reconcile_cursor_id']??0));$stmt=$pdo->prepare('SELECT id,file_name,incident_id,status,organization_id FROM pager_audio_files WHERE (source_deleted_at IS NULL OR incident_id IS NOT NULL) AND id>? ORDER BY id LIMIT '.$limit);$stmt->execute([$cursor]);$records=$stmt->fetchAll();
  if(!$records&&$cursor>0){$cursor=0;$stmt->execute([0]);$records=$stmt->fetchAll();}
  $result=['checked'=>0,'missing'=>0,'unlinked'=>0,'errors'=>0,'message'=>'Missing-file reconciliation completed.'];$lastId=$cursor;
  foreach($records as $record){$lastId=(int)$record['id'];$result['checked']++;try{$name=(string)$record['file_name'];if($name!==basename($name)||strtolower(pathinfo($name,PATHINFO_EXTENSION))!=='mp3')throw new \RuntimeException('Unsafe Pager Audio filename in reconciliation queue.');$candidate=$root.DIRECTORY_SEPARATOR.$name;if(is_link($candidate))throw new \RuntimeException('Reconciliation will not follow symbolic links.');if(file_exists($candidate))continue;
    $incidentId=$record['incident_id']===null?null:(int)$record['incident_id'];$reason='Source MP3 was not found during scheduled reconciliation.';$update=$pdo->prepare("UPDATE pager_audio_files SET incident_id=NULL,status='missing',source_deleted_at=COALESCE(source_deleted_at,NOW()),source_delete_reason=COALESCE(source_delete_reason,?),decision_reason=?,resolved_by=NULL,resolved_at=NOW(),updated_at=NOW() WHERE id=? AND (source_deleted_at IS NULL OR incident_id IS NOT NULL)");$update->execute([$reason,$incidentId?'Automatically unlinked from incident #'.$incidentId.' because the source MP3 is missing.':$reason,$record['id']]);if($update->rowCount()!==1)continue;$result['missing']++;if($incidentId)$result['unlinked']++;
    Audit::log('pager_audio.source_missing','pager_audio',(int)$record['id'],['incident_id'=>$incidentId,'previous_status'=>$record['status'],'automatically_unlinked'=>(bool)$incidentId]);EventBus::publish('pager.audio_source_missing','pager_audio',(int)$record['id'],$record['organization_id']?(int)$record['organization_id']:null,['incident_id'=>$incidentId,'file_name'=>$name,'automatically_unlinked'=>(bool)$incidentId]);
   }catch(\Throwable $error){$result['errors']++;\App\Core\ErrorHandler::log($error,'pager-audio-reconcile');}}
  $pdo->prepare('UPDATE pager_audio_settings SET reconcile_cursor_id=?,last_reconcile_completed_at=NOW(),last_reconcile_result=?,updated_at=NOW() WHERE id=1')->execute([$lastId,json_encode($result,JSON_UNESCAPED_SLASHES)]);return $result;
 }
}
