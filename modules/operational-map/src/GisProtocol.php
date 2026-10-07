<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
/** Pure validation shared by the progressive worker and offline fixture tests. */
final class GisProtocol
{
    // Detailed provider polygons can be large even when their batch is small.
    public const MAX_FEATURE_BYTES=8*1024*1024;
    public const MAX_VERTICES=250000;
    public static function ids(array $data):array
    {
        $ids=$data['objectIds']??null;
        if(!is_array($ids)||!array_is_list($ids)||count($ids)>50000||!empty($data['exceededTransferLimit']))throw new \RuntimeException('Incomplete or oversized source ID inventory.');
        foreach($ids as $id)if(!is_int($id)||$id<0)throw new \RuntimeException('Unsupported source ID.');
        if(count(array_unique($ids))!==count($ids))throw new \RuntimeException('Duplicate source IDs.');
        sort($ids,SORT_NUMERIC);return $ids;
    }
    public static function metadata(array $data):array
    {
        $oid=$data['objectIdField']??'';
        if($oid==='')foreach($data['fields']??[] as $field)if(($field['type']??'')==='esriFieldTypeOID')$oid=$field['name'];
        if(!is_string($oid)||!preg_match('/\A[A-Za-z_][A-Za-z0-9_]{0,99}\z/',$oid)||!str_contains(strtolower((string)($data['supportedQueryFormats']??'')),'geojson'))throw new \RuntimeException('Layer does not support required object IDs and GeoJSON.');
        return ['oid'=>$oid,'limit'=>max(1,min(500,(int)($data['maxRecordCount']??1))),'edit'=>$data['editingInfo']['lastEditDate']??null,'geometry'=>$data['geometryType']??null];
    }
    public static function batch(array $data,array $expected,string $oid):array
    {
        if(($data['type']??'')!=='FeatureCollection'||!is_array($data['features']??null)||!empty($data['exceededTransferLimit']))throw new \RuntimeException('Incomplete GeoJSON batch.');
        $found=[];$result=[];
        foreach($data['features'] as $feature){
            $id=$feature['properties'][$oid]??$feature['id']??null;
            if(!is_int($id)||!in_array($id,$expected,true)||isset($found[$id])||($feature['type']??'')!=='Feature')throw new \RuntimeException('Unexpected or duplicate feature ID.');
            $g=$feature['geometry']??null;
            if(!is_array($g)||!in_array($g['type']??'',['Point','MultiPoint','LineString','MultiLineString','Polygon','MultiPolygon'],true))throw new \RuntimeException('Unsupported geometry.');
            $depth=match($g['type']){'Point'=>0,'MultiPoint','LineString'=>1,'MultiLineString','Polygon'=>2,'MultiPolygon'=>3};$vertices=0;
            try{self::coordinates($g['coordinates']??null,$depth,$vertices);}catch(\RuntimeException $error){throw new \RuntimeException('Source record '.$id.': '.$error->getMessage(),$error->getCode(),$error);}
            $properties=$feature['properties']??[];if(!is_array($properties)||count($properties)>150)throw new \RuntimeException('Feature has too many or invalid source fields.');$retained=[];foreach($properties as $key=>$value){if(is_string($key)&&(is_scalar($value)||$value===null))$retained[$key]=$value;}$retained['source_id']=$id;
            $safe=['type'=>'Feature','id'=>$id,'properties'=>$retained,'geometry'=>['type'=>$g['type'],'coordinates'=>$g['coordinates']]];
            $json=json_encode($safe,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);
            if(strlen($json)>self::MAX_FEATURE_BYTES)throw new \RuntimeException('Source record '.$id.' exceeds the 8 MiB feature storage limit.',413);
            $found[$id]=true;$result[$id]=$json;
        }
        if(count($found)!==count($expected))throw new \RuntimeException('Features missing; restart if the source changed.');
        return $result;
    }
    private static function coordinates(mixed $coordinates,int $depth,int &$vertices):void
    {
        if(!is_array($coordinates)||!array_is_list($coordinates)||!$coordinates)throw new \RuntimeException('Invalid coordinates.');
        if($depth>0){foreach($coordinates as $child)self::coordinates($child,$depth-1,$vertices);return;}
        if(count($coordinates)!==2||(!is_int($coordinates[0])&&!is_float($coordinates[0]))||(!is_int($coordinates[1])&&!is_float($coordinates[1]))||!is_finite((float)$coordinates[0])||!is_finite((float)$coordinates[1])||abs((float)$coordinates[0])>180||abs((float)$coordinates[1])>90)throw new \RuntimeException('Invalid WGS84 coordinate: expected longitude -180 to 180 and latitude -90 to 90.');
        if(++$vertices>self::MAX_VERTICES)throw new \RuntimeException('Geometry exceeds the 250,000-point feature limit.');
    }
    public static function nextDue(\DateTimeImmutable $anchor,string $schedule):?\DateTimeImmutable
    {
        $months=match($schedule){'manual'=>0,'quarterly'=>3,'semiannual'=>6,default=>throw new \InvalidArgumentException('Invalid schedule.')};
        if(!$months)return null;
        $month=$anchor->modify('first day of this month')->modify('+'.$months.' months');
        return $month->setDate((int)$month->format('Y'),(int)$month->format('m'),min((int)$anchor->format('d'),(int)$month->format('t')));
    }
}
