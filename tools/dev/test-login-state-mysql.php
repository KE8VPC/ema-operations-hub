<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Config {public static function get(string $k,mixed $d=null):mixed{return $d;}}
 final class Audit {public static function log(...$args):void{}}
 final class ErrorHandler {public static function log(...$args):void{}}
 final class Session {public static array $data=[];public static function put(string $k,mixed $v):void{self::$data[$k]=$v;}public static function forget(string $k):void{unset(self::$data[$k]);}}
 final class TwoFactor {public static int $begun=0;public static function begin(array $u):void{self::$begun++;}}
 final class Fixture {public static ?\Closure $afterVerify=null,$duringRegistration=null;public static string $session='';}
 function session_id():string{return Fixture::$session;}
 function session_regenerate_id(bool $delete=false):bool{Fixture::$session=bin2hex(random_bytes(16));if(Fixture::$duringRegistration)(Fixture::$duringRegistration)();return true;}
 function password_verify(string $password,string $hash):bool{$ok=\password_verify($password,$hash);if($ok&&Fixture::$afterVerify){$fn=Fixture::$afterVerify;Fixture::$afterVerify=null;$fn();}return $ok;}
}
namespace {
 use App\Core\{Auth,Database,Fixture,Session,TwoFactor};
 $root=dirname(__DIR__,2);foreach(['Auth','SessionRegistry','ConfigurationBackup','Passkeys','HttpException'] as $name)require $root.'/app/Core/'.$name.'.php';
 $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];$admin=new PDO('mysql:host=127.0.0.1;port=33317','root','',$options);$db='ema_smoke_state_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');
 try{
  $pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);$other=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);Database::$pdo=$pdo;$other->exec('SET SESSION innodb_lock_wait_timeout=1');
  $pdo->exec('CREATE TABLE users(id INT PRIMARY KEY,email VARCHAR(190),name TEXT,organization_id INT,is_active INT,password_hash TEXT,locked_until DATETIME,failed_login_attempts INT,email_verified_at DATETIME,last_login_at DATETIME,two_factor_enabled INT);CREATE TABLE organizations(id INT,name TEXT);CREATE TABLE user_roles(user_id INT,role_id INT);CREATE TABLE roles(id INT,name TEXT);CREATE TABLE app_sessions(session_id VARCHAR(100) PRIMARY KEY,user_id INT,ip_address TEXT,user_agent TEXT,created_at DATETIME,last_activity_at DATETIME,revoked_at DATETIME)');
  $hash=password_hash('Fictional-old-password',PASSWORD_DEFAULT);$replacement=password_hash('Fictional-new-password',PASSWORD_DEFAULT);$n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
  $pdo->exec('CREATE TABLE passkey_credentials(user_id INT,revoked_at_utc DATETIME);CREATE TABLE passkey_users(user_id INT);CREATE TABLE passkey_attempts(user_id INT)');
  foreach(['unchanged','password','email','2fa','passkey','revoked_passkey','inactive','locked','deleted'] as $kind){
   $pdo->exec('DELETE FROM app_sessions;DELETE FROM users;DELETE FROM passkey_credentials');(new ReflectionProperty(App\Core\Passkeys::class,'counts'))->setValue(null,[]);$pdo->prepare("INSERT INTO users VALUES(1,'fixture@example.invalid','Fixture',NULL,1,?,NULL,3,NULL,NULL,0)")->execute([$hash]);Session::$data=[];TwoFactor::$begun=0;Fixture::$session='';$blocked=false;
   Fixture::$afterVerify=static function()use($other,$kind,$replacement):void{match($kind){'password'=>$other->prepare('UPDATE users SET password_hash=? WHERE id=1')->execute([$replacement]),'email'=>$other->exec("UPDATE users SET email='new@example.invalid' WHERE id=1"),'2fa'=>$other->exec('UPDATE users SET two_factor_enabled=1 WHERE id=1'),'passkey'=>$other->exec('INSERT INTO passkey_credentials VALUES(1,NULL)'),'revoked_passkey'=>$other->exec("INSERT INTO passkey_credentials VALUES(1,NOW())"),'inactive'=>$other->exec('UPDATE users SET is_active=0 WHERE id=1'),'locked'=>$other->exec("UPDATE users SET locked_until='2099-01-01' WHERE id=1"),'deleted'=>$other->exec('DELETE FROM users WHERE id=1'),default=>null};};
   Fixture::$duringRegistration=static function()use($other,&$blocked):void{try{$other->exec('UPDATE users SET is_active=0 WHERE id=1');}catch(PDOException $e){if((int)($e->errorInfo[1]??0)!==1205)throw $e;$blocked=true;}};
   $ok=Auth::attempt('fixture@example.invalid','Fictional-old-password');$count=(int)$pdo->query('SELECT COUNT(*) FROM app_sessions')->fetchColumn();
   $check($ok===in_array($kind,['unchanged','2fa','passkey','revoked_passkey'],true),'Expected transition result '.$kind);$check($count===(in_array($kind,['unchanged','revoked_passkey'],true)?1:0),'Actual registry isolation '.$kind);$check(isset(Session::$data['user_id'])===in_array($kind,['unchanged','revoked_passkey'],true),'Session publication '.$kind);
   if($kind==='unchanged'){$check($blocked,'User row locked through real registry write');$check((int)$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()===0,'Ordinary reset retained');}
   if(in_array($kind,['2fa','passkey'],true)){$check(TwoFactor::$begun===1,'Current factor configuration honored ');$check((int)$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()===3,'Factor challenge does not reset failures');}
   $check(!$pdo->inTransaction(),'No transaction left open');
  }
  $pdo->exec("DELETE FROM users;DELETE FROM passkey_credentials;DROP TABLE app_sessions");(new ReflectionProperty(App\Core\Passkeys::class,'counts'))->setValue(null,[]);$pdo->prepare("INSERT INTO users VALUES(1,'fixture@example.invalid','Fixture',NULL,1,?,NULL,3,NULL,NULL,0)")->execute([$hash]);Session::$data=[];Fixture::$afterVerify=null;Fixture::$duringRegistration=null;
  $check(!Auth::attempt('fixture@example.invalid','Fictional-old-password'),'Registry failure denies login');$check(!isset(Session::$data['user_id'])&&!$pdo->inTransaction(),'Registry failure leaves no published session or transaction');$check((int)$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()===3,'Registry failure rolls back account reset');
  $pdo->beginTransaction();try{Auth::attempt('fixture@example.invalid','Fictional-old-password');throw new RuntimeException('Nested transaction accepted');}catch(PDOException){$check($pdo->inTransaction(),'Caller transaction not rolled back by failed nested begin');}finally{if($pdo->inTransaction())$pdo->rollBack();}
  echo "$n native MySQL sign-in transition checks passed (real Auth/SessionRegistry, separate mutation connection; PHP session transport and 2FA begin adapters; no hosted accounts).\n";
 }finally{if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();$admin->exec('DROP DATABASE `'.$db.'`');}
}
