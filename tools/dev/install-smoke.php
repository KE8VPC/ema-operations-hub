<?php
declare(strict_types=1);
// Disposable LOCAL MySQL only. Run against a separately staged package, never a working install.
[$script,$stage,$database,$zone,$baseUrl,$basePath] = $argv;
if(!preg_match('/^ema_smoke_[a-z0-9_]+$/',$database)||is_file($stage.'/config/app.php'))throw new RuntimeException('Unsafe smoke-test target.');
$pdo=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE DATABASE `'.$database.'` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
$_SERVER['REQUEST_METHOD']='POST';$_SERVER['REQUEST_URI']=$basePath.'/install/run';$_SERVER['SCRIPT_NAME']=$basePath.'/index.php';$_SERVER['HTTP_HOST']='localhost';$_SERVER['REMOTE_ADDR']='127.0.0.1';
$_SESSION=['_csrf'=>'local-smoke-test'];
$_POST=['_csrf'=>'local-smoke-test','db_host'=>'127.0.0.1','db_port'=>33317,'db_name'=>$database,'db_user'=>'root','db_password'=>'','timezone'=>$zone,'base_url'=>$baseUrl,'base_path'=>$basePath,'admin_name'=>'Disposable Acceptance Admin','admin_email'=>'acceptance@example.invalid','admin_password'=>bin2hex(random_bytes(24)),'installation_mode'=>in_array(($argv[7]??''),['single_agency','multi_agency'],true)?$argv[7]:'single_agency'];
register_shutdown_function(static function()use($stage):void{if(!is_file($stage.'/config/app.php')){fwrite(STDERR,"FAIL: installer did not write config\n");exit(1);}});
require $stage.'/app/bootstrap.php';
if(($argv[6]??'')==='all')$_POST['extensions']=array_keys(App\Core\ModuleRegistry::catalog());
(new App\Controllers\InstallerController())->handle('/install/run');
