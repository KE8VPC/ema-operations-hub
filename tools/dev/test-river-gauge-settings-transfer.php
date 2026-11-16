<?php
declare(strict_types=1);

use App\Core\{Config, ConfigurationBackup, Database, ModuleRegistry, Settings, SingleAgencyMode};
use Modules\RiverGauges\SettingsTransfer;

require $argv[1].'/app/bootstrap.php';
$target = Database::connection();
$sourceConfig = require $argv[2].'/config/app.php';
$sourceDb = $sourceConfig['db'];
$legacyDb = isset($argv[3]) ? (require $argv[3].'/config/app.php')['db'] : null;
foreach (array_filter([Config::get('db'), $sourceDb, $legacyDb]) as $db) {
    if ($db['host'] !== '127.0.0.1' || (int)$db['port'] !== 33317 || !str_starts_with($db['name'], 'ema_smoke_gaugetransfer_')) {
        throw new RuntimeException('Use disposable local gauge transfer databases.');
    }
}
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR,$error->getMessage().PHP_EOL);
    exit(1);
});
$source = new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$sourceDb['name'].';charset=utf8mb4','root','',
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$legacy = $legacyDb ? new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$legacyDb['name'].';charset=utf8mb4','root','',
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]) : null;
$count = 0;
function check(bool $result, string $message): void
{
    global $count;
    if (!$result) throw new RuntimeException($message);
    $count++;
}
foreach (array_filter([$source,$target,$legacy]) as $pdo) {
    Database::useConnection($pdo);
    $pdo->exec("INSERT INTO organizations(id,name,slug,created_at,updated_at) VALUES(1,'Gauge agency','gauge-fixture',NOW(),NOW())");
    Settings::set(SingleAgencyMode::KEY,'1',1);
}
Database::useConnection($source);
$source->exec("INSERT INTO organizations(id,name,slug,created_at,updated_at) VALUES(2,'Outside agency','outside-fixture',NOW(),NOW());
    INSERT INTO river_gauge_stations(id,organization_id,name,usgs_id,reference_description,created_at)
    VALUES(8,1,'Main Gauge','USGS-01234567','Gauge reference',NOW()),(9,2,'Outside Gauge',NULL,'Private reference',NOW());
    INSERT INTO river_gauge_alert_rules(id,station_id,name,severity,direction,parameter_code,series_id,unit,threshold_value,stale_minutes,updated_at)
    VALUES(6,8,'High stage','warning','above','00065','series-a','ft','12.25',120,NOW()),
          (7,9,'Outside alert','warning','above','00065','','ft','10',120,NOW());
    INSERT INTO river_gauge_alert_actions(rule_id,email_enabled,configured_by) VALUES(6,1,1);
    INSERT INTO river_gauge_alert_recipients(rule_id,email) VALUES(6,'fixture@example.invalid')");
$source->exec("INSERT INTO cocorahs_stations
    (station_number,station_name,state_code,county_code,is_monitored,latest_observed_at,last_discovered_at)
    VALUES ('OH-AZ-1','Selected CoCoRaHS station','OH','AZ',1,NOW(),NOW()),
           ('OH-AZ-2','Destination already knows this station','OH','AZ',0,NULL,NOW()),
           ('OH-AZ-3','Unselected station','OH','AZ',0,NULL,NOW()),
           ('OH-AZ-4','Outside agency station','OH','AZ',0,NULL,NOW());
    INSERT INTO weather_station_selections(organization_id,station_number,updated_at)
    VALUES(1,'OH-AZ-1',NOW()),(1,'OH-AZ-2',NOW()),(2,'OH-AZ-4',NOW())");
App\Core\WeatherPreferences::save(1,'cocorahs',['state'=>'OH','counties'=>'AZ','checks_enabled'=>true],1);
$profiles='[{"name":"Local receiver","format":"tone-sentry","receiver":"EMA-1","enabled":1}]';
Settings::set('pager_audio.filename_profiles.v1',$profiles,1);
Settings::set('hazmat.sections.safety-references.enabled','0',1);
Settings::set('weather.cocorahs.region_cursor','17',1);
ModuleRegistry::boot();
$package = ConfigurationBackup::export($source,1,false);
check(count($package['tables']['river_gauge_stations'])===1 && count($package['tables']['river_gauge_alert_rules'])===1, 'Configuration backup exports only local gauge settings.');
check(!isset($package['tables']['river_gauge_alert_actions'])&&!isset($package['tables']['river_gauge_alert_recipients']), 'Configuration export omits notification actions and addresses.');
check(count($package['tables']['cocorahs_stations'])===2
    && count($package['tables']['weather_station_selections'])===2
    && !array_diff(array_column($package['tables']['cocorahs_stations'],'station_number'),['OH-AZ-1','OH-AZ-2'])
    && !array_intersect(array_keys($package['tables']['cocorahs_stations'][0]),['latest_observed_at','is_monitored'])
    && !isset($package['tables']['cocorahs_observations']), 'Backup carries only the configured agency’s selected station metadata.');
check(($package['settings']['pager_audio.filename_profiles.v1']??null)===$profiles
    && ($package['settings']['hazmat.sections.safety-references.enabled']??null)==='0'
    && !isset($package['settings']['weather.cocorahs.region_cursor']), 'Backup carries plugin profiles and HazMat choices, excluding polling cursors.');
$package=ConfigurationBackup::open(ConfigurationBackup::seal($package,'disposable-fixture-password'),'disposable-fixture-password');
$before = SettingsTransfer::export($source,1);
check(count($before['stations'])===1 && count($before['stations'][0]['alerts'])===1 && !isset($before['stations'][0]['id']), 'Gauge-only export omits legacy IDs and outside gauges.');
$source->exec("INSERT INTO river_gauge_stations(organization_id,name,reference_description,created_at) VALUES(1,'Local gauge','Local datum',NOW())");
$source->exec("INSERT INTO river_gauge_alert_rules(station_id,name,severity,direction,parameter_code,unit,threshold_value,stale_minutes,updated_at)
    VALUES(LAST_INSERT_ID(),'Local threshold','advisory','above','00065','ft','3.5',120,NOW())");
$portable = SettingsTransfer::export($source,1);
Database::useConnection($target);
$target->exec("INSERT INTO cocorahs_stations(station_number,station_name,state_code,county_code,last_discovered_at)
    VALUES ('OH-AZ-2','Existing local name','OH','AZ',NOW()),('OH-AZ-5','Independent local discovery','OH','AZ',NOW())");
$preview = ConfigurationBackup::preview($target,$package);
check($preview['errors']===[] && $preview['cocorahs_missing_stations']===0, 'Fresh configuration preview includes complete gauge and CoCoRaHS sections: '.implode(' ', $preview['errors']));
ConfigurationBackup::restore($target,$package,1,1);
check((int)$target->query('SELECT COUNT(*) FROM cocorahs_stations s JOIN weather_station_selections ws USING(station_number) WHERE ws.organization_id=1')->fetchColumn()===2
    && $target->query("SELECT latest_observed_at FROM cocorahs_stations WHERE station_number='OH-AZ-1'")->fetchColumn()===null
    && $target->query("SELECT station_name FROM cocorahs_stations WHERE station_number='OH-AZ-2'")->fetchColumn()==='Existing local name'
    && (int)$target->query('SELECT COUNT(*) FROM cocorahs_stations')->fetchColumn()===3, 'Restored selections resolve immediately and preserve independent destination discovery.');
check(Settings::get('pager_audio.filename_profiles.v1','')===$profiles
    && Settings::get('hazmat.sections.safety-references.enabled','1')==='0'
    && (int)$target->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='cocorahs_daily_poll'")->fetchColumn()===0, 'Restore imports profiles and section flags and leaves CoCoRaHS polling off.');
check((string)$target->query('SELECT threshold_value FROM river_gauge_alert_rules WHERE station_id=8')->fetchColumn()==='12.25', 'Full restore keeps original gauge identifiers and thresholds.');
$added = SettingsTransfer::import($target,1,$portable);
check($added===['gauges'=>1,'thresholds'=>1,'existing'=>1], 'After full restore a gauge-only import adds missing gauges and thresholds.');
check(SettingsTransfer::import($target,1,$portable)===['gauges'=>0,'thresholds'=>0,'existing'=>2], 'Repeating the same import does not add duplicates.');
check((int)$target->query('SELECT COUNT(*) FROM river_gauge_alert_recipients')->fetchColumn()===0
    && (int)$target->query('SELECT COUNT(*) FROM river_gauge_alert_actions')->fetchColumn()===0
    && (int)$target->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='river_gauge_poll'")->fetchColumn()===0, 'Transfer never starts polling or imports alert actions.');
check($target->query('SELECT name FROM river_gauge_stations WHERE id=8')->fetchColumn()==='Main Gauge', 'Existing gauge unchanged.');
$bad = $portable;
$bad['stations'][0]['alerts'][0]['threshold_value']='bogus';
try {
    SettingsTransfer::import($target,1,$bad);
    throw new RuntimeException('Invalid threshold accepted.');
} catch (App\Core\HttpException $error) {
    check($error->status===422 && (int)$target->query('SELECT COUNT(*) FROM river_gauge_stations')->fetchColumn()===2, 'Invalid import leaves existing data intact.');
}
if($legacy){
    Database::useConnection($legacy);
    $olderBackup=$package;
    unset($olderBackup['tables']['cocorahs_stations']);
    $olderBackup['settings']['weather.cocorahs.region_cursor']='17';
    $preview=ConfigurationBackup::preview($legacy,$olderBackup);
    check($preview['errors']===[] && $preview['cocorahs_missing_stations']===2, 'Older backups warn about missing station details without blocking restore.');
    ConfigurationBackup::restore($legacy,$olderBackup,1,1);
    check((int)$legacy->query('SELECT COUNT(*) FROM weather_station_selections')->fetchColumn()===2
        && Settings::get('weather.cocorahs.region_cursor','0')==='0', 'Older restore keeps selections and leaves its polling cursor local.');
    $discover=new Modules\CoCoRaHS\CoCoRaHSImporter();
    $discover->discover([['station'=>'OH-AZ-1','name'=>'Provider rediscovery','local'=>'2026-11-15 07:00:00']], 'OH', 'AZ');
    check((int)$legacy->query('SELECT COUNT(*) FROM cocorahs_stations JOIN weather_station_selections USING(station_number) WHERE organization_id=1')->fetchColumn()===1,
        'Standalone CoCoRaHS rediscovery resolves a restored selection without applying restore again.');
}
echo "PASS $count native configuration and module-settings transfer checks.\n";
