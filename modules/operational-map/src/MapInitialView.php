<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

final class MapInitialView
{
    public static function resolve(array $workspace=[],?array $settings=null):array
    {
        $settings??=MapData::displaySettings();
        foreach([$workspace,$settings] as $values){
            $lat=self::number($values['default_latitude']??null,-90,90);$lon=self::number($values['default_longitude']??null,-180,180);
            if($lat!==null&&$lon!==null)return ['latitude'=>$lat,'longitude'=>$lon,'zoom'=>self::number($values['default_zoom']??null,1,22)??9.0];
        }
        return ['latitude'=>0.0,'longitude'=>0.0,'zoom'=>1.0];
    }
    private static function number(mixed $value,float $min,float $max):?float
    {
        if(!is_scalar($value)||is_bool($value)||trim((string)$value)===''||!is_numeric($value))return null;
        $number=(float)$value;return is_finite($number)&&$number>=$min&&$number<=$max?$number:null;
    }
}
