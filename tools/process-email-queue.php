<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
use App\Core\Scheduler;
$result=Scheduler::run('email_queue_delivery','cron',null);
fwrite(STDOUT,json_encode($result,JSON_UNESCAPED_SLASHES|JSON_PRETTY_PRINT).PHP_EOL);
exit(in_array($result['status']??'failed',['success','busy'],true)?0:1);
