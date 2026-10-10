<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\Auth;use App\Core\Config;use App\Core\Database;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$user=new ReflectionProperty(Auth::class,'user');
$user->setValue(null,Database::connection()->query('SELECT * FROM users WHERE id=1')->fetch());
if(!Auth::isSystemAdmin()||!Auth::can('test.unassigned.recovery_permission'))throw new RuntimeException('Site administrator missing full permission access');
$user->setValue(null,['id'=>2147483647,'is_active'=>1]);
if(Auth::can('test.unassigned.recovery_permission'))throw new RuntimeException('Nonadministrator gained permission');
echo "PASS site administrator granted unassigned permission; nonadministrator denied\n";
