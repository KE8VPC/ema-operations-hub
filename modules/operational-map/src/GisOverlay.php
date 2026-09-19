<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\{Auth,Database,HttpException};
final class GisOverlay
{
    public static function active(string $key):array
    {
        Auth::requirePermission('mapping.view');
        if(!isset(GisCatalog::LAYERS[$key]))throw new HttpException(404,'Unknown county layer.');
        $pdo=Database::connection();
        $s=$pdo->prepare("SELECT r.id,r.completed_at,r.approved_at,r.cursor_position,r.stored_bytes FROM gis_snapshot_sources s JOIN gis_snapshot_runs r ON r.id=s.active_run_id AND r.source_id=s.id WHERE s.catalog_key=? AND r.state='approved'");
        $s->execute([$key]);$run=$s->fetch();
        if(!$run)throw new HttpException(404,'No approved snapshot is available for this layer.');
        // Do not silently truncate large county datasets or send unbounded geometry to a phone.
        if((int)$run['cursor_position']>5000||(int)$run['stored_bytes']>10*1024*1024)throw new HttpException(413,'This snapshot exceeds the initial map preview limit (5,000 features / 10 MiB). It remains available to administrators as a GeoJSON download.');
        $s=$pdo->prepare('SELECT feature_json FROM gis_snapshot_features WHERE run_id=? ORDER BY object_id LIMIT 5001');$s->execute([$run['id']]);
        $features=[];$bytes=0;
        while($row=$s->fetch()){
            $bytes+=strlen($row['feature_json']);
            if(count($features)>=5000||$bytes>10*1024*1024)throw new HttpException(413,'Snapshot exceeds the map preview limit.');
            $features[]=json_decode($row['feature_json'],true,64,JSON_THROW_ON_ERROR);
        }
        if(count($features)!==(int)$run['cursor_position'])throw new HttpException(409,'Snapshot integrity check failed. Ask an administrator to review it.');
        return ['snapshot'=>['id'=>(int)$run['id'],'name'=>GisCatalog::LAYERS[$key]['name'],'completed_at'=>$run['completed_at'],'approved_at'=>$run['approved_at'],'attribution'=>'Auglaize County GIS'],'geojson'=>['type'=>'FeatureCollection','features'=>$features]];
    }
}
