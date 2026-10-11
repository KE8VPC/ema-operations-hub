<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,ModuleRegistry};
use Modules\RiverGauges\Snapshots;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only');
$pdo=Database::connection();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);ModuleRegistry::activate('river-gauges',1);ModuleRegistry::boot();$n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
$pdo->beginTransaction();
try{
 $pdo->prepare('INSERT INTO river_gauge_stations(organization_id,name,reference_description,created_at) VALUES(?,?,?,NOW())')->execute([$admin['organization_id'],'Frozen graph fixture','Bridge reference']);$station=(int)$pdo->lastInsertId();
 foreach([['1','2020-01-01 00:00:00'],['2','2020-01-01 06:00:00']] as [$value,$time])$pdo->prepare("INSERT INTO river_gauge_readings(station_id,source,parameter_code,series_id,value_text,unit,observed_at,fetched_at,quality,observer_name,entered_by) VALUES(?,'Manual','00065',?,?,'ft',?,NOW(),'Reported','Fixture',1)")->execute([$station,bin2hex(random_bytes(12)),$value,$time]);
 $id=Snapshots::capture($station,null,'Historical graph','',1,true,24,'2020-01-01');$snapshot=Snapshots::find($id);$graph=$snapshot['data']['graph'];$check(count($graph['groups'])===1&&count($graph['groups'][0]['points'])===2,'Manual observations grouped into one frozen chart');
 $check(array_column($graph['groups'][0]['points'],'value')===[1.0,2.0]||array_column($graph['groups'][0]['points'],'value')===[1,2],'Original graph values');
 $old=Snapshots::capture($station,null,'Readings only','',1);$check(!isset(Snapshots::find($old)['data']['graph']),'Readings-only snapshot stays supported');
 $pdo->prepare("UPDATE river_gauge_readings SET value_text='99' WHERE station_id=?")->execute([$station]);$check(Snapshots::find($id)['data']['graph']===$graph,'Later reading changes do not alter saved chart');
 foreach([[12,'2020-01-01'],[24,'2099-01-01']] as [$hours,$date]){try{Snapshots::capture($station,null,'Invalid graph','',1,true,$hours,$date);throw new RuntimeException('Invalid graph accepted');}catch(HttpException $e){$check($e->status===422,'Invalid graph period rejected');}}
 $empty=Snapshots::capture($station,null,'Empty graph period','',1,true,24,'2019-01-01');$check(Snapshots::find($empty)['data']['graph']['groups']===[],'Empty historic period is retained accurately');
 $savedRiverSnapshots=[$snapshot];ob_start();require $argv[1].'/modules/eoc-coordination/Views/sitreps/river-snapshot-data.php';$html=ob_get_clean();$check(str_contains($html,'<polyline')&&str_contains($html,'stroke-dasharray'),'SITREP report shows dashed saved graph');
 $riverGraphsAtEnd=true;ob_start();require $argv[1].'/modules/eoc-coordination/Views/sitreps/river-snapshot-data.php';$body=ob_get_clean();$check(!str_contains($body,'<svg')&&str_contains($body,'Recorded value'),'Reading table stays in report body without chart');ob_start();require $argv[1].'/modules/eoc-coordination/Views/sitreps/river-snapshot-graphs.php';$appendix=ob_get_clean();$check(str_contains($appendix,'<polyline')&&str_contains($appendix,'break-before:page'),'Charts render in separate final print section');unset($riverGraphsAtEnd);
 $riverSnapshotOptions=[$snapshot,Snapshots::find($old)];$riverSnapshotSelected=[$id];ob_start();require $argv[1].'/modules/eoc-coordination/Views/sitreps/river-snapshot-form.php';$form=ob_get_clean();$check(str_contains($form,'<polyline')&&str_contains($form,'This snapshot was saved without a graph')&&str_contains($form,'Preview snapshot'),'SITREP selection previews frozen chart and explains legacy readings-only snapshot');
 $pdo->prepare('DELETE FROM river_gauge_stations WHERE id=?')->execute([$station]);$savedRiverSnapshots=[Snapshots::find($id)];ob_start();require $argv[1].'/modules/river-gauges/Views/snapshot-data.php';$html=ob_get_clean();$check(str_contains($html,'<polyline'),'Saved graph survives gauge deletion');
 $pdo->prepare("UPDATE modules SET is_enabled=0 WHERE module_id='river-gauges'")->execute();(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);ModuleRegistry::boot();
 ob_start();require $argv[1].'/modules/eoc-coordination/Views/sitreps/river-snapshot-data.php';$html=ob_get_clean();$check(str_contains($html,'<polyline'),'Copied graph renders with River module disabled');
 echo $n.' frozen chart capture, historical period, report and preservation checks passed.';
}finally{$pdo->rollBack();(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);ModuleRegistry::boot();}
