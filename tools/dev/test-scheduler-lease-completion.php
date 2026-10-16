<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class ModuleRegistry {public static function boot():void{}}
 final class ErrorHandler {public static function log(...$args):void{}}
 final class BackupVault {
  public static bool $replace=false,$fail=false;public static int $calls=0;
  public static function tick():array{self::$calls++;if(self::$replace)Database::connection()->exec("UPDATE scheduled_jobs SET lease_token='successor',lease_expires_at='2099-01-01',last_result='Successor owns job' WHERE job_key='core_weekly_backup'");if(self::$fail)throw new \RuntimeException('Fixture failure');return ['message'=>'Fixture complete','scanned'=>0,'errors'=>0];}
 }
}
namespace {
 use App\Core\{BackupVault,Database,Scheduler};
 require dirname(__DIR__,2).'/app/Core/Scheduler.php';
 final class FixturePdo extends \Pdo\Sqlite {
  public function prepare(string $sql,array $options=[]):\PDOStatement|false{
   $sql=str_replace(['DATE_ADD(NOW(),INTERVAL 10 MINUTE)','DATE_ADD(NOW(),INTERVAL ? SECOND)','DATE_ADD(NOW(),INTERVAL LEAST(3600,GREATEST(60,interval_seconds)) SECOND)','NOW()','IF('],["datetime('now','+10 minutes')","datetime('now','+' || ? || ' seconds')","datetime('now','+' || MIN(3600,MAX(60,interval_seconds)) || ' seconds')","datetime('now')",'IIF('],$sql);
   return parent::prepare($sql,$options);
  }
 }
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE scheduled_jobs(job_key TEXT PRIMARY KEY,is_enabled INT,interval_seconds INT,lease_token TEXT,lease_expires_at TEXT,last_started_at TEXT,updated_at TEXT,next_run_at TEXT,last_completed_at TEXT,last_success_at TEXT,last_result TEXT,consecutive_failures INT);CREATE TABLE scheduled_job_runs(id INTEGER PRIMARY KEY,job_key TEXT,trigger_source TEXT,started_by INT,started_at TEXT,status TEXT,completed_at TEXT,result_summary TEXT,result_data TEXT,runtime_ms INT)');
 $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
 foreach([false,true] as $replace)foreach([false,true] as $fail){
  $pdo->exec("DELETE FROM scheduled_jobs;DELETE FROM scheduled_job_runs;INSERT INTO scheduled_jobs(job_key,is_enabled,interval_seconds,consecutive_failures) VALUES('core_weekly_backup',1,300,0)");BackupVault::$replace=$replace;BackupVault::$fail=$fail;
  $result=Scheduler::run('core_weekly_backup','cron',null);$row=$pdo->query('SELECT * FROM scheduled_jobs')->fetch();
  $check($result['status']===($fail?'failed':'success'),'Worker result correct');$check($pdo->query('SELECT status FROM scheduled_job_runs')->fetchColumn()===($fail?'failed':'success'),'Own run records completion');
  if($replace){$check($row['lease_token']==='successor'&&$row['lease_expires_at']==='2099-01-01','Old worker cannot clear successor lease');$check($row['last_result']==='Successor owns job'&&$row['next_run_at']===null&&(int)$row['consecutive_failures']===0,'Old worker cannot overwrite successor job status');}
  else{$check($row['lease_token']===null&&$row['lease_expires_at']===null,'Owner releases own lease');$check($row['next_run_at']!==null&&(int)$row['consecutive_failures']===($fail?1:0),'Owner schedules next run and failure count');}
 }
 foreach(["is_enabled=0,lease_token=NULL,lease_expires_at=NULL","is_enabled=1,lease_token='other',lease_expires_at='2099-01-01'"] as $state){$pdo->exec('UPDATE scheduled_jobs SET '.$state);$before=BackupVault::$calls;$result=Scheduler::run('core_weekly_backup','cron',null);$check($result['status']==='busy'&&BackupVault::$calls===$before,'Disabled or leased job does not execute');}
 echo "$n scheduler lease completion checks passed (real scheduler; SQLite date/IF dialect adapter; successor takeover simulated, no concurrent workers or real backup).\n";
}
