<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\Config;
use App\Core\Database;
use App\Core\ModuleMigrator;
use App\Core\ModuleRegistry;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||(int)Config::get('db.port')!==33317||!str_starts_with((string)Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
check(Config::installed(),'configuration activated');
check((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()===1,'one setup administrator');
check((int)$pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===0,'no agency created during installer setup');
check((int)$pdo->query('SELECT COUNT(*) FROM user_organizations')->fetchColumn()===0,'no agency membership created during installer setup');
check((int)$pdo->query('SELECT COUNT(*) FROM agency_user_roles')->fetchColumn()===0,'no agency role created during installer setup');
$setupUser=$pdo->query('SELECT organization_id FROM users LIMIT 1')->fetchColumn();
check($setupUser===false||$setupUser===null,'setup administrator stays in platform context');
$profile=(string)$pdo->query("SELECT setting_value FROM app_settings WHERE setting_key='installation.mode'")->fetchColumn();
check($profile==='single_agency','new installer always saves single-agency mode');
check((int)$pdo->query('SELECT COUNT(*) FROM migrations')->fetchColumn()===count(glob(ROOT_PATH.'/database/migrations/*.sql')),'all core migrations accounted for');
check((int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled<>0')->fetchColumn()===0,'scheduled jobs disabled');
check($pdo->query("SELECT setting_value FROM app_settings WHERE setting_key='scheduler.pseudo_cron_enabled'")->fetchColumn()==='0','pseudo-cron disabled');
$all=($argv[2]??'')==='all';
foreach(ModuleRegistry::catalog() as $module){
    check($module['enabled']===($all||$module['core']),'module selection: '.$module['id']);
    if($module['enabled']){check(ModuleMigrator::pending($module)===[],'module migrations complete: '.$module['id']);foreach(ModuleRegistry::components($module['id']) as $component)check($component['enabled'],'selected parent enables included section: '.$component['id']);}
}
$columns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cad_provider_connections' AND COLUMN_NAME='credential_fingerprint'")->fetchColumn();
check($columns===($all?1:0),'CAD fingerprint supplied only by selected module');
if($all)check((int)$pdo->query('SELECT COUNT(*) FROM cad_events')->fetchColumn()===0,'fresh CAD intake empty');
$_SESSION=['_csrf'=>'local-retry'];
$_POST=['_csrf'=>'local-retry','db_host'=>'127.0.0.1','db_port'=>33317,'db_name'=>Config::get('db.name'),'db_user'=>'root','db_password'=>'','timezone'=>'America/New_York','base_url'=>'https://example.invalid/opshub','base_path'=>'/opshub','admin_name'=>'Retry','admin_email'=>'retry@example.invalid','admin_password'=>bin2hex(random_bytes(24)),'installation_mode'=>$profile];
$blocked=false;
try{(new ReflectionMethod(App\Controllers\InstallerController::class,'install'))->invoke(new App\Controllers\InstallerController());}
catch(App\Core\HttpException $e){$blocked=$e->status===422&&str_contains($e->getMessage(),'partial tables');}
check($blocked,'nonempty retry explains partial database without overwriting');
check((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()===1,'retry preserves administrator');
