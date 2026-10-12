<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class DispatchCoordinates
{
    private static function number(mixed $value,float $limit):?float
    {
        if(!is_numeric($value))return null;$number=(float)$value;
        return is_finite($number)&&abs($number)<=$limit?$number:null;
    }
    public static function inspect(array $event,string $preference='provider'):array
    {
        $lat=self::number($event['latitude']??null,90);$lon=self::number($event['longitude']??null,180);
        $provider=$lat!==null&&$lon!==null?['latitude'=>$lat,'longitude'=>$lon]:null;
        $details=(string)($event['details']??'');$values=[];
        foreach(['LATITUDE'=>90,'LONGITUDE'=>180] as $name=>$limit){
            preg_match_all('/(?:^|[\r\n])\h*'.$name.'\h*:\h*([-+]?\d+(?:\.\d+)?)\h*(?=[\r\n]|$)/i',$details,$matches);
            $unique=[];foreach($matches[1] as $raw){$number=self::number($raw,$limit);if($number!==null)$unique[(string)$number]=$number;}
            $values[$name]=array_values($unique);
        }
        $narrative=count($values['LATITUDE'])===1&&count($values['LONGITUDE'])===1?['latitude'=>$values['LATITUDE'][0],'longitude'=>$values['LONGITUDE'][0]]:null;
        $ambiguous=count($values['LATITUDE'])>1||count($values['LONGITUDE'])>1;
        $selected=$preference==='details'?($narrative??$provider):($provider??$narrative);
        $source=$selected===null?'missing':(($preference==='details'&&$narrative)||!$provider?'details':'provider');
        $distance=null;
        if($provider&&$narrative){$a=deg2rad($provider['latitude']);$b=deg2rad($narrative['latitude']);$dlat=$b-$a;$dlon=deg2rad($narrative['longitude']-$provider['longitude']);$h=sin($dlat/2)**2+cos($a)*cos($b)*sin($dlon/2)**2;$distance=6371000*2*asin(sqrt(min(1,max(0,$h))));}
        return ['provider'=>$provider,'details'=>$narrative,'selected'=>$selected,'source'=>$source,'preference'=>$preference,'ambiguous_details'=>$ambiguous,'distance_m'=>$distance,'conflict'=>$distance!==null&&$distance>=500];
    }
    public static function apply(array $event,string $preference):array
    {
        $info=self::inspect($event,$preference);$event['coordinate_sources']=$info;
        $event['latitude']=$info['selected']['latitude']??null;$event['longitude']=$info['selected']['longitude']??null;
        return $event;
    }
}
