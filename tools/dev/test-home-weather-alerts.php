<?php
declare(strict_types=1);
namespace App\Core {
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class Auth {public static bool $allowed=true;public static function can(string $permission):bool{return self::$allowed;}public static function isSystemAdmin():bool{return false;}}
 class Settings {public static array $values=[];public static function get(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}
 class Url {public static function to(string $path):string{return '/ema/'.$path;}}
 class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}public static function dateTime(?string $value):string{return (string)$value;}public static function incidentLabel(string $number,string $name):string{return $name;}}
}
namespace {
 $root=dirname(__DIR__,2);require $root.'/modules/weather-alerts/src/DashboardAlertFeed.php';
 $count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
 $pdo=new \PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,\PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC,\PDO::ATTR_EMULATE_PREPARES=>false]);
 $db='ema_home_weather_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$db.'`');$pdo->exec('USE `'.$db.'`');\App\Core\Database::$pdo=$pdo;
 try{
  $pdo->exec('CREATE TABLE scheduled_jobs(job_key VARCHAR(100) PRIMARY KEY,interval_seconds INT NOT NULL)');$pdo->exec("INSERT INTO scheduled_jobs VALUES('weather_alert_poll',300)");
  $pdo->exec('CREATE TABLE changelog_releases(version VARCHAR(40) PRIMARY KEY,title TEXT,summary TEXT,status VARCHAR(30),release_date DATE,additions TEXT,improvements TEXT,fixes TEXT,security_notes TEXT,is_public INT,is_pinned INT,created_at DATETIME,updated_at DATETIME)');
  $migration=file_get_contents($root.'/modules/weather-alerts/migrations/003_home_dashboard_alerts_changelog.sql');for($i=0;$i<2;$i++)foreach(array_filter(array_map('trim',explode(';',$migration))) as $statement)$pdo->exec($statement);check((int)$pdo->query('SELECT COUNT(*) FROM changelog_releases')->fetchColumn()===1,'Changelog migration is repeatable');
  $pdo->exec('CREATE TABLE weather_alerts(id BIGINT PRIMARY KEY,event_name VARCHAR(190),headline TEXT,area_description TEXT,severity VARCHAR(30),provider_status VARCHAR(30),is_active TINYINT,expires_at DATETIME NULL,ends_at DATETIME NULL,onset_at DATETIME NULL,effective_at DATETIME NULL)');
  \App\Core\Auth::$allowed=false;$feed=\Modules\WeatherAlerts\DashboardAlertFeed::current(3);check($feed['state']==='restricted'&&!$feed['can_open'],'Permission restriction exposes no alert data');
  \App\Core\Auth::$allowed=true;\App\Core\Settings::$values=['weather_alerts.enabled'=>'0'];check(\Modules\WeatherAlerts\DashboardAlertFeed::current()['state']==='unavailable','Disabled polling is explicit');
  \App\Core\Settings::$values=['weather_alerts.enabled'=>'1','weather_alerts.last_success_at'=>date('Y-m-d H:i:s',time()-3600)];check(\Modules\WeatherAlerts\DashboardAlertFeed::current()['state']==='stale','Stale data is not presented as current');
  \App\Core\Settings::$values['weather_alerts.last_success_at']=date('Y-m-d H:i:s');check(\Modules\WeatherAlerts\DashboardAlertFeed::current()['state']==='normal','Fresh empty feed distinguishes no alerts');
  $insert=$pdo->prepare('INSERT INTO weather_alerts VALUES(?,?,?,?,?,?,?,?,?,?,?)');
  foreach([
   [1,'Minor event','Minor headline','Area A','Minor','Actual',1,date('Y-m-d H:i:s',time()+86400),null,null,date('Y-m-d H:i:s')],
   [2,'Extreme event','<script>alert(1)</script>','Area B','Extreme','Actual',1,date('Y-m-d H:i:s',time()+86400),null,null,date('Y-m-d H:i:s')],
   [3,'Moderate event','Moderate headline','Area C','Moderate','Actual',1,date('Y-m-d H:i:s',time()+86400),null,null,date('Y-m-d H:i:s')],
   [4,'Severe event','Severe headline','Area D','Severe','Actual',1,date('Y-m-d H:i:s',time()+86400),null,null,date('Y-m-d H:i:s')],
   [5,'Test event','Ignore test','Area E','Extreme','Test',1,date('Y-m-d H:i:s',time()+86400),null,null,date('Y-m-d H:i:s')],
   [6,'Expired event','Ignore expired','Area F','Extreme','Actual',1,date('Y-m-d H:i:s',time()-86400),null,null,date('Y-m-d H:i:s')]
  ] as $row)$insert->execute($row);
  $feed=\Modules\WeatherAlerts\DashboardAlertFeed::current(3);check($feed['state']==='active'&&$feed['count']===4&&count($feed['alerts'])===3,'Active total and three-item display cap');check($feed['highest_severity']==='Extreme'&&$feed['alerts'][0]['event_name']==='Extreme event','Severity ordering');
  $metrics=[];$recent=[];$activeEoc=null;$formalStatus=null;$weatherFeed=$feed;$weatherFeed['present']=true;$updateRequired=false;
  ob_start();require $root.'/app/Views/dashboard.php';$html=ob_get_clean();check(!str_contains($html,'<script>alert(1)</script>')&&str_contains($html,'&lt;script&gt;'),'Dashboard escapes provider text');check(str_contains($html,'/ema/weather-alerts')&&str_contains($html,'Showing the three highest-priority alerts'),'Base-path link and overflow guidance render');
 }finally{if(!preg_match('/\Aema_home_weather_[a-f0-9]{12}\z/',$db))throw new \RuntimeException('Unexpected fixture database');$pdo->exec('DROP DATABASE `'.$db.'`');}
 echo "$count Home weather checks passed. Synthetic local records only; disposable database removed.\n";
}
