<?php
declare(strict_types=1);
require __DIR__.'/../../modules/operational-map/src/GisProtocol.php';
require __DIR__.'/../../modules/operational-map/src/GisImporter.php';
use Modules\OperationalMap\{GisProtocol,GisImporter};
$provider=['objectIdField'=>'OBJECTID','supportedQueryFormats'=>'geojson','maxRecordCount'=>2000,'geometryType'=>'esriGeometryPolygon','editingInfo'=>['lastEditDate'=>1234]];
$saved=GisProtocol::metadata($provider);$saved['limit']=50;
$fresh=GisImporter::upgradedMetadata($saved,$provider);
if($fresh['limit']!==500||$fresh['batch_policy']!==2)throw new RuntimeException('Legacy batch limit was not upgraded');
$provider['maxRecordCount']=100;if(GisImporter::upgradedMetadata($saved,$provider)['limit']!==100)throw new RuntimeException('Provider limit was ignored');
$provider['editingInfo']['lastEditDate']=5678;$rejected=false;try{GisImporter::upgradedMetadata($saved,$provider);}catch(RuntimeException){$rejected=true;}if(!$rejected)throw new RuntimeException('Changed source metadata was accepted');
echo "Legacy batch upgrade, provider cap and source-change checks passed.\n";
