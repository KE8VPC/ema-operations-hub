<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';require dirname(__DIR__,2).'/modules/weather-alerts/src/CoCoRaHSImporter.php';
use App\Core\{Config,Database,Settings};use Modules\WeatherAlerts\CoCoRaHSImporter;
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$q=$pdo->query("SELECT setting_key,setting_value FROM app_settings WHERE setting_key IN ('cocorahs.state','cocorahs.counties')");$original=$q->fetchAll(PDO::FETCH_KEY_PAIR);$count=0;$check=static function(bool $ok)use(&$count):void{if(!$ok)throw new RuntimeException('Check '.($count+1).' failed');$count++;};$importer=new CoCoRaHSImporter();
$row=CoCoRaHSImporter::parse(file_get_contents(dirname(__DIR__,2).'/outputs/cocorahs-observations-20261002-20261011.xml'),'OH','AZ')[0];$a=$row;$a['station']='ZZ-TEST-1';$b=$row;$b['station']='ZZ-OTHER-1';
try{
 Settings::set('cocorahs.state','ZZ',null);Settings::set('cocorahs.counties','TEST',null);
 $importer->discover([$a],'ZZ','TEST');$importer->discover([$b],'ZZ','OTHER');$importer->selectStations('ZZ','TEST',[$a['station']]);$importer->selectStations('ZZ','OTHER',[$b['station']]);
 $check(count($importer->selectedRows([$a],'ZZ','TEST'))===1);$check(count($importer->selectedRows([$b],'ZZ','OTHER'))===1);
 $merged=CoCoRaHSImporter::mergedCounties('ZZ','NEW');$check(count($merged)===3&&in_array('TEST',$merged,true)&&in_array('OTHER',$merged,true)&&in_array('NEW',$merged,true));
 $check(count(CoCoRaHSImporter::mergedCounties('ZZ',''))===2);
 $importer->selectStations('ZZ','TEST',[]);$check(count($importer->selectedRows([$a],'ZZ','TEST'))===0);$check(count($importer->selectedRows([$b],'ZZ','OTHER'))===1);
 try{$importer->selectStations('ZZ','TEST',[$b['station']]);$check(false);}catch(InvalidArgumentException){$check(true);}
 $check(count($importer->selectedRows([$b],'ZZ','OTHER'))===1);
 $importer->store([$b],'ZZ','OTHER');$importer->deleteStation($b['station']);
 foreach(['cocorahs_stations'=>'station_number','cocorahs_observations'=>'station_number'] as $table=>$column){$q=$pdo->prepare("SELECT COUNT(*) FROM $table WHERE $column=?");$q->execute([$b['station']]);$check((int)$q->fetchColumn()===0);}
 $q=$pdo->query('SELECT COUNT(*) FROM cocorahs_observation_revisions r LEFT JOIN cocorahs_observations o ON o.id=r.observation_id WHERE o.id IS NULL');$check((int)$q->fetchColumn()===0);
 $importer->discover([$b],'ZZ','OTHER');$check(count($importer->selectedRows([$b],'ZZ','OTHER'))===0);
}finally{
 foreach([$a['station'],$b['station']] as $station)$importer->deleteStation($station);
 foreach(['cocorahs.state','cocorahs.counties'] as $key){if(array_key_exists($key,$original))Settings::set($key,$original[$key],null);else $pdo->prepare('DELETE FROM app_settings WHERE setting_key=?')->execute([$key]);}
 (new ReflectionProperty(Settings::class,'cache'))->setValue(null,null);
}
echo "CoCoRaHS county persistence/deletion: $count checks passed.\n";
