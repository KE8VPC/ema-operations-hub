<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\{Auth,Database,HttpException};
final class GisOverlay
{
    public static function active(string $key,array $viewport):array
    {
        Auth::requirePermission('mapping.view');
        if(!isset(GisCatalog::LAYERS[$key]))throw new HttpException(404,'Unknown county layer.');
        $pdo=Database::connection();
        $s=$pdo->prepare("SELECT r.id,r.completed_at,r.approved_at,r.cursor_position,r.stored_bytes FROM gis_snapshot_sources s JOIN gis_snapshot_runs r ON r.id=s.active_run_id AND r.source_id=s.id WHERE s.catalog_key=? AND r.state='approved'");
        $s->execute([$key]);$run=$s->fetch();
        if(!$run)throw new HttpException(404,'No approved snapshot is available for this layer.');
        $s=$pdo->prepare('SELECT COUNT(*) total,SUM(min_longitude IS NULL) missing,MIN(min_longitude) west,MIN(min_latitude) south,MAX(max_longitude) east,MAX(max_latitude) north FROM gis_snapshot_features WHERE run_id=?');$s->execute([$run['id']]);$inventory=$s->fetch();
        if((int)$inventory['total']!==(int)$run['cursor_position'])throw new HttpException(409,'Snapshot integrity check failed. Ask an administrator to review it.');
        if((int)$inventory['missing']>0)throw new HttpException(409,'This approved snapshot needs a local map index. Ask a System Administrator to use Build map indexes.');
        [$west,$south,$east,$north]=$viewport;
        $s=$pdo->prepare('SELECT feature_json FROM gis_snapshot_features WHERE run_id=? AND min_longitude<=? AND max_longitude>=? AND min_latitude<=? AND max_latitude>=? ORDER BY object_id LIMIT 1501');$s->execute([$run['id'],$east,$west,$north,$south]);
        $features=[];$bytes=0;$truncated=false;
        while($row=$s->fetch()){
            $bytes+=strlen($row['feature_json']);
            if(count($features)>=1500||$bytes>5*1024*1024){$truncated=true;break;}
            $features[]=json_decode($row['feature_json'],true,64,JSON_THROW_ON_ERROR);
        }
        $bounds=(int)$inventory['total']>0?[(float)$inventory['west'],(float)$inventory['south'],(float)$inventory['east'],(float)$inventory['north']]:null;
        return ['snapshot'=>['id'=>(int)$run['id'],'name'=>GisCatalog::LAYERS[$key]['name'],'completed_at'=>$run['completed_at'],'approved_at'=>$run['approved_at'],'attribution'=>'Auglaize County GIS','feature_count'=>(int)$inventory['total'],'bounds'=>$bounds],'viewport'=>['bounds'=>$viewport,'returned'=>count($features),'truncated'=>$truncated],'geojson'=>['type'=>'FeatureCollection','features'=>$features]];
    }
}
