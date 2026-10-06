<?php
declare(strict_types=1);
foreach(['GisCatalog','GisProtocol','GisDiscovery','GisSnapshotArchive'] as $file)require __DIR__.'/../../modules/operational-map/src/'.$file.'.php';
use Modules\OperationalMap\{GisCatalog,GisProtocol,GisDiscovery,GisSnapshotArchive};
$count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);$count++;}
function reject(callable $call,string $label):void{$failed=false;try{$call();}catch(Throwable){$failed=true;}check($failed,$label);}
$root='https://gis.auglaizecounty.org/arcgis/rest/services';
check(GisCatalog::normalizeDiscoveryUrl($root)===$root,'Directory URL accepted');
check(GisCatalog::normalizeServiceUrl('https://services.arcgis.com/abc/ArcGIS/rest/services/test/FeatureServer/0')!==null,'Hosted layer accepted');

foreach(['http://gis.example.org/arcgis/rest/services','https://127.0.0.1/arcgis/rest/services','https://user:pass@gis.example.org/arcgis/rest/services','https://gis.example.org/arcgis/rest/services/%2e%2e/MapServer/0','https://gis.example.org/arcgis/rest/services/a%2fb/MapServer/0','https://gis.example.org/arcgis/rest/services?token=secret'] as $url)reject(fn()=>GisCatalog::normalizeDiscoveryUrl($url),'Reject invalid discovery URL');
$entries=GisDiscovery::entries($root,['folders'=>['ArcGISOnline'],'services'=>[['name'=>'Test','type'=>'MapServer'],['name'=>'Ignored','type'=>'GPServer']]]);check(count($entries)===2&&!$entries[0]['layer'],'Directory and service discovery');
$entries=GisDiscovery::entries($root.'/Test/MapServer',['layers'=>[['id'=>0,'name'=>'Townships','subLayerIds'=>null],['id'=>1,'name'=>'Group','subLayerIds'=>[2]]]]);check($entries[0]['layer']&&!$entries[1]['layer'],'Only data layers offered for import');
$meta=GisProtocol::metadata(['objectIdField'=>'OBJECTID','supportedQueryFormats'=>'geojson','maxRecordCount'=>2000]);check($meta['limit']===500,'Provider batch capped at 500');
check(GisProtocol::metadata(['objectIdField'=>'OBJECTID','supportedQueryFormats'=>'geojson','maxRecordCount'=>100])['limit']===100,'Smaller provider limit honored');
$feature=['type'=>'Feature','id'=>0,'properties'=>['OBJECTID'=>0,'name'=>'Township A','empty'=>null,'source_id'=>0],'geometry'=>['type'=>'Point','coordinates'=>[-84.4,40.5]]];
$json=GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$feature]],[0],'OBJECTID')[0];check(json_decode($json,true)['properties']['name']==='Township A','Labels retained in snapshot');
$header=['format'=>'opshub-gis-snapshot','version'=>1,'source'=>['service_url'=>$root.'/Test/MapServer/0','display_name'=>'Test'],'metadata'=>$meta];
$record=['object_id'=>0,'feature'=>$feature,'primary_label'=>'Manual A','secondary_label'=>'North'];
$body=json_encode($header)."\n".json_encode($record)."\n";$footer=['end'=>true,'count'=>1,'sha256'=>hash('sha256',$body)];$path=tempnam(sys_get_temp_dir(),'gis-test-');
try{file_put_contents($path,$body.json_encode($footer)."\n");$seen=[];check(GisSnapshotArchive::read($path,static function($h){},function($id,$json,$row)use(&$seen){$seen=[$id,json_decode($json,true),$row];})===1,'Backup can be read without provider access');check($seen[2]['primary_label']==='Manual A'&&$seen[1]['properties']['name']==='Township A','Manual and source labels preserved');
file_put_contents($path,str_replace('Township A','Tampered',$body).json_encode($footer)."\n");reject(fn()=>GisSnapshotArchive::read($path,static function($h){},static function(...$args){}),'Tampered backup rejected');
file_put_contents($path,$body);reject(fn()=>GisSnapshotArchive::read($path,static function($h){},static function(...$args){}),'Incomplete backup rejected');
}finally{unlink($path);}
if(isset($argv[1])){$live=json_decode(ltrim(file_get_contents($argv[1]),"\xEF\xBB\xBF"),true,64,JSON_THROW_ON_ERROR);check(count(GisDiscovery::entries($root,$live))>0,'Live county directory parsed');}
echo "$count GIS discovery, batch and backup checks passed.\n";
