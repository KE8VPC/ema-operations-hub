<?php
declare(strict_types=1);
namespace App\Core {
 class Request {public static array $values=[];public static function input(string $key){return self::$values[$key]??null;}}
 class Audit {public static array $events=[];public static function log(...$args):void{self::$events[]=$args;}}
}
namespace {
require dirname(__DIR__,2).'/modules/operational-map/src/GisImporter.php';require dirname(__DIR__,2).'/modules/operational-map/src/Controllers/GisController.php';
class TestDatabase extends PDO {public function prepare(string $query,array $options=[]):PDOStatement|false {$query=str_replace('ON DUPLICATE KEY UPDATE primary_label=VALUES(primary_label),secondary_label=VALUES(secondary_label),updated_by=VALUES(updated_by),updated_at=NOW()','ON CONFLICT(run_id,object_id) DO UPDATE SET primary_label=excluded.primary_label,secondary_label=excluded.secondary_label,updated_by=excluded.updated_by,updated_at=NOW()',$query);return parent::prepare($query,$options);}}
$p=new TestDatabase('sqlite::memory:');$p->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$p->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);$p->sqliteCreateFunction('NOW',fn()=>'2026-10-06 20:00:00');
$p->exec('CREATE TABLE gis_snapshot_sources(id INTEGER,active_run_id INTEGER,primary_label_field TEXT,secondary_label_field TEXT);CREATE TABLE gis_snapshot_runs(id INTEGER,source_id INTEGER,state TEXT);CREATE TABLE gis_snapshot_features(run_id INTEGER,object_id INTEGER,feature_json TEXT);CREATE TABLE gis_snapshot_feature_label_overrides(run_id INTEGER,object_id INTEGER,primary_label TEXT,secondary_label TEXT,updated_by INTEGER,updated_at TEXT,UNIQUE(run_id,object_id))');
$p->exec("INSERT INTO gis_snapshot_sources VALUES(1,2,'NAME',NULL),(9,NULL,NULL,NULL);INSERT INTO gis_snapshot_runs VALUES(1,1,'review'),(2,1,'approved'),(3,1,'approved'),(4,1,'features')");
$f=json_encode(['properties'=>['NAME'=>'Original'],'geometry'=>['type'=>'Point','coordinates'=>[-84,40]]]);$q=$p->prepare('INSERT INTO gis_snapshot_features VALUES(?,?,?)');foreach([1,2,3,4] as $run)$q->execute([$run,34,$f]);
$c=new Modules\OperationalMap\Controllers\GisController();$save=new ReflectionMethod($c,'saveLabelOverride');$mapping=new ReflectionMethod($c,'saveLabels');$count=0;
function check($value,$name){global $count;if(!$value)throw new RuntimeException($name);$count++;}
function denied($fn){try{$fn();}catch(InvalidArgumentException){check(true,'Denied invalid write');return;}throw new RuntimeException('Unexpected permitted write');}
App\Core\Request::$values=['run_id'=>'2','object_id'=>'34','manual_primary_label'=>'Actual Township','manual_secondary_label'=>'Confirmed name'];$save->invoke($c,$p,7,1);$row=$p->query('SELECT * FROM gis_snapshot_feature_label_overrides')->fetch();check($row['primary_label']==='Actual Township','Approved active correction');check($p->query('SELECT feature_json FROM gis_snapshot_features WHERE run_id=2')->fetchColumn()===$f,'Original geometry/attributes preserved');
App\Core\Request::$values['manual_primary_label']='Corrected Township';$save->invoke($c,$p,7,1);$event=end(App\Core\Audit::$events);check($event[3]['before']['primary_label']==='Actual Township'&&$event[3]['after']['primary_label']==='Corrected Township','Before/after history');
App\Core\Request::$values['manual_primary_label']='';App\Core\Request::$values['manual_secondary_label']='';$save->invoke($c,$p,7,1);check((int)$p->query('SELECT COUNT(*) FROM gis_snapshot_feature_label_overrides')->fetchColumn()===0,'Remove local correction');
foreach([3,4] as $run){App\Core\Request::$values['run_id']=(string)$run;denied(fn()=>$save->invoke($c,$p,7,1));}
App\Core\Request::$values['run_id']='2';denied(fn()=>$save->invoke($c,$p,7,9));App\Core\Request::$values['object_id']='99';denied(fn()=>$save->invoke($c,$p,7,1));App\Core\Request::$values['object_id']='34';App\Core\Request::$values['manual_primary_label']=str_repeat('x',191);denied(fn()=>$save->invoke($c,$p,7,1));
App\Core\Request::$values=['run_id'=>'2','primary_label_field'=>'NAME','secondary_label_field'=>''];$mapping->invoke($c,$p,7,1);check($p->query('SELECT primary_label_field FROM gis_snapshot_sources WHERE id=1')->fetchColumn()==='NAME','Approved mapping permitted');App\Core\Request::$values['primary_label_field']='unknown';denied(fn()=>$mapping->invoke($c,$p,7,1));App\Core\Request::$values['primary_label_field']='NAME';App\Core\Request::$values['run_id']='3';denied(fn()=>$mapping->invoke($c,$p,7,1));
echo "GIS label edits: $count checks passed (SQLite adaptation of MySQL upsert).\n";
}
