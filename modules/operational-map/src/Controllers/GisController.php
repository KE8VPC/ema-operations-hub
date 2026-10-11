<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\OperationalMap\{GisCatalog,GisImporter,GisProtocol,GisClient,GisDiscovery,GisSnapshotArchive,GisReview};

final class GisController
{
    private function guard(): void
    {
        \App\Core\ModuleRegistry::requireActive('operational-map');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'System Administrator required.');
        Auth::requirePermission('mapping.import');header('Cache-Control: no-store, private');
    }
    public function index(): void
    {
        $this->guard();$pdo=Database::connection();$discovery=[];$discoveryUrl=trim((string)Request::input('discover_url'));$discoveryError=null;if($discoveryUrl!==''){try{$discoveryUrl=GisCatalog::normalizeDiscoveryUrl($discoveryUrl);$discovery=GisDiscovery::entries($discoveryUrl,(new GisClient())->discover($discoveryUrl));}catch(\Throwable $error){$discoveryError=$error->getMessage();}}$batchSize=GisImporter::batchSize();
        $sources=$pdo->query('SELECT * FROM gis_snapshot_sources ORDER BY display_name,id')->fetchAll();
        $runs=$pdo->query('SELECT r.*,s.catalog_key,s.display_name,s.service_url,s.active_run_id,s.previous_run_id,(SELECT COUNT(*) FROM gis_snapshot_features f WHERE f.run_id=r.id AND f.min_longitude IS NULL) bounds_remaining FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id ORDER BY r.id DESC LIMIT 30')->fetchAll();
        foreach($runs as &$run)$run['changes']=$run['state']==='review'?GisImporter::changes($pdo,(int)$run['id'],$run['active_run_id']===null?null:(int)$run['active_run_id']):null;unset($run);
        $labelFields=[];$labelPreviews=[];$labelOverrides=[];
        foreach($runs as $run)if($run['state']==='review'){$id=(int)$run['id'];$labelFields[$id]=GisImporter::labelFields($pdo,$id);$source=array_values(array_filter($sources,static fn(array $item):bool=>(int)$item['id']===(int)$run['source_id']))[0]??null;if($source)$labelPreviews[$id]=GisImporter::labelPreview($pdo,$id,$source['primary_label_field']??null,$source['secondary_label_field']??null);$q=$pdo->prepare('SELECT object_id,primary_label,secondary_label FROM gis_snapshot_feature_label_overrides WHERE run_id=?');$q->execute([$id]);$labelOverrides[$id]=[];foreach($q->fetchAll() as $override)$labelOverrides[$id][(int)$override['object_id']]=$override;}
        $storageInventory=\Modules\OperationalMap\GisStorageInventory::read($pdo);
        View::renderModule('operational-map','gis',compact('sources','runs','labelFields','labelPreviews','labelOverrides','discovery','discoveryUrl','discoveryError','batchSize','storageInventory'));
    }
    public function action(): void
    {
        $this->guard();Csrf::verify();if(Request::input('confirm')!=='1')throw new HttpException(422,'Confirm the selected action.');
        $action=(string)Request::input('action');$user=(int)Auth::user()['id'];$id=(int)Request::input('id');
        try{
            if($action==='remove-protected-run'){
                if(Request::input('delete_confirmation')!=='DELETE')throw new \InvalidArgumentException('Type DELETE to confirm snapshot removal.');
                $active=(int)Request::input('expected_active');$previous=(int)Request::input('expected_previous');$reason=(string)Request::input('reason');
                $result=GisImporter::locked(static fn(\PDO $pdo):array=>GisImporter::removeProtectedRun($pdo,$id,$active,$previous,$reason));
                Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');
            }
            if($action==='save-batch-size'){$size=(int)Request::input('batch_size');if(!in_array($size,[50,100,250,500],true))throw new \InvalidArgumentException('Choose 50, 100, 250 or 500 features per batch.');\App\Core\Settings::set('gis.snapshot_batch_size',(string)$size,$user);Audit::log('gis.batch_size_saved','settings',null,['batch_size'=>$size]);Session::flash('success','GIS batch size saved. Running imports will use the selected size after checking their saved provider limit.');Url::redirect('admin/operational-map/gis');}
            if($action==='restore-backup'){$upload=$_FILES['gis_backup']??null;if(!is_array($upload)||($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file((string)($upload['tmp_name']??'')))throw new \InvalidArgumentException('The GIS backup could not be uploaded. Check the server upload size limit and select the backup file again.');$rights=$this->rightsNote();$run=GisImporter::locked(static fn(\PDO $pdo):int=>GisSnapshotArchive::restore($pdo,(string)$upload['tmp_name'],$user,$rights));Session::flash('success','GIS backup restored as run '.$run.'. Review labels and approve it to display on maps. No provider download was needed.');Url::redirect('admin/operational-map/gis');}
            if($action==='step'){$result=(new GisImporter())->tick();Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            if($action==='index'){$result=GisImporter::locked(static fn(\PDO $pdo):array=>GisImporter::indexBounds($pdo,$id));Audit::log('gis.index','gis_snapshot',$id,['indexed'=>$result['indexed'],'remaining'=>$result['remaining'],'operational_records_modified'=>false]);Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            if(in_array($action,['delete-run','delete-cancelled-run'],true)){$result=GisImporter::locked(static function(\PDO $pdo)use($id,$action):array{$pdo->beginTransaction();try{if($action==='delete-cancelled-run')\Modules\OperationalMap\GisStorageInventory::assertCandidate($pdo,$id);$result=GisImporter::deleteObsoleteRun($pdo,$id);Audit::log('gis.snapshot_deleted','gis_snapshot',$id,['source_id'=>$result['source_id'],'features_deleted'=>$result['features'],'stored_bytes_deleted'=>$result['bytes'],'operational_records_modified'=>false]);$pdo->commit();return $result;}catch(\Throwable $e){$pdo->rollBack();throw $e;}});Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            GisImporter::locked(function(\PDO $pdo)use($action,$user,$id):void{
                if($action==='create-source'){$this->createSource($pdo,$user);return;}
                if($action==='save-source'){$this->saveSource($pdo,$user,$id);return;}
                if($action==='save-labels'){$this->saveLabels($pdo,$user,$id);return;}
                if($action==='save-label-override'){$pdo->beginTransaction();try{$this->saveLabelOverride($pdo,$user,$id);if(Request::input('return_review')==='1')$this->saveLabels($pdo,$user,$id);$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}return;}
                if($action==='remove-source'){$this->removeSource($pdo,$id);return;}
                if($action==='start'){GisImporter::start($pdo,$id);}
                elseif($action==='approve'){GisImporter::approve($pdo,$id,$user);return;}
                elseif($action==='cancel'){$pdo->prepare("UPDATE gis_snapshot_runs SET state='cancelled' WHERE id=? AND state<>'approved'")->execute([$id]);}
                elseif($action==='retry'){$pdo->prepare("UPDATE gis_snapshot_runs SET attempts=0,next_attempt_at=NOW(),last_error=NULL WHERE id=? AND state IN ('metadata','ids','features','verify_ids','verify_metadata')")->execute([$id]);}
                elseif($action==='rollback'){$s=$pdo->prepare('SELECT active_run_id,previous_run_id FROM gis_snapshot_sources WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r||!$r['previous_run_id'])throw new \RuntimeException('No previous snapshot.');$pdo->prepare('UPDATE gis_snapshot_sources SET active_run_id=?,previous_run_id=? WHERE id=?')->execute([$r['previous_run_id'],$r['active_run_id'],$id]);}
                else throw new \InvalidArgumentException('Unknown GIS action.');
                Audit::log('gis.'.$action,'gis_snapshot',$id?:null,['operational_records_modified'=>false]);
            });
            Session::flash('success','GIS action saved. Existing operational records were not modified.');
        }catch(\PDOException $e){\App\Core\ErrorHandler::log($e,'gis-snapshot');Session::flash('error','The GIS database operation failed. Check the protected system log.');}
        catch(\InvalidArgumentException|\RuntimeException $e){Session::flash('error',$e->getMessage());}
        if(in_array($action,['save-labels','save-label-override'],true)&&Request::input('return_review')==='1')Url::redirect('admin/operational-map/gis/review?id='.(int)Request::input('run_id').'&object_id='.(int)Request::input('object_id'));
        Url::redirect('admin/operational-map/gis');
    }
    public function review():void
    {
        $this->guard();$pdo=Database::connection();$run=GisReview::snapshot($pdo,(int)Request::input('id'));
        $fields=GisImporter::labelFields($pdo,(int)$run['id']);
        View::renderModule('operational-map','gis-review',compact('run','fields'));
    }
    public function reviewData():void
    {
        $this->guard();header('Content-Type: application/json');header('X-Content-Type-Options: nosniff');
        try{
            $viewport=[];foreach(['west','south','east','north'] as $key){$value=Request::input($key);if(!is_numeric($value))throw new HttpException(422,'Choose a valid map area.');$viewport[]=(float)$value;}
            echo json_encode(GisReview::data(Database::connection(),(int)Request::input('id'),$viewport,(int)Request::input('object_id')),JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
        }catch(HttpException $e){http_response_code($e->status);echo json_encode(['error'=>$e->getMessage()]);}
    }
    public function download(): void
    {
        $this->guard();$id=(int)Request::input('id');$pdo=Database::connection();$s=$pdo->prepare("SELECT r.id,s.display_name FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? AND r.state IN ('review','approved')");$s->execute([$id]);$snapshot=$s->fetch();if(!$snapshot)throw new HttpException(404,'Completed snapshot not found.');
        header('Content-Type: application/geo+json');header('Cache-Control: no-store, private');$this->downloadFilename((string)$snapshot['display_name'],'geojson');
        echo '{"type":"FeatureCollection","features":[';$last=-1;$first=true;
        do{$s=$pdo->prepare('SELECT object_id,feature_json FROM gis_snapshot_features WHERE run_id=? AND object_id>? ORDER BY object_id LIMIT 50');$s->execute([$id,$last]);$rows=$s->fetchAll();foreach($rows as $r){if(!$first)echo ',';echo $r['feature_json'];$first=false;$last=(int)$r['object_id'];}}while(count($rows)===50);
        echo ']}';
    }
    public function backup():void
    {
        $this->guard();$id=(int)Request::input('id');$pdo=Database::connection();$q=$pdo->prepare("SELECT r.id,s.display_name FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? AND r.state IN ('review','approved')");$q->execute([$id]);$snapshot=$q->fetch();if(!$snapshot)throw new HttpException(404,'Completed snapshot not found.');
        header('Content-Type: application/x-ndjson');$this->downloadFilename((string)$snapshot['display_name'],'ndjson',true);
        GisImporter::locked(static fn(\PDO $pdo)=>GisSnapshotArchive::export($pdo,$id,static function(string $line):void{echo $line;}));
    }
    private function downloadFilename(string $title,string $extension,bool $backup=false):void
    {
        $title=trim((string)preg_replace('/[^\p{L}\p{N}_-]+/u','-',trim($title)),'-');
        $title=implode('',array_slice(preg_split('//u',$title,-1,PREG_SPLIT_NO_EMPTY)?:[],0,100));
        if($title==='')$title='GIS-layer';
        $suffix=($backup?'-backup':'').'.'.$extension;
        $fallback=trim((string)preg_replace('/[^A-Za-z0-9_-]+/','-',$title),'-');
        if($fallback==='')$fallback='GIS-layer';
        header('Content-Disposition: attachment; filename="'.$fallback.$suffix.'"; filename*=UTF-8\'\''.rawurlencode($title.$suffix));
    }
    private function createSource(\PDO $pdo,int $user): void
    {
        $name=$this->name();$url=GisCatalog::normalizeServiceUrl((string)Request::input('service_url'));$key='src-'.substr(hash('sha256',$url),0,20);
        $note=$this->rightsNote();$schedule=$this->schedule();$next=GisProtocol::nextDue(new \DateTimeImmutable('now'),$schedule);$enabled=Request::input('enabled')==='1'?1:0;
        $s=$pdo->prepare('SELECT id FROM gis_snapshot_sources WHERE service_url=? LIMIT 1');$s->execute([$url]);if($s->fetch())throw new \InvalidArgumentException('This GIS layer is already configured. Edit its existing source instead.');
        $pdo->prepare('INSERT INTO gis_snapshot_sources(catalog_key,display_name,service_url,schedule,enabled,rights_confirmed_by,rights_confirmed_at,rights_note,next_due_at) VALUES(?,?,?,?,?, ?,NOW(),?,?)')->execute([$key,$name,$url,$schedule,$enabled,$user,$note,$next?->format('Y-m-d H:i:s')]);
        Audit::log('gis.source_created','gis_snapshot_source',(int)$pdo->lastInsertId(),['service_url'=>$url,'enabled'=>$enabled===1]);
    }
    private function saveSource(\PDO $pdo,int $user,int $id): void
    {
        $s=$pdo->prepare('SELECT id FROM gis_snapshot_sources WHERE id=?');$s->execute([$id]);if(!$s->fetch())throw new \RuntimeException('GIS source not found.');
        $name=$this->name();$url=GisCatalog::normalizeServiceUrl((string)Request::input('service_url'));$note=$this->rightsNote();$schedule=$this->schedule();$next=GisProtocol::nextDue(new \DateTimeImmutable('now'),$schedule);$enabled=Request::input('enabled')==='1'?1:0;
        $duplicate=$pdo->prepare('SELECT id FROM gis_snapshot_sources WHERE service_url=? AND id<>? LIMIT 1');$duplicate->execute([$url,$id]);if($duplicate->fetch())throw new \InvalidArgumentException('This GIS layer is already configured by another source.');
        $pdo->prepare('UPDATE gis_snapshot_sources SET display_name=?,service_url=?,schedule=?,enabled=?,rights_confirmed_by=?,rights_confirmed_at=NOW(),rights_note=?,next_due_at=? WHERE id=?')->execute([$name,$url,$schedule,$enabled,$user,$note,$next?->format('Y-m-d H:i:s'),$id]);
        Audit::log('gis.source_updated','gis_snapshot_source',$id,['service_url'=>$url,'enabled'=>$enabled===1]);
    }
    private function removeSource(\PDO $pdo,int $id): void
    {
        $pdo->beginTransaction();try{$s=$pdo->prepare('SELECT id,active_run_id,previous_run_id FROM gis_snapshot_sources WHERE id=? FOR UPDATE');$s->execute([$id]);$source=$s->fetch();if(!$source)throw new \RuntimeException('GIS source not found.');$count=$pdo->prepare('SELECT COUNT(*) FROM gis_snapshot_features WHERE run_id IN (SELECT id FROM gis_snapshot_runs WHERE source_id=?)');$count->execute([$id]);$features=(int)$count->fetchColumn();$pdo->prepare('DELETE f FROM gis_snapshot_features f JOIN gis_snapshot_runs r ON r.id=f.run_id WHERE r.source_id=?')->execute([$id]);$pdo->prepare('DELETE FROM gis_snapshot_runs WHERE source_id=?')->execute([$id]);$pdo->prepare('DELETE FROM gis_snapshot_sources WHERE id=?')->execute([$id]);Audit::log('gis.source_removed','gis_snapshot_source',$id,['features_deleted'=>$features,'operational_records_modified'=>false]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    private function saveLabels(\PDO $pdo,int $user,int $sourceId):void
    {
        $runId=(int)Request::input('run_id');$source=$pdo->prepare('SELECT s.* FROM gis_snapshot_sources s JOIN gis_snapshot_runs r ON r.source_id=s.id WHERE s.id=? AND r.id=? AND (r.state=\'review\' OR (r.state=\'approved\' AND s.active_run_id=r.id))');$source->execute([$sourceId,$runId]);$row=$source->fetch();if(!$row)throw new \InvalidArgumentException('Choose a snapshot awaiting review or the currently active approved snapshot.');
        $fields=GisImporter::labelFields($pdo,$runId);$primary=trim((string)Request::input('primary_label_field'));$secondary=trim((string)Request::input('secondary_label_field'));
        if($primary!==''&&!in_array($primary,$fields,true))throw new \InvalidArgumentException('Choose a primary label field from the imported snapshot.');if($secondary!==''&&!in_array($secondary,$fields,true))throw new \InvalidArgumentException('Choose a secondary label field from the imported snapshot.');if($primary!==''&&$primary===$secondary)throw new \InvalidArgumentException('Choose a different secondary label field or leave it blank.');
        $pdo->prepare('UPDATE gis_snapshot_sources SET primary_label_field=?,secondary_label_field=? WHERE id=?')->execute([$primary?:null,$secondary?:null,$sourceId]);Audit::log('gis.snapshot_labels_saved','gis_snapshot',$runId,['source_id'=>$sourceId,'primary_label_field'=>$primary?:null,'secondary_label_field'=>$secondary?:null,'updated_by'=>$user]);
    }
    private function saveLabelOverride(\PDO $pdo,int $user,int $sourceId):void
    {
        $runId=(int)Request::input('run_id');$objectId=(int)Request::input('object_id');$q=$pdo->prepare("SELECT f.object_id FROM gis_snapshot_features f JOIN gis_snapshot_runs r ON r.id=f.run_id WHERE r.id=? AND r.source_id=? AND (r.state='review' OR (r.state='approved' AND r.id=(SELECT active_run_id FROM gis_snapshot_sources WHERE id=r.source_id))) AND f.object_id=?");$q->execute([$runId,$sourceId,$objectId]);if(!$q->fetch())throw new \InvalidArgumentException('Choose a feature from the snapshot awaiting review or the currently active approved snapshot.');
        $primary=trim((string)Request::input('manual_primary_label'));$secondary=trim((string)Request::input('manual_secondary_label'));if(mb_strlen($primary)>190||mb_strlen($secondary)>190)throw new \InvalidArgumentException('Manual labels must be 190 characters or fewer.');
        $previous=$pdo->prepare('SELECT primary_label,secondary_label FROM gis_snapshot_feature_label_overrides WHERE run_id=? AND object_id=?');$previous->execute([$runId,$objectId]);$before=$previous->fetch()?:null;
        if($primary===''&&$secondary===''){$pdo->prepare('DELETE FROM gis_snapshot_feature_label_overrides WHERE run_id=? AND object_id=?')->execute([$runId,$objectId]);Audit::log('gis.snapshot_label_override_removed','gis_snapshot',$runId,['source_id'=>$sourceId,'object_id'=>$objectId,'before'=>$before,'after'=>null]);return;}
        $pdo->prepare('INSERT INTO gis_snapshot_feature_label_overrides(run_id,object_id,primary_label,secondary_label,updated_by,updated_at) VALUES(?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE primary_label=VALUES(primary_label),secondary_label=VALUES(secondary_label),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$runId,$objectId,$primary?:null,$secondary?:null,$user]);Audit::log('gis.snapshot_label_override_saved','gis_snapshot',$runId,['source_id'=>$sourceId,'object_id'=>$objectId,'has_primary'=>$primary!=='' ,'has_secondary'=>$secondary!=='','before'=>$before,'after'=>['primary_label'=>$primary?:null,'secondary_label'=>$secondary?:null]]);
    }
    private function name(): string{$name=trim((string)Request::input('display_name'));if($name===''||mb_strlen($name)>190)throw new \InvalidArgumentException('Enter a source name of up to 190 characters.');return $name;}
    private function rightsNote(): string{$note=trim((string)Request::input('rights_note'));if($note===''||mb_strlen($note)>1000)throw new \InvalidArgumentException('Record the county permission or applicable reuse terms (maximum 1000 characters).');return $note;}
    private function schedule(): string{$schedule=(string)Request::input('schedule');GisProtocol::nextDue(new \DateTimeImmutable('now'),$schedule);return $schedule;}
}
