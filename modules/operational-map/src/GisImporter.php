<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\{Audit,Database};
final class GisImporter
{
    public function __construct(private ?\Closure $transport=null){}
    private function fetch(string $key,bool $query,array $parameters):array{return $this->transport?($this->transport)($key,$query,$parameters):(new GisClient())->get($key,$query,$parameters);}
    public static function locked(callable $work):mixed
    {
        $pdo=Database::connection();$name='ema-gis-'.substr(hash('sha256',(string)$pdo->query('SELECT DATABASE()')->fetchColumn()),0,32);
        $s=$pdo->prepare('SELECT GET_LOCK(?,0)');$s->execute([$name]);
        if((int)$s->fetchColumn()!==1)throw new \RuntimeException('Another GIS operation is running.');
        try{return $work($pdo);}finally{$pdo->prepare('SELECT RELEASE_LOCK(?)')->execute([$name]);}
    }
    public static function start(\PDO $pdo,int $sourceId):int
    {
        $s=$pdo->prepare('SELECT * FROM gis_snapshot_sources WHERE id=?');$s->execute([$sourceId]);$source=$s->fetch();
        if(!$source||!$source['enabled'])throw new \RuntimeException('Enable an approved source first.');
        $s=$pdo->prepare("SELECT COUNT(*) FROM gis_snapshot_runs WHERE source_id=? AND state NOT IN ('approved','cancelled')");$s->execute([$sourceId]);
        if((int)$s->fetchColumn())throw new \RuntimeException('Review or cancel the existing run first.');
        $s=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_runs WHERE source_id=?');$s->execute([$sourceId]);
        if((int)$s->fetchColumn()>=10)throw new \RuntimeException('Ten-run retention cap reached. Archive management is required before another import.');
        if((int)$pdo->query('SELECT COALESCE(SUM(stored_bytes),0) FROM gis_snapshot_runs')->fetchColumn()>500*1024*1024)throw new \RuntimeException('GIS staging storage cap reached.');
        $pdo->prepare("INSERT INTO gis_snapshot_runs(source_id,state,created_at) VALUES(?,'metadata',NOW())")->execute([$sourceId]);
        return (int)$pdo->lastInsertId();
    }
    public function tick():array
    {
        return self::locked(function(\PDO $pdo):array{
            // One outbound request globally per minute, including manual triggers and different layers.
            if((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_sources WHERE last_request_at>DATE_SUB(NOW(),INTERVAL 60 SECOND)')->fetchColumn())return ['message'=>'GIS throttle: waiting before the next request.','waiting'=>1];
            $source=$pdo->query("SELECT s.* FROM gis_snapshot_sources s WHERE s.enabled=1 AND s.schedule<>'manual' AND s.next_due_at<=NOW() AND NOT EXISTS(SELECT 1 FROM gis_snapshot_runs r WHERE r.source_id=s.id AND r.state NOT IN ('approved','cancelled')) ORDER BY s.next_due_at LIMIT 1")->fetch();
            if($source)self::start($pdo,(int)$source['id']);
            $run=$pdo->query("SELECT r.*,s.catalog_key,s.schedule FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE s.enabled=1 AND r.state IN ('metadata','ids','features','verify_ids','verify_metadata') AND r.attempts<5 AND (r.next_attempt_at IS NULL OR r.next_attempt_at<=NOW()) ORDER BY COALESCE(r.next_attempt_at,r.created_at),r.id LIMIT 1")->fetch();
            if(!$run)return ['message'=>'No eligible GIS batch. Completed snapshots await review.','waiting'=>0];
            $pdo->prepare('UPDATE gis_snapshot_sources SET last_request_at=NOW() WHERE id=?')->execute([$run['source_id']]);
            try{
                $meta=json_decode($run['metadata_json']??'null',true);$ids=json_decode($run['ids_json']??'[]',true);$state=$run['state'];$batch=[];$cursor=(int)$run['cursor_position'];$bytes=0;
                if($state==='metadata'){$meta=GisProtocol::metadata($this->fetch($run['catalog_key'],false,['f'=>'json']));$state='ids';}
                elseif($state==='ids'||$state==='verify_ids'){
                    $inventory=GisProtocol::ids($this->fetch($run['catalog_key'],true,['f'=>'json','where'=>'1=1','returnIdsOnly'=>'true']));
                    if($state==='verify_ids'&&$inventory!==$ids)throw new \RuntimeException('Source inventory changed during import. Cancel and restart.');
                    $ids=$inventory;$state=$state==='verify_ids'?'verify_metadata':($ids?'features':'verify_ids');
                }elseif($state==='features'){
                    $wanted=array_slice($ids,$cursor,$meta['limit']);
                    $batch=GisProtocol::batch($this->fetch($run['catalog_key'],true,['f'=>'geojson','objectIds'=>implode(',',$wanted),'outFields'=>$meta['oid'],'returnGeometry'=>'true','outSR'=>4326,'returnZ'=>'false','returnM'=>'false']),$wanted,$meta['oid']);
                    $bytes=array_sum(array_map('strlen',$batch));
                    if((int)$run['stored_bytes']+$bytes>100*1024*1024)throw new \RuntimeException('Snapshot exceeds 100 MiB.');
                    if((int)$pdo->query('SELECT COALESCE(SUM(stored_bytes),0) FROM gis_snapshot_runs')->fetchColumn()+$bytes>500*1024*1024)throw new \RuntimeException('GIS staging storage budget reached.');
                    $cursor+=count($batch);if($cursor===count($ids))$state='verify_ids';
                }else{
                    if(GisProtocol::metadata($this->fetch($run['catalog_key'],false,['f'=>'json']))!==$meta)throw new \RuntimeException('Source metadata changed during import. Cancel and restart.');
                    $state='review';
                }
                $pdo->beginTransaction();
                try{
                    $insert=$pdo->prepare('INSERT INTO gis_snapshot_features(run_id,object_id,feature_json,sha256) VALUES(?,?,?,?)');
                    foreach($batch as $id=>$json)$insert->execute([$run['id'],$id,$json,hash('sha256',$json)]);
                    $pdo->prepare("UPDATE gis_snapshot_runs SET state=?,metadata_json=?,ids_json=?,cursor_position=?,stored_bytes=stored_bytes+?,attempts=0,last_error=NULL,next_attempt_at=DATE_ADD(NOW(),INTERVAL 60 SECOND),completed_at=IF(?='review',NOW(),completed_at) WHERE id=?")->execute([$state,json_encode($meta,JSON_THROW_ON_ERROR),json_encode($ids,JSON_THROW_ON_ERROR),$cursor,$bytes,$state,$run['id']]);
                    $pdo->commit();
                }catch(\Throwable $e){$pdo->rollBack();throw $e;}
                return ['message'=>'GIS run '.$run['id'].': '.$state.' ('.$cursor.'/'.count($ids).' features).','imported'=>count($batch),'errors'=>0];
            }catch(\Throwable $e){
                \App\Core\ErrorHandler::log($e,'gis-snapshot');
                $delay=min(3600,60*(2**(int)$run['attempts']));
                $pdo->prepare('UPDATE gis_snapshot_runs SET attempts=attempts+1,last_error=?,next_attempt_at=DATE_ADD(NOW(),INTERVAL ? SECOND) WHERE id=?')->execute([substr($e->getMessage(),0,900),$delay,$run['id']]);
                return ['message'=>'GIS batch failed; saved progress retained. Review status for retry details.','errors'=>1];
            }
        });
    }
    public static function changes(\PDO $pdo,int $runId,?int $activeId):array
    {
        $s=$pdo->prepare('SELECT SUM(old.object_id IS NULL) added,SUM(old.object_id IS NOT NULL AND old.sha256<>new.sha256) changed FROM gis_snapshot_features new LEFT JOIN gis_snapshot_features old ON old.run_id=? AND old.object_id=new.object_id WHERE new.run_id=?');$s->execute([$activeId??0,$runId]);$r=$s->fetch();
        $s=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_features old LEFT JOIN gis_snapshot_features new ON new.run_id=? AND new.object_id=old.object_id WHERE old.run_id=? AND new.object_id IS NULL');$s->execute([$runId,$activeId??0]);
        return ['added'=>(int)$r['added'],'changed'=>(int)$r['changed'],'removed'=>(int)$s->fetchColumn()];
    }
    public static function approve(\PDO $pdo,int $runId,int $user):void
    {
        $s=$pdo->prepare("SELECT r.*,s.schedule,s.active_run_id FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? AND r.state='review'");$s->execute([$runId]);$r=$s->fetch();if(!$r)throw new \RuntimeException('Completed snapshot required.');
        $next=GisProtocol::nextDue(new \DateTimeImmutable('now'),$r['schedule']);
        $changes=self::changes($pdo,$runId,$r['active_run_id']===null?null:(int)$r['active_run_id']);
        $pdo->beginTransaction();try{
            $pdo->prepare("UPDATE gis_snapshot_runs SET state='approved',approved_by=?,approved_at=NOW() WHERE id=?")->execute([$user,$runId]);
            $pdo->prepare('UPDATE gis_snapshot_sources SET previous_run_id=active_run_id,active_run_id=?,next_due_at=? WHERE id=?')->execute([$runId,$next?->format('Y-m-d H:i:s'),$r['source_id']]);
            Audit::log('gis.snapshot_approved','gis_snapshot',$runId,$changes);$pdo->commit();
        }catch(\Throwable $e){$pdo->rollBack();throw $e;}
    }
}
