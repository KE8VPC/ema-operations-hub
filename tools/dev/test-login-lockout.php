<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Config {public static function get(string $k,mixed $d=null):mixed{return ['security.max_login_attempts'=>5,'security.lockout_seconds'=>900][$k]??$d;}}
 final class Audit {public static function log(...$args):void{}}
 final class EmailManager {public static function queue(...$args):bool{throw new \RuntimeException('Unexpected mail path');}}
 function session_regenerate_id(bool $delete=false):bool{return true;}
 final class Session {public static array $data=[];public static function put(string $k,mixed $v):void{self::$data[$k]=$v;}public static function forget(string $k):void{unset(self::$data[$k]);}}
 final class SessionRegistry {public static function register(int $id):bool{return true;}}
 final class TwoFactor {public static int $begun=0;public static function begin(array $user):void{self::$begun++;}}
 final class Passkeys {public static function hasForUser(int $userId):bool{return false;}}
}
namespace {
 use App\Core\{Auth,Database};require dirname(__DIR__,2).'/app/Core/Auth.php';
 final class FixturePdo extends \Pdo\Sqlite {public function prepare(string $sql,array $options=[]):\PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$sql),$options);}}
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE users(id INT,email TEXT,name TEXT,organization_id INT,is_active INT,password_hash TEXT,locked_until TEXT,failed_login_attempts INT,email_verified_at TEXT);CREATE TABLE organizations(id INT,name TEXT);CREATE TABLE user_roles(user_id INT,role_id INT);CREATE TABLE roles(id INT,name TEXT)');
 $pdo->prepare('INSERT INTO users VALUES(1,?,?,NULL,1,?,NULL,0,NULL)')->execute(['test@example.invalid','Fixture',password_hash('Fictional-long-password',PASSWORD_DEFAULT)]);
 $n=0;for($i=1;$i<=5;$i++){if(Auth::attempt('test@example.invalid','wrong'))throw new RuntimeException('Wrong password accepted');$r=$pdo->query('SELECT * FROM users')->fetch();if((int)$r['failed_login_attempts']!==$i||($i<5&&$r['locked_until']!==null)||($i===5&&strtotime($r['locked_until'])<=time()))throw new RuntimeException('Sequential lock threshold failed');$n++;}
 if(Auth::attempt('test@example.invalid','Fictional-long-password'))throw new RuntimeException('Locked account authenticated');$n++;
 $before=$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn();if(Auth::attempt('missing@example.invalid','wrong')||$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()!==$before)throw new RuntimeException('Unknown account handling failed');$n++;
 $pdo->exec('UPDATE users SET is_active=0,locked_until=NULL');if(Auth::attempt('test@example.invalid','Fictional-long-password'))throw new RuntimeException('Inactive account authenticated');$n++;
 $pdo->exec('ALTER TABLE users ADD COLUMN last_login_at TEXT;ALTER TABLE users ADD COLUMN two_factor_enabled INT DEFAULT 0');$pdo->createFunction('NOW',static fn()=>date('Y-m-d H:i:s'));
 $pdo->exec('UPDATE users SET is_active=1,locked_until=NULL,failed_login_attempts=3');if(!Auth::attempt('test@example.invalid','Fictional-long-password')||(int)$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()!==0||App\Core\Session::$data['user_id']!==1)throw new RuntimeException('Ordinary success no longer resets failures');$n++;
 $pdo->exec('UPDATE users SET two_factor_enabled=1,failed_login_attempts=3');if(!Auth::attempt('test@example.invalid','Fictional-long-password')||App\Core\TwoFactor::$begun!==1||(int)$pdo->query('SELECT failed_login_attempts FROM users')->fetchColumn()!==3)throw new RuntimeException('2FA begin changed reset behavior');$n++;
 echo "$n login lockout checks passed (real Auth and SQLite; configuration/audit/session/2FA adapters; no mail or concurrency proof).\n";
}
