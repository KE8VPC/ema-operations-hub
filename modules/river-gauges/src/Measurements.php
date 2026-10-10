<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
final class Measurements
{
 public const LABELS=[
 '00065'=>'Water level','00060'=>'Streamflow',
 '00062'=>'Reservoir elevation (local reference)',
 '62614'=>'Lake elevation (NGVD 1929)','62615'=>'Lake elevation (NAVD 1988)',
 '62616'=>'Lake elevation (NGVD 1929)','62617'=>'Lake elevation (NAVD 1988)',
 '62618'=>'Lake stage (local reference)','63160'=>'Stream elevation (NAVD 1988)',
 ];
 public static function label(string $code):string{return self::LABELS[$code]??'USGS measurement '.$code;}
 public static function supported(string $code):bool{return isset(self::LABELS[$code]);}
}
