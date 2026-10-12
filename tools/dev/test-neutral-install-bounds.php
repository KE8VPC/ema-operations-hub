<?php
declare(strict_types=1);
$p=new PDO('mysql:host=127.0.0.1;port=33317;dbname=ema_smoke_final_all_88ebdb60b8','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$p->exec('CREATE TEMPORARY TABLE app_settings(setting_key VARCHAR(190) PRIMARY KEY,setting_value TEXT,updated_by INT NULL,updated_at DATETIME)');
$root=dirname(__DIR__,2);$neutral=file_get_contents($root.'/modules/operational-map/migrations/000_neutral_traffic_bounds_defaults.sql');
$old=file_get_contents($root.'/modules/operational-map/migrations/016_ohgo_provider_foundation.sql');preg_match('/INSERT INTO app_settings\(setting_key,setting_value,updated_by,updated_at\) VALUES.*?ON DUPLICATE KEY UPDATE setting_key=VALUES\(setting_key\);/s',$old,$m);if(!$m)throw new RuntimeException('Legacy seed not found');
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Default boundary check failed');$n++;}
$get=fn()=>$p->query("SELECT setting_key,setting_value,updated_by,updated_at FROM app_settings WHERE setting_key LIKE 'mapping.ohgo.bounds_%' ORDER BY setting_key")->fetchAll();
$p->exec($neutral);$p->exec($m[0]);$r=$get();check(count($r)===2&&$r[0]['setting_value']===''&&$r[1]['setting_value']==='');check($p->query("SELECT setting_value FROM app_settings WHERE setting_key='mapping.ohgo.enabled'")->fetchColumn()==='0');
foreach([['44,-101','46,-99'],['40.55,-84.55','40.90,-83.80']] as [$sw,$ne]){
$p->exec('DELETE FROM app_settings');$q=$p->prepare("INSERT INTO app_settings VALUES(?,?,7,'2020-01-01 00:00:00')");$q->execute(['mapping.ohgo.bounds_sw',$sw]);$q->execute(['mapping.ohgo.bounds_ne',$ne]);$before=$get();$p->exec($neutral);check($get()===$before);$p->exec($neutral);check($get()===$before);
}
$p->exec('DELETE FROM app_settings');$p->prepare("INSERT INTO app_settings VALUES(?,?,7,'2020-01-01 00:00:00')")->execute(['mapping.ohgo.bounds_sw','44,-101']);$p->exec($neutral);$r=$get();check($r[0]['setting_value']===''&&$r[1]['setting_value']==='44,-101');check($r[1]['updated_at']==='2020-01-01 00:00:00');
$files=glob($root.'/modules/operational-map/migrations/*.sql');sort($files);check(basename($files[0])==='000_neutral_traffic_bounds_defaults.sql');
$controller=file_get_contents($root.'/modules/operational-map/src/Controllers/OhgoController.php');check(!str_contains($controller,'40.55,-84.55')&&!str_contains($controller,'40.90,-83.80'));
$weatherNeutral=file_get_contents($root.'/modules/weather-alerts/migrations/000_neutral_monitoring_defaults.sql');
$weatherOld=file_get_contents($root.'/modules/weather-alerts/migrations/001_weather_alert_foundation.sql');
preg_match('/INSERT INTO app_settings\(setting_key,setting_value,updated_by,updated_at\) VALUES.*?ON DUPLICATE KEY UPDATE setting_key=VALUES\(setting_key\);/s',$weatherOld,$weatherSeed);
check(isset($weatherSeed[0]));
$p->exec('DELETE FROM app_settings');$p->exec($weatherNeutral);$p->exec($weatherSeed[0]);
check($p->query("SELECT setting_value FROM app_settings WHERE setting_key='weather_alerts.area_code'")->fetchColumn()==='');
foreach(['OH','CA'] as $state){
    $p->exec('DELETE FROM app_settings');$p->prepare("INSERT INTO app_settings VALUES(?,?,7,'2020-01-01 00:00:00')")->execute(['weather_alerts.area_code',$state]);
    $before=$p->query('SELECT * FROM app_settings')->fetchAll();$p->exec($weatherNeutral);$p->exec($weatherNeutral);
    check($p->query('SELECT * FROM app_settings')->fetchAll()===$before);
}
echo "$n fresh/legacy/repeated/partial boundary and weather defaults checks passed; temporary tables only.\n";
