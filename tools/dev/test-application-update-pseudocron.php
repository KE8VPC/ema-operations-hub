<?php
declare(strict_types=1);
namespace App\Updates { final class Gate {public static bool $maintenance=true;public static function maintenance():bool{return self::$maintenance;}} }
namespace App\Core {
    final class Request {public static string $path='/login';public static function path():string{return self::$path;}}
    final class Session {public static int $calls=0;public static function get(string $key):mixed{self::$calls++;return null;}}
    final class AgencyWorkspace {public static function support():bool{return true;}}
    final class ErrorHandler {public static function log(\Throwable $error,string $context):void{throw $error;}}
}
namespace {
    if(PHP_SAPI!=='cli')exit(2);
    require dirname(__DIR__,2).'/app/Core/PseudoCron.php';
    \App\Core\PseudoCron::tick();
    if(\App\Core\Session::$calls!==0)throw new \RuntimeException('Maintenance login must not reach scheduler context.');
    \App\Updates\Gate::$maintenance=false;\App\Core\Request::$path='/admin/application-updates';
    \App\Core\PseudoCron::tick();
    if(\App\Core\Session::$calls!==0)throw new \RuntimeException('Updater page must not dispatch background work.');
    \App\Core\Request::$path='/dashboard';\App\Core\PseudoCron::tick();
    if(\App\Core\Session::$calls!==1)throw new \RuntimeException('Normal requests retain existing dispatch guards.');
    echo "PASS 3 pseudo-cron maintenance and updater-request isolation checks.\n";
}
