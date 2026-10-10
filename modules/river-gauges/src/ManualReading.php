<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\HttpException;
final class ManualReading
{
 public static function value(string $value,string $unit,string $inches=''):string
 {
  if(!is_numeric($value)||!is_finite((float)$value)||strlen($value)>40||abs((float)$value)>100000||!in_array($unit,['ft','m','in'],true))throw new HttpException(422,'Enter a valid water-level reading and choose its unit.');
  if($inches==='')return $value;
  if(!is_numeric($inches)||!is_finite((float)$inches)||strlen($inches)>40||(float)$inches<0||(float)$inches>=12)throw new HttpException(422,'Additional inches must be zero or more and less than 12.');
  if((float)$inches===0.0)return $value;
  if($unit!=='ft')throw new HttpException(422,'Additional inches are used with feet. Choose ft, or leave Additional inches blank.');
  if(floor((float)$value)!==(float)$value)throw new HttpException(422,'Enter whole feet with additional inches, or leave Additional inches blank to use decimal feet.');
  $total=(float)$value+((float)$value<0?-1:1)*(float)$inches/12;
  if(abs($total)>100000)throw new HttpException(422,'Enter a water-level reading within the supported range.');
  return rtrim(rtrim(number_format($total,8,'.',''),'0'),'.');
 }
}
