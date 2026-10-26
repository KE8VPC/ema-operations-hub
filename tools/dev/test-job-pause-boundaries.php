<?php
declare(strict_types=1);
namespace App\Core {
 final class SingleAgencyMode {public static function enabled():bool{return false;}}
 final class Database {public static \PDO $pdo;public static int $calls=0;public static function connection():\PDO{self::$calls++;return self::$pdo;}}
 final class ModuleRegistry {public static array $active=[];public static function get(string $id):array{return ['name'=>$id];}public static function enabled():array{return self::$active;}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return true;}}
 final class AgencyModules {public static bool $allowed=true;public static function allows(string $module,int $org):bool{return self::$allowed;}}
}
namespace {
 use App\Core\{AgencyAutomation,AgencyModules,Database,ModuleRegistry,Scheduler};
 $root=dirname(__DIR__,2);require $root.'/app/Core/AgencyAutomation.php';require $root.'/app/Core/Scheduler.php';
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE agency_automation_preferences(organization_id INT,automation_key TEXT,is_enabled INT);CREATE TABLE scheduled_jobs(job_key TEXT,is_enabled INT);CREATE TABLE stations(organization_id INT)');
 $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
 $jobs=(new ReflectionClass(Scheduler::class))->getConstant('MODULE_JOBS');
 foreach($jobs as $job=>$module)foreach(['cron','pseudo_cron','manual'] as $source){Database::$calls=0;$result=Scheduler::run($job,$source,null);$check($result['status']==='skipped'&&str_contains($result['message'],'disabled')&&Database::$calls===0,'Disabled module skipped before database claim or execution');}
 foreach(['invalid',''] as $source){try{Scheduler::run('river_gauge_poll',$source,null);throw new RuntimeException('Invalid trigger accepted');}catch(InvalidArgumentException){$check(true,'Invalid trigger rejected');}}
 foreach(AgencyAutomation::ITEMS as $key=>$item){
  $pdo->prepare('INSERT INTO agency_automation_preferences VALUES(?,?,0)')->execute([1,$key]);
  AgencyAutomation::reset();$check(!AgencyAutomation::allows($key,1)&&AgencyAutomation::allows($key,2),'Agency pause isolated');
  $pdo->exec('DELETE FROM stations;INSERT INTO stations VALUES(1),(2)');$rows=$pdo->query('SELECT organization_id FROM stations s WHERE '.AgencyAutomation::sql($key,'s.organization_id'))->fetchAll(PDO::FETCH_COLUMN);$check(array_map('intval',$rows)===[2],'SQL eligibility excludes paused agency');
 }
 ModuleRegistry::$active=['river-gauges'=>true];$check(AgencyAutomation::status('river',1)==='Paused by this agency','Agency pause status accurate');AgencyModules::$allowed=false;$check(AgencyAutomation::status('river',1)==='Module off for this agency','Agency module-off status accurate');AgencyModules::$allowed=true;ModuleRegistry::$active=[];$check(AgencyAutomation::status('river',1)==='Module unavailable site-wide','Site module-off status accurate');
 foreach(['s.organization_id OR 1=1','s.organization_id;DELETE','s.organization_id--'] as $column){try{AgencyAutomation::sql('river',$column);throw new RuntimeException('Unsafe identifier accepted');}catch(LogicException){$check(true,'Unsafe SQL column rejected');}}
 echo "$n job-pause checks passed (real scheduler early gate and automation helper; SQLite; module catalog adapter). No job/provider executed.\n";
}
