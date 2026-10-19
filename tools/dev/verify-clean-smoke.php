<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
session_id('disposable-clean-clock-test');
use App\Core\Database;use App\Core\Migrations;use App\Core\ModuleRegistry;use App\Core\ModuleMigrator;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$pdo=Database::connection();
check(Migrations::pending()===[],'All core migrations applied');
check((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()===1,'Exactly one admin');
check((int)$pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===0,'No agency is created during first-run setup');
check((int)$pdo->query('SELECT COUNT(*) FROM user_organizations')->fetchColumn()===0,'No agency memberships are created during first-run setup');
check((int)$pdo->query('SELECT COUNT(*) FROM agency_user_roles')->fetchColumn()===0,'No agency roles are created during first-run setup');
check((int)$pdo->query("SELECT COUNT(*) FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE r.slug='system-admin'")->fetchColumn()===1,'Setup account retains Site Administrator role');
check($pdo->query("SELECT setting_value FROM app_settings WHERE setting_key='installation.mode'")->fetchColumn()===(in_array(($argv[3]??''),['single_agency','multi_agency'],true)?$argv[3]:'multi_agency'),'Installation profile saved');
foreach(['incidents','pager_audio_files','eoc_activations'] as $table)check((int)$pdo->query('SELECT COUNT(*) FROM '.$table)->fetchColumn()===0,'No sample data in '.$table);
check((int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1')->fetchColumn()===0,'All jobs disabled');
check(App\Core\Settings::get('scheduler.pseudo_cron_enabled')==='0','Pseudo-cron disabled');
check((int)$pdo->query('SELECT enabled FROM pager_audio_settings WHERE id=1')->fetchColumn()===0,'Audio importer disabled');
ModuleRegistry::boot();
foreach(ModuleRegistry::all() as $module){if($module['id']==='developer-example')continue;check($module['enabled'],$module['id'].' activated');check(ModuleMigrator::pending($module)===[],$module['id'].' migration checksums match');$health=ModuleRegistry::health($module);check($health['status']==='healthy',$module['id'].' health: '.$health['message']);}
foreach(App\Core\Clock::checks($pdo) as [$label,$value,$ok])check($ok,$label.': '.$value);
$pdo->exec("INSERT INTO user_lifecycle_events(user_id,action,reason,actor_id,created_at) VALUES(1,'restored','Disposable clock test',1,NOW())");
$created=(string)$pdo->query('SELECT created_at FROM user_lifecycle_events ORDER BY id DESC LIMIT 1')->fetchColumn();
check(abs(strtotime($created)-time())<=2,'Lifecycle timestamp matches PHP local clock');
check(App\Core\SessionRegistry::register(1),'Session registered');
check(App\Core\SessionRegistry::valid(1),'New session not immediately expired');
$pdo->exec("UPDATE app_sessions SET last_activity_at=DATE_SUB(NOW(),INTERVAL 60 SECOND)");
check(App\Core\SessionRegistry::valid(1),'Active session retained and refreshed');
$pdo->exec("UPDATE app_sessions SET last_activity_at=DATE_SUB(NOW(),INTERVAL 3 HOUR)");
check(!App\Core\SessionRegistry::valid(1),'Idle session expired');
check(App\Core\Scheduler::due()===[],'Disabled scheduler has no due jobs');
check(App\Core\TwoFactor::available(),'Fresh encryption key supports 2FA');
$secret=bin2hex(random_bytes(16));
check(App\Core\TwoFactor::decrypt(App\Core\TwoFactor::encrypt($secret))===$secret,'2FA secret encryption round trip');
check(App\Core\Url::to('login')===rtrim((string)App\Core\Config::get('app.base_url'),'/').'/login','Configured login path preserved');
echo "PASS clean installer smoke test\n";
