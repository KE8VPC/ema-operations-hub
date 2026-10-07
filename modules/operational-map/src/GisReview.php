<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\HttpException;

/** Host-local review data. Authorization is enforced by the administrator controller. */
final class GisReview
{
    public static function snapshot(\PDO $pdo,int $id):array
    {
        $q=$pdo->prepare("SELECT r.id,r.source_id,r.state,s.display_name,s.service_url,s.primary_label_field,s.secondary_label_field FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? AND (r.state='review' OR (r.state='approved' AND s.active_run_id=r.id))");
        $q->execute([$id]);$run=$q->fetch(\PDO::FETCH_ASSOC);
        if(!$run)throw new HttpException(404,'Choose a snapshot awaiting review or the currently active approved snapshot.');
        return $run;
    }
    public static function data(\PDO $pdo,int $id,array $viewport,int $objectId=0):array
    {
        $run=self::snapshot($pdo,$id);
        if(count($viewport)!==4)throw new HttpException(422,'Choose a valid map area.');
        foreach($viewport as $value)if(!is_finite((float)$value))throw new HttpException(422,'Choose a valid map area.');
        [$west,$south,$east,$north]=$viewport;
        if($west < -180||$east > 180||$south < -90||$north > 90||$west >= $east||$south >= $north)throw new HttpException(422,'Choose a valid map area.');
        $q=$pdo->prepare('SELECT MIN(min_longitude) west,MIN(min_latitude) south,MAX(max_longitude) east,MAX(max_latitude) north,SUM(min_longitude IS NULL) missing FROM gis_snapshot_features WHERE run_id=?');$q->execute([$id]);$bounds=$q->fetch(\PDO::FETCH_ASSOC);
        if((int)$bounds['missing']>0)throw new HttpException(409,'Build the map indexes for this snapshot on the GIS imports page, then reopen this preview.');
        if($objectId>0){$where='f.object_id=?';$args=[$id,$objectId];}
        else{$where='f.min_longitude<=? AND f.max_longitude>=? AND f.min_latitude<=? AND f.max_latitude>=?';$args=[$id,$east,$west,$north,$south];}
        $q=$pdo->prepare('SELECT f.object_id,f.feature_json,o.primary_label,o.secondary_label FROM gis_snapshot_features f LEFT JOIN gis_snapshot_feature_label_overrides o ON o.run_id=f.run_id AND o.object_id=f.object_id WHERE f.run_id=? AND '.$where.' ORDER BY f.object_id LIMIT 501');$q->execute($args);
        $features=[];$bytes=0;$truncated=false;
        while($row=$q->fetch(\PDO::FETCH_ASSOC)){
            $bytes+=strlen($row['feature_json']);if(count($features)>=500||$bytes>10*1024*1024){$truncated=true;break;}
            $feature=json_decode($row['feature_json'],true,64,JSON_THROW_ON_ERROR);
            $feature['id']=(int)$row['object_id'];
            // Separate reviewer values from source properties; source data remains unchanged.
            $feature['review']=['primary'=>$row['primary_label'],'secondary'=>$row['secondary_label']];
            $features[]=$feature;
        }
        if($objectId>0&&!$features)throw new HttpException(404,'That source record was not found in this snapshot.');
        return ['snapshot'=>$run,'bounds'=>$bounds['west']===null?null:array_map('floatval',[$bounds['west'],$bounds['south'],$bounds['east'],$bounds['north']]),'truncated'=>$truncated,'geojson'=>['type'=>'FeatureCollection','features'=>$features]];
    }
}
