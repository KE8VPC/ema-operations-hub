<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\Audit;
final class GisSnapshotArchive
{
    private const MAX_BYTES=110*1024*1024;
    public static function export(\PDO $pdo,int $id,callable $write):void
    {
        $q=$pdo->prepare("SELECT r.*,s.catalog_key,s.display_name,s.service_url,s.rights_note,s.primary_label_field,s.secondary_label_field FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? AND r.state IN ('review','approved')");$q->execute([$id]);$run=$q->fetch();if(!$run)throw new \RuntimeException('Completed snapshot not found.');
        $hash=hash_init('sha256');$emit=static function(array $record)use($write,$hash):void{$line=json_encode($record,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\n";hash_update($hash,$line);$write($line);};
        $source=array_intersect_key($run,array_flip(['catalog_key','display_name','service_url','rights_note','primary_label_field','secondary_label_field']));
        $emit(['format'=>'opshub-gis-snapshot','version'=>1,'source'=>$source,'metadata'=>json_decode($run['metadata_json']??'null',true),'completed_at'=>$run['completed_at']]);
        $last=-1;$count=0;
        do{$q=$pdo->prepare('SELECT f.object_id,f.feature_json,o.primary_label,o.secondary_label FROM gis_snapshot_features f LEFT JOIN gis_snapshot_feature_label_overrides o ON o.run_id=f.run_id AND o.object_id=f.object_id WHERE f.run_id=? AND f.object_id>? ORDER BY f.object_id LIMIT 100');$q->execute([$id,$last]);$rows=$q->fetchAll();foreach($rows as $row){$emit(['object_id'=>(int)$row['object_id'],'feature'=>json_decode($row['feature_json'],true,64,JSON_THROW_ON_ERROR),'primary_label'=>$row['primary_label'],'secondary_label'=>$row['secondary_label']]);$last=(int)$row['object_id'];$count++;}}while(count($rows)===100);
        $write(json_encode(['end'=>true,'count'=>$count,'sha256'=>hash_final($hash)],JSON_THROW_ON_ERROR)."\n");
    }
    /** Validate sequentially so a large snapshot never needs to be loaded into memory. */
    public static function read(string $path,callable $header,callable $feature):int
    {
        if(!is_file($path)||filesize($path)>self::MAX_BYTES)throw new \RuntimeException('Choose a GIS backup no larger than 110 MiB.');
        $stream=fopen($path,'rb');if(!$stream)throw new \RuntimeException('Cannot read GIS backup.');$hash=hash_init('sha256');$count=0;$last=-1;$ended=false;
        try{
            $line=fgets($stream,GisProtocol::MAX_FEATURE_BYTES+32768);if($line===false)throw new \RuntimeException('GIS backup is empty.');
            $first=json_decode($line,true,64,JSON_THROW_ON_ERROR);if(($first['format']??'')!=='opshub-gis-snapshot'||($first['version']??0)!==1||!is_array($first['source']??null))throw new \RuntimeException('This file is not an Operations Hub GIS backup.');
            GisCatalog::normalizeServiceUrl((string)($first['source']['service_url']??''));$header($first);hash_update($hash,$line);
            while(($line=fgets($stream,GisProtocol::MAX_FEATURE_BYTES+32768))!==false){
                $record=json_decode($line,true,64,JSON_THROW_ON_ERROR);
                if(($record['end']??false)===true){if(($record['count']??-1)!==$count||!hash_equals(hash_final($hash),(string)($record['sha256']??'')))throw new \RuntimeException('GIS backup integrity check failed.');if(fgetc($stream)!==false)throw new \RuntimeException('Unexpected data after backup footer.');$ended=true;break;}
                $id=$record['object_id']??null;if(!is_int($id)||$id<0||$id<=$last||++$count>50000||!is_array($record['feature']??null))throw new \RuntimeException('Invalid, duplicate or oversized backup feature inventory.');
                $batch=GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$record['feature']]],[$id],'source_id');
                foreach(['primary_label','secondary_label'] as $key)if(isset($record[$key])&&(!is_string($record[$key])||strlen($record[$key])>760))throw new \RuntimeException('Invalid backup map label.');
                $feature($id,$batch[$id],$record);$last=$id;hash_update($hash,$line);
            }
            if(!$ended)throw new \RuntimeException('GIS backup is incomplete.');return $count;
        }finally{fclose($stream);}
    }
    public static function restore(\PDO $pdo,string $path,int $user,string $rights):int
    {
        $pdo->beginTransaction();$runId=0;$ids=[];$bytes=0;
        try{
            $existingBytes=(int)$pdo->query('SELECT COALESCE(SUM(stored_bytes),0) FROM gis_snapshot_runs')->fetchColumn();
            self::read($path,function(array $header)use($pdo,$user,$rights,&$runId):void{
                $source=$header['source'];$url=GisCatalog::normalizeServiceUrl((string)$source['service_url']);
                $q=$pdo->prepare('SELECT id,active_run_id FROM gis_snapshot_sources WHERE service_url=?');$q->execute([$url]);$existing=$q->fetch();
                if($existing){$q=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_runs WHERE source_id=?');$q->execute([$existing['id']]);if($existing['active_run_id']!==null||(int)$q->fetchColumn()>0)throw new \RuntimeException('This layer already has snapshot runs. Restore backups into a fresh installation or remove its old configuration first.');}
                $name=trim((string)($source['display_name']??''));if($name===''||strlen($name)>760)throw new \RuntimeException('Invalid backup source name.');
                $key=(string)($source['catalog_key']??'');if(!preg_match('/^[A-Za-z0-9_-]{1,30}$/',$key))$key='src-'.substr(hash('sha256',$url),0,20);
                $q=$pdo->prepare('SELECT id FROM gis_snapshot_sources WHERE catalog_key=?');$q->execute([$key]);if($q->fetch())$key='src-'.substr(hash('sha256',$url),0,20);
                $primary=$source['primary_label_field']??null;$secondary=$source['secondary_label_field']??null;foreach([$primary,$secondary] as $field)if($field!==null&&(!is_string($field)||strlen($field)>100))throw new \RuntimeException('Invalid backup label field.');
                if($existing){$sourceId=(int)$existing['id'];$pdo->prepare("UPDATE gis_snapshot_sources SET display_name=?,schedule='manual',enabled=0,rights_confirmed_by=?,rights_confirmed_at=NOW(),rights_note=?,primary_label_field=?,secondary_label_field=?,next_due_at=NULL WHERE id=?")->execute([$name,$user,$rights,$primary,$secondary,$sourceId]);}else{$pdo->prepare("INSERT INTO gis_snapshot_sources(catalog_key,display_name,service_url,schedule,enabled,rights_confirmed_by,rights_confirmed_at,rights_note,primary_label_field,secondary_label_field) VALUES(?,?,?,'manual',0,?,NOW(),?,?,?)")->execute([$key,$name,$url,$user,$rights,$primary,$secondary]);$sourceId=(int)$pdo->lastInsertId();}
                $completed=(string)($header['completed_at']??'');if(!preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/',$completed))throw new \RuntimeException('Backup snapshot completion date is missing or invalid.');
                $pdo->prepare("INSERT INTO gis_snapshot_runs(source_id,state,metadata_json,created_at,completed_at) VALUES(?,'review',?,NOW(),?)")->execute([$sourceId,json_encode($header['metadata']??null,JSON_THROW_ON_ERROR),$completed]);$runId=(int)$pdo->lastInsertId();
            },function(int $id,string $json,array $record)use($pdo,$user,&$runId,&$ids,&$bytes,$existingBytes):void{
                $bytes+=strlen($json);if($bytes>100*1024*1024||$existingBytes+$bytes>500*1024*1024)throw new \RuntimeException('GIS snapshot storage budget exceeded.');
                $pdo->prepare('INSERT INTO gis_snapshot_features(run_id,object_id,feature_json,sha256,min_longitude,min_latitude,max_longitude,max_latitude) VALUES(?,?,?,?,?,?,?,?)')->execute([$runId,$id,$json,hash('sha256',$json),...GisImporter::featureBounds($json)]);$ids[]=$id;
                if(($record['primary_label']??'')!==''&&($record['primary_label']??null)!==null||($record['secondary_label']??'')!==''&&($record['secondary_label']??null)!==null)$pdo->prepare('INSERT INTO gis_snapshot_feature_label_overrides(run_id,object_id,primary_label,secondary_label,updated_by,updated_at) VALUES(?,?,?,?,?,NOW())')->execute([$runId,$id,$record['primary_label']??null,$record['secondary_label']??null,$user]);
            });
            $pdo->prepare('UPDATE gis_snapshot_runs SET ids_json=?,cursor_position=?,stored_bytes=? WHERE id=?')->execute([json_encode($ids,JSON_THROW_ON_ERROR),count($ids),$bytes,$runId]);Audit::log('gis.backup_restored','gis_snapshot',$runId,['features'=>count($ids),'file_sha256'=>hash_file('sha256',$path)]);$pdo->commit();return $runId;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
    }
}
