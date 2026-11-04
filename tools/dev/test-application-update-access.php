<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Auth {public static bool $login=true,$admin=true;public static ?array $user=null;public static function requireLogin():void{if(!self::$login)throw new HttpException(401,'Login');}public static function realUser():array{return self::$user??['id'=>1,'password_hash'=>'test'];}public static function isSystemAdmin($id=null):bool{return self::$admin;}}
    class AgencyPreview {public static bool $active=false;public static function active():bool{return self::$active;}}
    class AgencyWorkspace {public static bool $active=false;public static function support():bool{return self::$active;}}
    class Csrf {public static bool $valid=false;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
    class Request {public static array $values=[];public static function input($k,$d=null){return self::$values[$k]??($k==='run'?'synthetic':$d);}}
    class Session {public static array $values=[];public static function get($k,$d=null){return self::$values[$k]??$d;}public static function put($k,$v){self::$values[$k]=$v;}public static function flash($k,$v){self::$values['flash:'.$k]=$v;}}
    class Passkeys {public static bool $verified=true;public static function verifiedFor($user,$recent){return self::$verified;}}
    class TwoFactor {public static function recentlyVerified($user){return false;}public static function verifyAccountStepUp($user,$code){throw new HttpException(403,'Fresh code required');}}
    class Url {public static function redirect($path){throw new \RuntimeException('fixture redirect');}}
}
namespace App\Updates {
    class Setup {public static function prepare($owner){throw new \RuntimeException('Injected storage permission error');}}
}
namespace {
    require dirname(__DIR__,2).'/app/Controllers/ApplicationUpdateController.php';$count=0;
    foreach(['index','setup','check','schedule','stage','stageLocal','begin','step','cancel'] as $method)foreach(['anonymous','nonadmin','preview','support'] as $case){
        App\Core\Auth::$login=$case!=='anonymous';App\Core\Auth::$admin=$case!=='nonadmin';App\Core\AgencyPreview::$active=$case==='preview';App\Core\AgencyWorkspace::$active=$case==='support';
        try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Access was granted');}catch(App\Core\HttpException $e){if(!in_array($e->status,[401,403],true))throw $e;$count++;}
    }
    App\Core\Auth::$login=App\Core\Auth::$admin=true;App\Core\AgencyPreview::$active=App\Core\AgencyWorkspace::$active=false;
    foreach(['setup','check','schedule','stage','stageLocal','begin','step','cancel'] as $method)try{(new App\Controllers\ApplicationUpdateController())->$method();throw new RuntimeException('Missing CSRF accepted');}catch(App\Core\HttpException $e){if($e->status!==419)throw $e;$count++;}
    App\Core\Csrf::$valid=true;try{(new App\Controllers\ApplicationUpdateController())->step();throw new RuntimeException('Missing run approval accepted');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    try{(new App\Controllers\ApplicationUpdateController())->setup();throw new RuntimeException('Setup accepted without password verification');}catch(App\Core\HttpException $e){if($e->status!==403)throw $e;$count++;}
    $controller=new App\Controllers\ApplicationUpdateController();$verify=new ReflectionMethod($controller,'verifyAdministrator');
    $user=['id'=>1,'password_hash'=>password_hash('fixture correct password',PASSWORD_DEFAULT),'two_factor_enabled'=>1];App\Core\Auth::$user=$user;App\Core\Session::$values=[];
    App\Core\Request::$values=['current_password'=>'wrong'];
    for($i=1;$i<=5;$i++){try{$verify->invoke($controller,$user);throw new RuntimeException('Wrong password accepted');}catch(App\Core\HttpException $e){if($e->status!==403||count(App\Core\Session::$values['update_password_attempts'])!==$i)throw new RuntimeException('Failure count differs');$count++;}}
    try{$verify->invoke($controller,$user);throw new RuntimeException('Missing rate limit');}catch(App\Core\HttpException $e){if($e->status!==429)throw $e;$count++;}
    App\Core\Session::$values['update_password_attempts']=array_fill(0,5,time()-901);App\Core\Request::$values=['current_password'=>'fixture correct password'];$verify->invoke($controller,$user);if(App\Core\Session::$values['update_password_attempts']!==[])throw new RuntimeException('Expired failures not cleared');$count++;
    App\Core\Session::$values['update_password_attempts']=array_fill(0,4,time());$verify->invoke($controller,$user);if(App\Core\Session::$values['update_password_attempts']!==[])throw new RuntimeException('Correct password did not clear failures');$count++;
    for($i=0;$i<6;$i++){
        try{$controller->setup();throw new RuntimeException('Expected redirect');}catch(RuntimeException $e){if($e->getMessage()!=='fixture redirect')throw $e;}
        if(App\Core\Session::$values['update_password_attempts']!==[]||(App\Core\Session::$values['flash:error']??'')!=='Injected storage permission error')throw new RuntimeException('Correct-password storage retry consumed password limit');$count++;
    }
    App\Core\Passkeys::$verified=false;try{$verify->invoke($controller,$user);throw new RuntimeException('Missing MFA accepted');}catch(App\Core\HttpException $e){if($e->status!==403||App\Core\Session::$values['update_password_attempts']!==[])throw new RuntimeException('MFA and password failure counters conflated');$count++;}
    echo "PASS $count actual-controller authorization, CSRF, password throttling and approval checks with synthetic storage failures; no real filesystem or database operations.\n";
}
