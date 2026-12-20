<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';foreach(['CoCoRaHSImporter','CoCoRaHSReport','CoCoRaHSSnapshots'] as $file)require dirname(__DIR__,2).'/modules/cocorahs/src/'.$file.'.php';
set_exception_handler(static function(Throwable $error):never{fwrite(STDERR,(string)$error.PHP_EOL);exit(1);});
use App\Core\{Auth,Config,Database,HttpException,Settings};use Modules\CoCoRaHS\{CoCoRaHSImporter,CoCoRaHSReport,CoCoRaHSSnapshots};
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();Database::executeScript($pdo,file_get_contents(dirname(__DIR__,2).'/modules/cocorahs/migrations/003_reporting_snapshots.sql'));
$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);$q=$pdo->query("SELECT setting_key,setting_value FROM app_settings WHERE setting_key IN ('cocorahs.state','cocorahs.counties')");$original=$q->fetchAll(PDO::FETCH_KEY_PAIR);
$count=0;$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};$station='ZZ-REPORT-1';$id=null;$importer=new CoCoRaHSImporter();$agency=App\Core\SingleAgencyMode::organizationId();if($agency<1)throw new RuntimeException('Configure the disposable test agency first.');
try{
 Settings::set('cocorahs.state','ZZ',null);Settings::set('cocorahs.counties','REPORT',null);
 // Deterministic synthetic provider-format observations; no archived download or live service.
 $xml='<Cocorahs><DailyPrecipReports>';for($day=2;$day<=11;$day++)$xml.='<DailyPrecipReport><StationNumber>'.$station.'</StationNumber><StationName>TEST ONLY precipitation station</StationName><ObservationDate>2026-10-'.sprintf('%02d',$day).'</ObservationDate><ObservationTime>12:00 PM</ObservationTime><TotalPrecipAmt>0.02</TotalPrecipAmt></DailyPrecipReport>';$xml.='</DailyPrecipReports></Cocorahs>';$rows=CoCoRaHSImporter::parse($xml,'ZZ','REPORT');
 $importer->discover($rows,'ZZ','REPORT');App\Core\WeatherPreferences::selectStations($agency,'ZZ','REPORT',[$station]);$importer->store($rows,'ZZ','REPORT');
 $data=CoCoRaHSReport::load($station,30,'2026-10-02');$check(count($data['rows'])===10);$check(str_contains($data['graph_svg'],'<rect'));$check(str_contains($data['graph_svg'],'0.02 provider units'));
 $synthetic=$data['rows'][0];$synthetic['payload']['TotalPrecipAmt']='T';$missing=$synthetic;$missing['payload']['TotalPrecipAmt']='NA';$graph=CoCoRaHSReport::graph([$synthetic,$missing]);$check(str_contains($graph,'T</text>')&&str_contains($graph,'X</text>'));$check(!str_contains($graph,'<rect'));
 $attack=$synthetic;$attack['observed_at']='<script>alert(1)</script>';$graph=CoCoRaHSReport::graph([$attack]);$check(!str_contains($graph,'<script>'));
 foreach([['days'=>8,'date'=>''],['days'=>7,'date'=>'2026-02-31']] as $bad){try{CoCoRaHSReport::load($station,$bad['days'],$bad['date']);$check(false);}catch(HttpException $e){$check($e->status===422);}}
 $id=CoCoRaHSSnapshots::capture($data,$agency,null,'TEST ONLY frozen CoCoRaHS report');$snapshot=CoCoRaHSSnapshots::find($id);$check($snapshot['data']['graph_svg']===$data['graph_svg']);$copies=CoCoRaHSSnapshots::copySelection([$id],[],'internal',$agency);$check(count($copies)===1);
 try{CoCoRaHSSnapshots::copySelection([$id],[],'internal',99999999);$check(false);}catch(HttpException $e){$check($e->status===422);}
 $pdo->prepare('UPDATE cocorahs_snapshots SET is_restricted=1 WHERE id=?')->execute([$id]);try{CoCoRaHSSnapshots::copySelection([$id],[],'internal',$agency);$check(false);}catch(HttpException $e){$check($e->status===422);}$pdo->prepare('UPDATE cocorahs_snapshots SET is_restricted=0 WHERE id=?')->execute([$id]);
 $pdo->prepare("UPDATE cocorahs_snapshots SET snapshot_json=CONCAT(snapshot_json,' ') WHERE id=?")->execute([$id]);try{CoCoRaHSSnapshots::find($id);$check(false);}catch(HttpException $e){$check($e->status===409);}$pdo->prepare('UPDATE cocorahs_snapshots SET snapshot_json=? WHERE id=?')->execute([$snapshot['snapshot_json'],$id]);
 $importer->deleteStation($station);$check(CoCoRaHSSnapshots::find($id)['data']['rows']===$data['rows']);$check(CoCoRaHSSnapshots::copySelection([$id],$copies,'internal',$agency)[0]['data']['graph_svg']===$data['graph_svg']);
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,['id'=>99999999,'organization_id'=>99999999]);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,['cocorahs.view'=>true]);(new ReflectionProperty(Auth::class,'systemAdmin'))->setValue(null,[]);App\Core\AgencyScope::resetCaches();try{CoCoRaHSSnapshots::find($id);$check(false);}catch(HttpException $e){$check($e->status===404);}
}finally{
 (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,null);(new ReflectionProperty(Auth::class,'systemAdmin'))->setValue(null,[]);App\Core\AgencyScope::resetCaches();
 if($id)$pdo->prepare('DELETE FROM cocorahs_snapshots WHERE id=?')->execute([$id]);App\Core\WeatherPreferences::selectStations($agency,'ZZ','REPORT',[]);$importer->deleteStation($station);
 foreach(['cocorahs.state','cocorahs.counties'] as $key){if(array_key_exists($key,$original))Settings::set($key,$original[$key],null);else $pdo->prepare('DELETE FROM app_settings WHERE setting_key=?')->execute([$key]);}(new ReflectionProperty(Settings::class,'cache'))->setValue(null,null);
}
echo "CoCoRaHS station reporting: $count checks passed.\n";
