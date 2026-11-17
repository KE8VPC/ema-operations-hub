<?php
declare(strict_types=1);
namespace App\Core {
 class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 class AgencyModules {public static bool $active=true;public static function anyAgency(string $id):bool{return self::$active;}}
 class Settings {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 class Audit {public static array $events=[];public static function log(...$args):void{self::$events[]=$args;}}
 class ErrorHandler {public static function log(...$args):void{}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static bool $allowed=true;public static function requirePermission(string $permission):void{if(!self::$allowed)throw new HttpException(403,'Denied');}}
}
namespace {
 require dirname(__DIR__,2).'/app/Core/Clock.php';
 require dirname(__DIR__,2).'/app/Core/Database.php';
 use Modules\OperationalMap\{GisProtocol,GisImporter};
 $root=dirname(__DIR__,2);foreach(['GisCatalog','GisProtocol','GisImporter','GisOverlay'] as $file)require $root.'/modules/operational-map/src/'.$file.'.php';
 $count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
 function reject(callable $f,string $label):void{$rejected=false;try{$f();}catch(\RuntimeException|\InvalidArgumentException){$rejected=true;}check($rejected,$label);}
 check(GisProtocol::ids(['objectIds'=>[3,1,2]])===[1,2,3],'Stable numeric ID order');
 reject(fn()=>GisProtocol::ids(['objectIds'=>[1,1]]),'Reject duplicate inventory');
 reject(fn()=>GisProtocol::ids(['objectIds'=>[1],'exceededTransferLimit'=>true]),'Reject incomplete inventory');
 reject(fn()=>GisProtocol::ids(['objectIds'=>['1']]),'Reject unsupported ID types');
 check(GisProtocol::nextDue(new \DateTimeImmutable('2026-08-31 12:00:00'),'quarterly')->format('Y-m-d')==='2026-11-30','Quarterly month-end clamped');
 check(GisProtocol::nextDue(new \DateTimeImmutable('2026-08-31 12:00:00'),'semiannual')->format('Y-m-d')==='2027-02-28','Semiannual month-end clamped');
 check(GisProtocol::nextDue(new \DateTimeImmutable(),'manual')===null,'Manual schedule has no due date');
 reject(fn()=>GisProtocol::nextDue(new \DateTimeImmutable(),'daily'),'Reject unknown schedule');
 $meta=['objectIdField'=>'OBJECTID','supportedQueryFormats'=>'JSON, geoJSON','maxRecordCount'=>50,'geometryType'=>'esriGeometryPoint'];
 $mode='ok';$requests=0;$feature=static fn(int $id)=>['type'=>'Feature','properties'=>['OBJECTID'=>$id,'ROAD'=>'Main Street'],'geometry'=>['type'=>'Point','coordinates'=>[-84.2,40.5]]];
 $transport=static function($key,$query,$params)use(&$mode,&$requests,$meta,$feature){++$requests;if(!$query)return $meta;if(isset($params['returnIdsOnly']))return ['objectIds'=>[1,2]];if($mode==='fail')throw new \RuntimeException('Synthetic provider failure');$ids=array_map('intval',explode(',',$params['objectIds']));return ['type'=>'FeatureCollection','features'=>array_map($feature,$mode==='missing'?[1]:$ids)];};
 $batch=GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$feature(1)]],[1],'OBJECTID');
 check(str_contains($batch[1],'Main Street'),'Source fields retained for label review');
 reject(fn()=>GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$feature(1)]],[1,2],'OBJECTID'),'Missing batch does not advance cursor');
 $bad=$feature(1);$bad['geometry']['coordinates']=[500,40];reject(fn()=>GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$bad]],[1],'OBJECTID'),'Reject non-WGS84 coordinates');
 $pdo=new \PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,\PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC,\PDO::ATTR_EMULATE_PREPARES=>false]);
 $db='ema_gis_fixture_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$db.'`');$pdo->exec('USE `'.$db.'`');\App\Core\Database::useConnection($pdo);
 try{
  $pdo->exec('CREATE TABLE scheduled_jobs(job_key VARCHAR(100) PRIMARY KEY,display_name VARCHAR(190),interval_seconds INT,is_enabled INT,allow_pseudo_cron INT,next_run_at DATETIME,updated_at DATETIME)');
  $pdo->exec('CREATE TABLE changelog_releases(version VARCHAR(40) PRIMARY KEY,title TEXT,summary TEXT,status VARCHAR(30),release_date DATE,additions TEXT,improvements TEXT,fixes TEXT,security_notes TEXT,is_public INT,is_pinned INT,created_at DATETIME,updated_at DATETIME)');
  $sql=file_get_contents($root.'/modules/operational-map/migrations/004_progressive_gis_snapshots.sql');
  for($i=0;$i<2;$i++)\App\Core\Database::executeScript($pdo,$sql);
  $overlaySql=file_get_contents($root.'/modules/operational-map/migrations/005_gis_overlay_changelog.sql');
  for($i=0;$i<2;$i++)\App\Core\Database::executeScript($pdo,$overlaySql);
  $viewportSql=file_get_contents($root.'/modules/operational-map/migrations/008_viewport_gis_index.sql');
  for($i=0;$i<2;$i++)\App\Core\Database::executeScript($pdo,$viewportSql);
  check((int)$pdo->query('SELECT COUNT(*) FROM changelog_releases')->fetchColumn()===3,'Viewport changelog migration reruns without duplicates');
  check((int)$pdo->query('SELECT is_enabled+allow_pseudo_cron FROM scheduled_jobs')->fetchColumn()===0,'Idempotent migration and disabled job default');
  $pdo->exec("ALTER TABLE gis_snapshot_sources ADD COLUMN display_name VARCHAR(190) NOT NULL DEFAULT '', ADD COLUMN service_url VARCHAR(1000) NOT NULL DEFAULT ''");
  $pdo->exec('CREATE TABLE users(id BIGINT UNSIGNED PRIMARY KEY)');
  foreach(['039_gis_snapshot_label_mapping.sql','040_gis_snapshot_feature_label_overrides.sql'] as $migration)for($i=0;$i<2;$i++)\App\Core\Database::executeScript($pdo,file_get_contents($root.'/modules/operational-map/migrations/'.$migration));
  $pdo->exec("INSERT INTO gis_snapshot_sources(catalog_key,display_name,service_url,schedule,enabled,rights_confirmed_by,rights_confirmed_at,rights_note) VALUES('roads','Synthetic roads','https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Roads/MapServer/1','manual',1,1,NOW(),'Synthetic fixture permission')");
  $run=GisImporter::locked(fn($p)=>GisImporter::start($p,1));
  reject(fn()=>GisImporter::locked(fn($p)=>GisImporter::start($p,1)),'Duplicate active run rejected');
  $worker=new GisImporter($transport);
  $advance=static function()use($pdo,$worker){$pdo->exec('UPDATE gis_snapshot_sources SET last_request_at=NULL');$pdo->exec('UPDATE gis_snapshot_runs SET next_attempt_at=NULL');return $worker->tick();};
  \App\Core\AgencyModules::$active=false;$before=$requests;check($worker->tick()['waiting']===1&&$requests===$before,'Disabled module performs no provider request');\App\Core\AgencyModules::$active=true;
  $advance();$before=$requests;$worker->tick();check($requests===$before,'Manual repeated trigger obeys persisted throttle');
  $advance();$mode='fail';$advance();check((int)$pdo->query('SELECT attempts FROM gis_snapshot_runs')->fetchColumn()===1,'Failure saved with retry budget');
  $before=$requests;$worker->tick();check($requests===$before,'Backoff/throttle avoids immediate provider retry');
  $mode='missing';$advance();check((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_features')->fetchColumn()===0,'Incomplete page commits no partial records');
  $mode='ok';$advance();check((int)$pdo->query('SELECT cursor_position FROM gis_snapshot_runs')->fetchColumn()===2,'Successful resume stores exact batch and cursor');
  check((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_features WHERE min_longitude=-84.2 AND max_latitude=40.5')->fetchColumn()===2,'New imports store local geometry bounds');
  $advance();$advance();check($pdo->query('SELECT state FROM gis_snapshot_runs')->fetchColumn()==='review','Inventory and metadata verified before review');
  check($pdo->query('SELECT active_run_id FROM gis_snapshot_sources')->fetchColumn()===null,'Completion does not auto-publish');
  check(GisImporter::changes($pdo,$run,null)===['added'=>2,'changed'=>0,'removed'=>0],'First snapshot review counts');
  GisImporter::locked(fn($p)=>GisImporter::approve($p,$run,1));
  check((int)$pdo->query('SELECT active_run_id FROM gis_snapshot_sources')->fetchColumn()===$run,'Explicit approval selects active snapshot');
  $viewport=[-85.0,39.0,-83.0,42.0];$overlay=\Modules\OperationalMap\GisOverlay::active('roads',$viewport);
  check(count($overlay['geojson']['features'])===2&&$overlay['snapshot']['id']===$run,'Viewer returns the approved active snapshot');
  check(count(\Modules\OperationalMap\GisOverlay::active('roads',[-80,35,-79,36])['geojson']['features'])===0,'Viewport outside snapshot returns no features');
  \App\Core\Auth::$allowed=false;reject(fn()=>\Modules\OperationalMap\GisOverlay::active('roads',$viewport),'Map permission required for direct data access');\App\Core\Auth::$allowed=true;
  reject(fn()=>\Modules\OperationalMap\GisOverlay::active('unlisted',$viewport),'Unlisted layer refused');
  reject(fn()=>\Modules\OperationalMap\GisOverlay::active('parcels',$viewport),'Unapproved layer refused');
  $pdo->exec('UPDATE gis_snapshot_features SET min_longitude=NULL,min_latitude=NULL,max_longitude=NULL,max_latitude=NULL WHERE object_id=1');reject(fn()=>\Modules\OperationalMap\GisOverlay::active('roads',$viewport),'Legacy snapshot requires local map index');
  $indexed=GisImporter::indexBounds($pdo,$run,500);check($indexed['indexed']===1&&$indexed['remaining']===0,'Existing snapshot bounds index backfilled in bounded batch');
  check(count(\Modules\OperationalMap\GisOverlay::active('roads',$viewport)['geojson']['features'])===2,'Backfilled snapshot is available to viewer');
  $pdo->exec('UPDATE gis_snapshot_runs SET cursor_position=3');reject(fn()=>\Modules\OperationalMap\GisOverlay::active('roads',$viewport),'Incomplete stored snapshot refused');
  $pdo->exec('UPDATE gis_snapshot_runs SET cursor_position=2');
  reject(fn()=>GisImporter::locked(fn($p)=>GisImporter::approve($p,$run,1)),'Repeated approval rejected');
  $pdo->exec("UPDATE gis_snapshot_sources SET schedule='quarterly',next_due_at=DATE_SUB(NOW(),INTERVAL 1 DAY)");$advance();
  check((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===2,'Due schedule starts next progressive run');
  check((int)$pdo->query('SELECT active_run_id FROM gis_snapshot_sources')->fetchColumn()===$run,'New import preserves active snapshot');
  check(\Modules\OperationalMap\GisOverlay::active('roads',$viewport)['snapshot']['id']===$run,'Unfinished refresh is not exposed to map viewers');
  reject(fn()=>GisImporter::deleteObsoleteRun($pdo,$run),'Active snapshot deletion is refused');
  $newRun=(int)$pdo->query('SELECT MAX(id) FROM gis_snapshot_runs')->fetchColumn();reject(fn()=>GisImporter::deleteObsoleteRun($pdo,$newRun),'Unfinished import must be cancelled before deletion');
  $pdo->prepare("UPDATE gis_snapshot_runs SET state='cancelled' WHERE id=?")->execute([$newRun]);$deleted=GisImporter::deleteObsoleteRun($pdo,$newRun);check($deleted['source_id']===1&&(int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===1,'Cancelled obsolete snapshot is deleted without changing active snapshot');
  $pdo->exec("UPDATE gis_snapshot_sources SET enabled=0");$before=$requests;$advance();check($requests===$before,'Disabled source stops pending downloads');
  check(count(\App\Core\Audit::$events)===1,'Approval produces audit event');
 }finally{if(!preg_match('/\Aema_gis_fixture_[a-f0-9]{12}\z/',$db))throw new \RuntimeException('Unexpected fixture name');$pdo->exec('DROP DATABASE `'.$db.'`');}
 echo "$count checks passed. Synthetic network only; disposable database removed.\n";
}
