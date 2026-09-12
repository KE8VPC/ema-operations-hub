<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\Config; use App\Core\Database; use App\Core\ModuleRegistry; use App\Core\SessionRegistry;
if(Config::get('db.host')!=='127.0.0.1'||(int)Config::get('db.port')!==33317||!str_starts_with((string)Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Only disposable local database targets allowed.');
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
$pdo=Database::connection();
$initialCount=(int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$_SESSION=['_csrf'=>'smoke'];
$valid=['_csrf'=>'smoke','db_host'=>'127.0.0.1','db_port'=>33317,'db_name'=>Config::get('db.name'),'db_user'=>'root','db_password'=>'','timezone'=>Config::get('app.timezone'),'base_url'=>Config::get('app.base_url'),'base_path'=>Config::get('app.base_path'),'admin_name'=>'Disposable','admin_email'=>'test@example.invalid','admin_password'=>bin2hex(random_bytes(24)),'organization_name'=>'Disposable'];
$install=new ReflectionMethod(App\Controllers\InstallerController::class,'install');
$results=[];
foreach([
 ['csrf',['_csrf'=>'bad'],419],
 ['invalid timezone',['timezone'=>'not-a-zone'],422],
 ['mismatched path',['base_path'=>'/wrong'],422],
 ['nonempty database',[],null],
] as [$label,$changes,$status]){
    $_POST=array_replace($valid,$changes);$rejected=false;
    try{$install->invoke(new App\Controllers\InstallerController());}
    catch(App\Core\HttpException $e){$rejected=$e->status===$status;}
    catch(RuntimeException $e){$rejected=$status===null&&str_contains($e->getMessage(),'empty database');}
    if(!$rejected)throw new RuntimeException('Failed installer rejection: '.$label);
    $results[]='PASS installer rejects '.$label;
}
if((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()!==$initialCount)throw new RuntimeException('Rejected installer altered users');
Config::load();
session_id('disposable-pager-settings');
$_SESSION=['_csrf'=>'smoke','user_id'=>1];
SessionRegistry::register(1);
ModuleRegistry::boot();
$password=bin2hex(random_bytes(24));
$pdo->prepare('UPDATE users SET password_hash=? WHERE id=1')->execute([password_hash($password,PASSWORD_DEFAULT)]);
$audio=sys_get_temp_dir().'/ema-empty-audio-'.bin2hex(random_bytes(6));mkdir($audio,0700);
$_POST=['_csrf'=>'smoke','current_password'=>$password,'enabled'=>'1','audio_path'=>$audio,'minimum_file_age_seconds'=>60,'scan_limit'=>100,'source_display_name'=>'Disposable recorder','source_identifier'=>'disposable','source_timezone'=>Config::get('app.timezone'),'retention_policy'=>'disabled','reconcile_interval_hours'=>24];
register_shutdown_function(static function()use($pdo,$results,$audio):void{
    $jobs=$pdo->query("SELECT job_key,is_enabled FROM scheduled_jobs WHERE job_key LIKE 'pager_audio_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
    $ok=(int)$jobs['pager_audio_scan']===1&&(int)$jobs['pager_audio_reconcile']===1&&(int)$jobs['pager_audio_purge']===0;
    if(!$ok){fwrite(STDERR,"FAIL configured pager job states\n");exit(1);}
    $run=App\Core\Scheduler::run('pager_audio_scan','manual',1);
    if($run['status']!=='success'||($run['result']['scanned']??-1)!==0){fwrite(STDERR,"FAIL manual empty-folder scan\n");exit(1);}
    echo implode("\n",$results)."\nPASS explicit settings save enables scan, leaves retention disabled\nPASS manual empty-folder scan\n";
    $pdo->exec('UPDATE scheduled_jobs SET is_enabled=0');
    $pdo->exec("UPDATE pager_audio_settings SET enabled=0,audio_path=''");
    rmdir($audio); // Only the uniquely created, empty test directory.
});
(new Plugins\PagerAudio\Controllers\PagerAudioController())->saveSettings();
