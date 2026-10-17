<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static array $data=[];public static function put(string $key,mixed $value):void{self::$data[$key]=$value;}public static function forget(string $key):void{unset(self::$data[$key]);}}
 final class SessionRegistry {public static int $registered=0;public static function register(int $id):bool{self::$registered++;return true;}}
 final class TwoFactor {public static int $begun=0;public static function begin(array $user):void{self::$begun++;}}
 final class Transition {public static ?\Closure $afterPassword=null;}
 function session_regenerate_id(bool $delete=false):bool{return true;}
 function password_verify(string $password,string $hash):bool{$valid=\password_verify($password,$hash);if($valid&&Transition::$afterPassword){$callback=Transition::$afterPassword;Transition::$afterPassword=null;$callback();}return $valid;}
}
namespace {
 use App\Core\{Auth,Database,Session,SessionRegistry,Transition,TwoFactor};
 require dirname(__DIR__,2).'/app/Core/Auth.php';
 final class FixturePdo extends \Pdo\Sqlite {public function prepare(string $sql,array $options=[]):\PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$sql),$options);}}
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->createFunction('NOW',static fn()=>date('Y-m-d H:i:s'));Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE users(id INT,email TEXT,name TEXT,organization_id INT,is_active INT,password_hash TEXT,locked_until TEXT,failed_login_attempts INT,email_verified_at TEXT,last_login_at TEXT,two_factor_enabled INT);CREATE TABLE organizations(id INT,name TEXT);CREATE TABLE user_roles(user_id INT,role_id INT);CREATE TABLE roles(id INT,name TEXT)');
 $hash=password_hash('Fictional-old-password',PASSWORD_DEFAULT);$new=password_hash('Fictional-new-password',PASSWORD_DEFAULT);$insert=$pdo->prepare("INSERT INTO users VALUES(1,'test@example.invalid','Fixture',NULL,1,?,NULL,0,NULL,NULL,0)");
 foreach(['unchanged','password_changed','2fa_enabled','deactivated','locked'] as $kind){
  $pdo->exec('DELETE FROM users');$insert->execute([$hash]);Session::$data=[];SessionRegistry::$registered=0;TwoFactor::$begun=0;
  Transition::$afterPassword=static function()use($pdo,$new,$kind):void{match($kind){'password_changed'=>$pdo->prepare('UPDATE users SET password_hash=? WHERE id=1')->execute([$new]),'2fa_enabled'=>$pdo->exec('UPDATE users SET two_factor_enabled=1 WHERE id=1'),'deactivated'=>$pdo->exec('UPDATE users SET is_active=0 WHERE id=1'),'locked'=>$pdo->exec("UPDATE users SET locked_until='2099-01-01' WHERE id=1"),default=>null};};
  $accepted=Auth::attempt('test@example.invalid','Fictional-old-password');
  echo json_encode(['case'=>$kind,'attempt_returned_success'=>$accepted,'new_session_registration_calls'=>SessionRegistry::$registered,'two_factor_begin_calls'=>TwoFactor::$begun],JSON_THROW_ON_ERROR)."\n";
 }
 echo "Diagnostic only: actual Auth and SQLite, credential-verification scheduling seam; session/2FA adapters. Not real concurrent requests or proof of usable hosted session.\n";
}
