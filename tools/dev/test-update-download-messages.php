<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/Updates/DownloadDiagnostics.php';
use App\Updates\DownloadDiagnostics as D;
$n=0;
foreach([['stable',false,'GitHub · Stable'],['preview',false,'GitHub · Preview'],['stable',true,'signed bridge']] as [$channel,$bridge,$expected]){
 $original=new RuntimeException('Release download failed (HTTP 404).');
 try{D::run(static fn()=>throw $original,$channel,$bridge);throw new LogicException('Failure swallowed');}
 catch(RuntimeException $e){if(!str_contains($e->getMessage(),$expected)||$e->getPrevious()!==$original)throw $e;$n++;}
}
foreach(['Update signature verification failed.','Release download failed (HTTP 403).','Release host resolves to a nonpublic address.'] as $message){
 $original=new RuntimeException($message);
 try{D::run(static fn()=>throw $original,'stable');throw new LogicException('Failure swallowed');}
 catch(RuntimeException $e){if($e!==$original)throw new LogicException('Original failure altered');$n++;}
}
if(D::run(static fn()=>['verified'=>true],'stable')!==['verified'=>true])throw new LogicException('Success changed');$n++;
try{D::run(static fn()=>throw new RuntimeException('Expired, replayed or incompatible update feed.'),'stable');throw new LogicException('Failure swallowed');}
catch(RuntimeException $e){if(!str_contains($e->getMessage(),'Verification has stopped'))throw $e;$n++;}
echo "$n diagnostic boundary checks passed. No network or hosted writes.\n";
