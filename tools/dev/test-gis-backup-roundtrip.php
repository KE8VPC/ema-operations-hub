<?php
declare(strict_types=1);
namespace App\Core { class Audit {public static function log(...$args):void{}} }
namespace {
foreach(['GisCatalog','GisProtocol','GisImporter','GisSnapshotArchive'] as $file)require __DIR__.'/../../modules/operational-map/src/'.$file.'.php';
use Modules\OperationalMap\GisSnapshotArchive as Archive;
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);}
function database():PDO{
 $pdo=new \Pdo\Sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->createFunction('NOW',fn()=>date('Y-m-d H:i:s'));
 $pdo->exec('CREATE TABLE gis_snapshot_sources(id INTEGER PRIMARY KEY AUTOINCREMENT,catalog_key TEXT UNIQUE,display_name TEXT,service_url TEXT,schedule TEXT,enabled INTEGER,rights_confirmed_by INTEGER,rights_confirmed_at TEXT,rights_note TEXT,next_due_at TEXT,primary_label_field TEXT,secondary_label_field TEXT,active_run_id INTEGER)');
 $pdo->exec('CREATE TABLE gis_snapshot_runs(id INTEGER PRIMARY KEY AUTOINCREMENT,source_id INTEGER,state TEXT,metadata_json TEXT,ids_json TEXT,cursor_position INTEGER,stored_bytes INTEGER,created_at TEXT,completed_at TEXT)');
 $pdo->exec('CREATE TABLE gis_snapshot_features(run_id INTEGER,object_id INTEGER,feature_json TEXT,sha256 TEXT,min_longitude REAL,min_latitude REAL,max_longitude REAL,max_latitude REAL,PRIMARY KEY(run_id,object_id))');
 $pdo->exec('CREATE TABLE gis_snapshot_feature_label_overrides(run_id INTEGER,object_id INTEGER,primary_label TEXT,secondary_label TEXT,updated_by INTEGER,updated_at TEXT,PRIMARY KEY(run_id,object_id))');return $pdo;
}
$url='https://gis.auglaizecounty.org/arcgis/rest/services/Test/MapServer/0';$source=database();
$source->prepare("INSERT INTO gis_snapshot_sources(catalog_key,display_name,service_url,rights_note,primary_label_field,secondary_label_field) VALUES('roads','Roads',?,'Approved','ROAD','COUNTY')")->execute([$url]);
$source->exec("INSERT INTO gis_snapshot_runs(source_id,state,metadata_json,created_at,completed_at) VALUES(1,'approved','{}',NOW(),NOW())");
$feature=['type'=>'Feature','id'=>0,'properties'=>['source_id'=>0,'ROAD'=>'Main St','COUNTY'=>'Auglaize'],'geometry'=>['type'=>'Point','coordinates'=>[-84.4,40.5]]];$json=json_encode($feature);
$source->prepare('INSERT INTO gis_snapshot_features(run_id,object_id,feature_json) VALUES(1,0,?)')->execute([$json]);$source->exec("INSERT INTO gis_snapshot_feature_label_overrides(run_id,object_id,primary_label,secondary_label) VALUES(1,0,'0','North')");
$path=tempnam(sys_get_temp_dir(),'gis-roundtrip-');
try{
 $body='';Archive::export($source,1,function($line)use(&$body){$body.=$line;});file_put_contents($path,$body);
 $target=database();$id=Archive::restore($target,$path,7,'New permission');
 check($id===1,'Restored run ID');$row=$target->query('SELECT * FROM gis_snapshot_runs')->fetch();check($row['state']==='review'&&(int)$row['cursor_position']===1,'Restore stages complete inventory');
 $row=$target->query('SELECT * FROM gis_snapshot_sources')->fetch();check((int)$row['enabled']===0&&$row['schedule']==='manual'&&$row['primary_label_field']==='ROAD','Restored source labels and disabled polling');
 check($target->query('SELECT primary_label FROM gis_snapshot_feature_label_overrides')->fetchColumn()==='0','Zero label preserved');
 $row=$target->query('SELECT * FROM gis_snapshot_features')->fetch();check((float)$row['min_longitude']===-84.4&&json_decode($row['feature_json'],true)['properties']['ROAD']==='Main St','Geometry indexed and source fields retained');
 $before=$target->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn();$rejected=false;try{Archive::restore($target,$path,7,'Permission');}catch(Throwable){$rejected=true;}check($rejected&&$before===$target->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn(),'Duplicate restore leaves existing snapshot unchanged');
 $target=database();$target->prepare("INSERT INTO gis_snapshot_sources(catalog_key,display_name,service_url,enabled) VALUES('roads','Seeded',?,0)")->execute([$url]);Archive::restore($target,$path,7,'Permission');check((int)$target->query('SELECT COUNT(*) FROM gis_snapshot_sources')->fetchColumn()===1,'Fresh-install seeded source reused');
 file_put_contents($path,str_replace('Main St','Tampered',$body));$target=database();$rejected=false;try{Archive::restore($target,$path,7,'Permission');}catch(Throwable){$rejected=true;}check($rejected&&(int)$target->query('SELECT COUNT(*) FROM gis_snapshot_sources')->fetchColumn()===0&&(int)$target->query('SELECT COUNT(*) FROM gis_snapshot_features')->fetchColumn()===0,'Corrupt restore rolls back all data');
}finally{unlink($path);}
echo "GIS backup database round-trip checks passed (isolated SQLite fixture).\n";
}
