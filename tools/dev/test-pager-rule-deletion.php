<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,PagerRuleDeletion,OrganizationDeletion,HttpException,ModuleRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();(new ReflectionProperty(Auth::class,'user'))->setValue(null,$pdo->query('SELECT * FROM users WHERE id=1')->fetch());
$tag=bin2hex(random_bytes(6));$org=0;$rule=0;$schedule=0;
$originalModule=$pdo->query("SELECT is_enabled FROM modules WHERE module_id='pager-audio'")->fetchColumn();
try{
    $pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,'Other',1,NOW(),NOW())")->execute(['Pager deletion fixture',$tag]);$org=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO pager_mp3_rules(filename_key,display_name,organization_id,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,1,1,NOW(),NOW())")->execute([$tag,'Disposable rule',$org]);$rule=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO pager_ignore_schedules(name,day_of_week,start_time,end_time,schedule_action,applies_to_all,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,6,'12:00','12:01','ignore',0,1,1,1,NOW(),NOW())")->execute([$tag]);$schedule=(int)$pdo->lastInsertId();
    $pdo->prepare('INSERT INTO pager_ignore_schedule_rules(schedule_id,pager_rule_id) VALUES(?,?)')->execute([$schedule,$rule]);
    if(!OrganizationDeletion::preview($org)['blocked']||count(OrganizationDeletion::preview($org)['pagerRules'])!==1)throw new RuntimeException('Organization resolution links missing');
    $pdo->exec("UPDATE modules SET is_enabled=0 WHERE module_id='pager-audio'");(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
    foreach([fn()=>PagerRuleDeletion::preview($rule),fn()=>PagerRuleDeletion::delete($rule,'DELETE'),fn()=>(new App\Controllers\PagerConfigController())->deleteRule(),fn()=>(new App\Controllers\PagerConfigController())->saveRule(),fn()=>(new App\Controllers\PagerConfigController())->saveSchedule()] as $action){try{$action();throw new RuntimeException('Disabled module administration accepted');}catch(HttpException $e){if($e->status!==409)throw $e;}}
    if(!(bool)$pdo->query("SELECT id FROM pager_mp3_rules WHERE id=$rule")->fetchColumn())throw new RuntimeException('Disabled attempt mutated rule');
    $pdo->exec("UPDATE modules SET is_enabled=1 WHERE module_id='pager-audio'");(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
    try{PagerRuleDeletion::delete($rule,'');throw new RuntimeException('Missing confirmation accepted');}catch(HttpException $e){if($e->status!==422)throw $e;}
    PagerRuleDeletion::delete($rule,'DELETE');
    if((int)$pdo->query("SELECT is_active FROM pager_ignore_schedules WHERE id=$schedule")->fetchColumn()!==0)throw new RuntimeException('Empty schedule stayed active');
    if(OrganizationDeletion::preview($org)['blocked'])throw new RuntimeException('Rule still blocks organization');
    OrganizationDeletion::delete($org,'DELETE');echo "PASS organization blocker exposed; disabled preview/delete/save/schedule blocked; no disabled mutations; active rule deletion; confirmation required; empty schedule paused; organization removed\n";
}finally{if($rule)$pdo->prepare('DELETE FROM pager_mp3_rules WHERE id=?')->execute([$rule]);if($schedule)$pdo->prepare('DELETE FROM pager_ignore_schedules WHERE id=?')->execute([$schedule]);if($org)$pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([$org]);$pdo->prepare("UPDATE modules SET is_enabled=? WHERE module_id='pager-audio'")->execute([$originalModule]);(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);}
