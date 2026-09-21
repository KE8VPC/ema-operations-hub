<?php
declare(strict_types=1);

use App\Core\Config;
use App\Core\ModuleRegistry;
use App\Core\Scheduler;

require dirname(__DIR__).'/app/bootstrap.php';

if(PHP_SAPI!=='cli'){fwrite(STDERR,"This scheduler is available through PHP CLI only.\n");exit(2);}
if(!Config::installed()){fwrite(STDERR,"Application is not installed.\n");exit(2);}

$lock=@fopen(dirname(__DIR__).'/storage/cache/scheduler-cron.lock','c');
if(!$lock){fwrite(STDERR,"The scheduler lock file could not be opened.\n");exit(2);}
if(!flock($lock,LOCK_EX|LOCK_NB)){fwrite(STDOUT,"Another scheduled-job dispatcher is already running.\n");fclose($lock);exit(0);}

try{
    ModuleRegistry::boot();
    $results=Scheduler::runDue('cron',10);
    if(!$results){fwrite(STDOUT,"No enabled scheduled jobs are due.\n");exit(0);}
    $failed=false;
    foreach($results as $job=>$result){
        $status=(string)($result['status']??'failed');
        $message=(string)($result['message']??'No result message.');
        fwrite(STDOUT,$job.": ".$status." — ".$message."\n");
        if(in_array($status,['failed','completed_with_errors'],true))$failed=true;
    }
    exit($failed?1:0);
}finally{
    flock($lock,LOCK_UN);
    fclose($lock);
}
