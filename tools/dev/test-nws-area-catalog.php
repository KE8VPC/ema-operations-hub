<?php
declare(strict_types=1);
define('ROOT_PATH',dirname(__DIR__,2));
require ROOT_PATH.'/modules/weather/src/NwsAreaCatalog.php';
$features=[
 ['_opshub_type'=>'county','id'=>'https://api.weather.gov/zones/county/OHC011','properties'=>['id'=>'OHC011','name'=>'Auglaize']],
 ['_opshub_type'=>'forecast','id'=>'https://api.weather.gov/zones/forecast/OHZ034','properties'=>['id'=>'OHZ034','name'=>'Not an alert county']],
 ['_opshub_type'=>'fire','id'=>'https://api.weather.gov/zones/fire/OHZ034','properties'=>['id'=>'OHZ034','name'=>'Not an alert county']],
 ['_opshub_type'=>'county','id'=>'https://api.weather.gov/zones/county/MIC001','properties'=>['id'=>'MIC001','name'=>'Other state']],
 ['_opshub_type'=>'county','id'=>'https://api.weather.gov/zones/county/OHC011','properties'=>['id'=>'OHC011','name'=>'']],
];
$areas=Modules\Weather\NwsAreaCatalog::normalize('OH',$features);
if(count($areas)!==1||$areas[0]!==['id'=>'OHC011','name'=>'Auglaize','type'=>'County'])throw new RuntimeException('NWS alert county normalization failed.');
$bundled=Modules\Weather\NwsAreaCatalog::areas('OH');
if(count($bundled)!==88||!in_array(['id'=>'OHC011','name'=>'Auglaize','type'=>'County'],$bundled,true)||count(array_unique(array_column($bundled,'id')))!==88)throw new RuntimeException('Bundled Ohio county catalog must contain 88 unique NWS counties, including Auglaize.');
try{Modules\Weather\NwsAreaCatalog::normalize('Ohio',$features);throw new RuntimeException('Invalid state was accepted.');}catch(InvalidArgumentException){}
echo "NWS alert county normalization and offline Ohio catalog checks passed. Live API access for other states remains separate.\n";
