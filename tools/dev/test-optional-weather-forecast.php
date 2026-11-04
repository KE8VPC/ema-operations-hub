<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $permission=true;public static function requirePermission(string $p):void{if(!self::$permission)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>7];}}
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class AgencyModules {public static bool $enabled=true;public static function allows(string $m,int $id):bool{return self::$enabled;}}
 class AgencyScope {public static function ownsOrganization(int $id,string $cap='view'):bool{return $id===1;}public static function canViewRestricted(int $id):bool{return false;}public static function incidentCan(int $id,string $mode):bool{return $id===1;}public static function canManageEoc(int $id):bool{return $id===1;}}
 class ConfigurationBackup {public static function exists(\PDO $p,string $table):bool{return true;}}
 class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 class WeatherPreferences {public static function settings(int $org,string $section):array{return ['stale_minutes'=>90];}}
 class Audit {public static function log(...$args):void{}}
 class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
}
namespace {
 $root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/WeatherEvidence.php';require $root.'/app/Core/WeatherForecast.php';require $root.'/app/Core/TimeSeriesGraph.php';require $root.'/modules/wind-conditions/src/Store.php';
 require $root.'/modules/eoc-coordination/src/Core/SitrepDetails.php';class_alias(Modules\EocCoordination\Core\SitrepDetails::class,'App\Core\SitrepDetails');
 use App\Core\{Auth,AgencyModules,Database,HttpException,WeatherEvidence};use Modules\WindConditions\Store;
 class FixturePdo extends PDO {public int $forecastReads=0;public function prepare(string $q,array $options=[]):PDOStatement|false{if(str_contains($q,'FROM wind_forecasts'))$this->forecastReads++;return parent::prepare(str_replace([' ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id)',' FOR UPDATE','INSERT IGNORE INTO'],['','','INSERT OR IGNORE INTO'],$q),$options);}}
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->sqliteCreateFunction('NOW',fn()=>date('Y-m-d H:i:s'));Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,is_active INT);INSERT INTO organizations VALUES(1,1),(2,1);
 CREATE TABLE wind_stations(station_id TEXT,name TEXT,latitude REAL,longitude REAL,last_error TEXT);INSERT INTO wind_stations VALUES('KAAA','Fictional station',40,-84,NULL);
 CREATE TABLE wind_agency_stations(organization_id INT,station_id TEXT);INSERT INTO wind_agency_stations VALUES(1,'KAAA');
 CREATE TABLE wind_readings(id INTEGER PRIMARY KEY,station_id TEXT,organization_id INT,source TEXT,observed_at_utc TEXT,speed_mph REAL,gust_mph REAL,direction_degrees REAL,direction_status TEXT,temperature_c REAL,latitude REAL,longitude REAL,observer TEXT,notes TEXT);
 CREATE TABLE wind_forecasts(organization_id INTEGER PRIMARY KEY,latitude REAL,longitude REAL,payload_json TEXT,issued_at_utc TEXT,fetched_at_utc TEXT);
 CREATE TABLE weather_snapshots(id INTEGER PRIMARY KEY AUTOINCREMENT,organization_id INT,source_kind TEXT,source_id INT,title TEXT,is_restricted INT,snapshot_json TEXT,snapshot_sha256 TEXT,created_by INT,captured_at TEXT);");
 $pdo->prepare("INSERT INTO wind_readings VALUES(1,'KAAA',NULL,'NWS',?,5,8,180,'Known',20,40,-84,NULL,NULL)")->execute([gmdate('Y-m-d H:i:s')]);
 $periods=['periods'=>[['startTime'=>'2026-10-27 01:00:00','endTime'=>'2026-10-27 02:00:00','windSpeed'=>'10 mph','windDirection'=>'SW','temperature'=>20,'temperatureUnit'=>'C','shortForecast'=>'Cloudy','probabilityOfPrecipitation'=>['unitCode'=>'wmoUnit:percent','value'=>0]]]];
 $pdo->prepare('INSERT INTO wind_forecasts VALUES(1,40,-84,?,?,?)')->execute([json_encode($periods),gmdate('Y-m-d H:i:s',time()-7*3600),gmdate('Y-m-d H:i:s')]);
 $n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};$deny=static function(callable $fn,int $status)use($check):void{try{$fn();throw new RuntimeException('Expected denial');}catch(HttpException $e){$check($e->status===$status,'Expected '.$status.' got '.$e->status);}};
 $id=Store::snapshot(1,'Observations only');$original=WeatherEvidence::find($id);
 $check($pdo->forecastReads===0,'Default snapshot must not read or depend on saved forecasts');$check(!isset($original['data']['forecast']),'Forecast is excluded by default');$check(count($original['data']['rows'])===1&&$original['data']['rows'][0]['Type']==='Observed: NWS','Observed data preserved');$check(count($original['data']['graphs'])===2,'Observed speed and gust graphs preserved');
 $pdo->prepare("INSERT INTO wind_readings VALUES(2,NULL,1,'Manual',?,99,NULL,90,'Known',NULL,41,-85,'Legacy observer','Retained legacy record')")->execute([gmdate('Y-m-d H:i:s')]);
 $with=WeatherEvidence::find(Store::snapshot(1,'Forecast included',true));$check(isset($with['data']['forecast']),'Explicit choice includes forecast');$check(count($with['data']['rows'])===1,'Forecast is separate from observation rows');$check((int)$pdo->query("SELECT COUNT(*) FROM wind_readings WHERE source='Manual'")->fetchColumn()===1,'Removed manual workflow preserves legacy stored rows');$check($with['data']['forecast']['periods']===$periods['periods'],'Valid times/provider values frozen');$check(!empty($with['data']['forecast']['issued_at_utc'])&&!empty($with['data']['forecast']['fetched_at_utc']),'Issue/retrieval timestamps retained');$check($with['data']['forecast']['source_url']==='https://api.weather.gov/','Provider source retained');$check($with['data']['forecast']['stale_at_capture']===true,'Old forecast explicitly labeled at capture');
 ob_start();WeatherEvidence::render([$with]);$html=ob_get_clean();$check(str_contains($html,'Forecast — not observed conditions')&&str_contains($html,'Forecast valid time (UTC)'),'Report separates forecasts and labels times');$check(str_contains($html,'more than six hours old'),'Old forecast warning rendered');
 ob_start();WeatherEvidence::render([$original]);$without=ob_get_clean();$check(!str_contains($without,'report-forecast')&&!str_contains($without,'10 mph'),'Excluded forecast absent from reporting');
 $check($original['data']['rows'][0]['Temperature (°F)']===68,'Observed temperature converted in new snapshot');
 $check(str_contains($original['data']['rows'][0]['Location'],'KAAA'),'Snapshot identifies the original station');
 $check(str_contains($html,'68 °F')&&str_contains($html,'Cloudy')&&str_contains($html,'0%'),'Forecast temperature, conditions and confirmed zero precipitation chance render');
 $check(!empty($with['data']['forecast']['expired_at_capture'])&&str_contains($html,'periods had ended'),'Expired forecast identified at capture');
 $check(\App\Core\WeatherForecast::temperatureF(['temperature'=>['unitCode'=>'wmoUnit:degC','value'=>0]])===32.0,'QuantitativeValue temperature supported');
 $check(\App\Core\WeatherForecast::temperatureF(['temperature'=>0,'temperatureUnit'=>'F'])===0.0,'Zero Fahrenheit is not missing');
 $check(\App\Core\WeatherForecast::temperatureF(['temperature'=>20])===null,'Unknown temperature unit is not guessed');
 $check(\App\Core\WeatherForecast::precipitationChance(['probabilityOfPrecipitation'=>['value'=>null]])===null,'Missing precipitation chance is not zero');
 $check(\App\Core\WeatherForecast::precipitationChance(['probabilityOfPrecipitation'=>['unitCode'=>'unexpected','value'=>10]])===null,'Unknown precipitation unit is not guessed');
 $unknown=\App\Core\WeatherForecast::captureStatus(['issued_at_utc'=>null,'data'=>['periods'=>[['startTime'=>'2026-10-27 01:00:00']]]],time());
 $check($unknown['issue_time_unavailable']&&$unknown['stale_at_capture']===null&&$unknown['expired_at_capture']===null,'Unknown freshness/end times remain unknown');
 require $root.'/modules/wind-conditions/src/Client.php';
 $provider=['properties'=>['updateTime'=>gmdate('Y-m-d\TH:i:s\Z',time()-3600),'periods'=>[['startTime'=>gmdate('Y-m-d\TH:i:s\Z',time()+3600),'endTime'=>gmdate('Y-m-d\TH:i:s\Z',time()+7200),'windSpeed'=>'5 mph','windDirection'=>'S','temperature'=>['value'=>10,'unitCode'=>'wmoUnit:degC'],'shortForecast'=>'Light rain','probabilityOfPrecipitation'=>['value'=>60,'unitCode'=>'wmoUnit:percent']]]]];
 $parsed=\Modules\WindConditions\Client::forecastData($provider);
 $check(\App\Core\WeatherForecast::temperatureF($parsed['periods'][0])===50.0,'Parser preserves provider temperature quantity');
 $check($parsed['periods'][0]['shortForecast']==='Light rain'&&\App\Core\WeatherForecast::precipitationChance($parsed['periods'][0])===60.0,'Parser retains condition summary and precipitation chance');
 $check(isset($parsed['periods'][0]['endTime']),'Parser retains valid-through time');
 $provider['properties']['periods'][0]['endTime']=$provider['properties']['periods'][0]['startTime'];
 try{\Modules\WindConditions\Client::forecastData($provider);throw new RuntimeException('Invalid end accepted');}catch(RuntimeException $error){$check(str_contains($error->getMessage(),'end time'),'Invalid period end rejected');}
 $pdo->exec("UPDATE wind_forecasts SET payload_json='invalid-json'");$still=Store::snapshot(1,'Observations with broken forecast');$check($still>0,'Excluded corrupt forecast cannot block observations');$deny(fn()=>Store::snapshot(1,'Corrupt opted-in forecast',true),422);
 $pdo->exec("UPDATE wind_forecasts SET payload_json='{\"periods\":[\"bad row\"]}'");$deny(fn()=>Store::snapshot(1,'Invalid forecast row',true),422);
 $check(WeatherEvidence::find($id)['snapshot_json']===$original['snapshot_json'],'Original snapshot bytes unchanged');$check(WeatherEvidence::find($with['id'])['snapshot_sha256']===$with['snapshot_sha256'],'Included snapshot not changed by later provider data');
 $legacy=['version'=>1,'facts'=>[],'rows'=>[['Type'=>'Forecast (not observed)','Valid'=>'Original saved time']],'graphs'=>[]];$legacyId=WeatherEvidence::archive('wind',null,1,'Legacy evidence',$legacy);ob_start();WeatherEvidence::render([WeatherEvidence::find($legacyId)]);$oldHtml=ob_get_clean();$check(str_contains($oldHtml,'Original saved time'),'Legacy mixed-row snapshot rendering retained');
 $pdo->exec('DELETE FROM wind_forecasts');$deny(fn()=>Store::snapshot(1,'Unavailable opted-in forecast',true),422);
 $pdo->exec('DELETE FROM wind_agency_stations;DELETE FROM wind_readings');$deny(fn()=>Store::snapshot(1,'No observations'),422);
 $pdo->prepare('INSERT INTO wind_forecasts VALUES(1,40,-84,?,?,?)')->execute([json_encode($periods),gmdate('Y-m-d H:i:s'),gmdate('Y-m-d H:i:s')]);$forecastOnly=WeatherEvidence::find(Store::snapshot(1,'Explicit forecast only',true));$check(!$forecastOnly['data']['rows']&&isset($forecastOnly['data']['forecast']),'Forecast-only evidence requires explicit opt-in');
 Auth::$permission=false;$deny(fn()=>Store::snapshot(1,'Denied',true),403);Auth::$permission=true;AgencyModules::$enabled=false;$deny(fn()=>Store::snapshot(1,'Disabled',true),409);AgencyModules::$enabled=true;$deny(fn()=>Store::snapshot(2,'Foreign',true),403);
 $x=$with;$x['data']['forecast']['periods'][0]['windDirection']='<script>alert(1)</script>';$x['snapshot_json']=json_encode($x['data']);$x['snapshot_sha256']=hash('sha256',$x['snapshot_json']);ob_start();WeatherEvidence::render([$x]);$escaped=ob_get_clean();$check(str_contains($escaped,'&lt;script&gt;')&&!str_contains($escaped,'<script>'),'Forecast values escaped');
 $pdo->exec("CREATE TABLE incidents(id INT,organization_id INT,voided_at TEXT,is_restricted INT);INSERT INTO incidents VALUES(1,1,NULL,0);
 CREATE TABLE eoc_activations(id INT,organization_id INT,voided_at TEXT,is_restricted INT);INSERT INTO eoc_activations VALUES(1,1,NULL,0);
 CREATE TABLE situation_reports(id INT,organization_id INT,workflow_status TEXT,reporting_details_json TEXT,revision_number INT,updated_by INT,updated_at TEXT);INSERT INTO situation_reports VALUES(1,1,'draft','{}',1,NULL,NULL);
 CREATE TABLE situation_report_revisions(id INTEGER PRIMARY KEY,situation_report_id INT,revision_number INT,snapshot_json TEXT,snapshot_sha256 TEXT,change_reason TEXT,changed_by INT,created_at TEXT);
 CREATE TABLE weather_snapshot_links(snapshot_id INT,target_type TEXT,target_id INT,attached_by INT,attached_at TEXT,UNIQUE(snapshot_id,target_type,target_id));");
 foreach(['incident','eoc','sitrep'] as $target){
  WeatherEvidence::attach((int)$with['id'],$target,1);$attached=WeatherEvidence::forTarget($target,1);
  $check(count($attached)===1&&$attached[0]['snapshot_json']===$with['snapshot_json'],'Frozen '.$target.' evidence retains original forecast bytes');
  ob_start();WeatherEvidence::render($attached);$attachedHtml=ob_get_clean();
  $check(str_contains($attachedHtml,'Cloudy')&&str_contains($attachedHtml,'68 °F')&&str_contains($attachedHtml,'0%'),'Complete forecast renders in '.$target.' evidence');
 }
 $check((int)$pdo->query('SELECT revision_number FROM situation_reports')->fetchColumn()===2,'SITREP attachment creates a revision');
 $pdo->exec("UPDATE situation_reports SET workflow_status='approved'");$deny(fn()=>WeatherEvidence::detach((int)$with['id'],'sitrep',1),409);
 $pdo->exec("UPDATE situation_reports SET workflow_status='draft'");WeatherEvidence::detach((int)$with['id'],'sitrep',1);
 $check(WeatherEvidence::forTarget('sitrep',1)===[],'Draft removal changes only the current SITREP copy');
 $prior=json_decode($pdo->query('SELECT snapshot_json FROM situation_report_revisions WHERE revision_number=2')->fetchColumn(),true);
 $check(str_contains($prior['reporting_details_json'],$with['snapshot_sha256']),'Prior SITREP revision retains frozen evidence');
 $check(WeatherEvidence::find((int)$with['id'])['snapshot_json']===$with['snapshot_json'],'Attachment/removal leaves library bytes intact');
 echo "$n optional forecast/storage/attachment checks passed (SQLite SQL adapter; no hosted/provider traffic or MySQL lock acceptance).\n";
}
