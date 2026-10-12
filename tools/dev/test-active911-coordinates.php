<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/active911-cad/src/DispatchCoordinates.php';
use Modules\Active911Cad\DispatchCoordinates;
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Coordinate assertion failed');$n++;}
$event=['latitude'=>'40.19845200','longitude'=>'-84.28584680','details'=>"LATITUDE: 40.49520825\r\nLONGITUDE: -84.3772546\nLONGITUDE: -84.3772546\nLATITUDE: 40.49520825"];
$info=DispatchCoordinates::inspect($event);check($info['source']==='provider');check($info['conflict']);check($info['distance_m']>30000&&$info['distance_m']<40000);
$applied=DispatchCoordinates::apply($event,'details');check($applied['latitude']===40.49520825&&$applied['longitude']===-84.3772546);check($applied['coordinate_sources']['provider']['latitude']===40.198452);
$event['details'].="\nLATITUDE: 41.0";$info=DispatchCoordinates::inspect($event,'details');check($info['ambiguous_details']);check($info['details']===null&&$info['source']==='provider');
$missing=['latitude'=>null,'longitude'=>null,'details'=>'No coordinates'];check(DispatchCoordinates::inspect($missing)['selected']===null);
$missing['details']="LATITUDE: 40.5\nLONGITUDE: -84.3";check(DispatchCoordinates::inspect($missing)['source']==='details');
$missing['details']="LATITUDE: 91\nLONGITUDE: -84.3";check(DispatchCoordinates::inspect($missing)['selected']===null);
foreach([['latitude'=>'NaN','longitude'=>-84],['latitude'=>40,'longitude'=>181],['latitude'=>40,'longitude'=>null]] as $bad)check(DispatchCoordinates::inspect($bad)['provider']===null);
$zero=DispatchCoordinates::inspect(['latitude'=>'0','longitude'=>'0']);check($zero['provider']===['latitude'=>0.0,'longitude'=>0.0]);
$same=DispatchCoordinates::inspect(['latitude'=>40.5,'longitude'=>-84.3,'details'=>"LATITUDE: 40.5\nLONGITUDE: -84.3"]);check(!$same['conflict']);
echo "$n coordinate conflict, preference, validity, and ambiguity checks passed.\n";
