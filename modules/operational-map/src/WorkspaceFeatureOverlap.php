<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

final class WorkspaceFeatureOverlap
{
    private const NEAR_METERS=20.0;

    public static function warnings(array $draft,array $features,string $name,string $category,int $excludeId=0):array
    {
        $warnings=[];$draftGeometry=$draft['geometry'];
        foreach($features as $feature){
            if((int)($feature['id']??0)===$excludeId)continue;
            $existing=$feature['geometry']??null;if(!is_array($existing))continue;
            $reasons=[];
            if(self::canonical($draftGeometry)===self::canonical($existing))$reasons[]='same geometry';
            elseif(self::near($draftGeometry,$existing))$reasons[]='overlapping or within '.(int)self::NEAR_METERS.' metres';
            if(strtolower(trim((string)($feature['name']??'')))===strtolower(trim($name)))$reasons[]='same name';
            if(($feature['category']??'')===$category&&$reasons)$reasons[]='same category';
            if($reasons)$warnings[]=['id'=>(int)$feature['id'],'name'=>(string)$feature['name'],'reasons'=>array_values(array_unique($reasons))];
        }
        return $warnings;
    }

    private static function canonical(array $geometry):string{return json_encode($geometry,JSON_UNESCAPED_SLASHES|JSON_PRESERVE_ZERO_FRACTION);}
    private static function near(array $a,array $b):bool
    {
        $aType=$a['type']??'';$bType=$b['type']??'';$aPoints=self::points($a);$bPoints=self::points($b);if(!$aPoints||!$bPoints)return false;
        if($aType==='Point'&&$bType==='Polygon'&&self::inside($aPoints[0],$bPoints))return true;
        if($bType==='Point'&&$aType==='Polygon'&&self::inside($bPoints[0],$aPoints))return true;
        if($aType==='Polygon'&&array_filter($bPoints,fn(array $point):bool=>self::inside($point,$aPoints)))return true;
        if($bType==='Polygon'&&array_filter($aPoints,fn(array $point):bool=>self::inside($point,$bPoints)))return true;
        if($aType==='Point'&&$bType==='Point')return self::distance($aPoints[0],$bPoints[0])<=self::NEAR_METERS;
        if($aType==='Point')return self::pointNearLine($aPoints[0],$bPoints);
        if($bType==='Point')return self::pointNearLine($bPoints[0],$aPoints);
        foreach($aPoints as $point)if(self::pointNearLine($point,$bPoints))return true;
        foreach($bPoints as $point)if(self::pointNearLine($point,$aPoints))return true;
        return false;
    }
    private static function points(array $geometry):array
    {
        $coordinates=$geometry['coordinates']??[];
        if(($geometry['type']??'')==='Point')return is_array($coordinates)&&count($coordinates)>=2?[$coordinates]:[];
        if(($geometry['type']??'')==='LineString'&&is_array($coordinates))return$coordinates;
        if(($geometry['type']??'')==='Polygon'&&is_array($coordinates[0]??null))return$coordinates[0];
        return[];
    }
    private static function pointNearLine(array $point,array $line):bool
    {
        for($i=1,$count=count($line);$i<$count;$i++)if(self::pointSegmentDistance($point,$line[$i-1],$line[$i])<=self::NEAR_METERS)return true;
        return false;
    }
    private static function inside(array $point,array $ring):bool
    {
        $inside=false;$count=count($ring);for($i=0,$j=$count-1;$i<$count;$j=$i++){$xi=(float)$ring[$i][0];$yi=(float)$ring[$i][1];$xj=(float)$ring[$j][0];$yj=(float)$ring[$j][1];if((($yi>(float)$point[1])!==($yj>(float)$point[1]))&&((float)$point[0]<($xj-$xi)*((float)$point[1]-$yi)/(($yj-$yi)?:1.0)+$xi))$inside=!$inside;}return$inside;
    }
    private static function pointSegmentDistance(array $point,array $start,array $end):float
    {
        $latitude=(float)$point[1];$scaleX=111320.0*cos(deg2rad($latitude));$scaleY=110540.0;
        $px=((float)$point[0]-(float)$start[0])*$scaleX;$py=((float)$point[1]-(float)$start[1])*$scaleY;
        $dx=((float)$end[0]-(float)$start[0])*$scaleX;$dy=((float)$end[1]-(float)$start[1])*$scaleY;$length=$dx*$dx+$dy*$dy;
        $t=$length>0?max(0.0,min(1.0,($px*$dx+$py*$dy)/$length)):0.0;
        return hypot($px-$t*$dx,$py-$t*$dy);
    }
    private static function distance(array $a,array $b):float
    {
        $earth=6371000.0;$lat1=deg2rad((float)$a[1]);$lat2=deg2rad((float)$b[1]);$deltaLat=$lat2-$lat1;$deltaLon=deg2rad((float)$b[0]-(float)$a[0]);$value=sin($deltaLat/2)**2+cos($lat1)*cos($lat2)*sin($deltaLon/2)**2;
        return $earth*2*atan2(sqrt($value),sqrt(max(0.0,1-$value)));
    }
}
