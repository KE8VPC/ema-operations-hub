<?php
declare(strict_types=1);

use App\Core\{Config, ConfigurationBackup, Database, ModuleRegistry, Settings, SingleAgencyMode};
use Modules\RiverGauges\SettingsTransfer;

require $argv[1].'/app/bootstrap.php';
$target = Database::connection();
$sourceConfig = require $argv[2].'/config/app.php';
$sourceDb = $sourceConfig['db'];
foreach ([Config::get('db'), $sourceDb] as $db) {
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
$count = 0;
function check(bool $result, string $message): void
{
    global $count;
    if (!$result) throw new RuntimeException($message);
    $count++;
}
foreach ([$source,$target] as $pdo) {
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
ModuleRegistry::boot();
$package = ConfigurationBackup::export($source,1,false);
check(count($package['tables']['river_gauge_stations'])===1 && count($package['tables']['river_gauge_alert_rules'])===1, 'Configuration backup exports only local gauge settings.');
check(!isset($package['tables']['river_gauge_alert_actions'])&&!isset($package['tables']['river_gauge_alert_recipients']), 'Configuration export omits notification actions and addresses.');
$before = SettingsTransfer::export($source,1);
check(count($before['stations'])===1 && count($before['stations'][0]['alerts'])===1 && !isset($before['stations'][0]['id']), 'Gauge-only export omits legacy IDs and outside gauges.');
$source->exec("INSERT INTO river_gauge_stations(organization_id,name,reference_description,created_at) VALUES(1,'Local gauge','Local datum',NOW())");
$source->exec("INSERT INTO river_gauge_alert_rules(station_id,name,severity,direction,parameter_code,unit,threshold_value,stale_minutes,updated_at)
    VALUES(LAST_INSERT_ID(),'Local threshold','advisory','above','00065','ft','3.5',120,NOW())");
$portable = SettingsTransfer::export($source,1);
Database::useConnection($target);
$preview = ConfigurationBackup::preview($target,$package);
check($preview['errors']===[], 'Fresh configuration preview includes the complete gauge section.');
ConfigurationBackup::restore($target,$package,1,1);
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
echo "PASS $count native configuration and gauge-settings transfer checks.\n";
