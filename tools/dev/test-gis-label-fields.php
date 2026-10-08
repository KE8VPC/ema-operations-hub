<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/operational-map/src/GisImporter.php';
use Modules\OperationalMap\GisImporter;
$pdo=new PDO('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE gis_snapshot_features(run_id INTEGER,object_id INTEGER,feature_json TEXT,PRIMARY KEY(run_id,object_id))');
$insert=$pdo->prepare('INSERT INTO gis_snapshot_features VALUES(?,?,?)');
for($id=0;$id<501;$id++){
    $properties=['source_id'=>$id,'EMPTY'=>null];
    if($id===300)$properties+=['OWNER'=>'Example owner','PARID'=>'B0709103200','ACRES'=>0,'FLAG'=>false,'nested'=>['x'=>1],'list'=>[1],' spaced key '=>'Exact key'];
    if($id===500)$properties['LAST_FIELD']='Last record';
    $insert->execute([7,$id,json_encode(['type'=>'Feature','properties'=>$properties,'geometry'=>['type'=>'Point','coordinates'=>[-84,40]]])]);
}
$insert->execute([8,1,json_encode(['properties'=>['OTHER_RUN'=>'Excluded']])]);
$insert->execute([7,501,'broken JSON']);
$before=$pdo->query('SELECT feature_json FROM gis_snapshot_features ORDER BY run_id,object_id')->fetchAll(PDO::FETCH_COLUMN);
$fields=GisImporter::labelFields($pdo,7);
foreach(['source_id','EMPTY','OWNER','PARID','ACRES','FLAG','LAST_FIELD',' spaced key '] as $key)if(!in_array($key,$fields,true))throw new RuntimeException('Missing '.$key);
foreach(['nested','list','OTHER_RUN'] as $key)if(in_array($key,$fields,true))throw new RuntimeException('Unexpected '.$key);
if($before!==$pdo->query('SELECT feature_json FROM gis_snapshot_features ORDER BY run_id,object_id')->fetchAll(PDO::FETCH_COLUMN))throw new RuntimeException('Source changed');
if(GisImporter::labelFields($pdo,99)!==[])throw new RuntimeException('Empty run');
echo "GIS label fields passed: later pages, null fields, parcel owner/ID, exact keys, scalar values, run isolation, invalid JSON and read-only discovery.\n";
