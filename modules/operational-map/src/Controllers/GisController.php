<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\OperationalMap\{GisCatalog,GisImporter,GisProtocol};
final class GisController
{
    private function guard():void{if(!Auth::isSystemAdmin())throw new HttpException(403,'System Administrator required.');Auth::requirePermission('mapping.import');header('Cache-Control: no-store, private');}
    public function index():void
    {
        $this->guard();$pdo=Database::connection();$sources=$pdo->query('SELECT * FROM gis_snapshot_sources ORDER BY id')->fetchAll();
        $runs=$pdo->query('SELECT r.*,s.catalog_key,s.active_run_id,s.previous_run_id,(SELECT COUNT(*) FROM gis_snapshot_features f WHERE f.run_id=r.id AND f.min_longitude IS NULL) bounds_remaining FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id ORDER BY r.id DESC LIMIT 30')->fetchAll();
        foreach($runs as &$run){$run['changes']=$run['state']==='review'?GisImporter::changes($pdo,(int)$run['id'],$run['active_run_id']===null?null:(int)$run['active_run_id']):null;}unset($run);
        View::renderModule('operational-map','gis',compact('sources','runs'));
    }
    public function action():void
    {
        $this->guard();Csrf::verify();if(Request::input('confirm')!=='1')throw new HttpException(422,'Confirm the selected action.');
        $action=(string)Request::input('action');$user=(int)Auth::user()['id'];$id=(int)Request::input('id');
        try{
            if($action==='step'){$result=(new GisImporter())->tick();Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            if($action==='index'){$result=GisImporter::locked(static fn(\PDO $pdo):array=>GisImporter::indexBounds($pdo,$id));Audit::log('gis.index','gis_snapshot',$id,['indexed'=>$result['indexed'],'remaining'=>$result['remaining'],'operational_records_modified'=>false]);Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            if($action==='delete'){$result=GisImporter::locked(static function(\PDO $pdo)use($id):array{$pdo->beginTransaction();try{$result=GisImporter::deleteObsoleteRun($pdo,$id);Audit::log('gis.snapshot_deleted','gis_snapshot',$id,['source_id'=>$result['source_id'],'features_deleted'=>$result['features'],'stored_bytes_deleted'=>$result['bytes'],'operational_records_modified'=>false]);$pdo->commit();return $result;}catch(\Throwable $e){$pdo->rollBack();throw $e;}});Session::flash('success',$result['message']);Url::redirect('admin/operational-map/gis');}
            GisImporter::locked(function(\PDO $pdo)use($action,$user,$id):void{
                if($action==='save'){
                    $key=(string)Request::input('catalog_key');GisCatalog::url($key);
                    $schedule=(string)Request::input('schedule');$next=GisProtocol::nextDue(new \DateTimeImmutable('now'),$schedule);
                    $note=trim((string)Request::input('rights_note'));if($note===''||strlen($note)>1000)throw new \InvalidArgumentException('Record the county permission or applicable reuse terms (maximum 1000 bytes).');
                    $enabled=Request::input('enabled')==='1'?1:0;
                    $pdo->prepare('INSERT INTO gis_snapshot_sources(catalog_key,schedule,enabled,rights_confirmed_by,rights_confirmed_at,rights_note,next_due_at) VALUES(?,?,?,?,NOW(),?,?) ON DUPLICATE KEY UPDATE schedule=VALUES(schedule),enabled=VALUES(enabled),rights_confirmed_by=VALUES(rights_confirmed_by),rights_confirmed_at=NOW(),rights_note=VALUES(rights_note),next_due_at=VALUES(next_due_at)')->execute([$key,$schedule,$enabled,$user,$note,$next?->format('Y-m-d H:i:s')]);
                }elseif($action==='start'){GisImporter::start($pdo,$id);}
                elseif($action==='approve'){GisImporter::approve($pdo,$id,$user);return;}
                elseif($action==='cancel'){$pdo->prepare("UPDATE gis_snapshot_runs SET state='cancelled' WHERE id=? AND state<>'approved'")->execute([$id]);}
                elseif($action==='retry'){$pdo->prepare("UPDATE gis_snapshot_runs SET attempts=0,next_attempt_at=GREATEST(COALESCE(next_attempt_at,NOW()),DATE_ADD(NOW(),INTERVAL 60 SECOND)) WHERE id=? AND state IN ('metadata','ids','features','verify_ids','verify_metadata')")->execute([$id]);}
                elseif($action==='rollback'){
                    $s=$pdo->prepare('SELECT active_run_id,previous_run_id FROM gis_snapshot_sources WHERE id=?');$s->execute([$id]);$r=$s->fetch();if(!$r||!$r['previous_run_id'])throw new \RuntimeException('No previous snapshot.');
                    $pdo->prepare('UPDATE gis_snapshot_sources SET active_run_id=?,previous_run_id=? WHERE id=?')->execute([$r['previous_run_id'],$r['active_run_id'],$id]);
                }else throw new \InvalidArgumentException('Unknown GIS action.');
                Audit::log('gis.'.$action,'gis_snapshot',$id?:null,['operational_records_modified'=>false]);
            });
            Session::flash('success','GIS action saved. Existing operational records were not modified.');
        }catch(\PDOException $e){\App\Core\ErrorHandler::log($e,'gis-snapshot');Session::flash('error','The GIS database operation failed. Check the protected system log.');}
        catch(\InvalidArgumentException|\RuntimeException $e){Session::flash('error',$e->getMessage());}
        Url::redirect('admin/operational-map/gis');
    }
    public function download():void
    {
        $this->guard();$id=(int)Request::input('id');$pdo=Database::connection();$s=$pdo->prepare("SELECT id FROM gis_snapshot_runs WHERE id=? AND state IN ('review','approved')");$s->execute([$id]);if(!$s->fetch())throw new HttpException(404,'Completed snapshot not found.');
        header('Content-Type: application/geo+json');header('Cache-Control: no-store, private');header('Content-Disposition: attachment; filename="gis-snapshot-'.$id.'.geojson"');
        echo '{"type":"FeatureCollection","features":[';$last=-1;$first=true;
        do{$s=$pdo->prepare('SELECT object_id,feature_json FROM gis_snapshot_features WHERE run_id=? AND object_id>? ORDER BY object_id LIMIT 50');$s->execute([$id,$last]);$rows=$s->fetchAll();foreach($rows as $r){if(!$first)echo ',';echo $r['feature_json'];$first=false;$last=(int)$r['object_id'];}}while(count($rows)===50);
        echo ']}';
    }
}
