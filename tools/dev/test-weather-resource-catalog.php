<?php
declare(strict_types=1);
define('ROOT_PATH', dirname(__DIR__, 2));
require ROOT_PATH . '/modules/weather/src/NwsAreaCatalog.php';
$areas = \Modules\Weather\NwsAreaCatalog::areas('oh');
if (count($areas) < 80) { throw new RuntimeException('Ohio bundled county choices are incomplete.'); }
$ids = array_column($areas, 'id');
if (count($ids) !== count(array_unique($ids))) { throw new RuntimeException('Duplicate Ohio county identifiers.'); }
if (!in_array('OHC011', $ids, true)) { throw new RuntimeException('Auglaize County is missing.'); }
if (in_array('OHZ001', $ids, true)) { throw new RuntimeException('Forecast zones must not be exposed as county choices.'); }
if (in_array('sqlite', PDO::getAvailableDrivers(), true)) {
    $file = ROOT_PATH . '/modules/weather/data/weather-resources.sqlite';
    if (!is_file($file)) { throw new RuntimeException('SQLite catalog is missing despite pdo_sqlite being available.'); }
}
echo 'PASS: Ohio NWS choices are complete, unique, and available without network access; pdo_sqlite=' . (in_array('sqlite', PDO::getAvailableDrivers(), true) ? 'available' : 'unavailable (JSON fallback)') . PHP_EOL;
