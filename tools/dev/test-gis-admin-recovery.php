<?php
declare(strict_types=1);
namespace App\Core {
final class ModuleRegistry {public static bool $active=true; public static function requireActive(string $id):void{if(!self::$active)throw new \RuntimeException('disabled');}}
final class Auth {public static bool $admin=true;public static function isSystemAdmin():bool{return self::$admin;}}
final class HttpException extends \RuntimeException {public function __construct(int $status,string $message){parent::__construct($message,$status);}}
final class Audit {public static bool $fail=false;public static function log(...$args):void{if(self::$fail)throw new \RuntimeException('audit failure');}}
}
namespace {
require dirname(__DIR__,2).'/modules/operational-map/src/GisImporter.php';
use Modules\OperationalMap\GisImporter;
$pdo=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
$fixtureSchema='ema_gis_acceptance_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$fixtureSchema.'`');$pdo->exec('USE `'.$fixtureSchema.'`');
try{
$pdo->exec('CREATE TEMPORARY TABLE gis_snapshot_sources(id INT PRIMARY KEY,active_run_id INT NULL,previous_run_id INT NULL,enabled INT,next_due_at DATETIME NULL)');
$pdo->exec('CREATE TEMPORARY TABLE gis_snapshot_runs(id INT PRIMARY KEY,source_id INT,state VARCHAR(20),stored_bytes INT)');
$pdo->exec('CREATE TEMPORARY TABLE gis_snapshot_features(run_id INT,object_id INT)');
$reset=static function()use($pdo){$pdo->exec('DELETE FROM gis_snapshot_features');$pdo->exec('DELETE FROM gis_snapshot_runs');$pdo->exec('DELETE FROM gis_snapshot_sources');$pdo->exec("INSERT INTO gis_snapshot_sources VALUES(1,10,9,1,NOW()),(2,20,NULL,1,NOW())");$pdo->exec("INSERT INTO gis_snapshot_runs VALUES(10,1,'approved',100),(9,1,'approved',50),(20,2,'approved',80)");$pdo->exec('INSERT INTO gis_snapshot_features VALUES(10,1),(9,1),(20,1)');};
$checks=0;$assert=static function(bool $ok)use(&$checks){if(!$ok)throw new RuntimeException('Check '.($checks+1).' failed');$checks++;};
$blocked=static function(callable $work)use($assert){try{$work();}catch(Throwable){$assert(true);return;}$assert(false);};
$reset();$blocked(fn()=>GisImporter::removeProtectedRun($pdo,10,11,9,'bad snapshot'));$assert((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===3);
\App\Core\ModuleRegistry::$active=false;$blocked(fn()=>GisImporter::removeProtectedRun($pdo,10,10,9,'bad'));\App\Core\ModuleRegistry::$active=true;
\App\Core\Auth::$admin=false;$blocked(fn()=>GisImporter::removeProtectedRun($pdo,10,10,9,'bad'));\App\Core\Auth::$admin=true;
$blocked(fn()=>GisImporter::removeProtectedRun($pdo,10,10,9,''));
\App\Core\Audit::$fail=true;$blocked(fn()=>GisImporter::removeProtectedRun($pdo,10,10,9,'bad'));\App\Core\Audit::$fail=false;
$assert((int)$pdo->query('SELECT active_run_id FROM gis_snapshot_sources WHERE id=1')->fetchColumn()===10);$assert((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===3);
$result=GisImporter::removeProtectedRun($pdo,10,10,9,'incorrect layer');$row=$pdo->query('SELECT * FROM gis_snapshot_sources WHERE id=1')->fetch();$assert($row['active_run_id']===null);$assert((int)$row['previous_run_id']===9);$assert((int)$row['enabled']===0&&$row['next_due_at']===null);$assert($result['features']===1);$assert((int)$pdo->query('SELECT COUNT(*) FROM gis_snapshot_runs')->fetchColumn()===2);$assert((int)$pdo->query('SELECT active_run_id FROM gis_snapshot_sources WHERE id=2')->fetchColumn()===20);
$reset();GisImporter::removeProtectedRun($pdo,9,10,9,'bad rollback copy');$row=$pdo->query('SELECT * FROM gis_snapshot_sources WHERE id=1')->fetch();$assert((int)$row['active_run_id']===10&&$row['previous_run_id']===null);$assert((int)$row['enabled']===1);
$reset();$pdo->exec('UPDATE gis_snapshot_sources SET previous_run_id=10 WHERE id=1');GisImporter::removeProtectedRun($pdo,10,10,10,'duplicate pointers');$row=$pdo->query('SELECT * FROM gis_snapshot_sources WHERE id=1')->fetch();$assert($row['active_run_id']===null&&$row['previous_run_id']===null);
echo "GIS recovery: $checks checks passed (disabled/admin guards, stale pointers, reason, rollback, active withdrawal, previous deletion, unrelated source).\n";

}finally{$pdo->exec('DROP DATABASE `'.$fixtureSchema.'`');}
}

