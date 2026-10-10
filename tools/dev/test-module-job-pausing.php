<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Config,Database,ModuleRegistry,Scheduler};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$pdo->beginTransaction();$cache=new ReflectionProperty(ModuleRegistry::class,'manifests');
try{
    $pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id<>'help-center'");$cache->setValue(null,null);
    $pdo->exec('UPDATE scheduled_jobs SET is_enabled=1,allow_pseudo_cron=1,next_run_at=NULL,lease_token=NULL,lease_expires_at=NULL,consecutive_failures=3');
    foreach([true,false] as $pseudo){$due=Scheduler::due(10,$pseudo);foreach($due as $key)if(!in_array($key,['email_queue_delivery','core_weekly_backup'],true))throw new RuntimeException('Disabled module job selected: '.$key);}
    $before=(int)$pdo->query('SELECT COUNT(*) FROM scheduled_job_runs')->fetchColumn();
    foreach(['cron','pseudo_cron','manual'] as $source){$result=Scheduler::run('active911_alert_poll',$source,1);if($result['status']!=='skipped')throw new RuntimeException('Disabled direct run not skipped');}
    if($before!=(int)$pdo->query('SELECT COUNT(*) FROM scheduled_job_runs')->fetchColumn())throw new RuntimeException('Skipped jobs wrote history');
    if((int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1 AND consecutive_failures>0'.Scheduler::eligibilitySql())->fetchColumn()!==2)throw new RuntimeException('Disabled failures still counted');
    $health=ModuleRegistry::health(ModuleRegistry::get('active911-cad'));if($health['status']!=='disabled'||!str_contains($health['message'],'paused'))throw new RuntimeException('Missing disabled health explanation');
    $pdo->exec("UPDATE modules SET is_enabled=1 WHERE module_id='active911-cad'");$cache->setValue(null,null);
    if(!in_array('active911_alert_poll',Scheduler::due(10,false),true))throw new RuntimeException('Reactivation did not restore job eligibility');
    $pdo->exec("UPDATE scheduled_jobs SET is_enabled=0 WHERE job_key='active911_alert_poll'");
    if(in_array('active911_alert_poll',Scheduler::due(10,false),true))throw new RuntimeException('Reactivation overrode job disable setting');
    echo "PASS cron/pseudo-cron filtering; direct runs skipped; no failure records; failure notices filtered; disabled health explained; reactivation respects job preference\n";
}finally{$pdo->rollBack();$cache->setValue(null,null);}
