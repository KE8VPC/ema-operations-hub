<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Auth {public static bool $login=true,$admin=true;public static function requireLogin():void{if(!self::$login)throw new HttpException(401,'Login');}public static function realUser():array{return ['id'=>1,'password_hash'=>'test'];}public static function isSystemAdmin($id=null):bool{return self::$admin;}}
    class AgencyPreview {public static bool $active=false;public static function active():bool{return self::$active;}}
    class AgencyWorkspace {public static bool $active=false;public static function support():bool{return self::$active;}}
    class Csrf {public static bool $valid=false;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
    class Request {public static function input($k,$d=null){return $k==='run'?'synthetic':$d;}}
    class Session {public static function get($k,$d=null){return $d;}}
}
namespace {
    require dirname(__DIR__,2).'/app/Controllers/ApplicationUpdateController.php';$count=0;
    foreach(['index','check','schedule','stage','stageLocal','begin','step','cancel'] as $method)foreach(['anonymous','nonadmin','preview','support'] as $case){
        App\Core\Auth::$login=$case!=='anonymous';App\Core\Auth::$admin=$case!=='nonadmin';App\Core\AgencyPreview::$active=$case==='preview';App\Core\AgencyWorkspace::$active=$case==='support';
        try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Access was granted');}catch(App\Core\HttpException $e){if(!in_array($e->status,[401,403],true))throw $e;$count++;}
    }
    App\Core\Auth::$login=App\Core\Auth::$admin=true;App\Core\AgencyPreview::$active=App\Core\AgencyWorkspace::$active=false;
    foreach(['check','schedule','stage','stageLocal','begin','step','cancel'] as $method)try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Missing CSRF accepted');}catch(App\Core\HttpException $e){if($e->status!==419)throw $e;$count++;}
    App\Core\Csrf::$valid=true;try{(new App\Controllers\ApplicationUpdateController())->step();throw new RuntimeException('Missing run approval accepted');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    echo "PASS $count actual-controller authorization, CSRF and approval checks; services were not called.\n";
}
