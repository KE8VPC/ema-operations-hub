<?php
declare(strict_types=1);
namespace App\Core {class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}}
namespace {
require dirname(__DIR__,2).'/modules/operational-map/src/GisReview.php';
use Modules\OperationalMap\GisReview;
$pdo=new \PDO('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
$pdo->exec('CREATE TABLE gis_snapshot_sources(id INTEGER,active_run_id INTEGER,display_name TEXT,service_url TEXT,primary_label_field TEXT,secondary_label_field TEXT);CREATE TABLE gis_snapshot_runs(id INTEGER,source_id INTEGER,state TEXT);CREATE TABLE gis_snapshot_features(run_id INTEGER,object_id INTEGER,feature_json TEXT,min_longitude REAL,min_latitude REAL,max_longitude REAL,max_latitude REAL);CREATE TABLE gis_snapshot_feature_label_overrides(run_id INTEGER,object_id INTEGER,primary_label TEXT,secondary_label TEXT)');
$pdo->exec("INSERT INTO gis_snapshot_sources VALUES(1,2,'Townships','https://gis.example.test/MapServer/0','NAME',NULL);INSERT INTO gis_snapshot_runs VALUES(1,1,'review'),(2,1,'approved'),(3,1,'approved'),(4,1,'features')");
$feature=['type'=>'Feature','properties'=>['source_id'=>34,'NAME'=>'Imported name'],'geometry'=>['type'=>'Polygon','coordinates'=>[[[-84.5,40.5],[-84.4,40.5],[-84.4,40.6],[-84.5,40.5]]]]];
$insert=$pdo->prepare('INSERT INTO gis_snapshot_features VALUES(?,?,?,?,?,?,?)');foreach([1,2,3,4] as $run)$insert->execute([$run,34,json_encode($feature),-84.5,40.5,-84.4,40.6]);
$pdo->exec("INSERT INTO gis_snapshot_feature_label_overrides VALUES(2,34,'Actual township','Local detail')");$checks=0;
function check(bool $ok,string $name):void{global $checks;if(!$ok)throw new RuntimeException($name);$checks++;}
function denied(callable $call,int $status):void{try{$call();}catch(\App\Core\HttpException $e){check($e->status===$status,'Denial status');return;}throw new RuntimeException('Expected denial');}
$before=$pdo->query('SELECT feature_json FROM gis_snapshot_features WHERE run_id=2')->fetchColumn();
$r=GisReview::data($pdo,2,[-85,40,-84,41]);check(count($r['geojson']['features'])===1,'Viewport feature');$f=$r['geojson']['features'][0];check($f['id']===34,'Stable identity');check($f['properties']['NAME']==='Imported name'&&$f['review']['primary']==='Actual township','Separate original and local name');check($f['geometry']===$feature['geometry'],'Geometry unchanged');
check(count(GisReview::data($pdo,2,[-83,40,-82,41])['geojson']['features'])===0,'Viewport excludes offscreen');check(count(GisReview::data($pdo,2,[-83,40,-82,41],34)['geojson']['features'])===1,'Find exact record outside viewport');
check(GisReview::snapshot($pdo,1)['state']==='review','Review candidate allowed');denied(fn()=>GisReview::snapshot($pdo,3),404);denied(fn()=>GisReview::snapshot($pdo,4),404);denied(fn()=>GisReview::data($pdo,2,[-85,40,-84,41],99),404);denied(fn()=>GisReview::data($pdo,2,[1,2,0,3]),422);denied(fn()=>GisReview::data($pdo,2,[NAN,40,-84,41]),422);
for($i=35;$i<536;$i++)$insert->execute([2,$i,json_encode($feature),-84.5,40.5,-84.4,40.6]);$r=GisReview::data($pdo,2,[-85,40,-84,41]);check(count($r['geojson']['features'])===500&&$r['truncated'],'Bounded viewport');
$pdo->exec('UPDATE gis_snapshot_features SET min_longitude=NULL WHERE run_id=1');denied(fn()=>GisReview::data($pdo,1,[-85,40,-84,41]),409);check($pdo->query('SELECT feature_json FROM gis_snapshot_features WHERE run_id=2 AND object_id=34')->fetchColumn()===$before,'Read-only preview');
echo "GIS review: $checks checks passed.\n";
}
