<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $site=false,$allowed=true;public static int $org=1;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function isSystemAdmin():bool{return self::$site;}public static function user():array{return ['id'=>7,'organization_id'=>self::$org];}}
 final class AgencyWorkspace {public static bool $manage=true;public static function canManage(int $id):bool{return self::$manage;}}
 final class AgencyModules {public static bool $enabled=true;public static function forUser(string $key):bool{return self::$enabled;}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return true;}}
}
namespace {
 use App\Core\{Auth,AgencyWorkspace,AgencyModules,Database,HttpException};
 $root=dirname(__DIR__,2);foreach(['Core/HttpException','Core/Request','Controllers/AgencyGoogleController','Controllers/AgencyAutomationController'] as $file)require $root.'/app/'.$file.'.php';
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1),(3,'Inactive',0)");
 $n=0;$check=static function(bool $ok,string $label)use(&$n):void{if(!$ok)throw new RuntimeException($label);$n++;};
 foreach([new App\Controllers\AgencyGoogleController(),new App\Controllers\AgencyAutomationController()] as $controller){
  $method=new ReflectionMethod($controller,'agency');
  foreach([2,3,999] as $requested){$_GET=['organization_id'=>$requested];$_POST=['organization_id'=>$requested];$check((int)$method->invoke($controller)['id']===1,'Agency caller ignores supplied foreign organization');}
  foreach(['permission','membership','inactive','missing'] as $case){Auth::$allowed=$case!=='permission';AgencyWorkspace::$manage=$case!=='membership';Auth::$org=$case==='inactive'?3:($case==='missing'?999:1);try{$method->invoke($controller);throw new RuntimeException('Denied settings selection allowed');}catch(HttpException $e){$check($e->status===403,'Unauthorized/inactive selection denied');}}
  Auth::$allowed=true;AgencyWorkspace::$manage=true;Auth::$org=1;
 }
 $google=new ReflectionMethod(App\Controllers\AgencyGoogleController::class,'agency');$controller=new App\Controllers\AgencyGoogleController();
 AgencyModules::$enabled=false;try{$google->invoke($controller);throw new RuntimeException('Disabled export modules allowed');}catch(HttpException $e){$check($e->status===409,'Agency export module gate enforced');}AgencyModules::$enabled=true;
 Auth::$site=true;$_POST=['organization_id'=>2];$check((int)$google->invoke($controller)['id']===2,'Authorized site administrator can select agency');AgencyWorkspace::$manage=false;
 try{$google->invoke($controller);throw new RuntimeException('Site membership gate bypassed');}catch(HttpException $e){$check($e->status===403,'Site caller still passes workspace management gate');}
 echo "$n agency settings selection checks passed (real controller selectors and SQLite; identity, membership, module/storage adapters). No credentials or provider requests.\n";
}
