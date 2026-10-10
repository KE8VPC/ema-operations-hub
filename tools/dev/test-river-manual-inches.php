<?php
declare(strict_types=1);
require __DIR__.'/../../app/Core/HttpException.php';
require __DIR__.'/../../modules/river-gauges/src/ManualReading.php';
use Modules\RiverGauges\ManualReading;
use App\Core\HttpException;
$count=0;$check=static function(bool $ok)use(&$count){if(!$ok)throw new RuntimeException('Manual inches check failed');$count++;};
$check(abs((float)ManualReading::value('4','ft','7')-(4+7/12))<0.00000001);
$check(ManualReading::value('0','ft','6')==='0.5');
$check(ManualReading::value('-4','ft','6')==='-4.5');
$check(ManualReading::value('4.75','ft','')==='4.75');
$check(ManualReading::value('1.2','m','')==='1.2');
$check(ManualReading::value('7','in','')==='7');
$check(ManualReading::value('0','ft','0')==='0');
foreach([['4','ft','12'],['4','ft','-1'],['4','m','7'],['4.5','ft','7'],['4','ft','bad'],['100000','ft','1']] as $args){try{ManualReading::value(...$args);$check(false);}catch(HttpException $e){$check($e->status===422);}}
echo $count.' feet/inches conversion and validation checks passed.';
