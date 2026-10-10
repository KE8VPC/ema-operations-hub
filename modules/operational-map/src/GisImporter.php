<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\{Audit,Database};
final class GisImporter
{
    public static function batchSize():int{return max(50,min(500,(int)\App\Core\Settings::get('gis.snapshot_batch_size','250')));}
    private static function sameSourceMetadata(array $left,array $right):bool
    {
        unset($left['limit'],$right['limit'],$left['batch_policy'],$right['batch_policy'],$left['adaptive_limit'],$right['adaptive_limit']);
        return $left===$right;
    }
    public static function upgradedMetadata(array $saved,array $provider):array
    {
        $fresh=GisProtocol::metadata($provider);
        if(!self::sameSourceMetadata($fresh,$saved))throw new \RuntimeException('Source metadata changed during import. Cancel and restart.');
        $fresh['batch_policy']=2;return $fresh;
    }
    public function __construct(private ?\Closure $transport=null){}
    private function fetch(string $serviceUrl,bool $query,array $parameters):array{return $this->transport?($this->transport)($serviceUrl,$query,$parameters):(new GisClient())->get($serviceUrl,$query,$parameters);}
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
        if(!\App\Core\AgencyModules::anyAgency('operational-map'))return ['message'=>'GIS checks skipped: all agencies opted out.','waiting'=>1];
        return self::locked(function(\PDO $pdo):array{
            // One outbound request globally per minute, including manual triggers and different layers.
            if((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_sources WHERE last_request_at>DATE_SUB(NOW(),INTERVAL 60 SECOND)')->fetchColumn())return ['message'=>'GIS throttle: waiting before the next request.','waiting'=>1];
            $source=$pdo->query("SELECT s.* FROM gis_snapshot_sources s WHERE s.enabled=1 AND s.schedule<>'manual' AND s.next_due_at<=NOW() AND NOT EXISTS(SELECT 1 FROM gis_snapshot_runs r WHERE r.source_id=s.id AND r.state NOT IN ('approved','cancelled')) ORDER BY s.next_due_at LIMIT 1")->fetch();
            if($source)self::start($pdo,(int)$source['id']);
            $run=$pdo->query("SELECT r.*,s.catalog_key,s.service_url,s.schedule FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE s.enabled=1 AND r.state IN ('metadata','ids','features','verify_ids','verify_metadata') AND r.attempts<5 AND (r.next_attempt_at IS NULL OR r.next_attempt_at<=NOW()) ORDER BY COALESCE(r.next_attempt_at,r.created_at),r.id LIMIT 1")->fetch();
            if(!$run)return ['message'=>'No eligible GIS batch. Completed snapshots await review.','waiting'=>0];
            $pdo->prepare('UPDATE gis_snapshot_sources SET last_request_at=NOW() WHERE id=?')->execute([$run['source_id']]);
            try{
                $meta=json_decode($run['metadata_json']??'null',true);$ids=json_decode($run['ids_json']??'[]',true);$state=$run['state'];$batch=[];$wanted=[];$cursor=(int)$run['cursor_position'];$bytes=0;
                if($state==='metadata'){$meta=GisProtocol::metadata($this->fetch($run['service_url'],false,['f'=>'json']));$meta['batch_policy']=2;$state='ids';}
                elseif($state==='ids'||$state==='verify_ids'){
                    $inventory=GisProtocol::ids($this->fetch($run['service_url'],true,['f'=>'json','where'=>'1=1','returnIdsOnly'=>'true']));
                    if($state==='verify_ids'&&$inventory!==$ids)throw new \RuntimeException('Source inventory changed during import. Cancel and restart.');
                    $ids=$inventory;$state=$state==='verify_ids'?'verify_metadata':($ids?'features':'verify_ids');
                }elseif($state==='features'){
                    if(($meta['batch_policy']??0)<2){
                        // Upgrade the old 50-feature cap using one metadata request; retain all saved progress.
                        $meta=self::upgradedMetadata($meta,$this->fetch($run['service_url'],false,['f'=>'json']));
                    }else{
                    $wanted=array_slice($ids,$cursor,min(self::batchSize(),$meta['limit'],$meta['adaptive_limit']??500));
                    $batch=GisProtocol::batch($this->fetch($run['service_url'],true,['f'=>'geojson','objectIds'=>implode(',',$wanted),'outFields'=>'*','returnGeometry'=>'true','outSR'=>4326,'returnZ'=>'false','returnM'=>'false']),$wanted,$meta['oid']);
                    $bytes=array_sum(array_map('strlen',$batch));
                    if((int)$run['stored_bytes']+$bytes>100*1024*1024)throw new \RuntimeException('Snapshot exceeds 100 MiB.');
                    if((int)$pdo->query('SELECT COALESCE(SUM(stored_bytes),0) FROM gis_snapshot_runs')->fetchColumn()+$bytes>500*1024*1024)throw new \RuntimeException('GIS staging storage budget reached.');
                    $cursor+=count($batch);if($cursor===count($ids))$state='verify_ids';
                    }
                }else{
                    $verified=GisProtocol::metadata($this->fetch($run['service_url'],false,['f'=>'json']));if(!self::sameSourceMetadata($verified,$meta))throw new \RuntimeException('Source metadata changed during import. Cancel and restart.');
                    $state='review';
                }
                $pdo->beginTransaction();
                try{
                    $insert=$pdo->prepare('INSERT INTO gis_snapshot_features(run_id,object_id,feature_json,sha256,min_longitude,min_latitude,max_longitude,max_latitude) VALUES(?,?,?,?,?,?,?,?)');
                    foreach($batch as $id=>$json){$bounds=self::featureBounds($json);$insert->execute([$run['id'],$id,$json,hash('sha256',$json),...$bounds]);}
                    $pdo->prepare("UPDATE gis_snapshot_runs SET state=?,metadata_json=?,ids_json=?,cursor_position=?,stored_bytes=stored_bytes+?,attempts=0,last_error=NULL,next_attempt_at=DATE_ADD(NOW(),INTERVAL 60 SECOND),completed_at=IF(?='review',NOW(),completed_at) WHERE id=?")->execute([$state,json_encode($meta,JSON_THROW_ON_ERROR),json_encode($ids,JSON_THROW_ON_ERROR),$cursor,$bytes,$state,$run['id']]);
                    $pdo->commit();
                }catch(\Throwable $e){$pdo->rollBack();throw $e;}
                return ['message'=>'GIS run '.$run['id'].': '.$state.' ('.$cursor.'/'.count($ids).' features).','imported'=>count($batch),'errors'=>0];
            }catch(\Throwable $e){
                \App\Core\ErrorHandler::log($e,'gis-snapshot');
                if($e instanceof \RuntimeException&&in_array($e->getCode(),[408,413],true)&&count($wanted)>1){
                    $meta['adaptive_limit']=max(1,intdiv(count($wanted),2));
                    $message=$e->getMessage().' Retrying with up to '.$meta['adaptive_limit'].' features; saved progress retained.';
                    $pdo->prepare('UPDATE gis_snapshot_runs SET metadata_json=?,attempts=0,last_error=?,next_attempt_at=DATE_ADD(NOW(),INTERVAL 60 SECOND) WHERE id=?')->execute([json_encode($meta,JSON_THROW_ON_ERROR),substr($message,0,900),$run['id']]);
                    return ['message'=>$message,'errors'=>1];
                }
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
    /** All scalar/null property keys, read in bounded pages without loading geometry. */
    public static function labelFields(\PDO $pdo,int $runId):array
    {
        $statement=$pdo->prepare("SELECT object_id,CASE WHEN JSON_VALID(feature_json) THEN JSON_EXTRACT(feature_json,'$.properties') ELSE NULL END properties_json FROM gis_snapshot_features WHERE run_id=? AND object_id>? ORDER BY object_id LIMIT 250");$fields=[];$lastId=-1;
        do{
            $statement->execute([$runId,$lastId]);$count=0;
            while($row=$statement->fetch(\PDO::FETCH_ASSOC)){
                $count++;$lastId=(int)$row['object_id'];
                try{$properties=json_decode((string)($row['properties_json']??''),true,64,JSON_THROW_ON_ERROR);if(!is_array($properties))continue;foreach($properties as $key=>$value){$key=(string)$key;if(trim($key)!==''&&mb_strlen($key)<=100&&(is_scalar($value)||$value===null))$fields[$key]=true;}}catch(\JsonException){}
            }
            $statement->closeCursor();
        }while($count===250);
        $fields=array_keys($fields);natcasesort($fields);return array_values($fields);
    }
    /** A compact, escaped-by-the-view sample that confirms the selected source fields contain usable values. */
    public static function labelPreview(\PDO $pdo,int $runId,?string $primary,?string $secondary):array
    {
        $statement=$pdo->prepare('SELECT object_id,feature_json FROM gis_snapshot_features WHERE run_id=? ORDER BY object_id LIMIT 8');$statement->execute([$runId]);$preview=[];
        while($row=$statement->fetch()){
            try{$feature=json_decode((string)$row['feature_json'],true,64,JSON_THROW_ON_ERROR);$properties=is_array($feature['properties']??null)?$feature['properties']:[];$preview[]=['id'=>(int)$row['object_id'],'primary'=>self::labelValue($properties,$primary),'secondary'=>self::labelValue($properties,$secondary)];}catch(\Throwable){}
        }
        return $preview;
    }
    private static function labelValue(array $properties,?string $field):?string
    {
        if($field===null||$field===''||!array_key_exists($field,$properties)||!is_scalar($properties[$field]))return null;$value=trim((string)$properties[$field]);return $value===''?null:mb_substr($value,0,190);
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

    public static function indexBounds(\PDO $pdo,int $runId,int $limit=500):array
    {
        $limit=min(500,max(1,$limit));$s=$pdo->prepare("SELECT r.id FROM gis_snapshot_runs r WHERE r.id=? AND r.state IN ('review','approved')");$s->execute([$runId]);if(!$s->fetch())throw new \RuntimeException('A completed snapshot is required.');
        $s=$pdo->prepare('SELECT object_id,feature_json FROM gis_snapshot_features WHERE run_id=? AND min_longitude IS NULL ORDER BY object_id LIMIT '.$limit);$s->execute([$runId]);$rows=$s->fetchAll();
        $update=$pdo->prepare('UPDATE gis_snapshot_features SET min_longitude=?,min_latitude=?,max_longitude=?,max_latitude=? WHERE run_id=? AND object_id=? AND min_longitude IS NULL');$indexed=0;
        $pdo->beginTransaction();try{foreach($rows as $row){$bounds=self::featureBounds((string)$row['feature_json']);$update->execute([...$bounds,$runId,(int)$row['object_id']]);$indexed+=$update->rowCount();}$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}
        $s=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_features WHERE run_id=? AND min_longitude IS NULL');$s->execute([$runId]);$remaining=(int)$s->fetchColumn();
        return ['indexed'=>$indexed,'remaining'=>$remaining,'message'=>$remaining?'Indexed '.$indexed.' features; '.$remaining.' remain.':'Map index complete for snapshot '.$runId.'.'];
    }

    public static function deleteObsoleteRun(\PDO $pdo,int $runId):array
    {
        $s=$pdo->prepare("SELECT r.id,r.source_id,r.state,r.stored_bytes,s.active_run_id,s.previous_run_id FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? FOR UPDATE");$s->execute([$runId]);$run=$s->fetch();
        if(!$run)throw new \RuntimeException('GIS snapshot run not found.');
        if((int)$run['active_run_id']===$runId||(int)$run['previous_run_id']===$runId)throw new \RuntimeException('The active or rollback snapshot cannot be deleted. Approve or restore another snapshot first.');
        if(!in_array($run['state'],['cancelled','review','approved'],true))throw new \RuntimeException('Cancel an unfinished import before deleting it.');
        $s=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_features WHERE run_id=?');$s->execute([$runId]);$features=(int)$s->fetchColumn();
        $pdo->prepare('DELETE FROM gis_snapshot_features WHERE run_id=?')->execute([$runId]);
        $pdo->prepare('DELETE FROM gis_snapshot_runs WHERE id=?')->execute([$runId]);
        return ['features'=>$features,'bytes'=>(int)$run['stored_bytes'],'source_id'=>(int)$run['source_id'],'message'=>'Deleted obsolete GIS snapshot '.$runId.' and '.$features.' stored feature(s).'];
    }

    /** Called inside the shared GIS advisory lock; never silently publishes another snapshot. */
    public static function removeProtectedRun(\PDO $pdo,int $runId,int $expectedActive,int $expectedPrevious,string $reason):array
    {
        \App\Core\ModuleRegistry::requireActive('operational-map');
        if(!\App\Core\Auth::isSystemAdmin())throw new \App\Core\HttpException(403,'Site Administrator required.');
        $reason=trim($reason);
        if($reason===''||mb_strlen($reason)>1000)throw new \InvalidArgumentException('Enter a reason, up to 1000 characters.');
        $pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT r.source_id,s.active_run_id,s.previous_run_id FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? FOR UPDATE');$q->execute([$runId]);$row=$q->fetch();
            if(!$row)throw new \RuntimeException('Snapshot not found. Refresh the GIS page.');
            $active=(int)$row['active_run_id'];$previous=(int)$row['previous_run_id'];
            if($active!==$expectedActive||$previous!==$expectedPrevious)throw new \RuntimeException('The active or previous snapshot changed. Refresh and review the removal again.');
            if($active!==$runId&&$previous!==$runId)throw new \RuntimeException('Use Delete obsolete snapshot for this run.');
            if($active===$runId){
                $pdo->prepare('UPDATE gis_snapshot_sources SET active_run_id=NULL,previous_run_id=IF(previous_run_id=?,NULL,previous_run_id),enabled=0,next_due_at=NULL WHERE id=?')->execute([$runId,$row['source_id']]);
            }else{
                $pdo->prepare('UPDATE gis_snapshot_sources SET previous_run_id=NULL WHERE id=?')->execute([$row['source_id']]);
            }
            $result=self::deleteObsoleteRun($pdo,$runId);
            Audit::log('gis.protected_snapshot_deleted','gis_snapshot',$runId,['reason'=>$reason,'source_id'=>$row['source_id'],'features_deleted'=>$result['features'],'removed_from_maps'=>$active===$runId,'provider_downloads_paused'=>$active===$runId]);
            $pdo->commit();
            $result['message']=$active===$runId?'Snapshot removed from maps and deleted. Source downloads are paused. Other snapshots are retained; restore or approve one before enabling downloads.':'Previous snapshot deleted. The active map snapshot is unchanged.';
            return $result;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
    }

    public static function featureBounds(string $json):array
    {
        $feature=json_decode($json,true,64,JSON_THROW_ON_ERROR);$geometry=$feature['geometry']??null;if(!is_array($geometry))throw new \RuntimeException('GIS feature geometry is missing.');
        $minX=INF;$minY=INF;$maxX=-INF;$maxY=-INF;$points=0;
        $walk=function(mixed $value,int $depth)use(&$walk,&$minX,&$minY,&$maxX,&$maxY,&$points):void{
            if($depth>12||!is_array($value))throw new \RuntimeException('GIS geometry is invalid.');
            if(is_numeric($value[0]??null)){if(!is_numeric($value[1]??null))throw new \RuntimeException('GIS position is invalid.');$x=(float)$value[0];$y=(float)$value[1];if(!is_finite($x)||!is_finite($y)||$x< -180||$x>180||$y< -90||$y>90)throw new \RuntimeException('GIS position is outside the permitted range.');$minX=min($minX,$x);$maxX=max($maxX,$x);$minY=min($minY,$y);$maxY=max($maxY,$y);if(++$points>250000)throw new \RuntimeException('GIS feature geometry is too large.');return;}
            foreach($value as $child)$walk($child,$depth+1);
        };
        $coordinates=$geometry['coordinates']??null;if($coordinates===null&&($geometry['type']??null)==='GeometryCollection')$coordinates=array_map(static fn(array $item):mixed=>$item['coordinates']??[],$geometry['geometries']??[]);$walk($coordinates,0);if(!$points)throw new \RuntimeException('GIS geometry contains no positions.');
        return [round($minX,7),round($minY,7),round($maxX,7),round($maxY,7)];
    }
}
