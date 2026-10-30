<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class SingleAgencyMode {public static function organizationId():int{return 0;}}
    class Config {public static function installed():bool{return true;}}
    class Session {public static array $state=[];public static function start():void{}public static function get($key,$default=null){return self::$state[$key]??$default;}public static function forget($key):void{unset(self::$state[$key]);}}
    class Request {public static string $path='/dashboard';public static function path():string{return self::$path;}public static function isPost():bool{return false;}}
    class Auth {public static bool $site=false;public static function isSystemAdmin():bool{return self::$site;}public static array $user=[];public static function check():bool{return true;}public static function realUser():array{return self::$user;}}
    class Settings {public static string $policy='optional';public static function get($key,$default=''){return $key==='security.2fa.system_admin'?self::$policy:$default;}}
    class AgencyPreview {public static function guard($path):void{}}
    class AgencyWorkspace {public static function guard($path):void{}}
    class Passkeys {public static bool $verified=false;public static function verifiedFor(array $user):bool{return self::$verified;}public static function guardSession(array $user):void{}}
    class GatesPassed extends \RuntimeException{}
    class ModuleRegistry {public static function boot():void{}public static function routes($routes):never{throw new GatesPassed();}}
    class Redirect extends \RuntimeException{}
    class Url {public static function redirect($path):never{throw new Redirect($path);}}
}
namespace {
    use App\Core\{App, Auth, GatesPassed, Redirect, Request, Session, Settings};
    $root=dirname(__DIR__,2);require $root.'/app/Core/TwoFactor.php';require $root.'/app/Core/InstallationBoundary.php';require $root.'/app/Core/App.php';
    $n=0;$run=static function(string $path,string $expected)use(&$n):void{Request::$path=$path;try{App::run();throw new RuntimeException('No gate outcome');}catch(Redirect $e){$actual=$e->getMessage();}catch(GatesPassed){$actual='pass';}if($actual!==$expected)throw new RuntimeException($path.': expected '.$expected.', got '.$actual);$n++;};
    foreach(['optional','required'] as $policy){foreach([0,1] as $individual){
        Settings::$policy=$policy;Auth::$user=['id'=>7,'role_name'=>'System Administrator','two_factor_enabled'=>0,'two_factor_required'=>$individual,'two_factor_deadline'=>'2020-01-01','must_change_password'=>1];
        $run('/dashboard','account/password');$run('/account/two-factor/setup','account/password');$run('/account/password','pass');
        Auth::$user['must_change_password']=0;
        $run('/dashboard',$policy==='required'||$individual?'account/security':'pass');$run('/account/two-factor/setup','pass');
        Auth::$user['two_factor_enabled']=1;$run('/dashboard','pass');
    }}
    Session::$state=['two_factor_pending'=>['expires'=>time()+120]];$run('/account/password','two-factor/challenge');$run('/account/two-factor/setup','two-factor/challenge');
    $run('/passkeys/authenticate/options','pass');$run('/passkeys/authenticate/finish','pass');
    Session::$state=[];Auth::$user['two_factor_enabled']=0;Auth::$user['two_factor_required']=1;
    $run('/account/security','pass');$run('/account/passkeys/options','pass');$run('/account/passkeys/register','pass');
    \App\Core\Passkeys::$verified=true;$run('/dashboard','pass');\App\Core\Passkeys::$verified=false;
    Session::$state=[];\App\Core\Database::$pdo=new PDO('sqlite::memory:');\App\Core\Database::$pdo->exec('CREATE TABLE organizations(id INT);INSERT INTO organizations VALUES(1),(2)');Auth::$site=true;Auth::$user['must_change_password']=0;Auth::$user['two_factor_enabled']=1;
    $run('/dashboard','admin/installation-agency');
    foreach(['/account/password','/account/security','/account/two-factor/setup','/two-factor/challenge','/admin/updates','/admin/installation-agency'] as $allowed)$run($allowed,'pass');
    echo "$n enrollment/password routing checks passed (real App gates and TwoFactor, route dispatch intercepted before handlers).\n";
}
