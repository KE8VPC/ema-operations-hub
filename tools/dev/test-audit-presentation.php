<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/Core/AuditPresentation.php';
use App\Core\AuditPresentation;
$base=['user_id'=>1,'organization_id'=>1,'ip_address'=>'192.0.2.1','user_agent'=>'test browser','details'=>'[]'];
$events=[array_merge($base,['action'=>'auth.two_factor_enabled','created_at'=>'2026-10-08 18:14:52']),array_merge($base,['action'=>'auth.two_factor_enrollment_started','created_at'=>'2026-10-08 18:14:28']),array_merge($base,['action'=>'auth.login','created_at'=>'2026-10-08 18:14:04'])];
function check(bool $ok,string $message):void{if(!$ok)throw new RuntimeException($message);echo "PASS $message\n";}
$rows=AuditPresentation::rows($events);check(count($rows)===1&&count($rows[0]['events'])===3,'requested three events grouped');check($rows[0]['label']==='Signed in and enabled two-factor authentication','plain English group label');
check(count(AuditPresentation::rows($events,false))===3,'individual view preserves each entry');
foreach(['user_id'=>2,'organization_id'=>2,'ip_address'=>'192.0.2.2','user_agent'=>'different browser','created_at'=>'2026-10-08 17:00:00','action'=>'auth.login_failed'] as $key=>$value){$changed=$events;$changed[1][$key]=$value;check(count(AuditPresentation::rows($changed))===3,'does not combine different '.$key);}
$changed=$events;$changed[]=$events[2];check(count(AuditPresentation::rows($changed))===2,'repeated login starts separate entry');
check(AuditPresentation::details('[]')===''&&AuditPresentation::details('{}')===''&&AuditPresentation::details('{"reason":"keep"}')!=='' ,'empty details hidden and meaningful details retained');
check($events[0]['details']==='[]'&&count($events)===3,'source entries unchanged');
