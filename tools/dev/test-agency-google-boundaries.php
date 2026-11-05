<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static array $actor=['id'=>7,'organization_id'=>1];public static bool $admin=false;public static bool $allowed=true;public static function user():array{return self::$actor;}public static function isSystemAdmin():bool{return self::$admin;}public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class AgencyWorkspace {public static bool $manage=true;public static function canManage(int $id):bool{return self::$manage;}}
 final class SingleAgencyMode {public static bool $enabled=false;public static int $organization=1;public static function enabled():bool{return self::$enabled;}public static function organizationId():int{return self::$organization;}}
 final class AgencyModules {public static bool $enabled=true;public static function forUser(string $id):bool{return self::$enabled;}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return true;}}
 final class Session {public static array $values=[];public static function get(string $k):mixed{return self::$values[$k]??null;}public static function put(string $k,mixed $v):void{self::$values[$k]=$v;}public static function forget(string $k):void{unset(self::$values[$k]);}}
 final class Request {public static function input(string $k,mixed $default=null):mixed{return $_POST[$k]??$_GET[$k]??$default;}}
 // Only callback binding is under test; encryption and provider exchange have separate tests.
 final class SecretBox {public static function decrypt(string $v,string $purpose):string{return $v;}}
 final class Url {public static function to(string $p):string{return 'https://fixture.invalid/'.$p;}}
 final class GoogleExports {public static int $calls=0;public static function call(...$args):array{self::$calls++;throw new \LogicException('fixture-exchange-reached');}}
}
namespace {
use App\Core\{Auth,Database,AgencyWorkspace,AgencyModules,Session,GoogleExports,HttpException};
require dirname(__DIR__,2).'/app/Core/HttpException.php';
require dirname(__DIR__,2).'/app/Controllers/AgencyGoogleController.php';
Database::$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
Database::$pdo->exec("CREATE TABLE organizations(id INTEGER,name TEXT,is_active INTEGER);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1);CREATE TABLE agency_google_export_settings(organization_id INTEGER,client_id TEXT,encrypted_client_secret TEXT);INSERT INTO agency_google_export_settings VALUES(1,'client-a','secret-a'),(2,'client-b','secret-b')");
$controller=new App\Controllers\AgencyGoogleController();$checks=0;
function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
function resetCase():void{Auth::$actor=['id'=>7,'organization_id'=>1];Auth::$admin=false;Auth::$allowed=true;AgencyWorkspace::$manage=true;AgencyModules::$enabled=true;GoogleExports::$calls=0;$_POST=[];$_GET=['state'=>'state-fixture','code'=>'code-fixture'];Session::$values=['agency_google_oauth'=>['state'=>'state-fixture','organization_id'=>1,'user_id'=>7,'client_id'=>'client-a','secret_hash'=>hash('sha256','secret-a'),'expires_at'=>time()+600]];}
function denied(int $status,string $label):void{global $controller;try{$controller->callback();throw new RuntimeException($label.' accepted');}catch(HttpException $e){check($e->status===$status,$label);}check(GoogleExports::$calls===0,$label.' before provider call');check(!isset(Session::$values['agency_google_oauth']),$label.' consumes state');}
resetCase();$_GET['state']='forged';denied(403,'Wrong state');
resetCase();Auth::$actor['id']=8;denied(403,'Different actor');
resetCase();Session::$values['agency_google_oauth']['expires_at']=time()-1;denied(403,'Expired request');
resetCase();Auth::$actor['organization_id']=2;denied(403,'Workspace changed');
resetCase();AgencyWorkspace::$manage=false;denied(403,'Management revoked');
resetCase();Auth::$allowed=false;denied(403,'Role permission revoked');
resetCase();AgencyModules::$enabled=false;denied(409,'Export modules disabled');
resetCase();Session::$values['agency_google_oauth']['client_id']='old-client';denied(409,'Client changed');
resetCase();Session::$values['agency_google_oauth']['secret_hash']=hash('sha256','old-secret');denied(409,'Secret changed');
resetCase();unset($_GET['code']);denied(422,'Missing code');
resetCase();$_GET['error']='access_denied';denied(422,'Provider declined');
resetCase();$_POST['organization_id']=2;
try{$controller->callback();throw new RuntimeException('Expected intercepted provider call');}catch(LogicException $e){check($e->getMessage()==='fixture-exchange-reached','Valid callback reaches exchange');}
check(GoogleExports::$calls===1,'Exactly one exchange');check($_GET['organization_id']===1&&!isset($_POST['organization_id']),'Posted agency cannot replace pending agency');check(!isset(Session::$values['agency_google_oauth']),'Valid callback consumes pending state');
GoogleExports::$calls=0;denied(403,'Callback replay');
\App\Core\SingleAgencyMode::$enabled=true;
resetCase();\App\Core\SingleAgencyMode::$organization=2;denied(403,'Configured agency changed during authorization');
resetCase();\App\Core\SingleAgencyMode::$organization=1;$_POST['organization_id']=2;
try{$controller->callback();throw new RuntimeException('Expected intercepted provider call');}catch(LogicException $e){check($e->getMessage()==='fixture-exchange-reached','Configured-agency callback reaches exchange');}
check(GoogleExports::$calls===1&&!isset(Session::$values['agency_google_oauth']),'Configured-agency callback makes one exchange and consumes state');
echo "$checks Google callback scope and lifecycle checks passed. No provider calls or hosted changes.\n";
}
