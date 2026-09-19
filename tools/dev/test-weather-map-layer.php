<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/weather-alerts/src/NwsAlertImporter.php';
$count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
$method=new ReflectionMethod(Modules\WeatherAlerts\NwsAlertImporter::class,'geometry');$importer=new Modules\WeatherAlerts\NwsAlertImporter();
$polygon=['type'=>'Polygon','coordinates'=>[[[-84.5,40.5],[-84.4,40.5],[-84.4,40.6],[-84.5,40.5]]]];
$multi=['type'=>'MultiPolygon','coordinates'=>[$polygon['coordinates']]];
check(json_decode((string)$method->invoke($importer,$polygon),true)['type']==='Polygon','Valid Polygon geometry is retained');
check(json_decode((string)$method->invoke($importer,$multi),true)['type']==='MultiPolygon','Valid MultiPolygon geometry is retained');
check($method->invoke($importer,['type'=>'Point','coordinates'=>[-84.5,40.5]])===null,'Point geometry is not treated as an alert area');
check($method->invoke($importer,['type'=>'Polygon','coordinates'=>[[[-184.5,40.5],[-84.4,40.5],[-84.4,40.6],[-184.5,40.5]]]])===null,'Out-of-range geometry is rejected');
$view=file_get_contents(dirname(__DIR__,2).'/modules/operational-map/Views/index.php');
check(str_contains($view,'Current weather alerts')&&str_contains($view,'weather-alert-fills'),'Weather selector and polygon layer are present');
check(str_contains($view,"Auth::can('weather_alerts.view')")===false,'View does not replace server-side data authorization with client-only checks');
echo "$count weather-map checks passed.\n";
