<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Csrf {public static function verify():void{}}
 final class Request {public static string $email='fixture@example.invalid';public static function input(string $key,mixed $default=null):mixed{return $key==='email'?self::$email:$default;}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static array $flashes=[];public static function flash(...$args):void{self::$flashes[]=$args;}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $path):never{throw new Redirect($path);}public static function to(string $path):string{return 'https://example.invalid/'.$path;}}
 final class View {public static function e(string $text):string{return htmlspecialchars($text,ENT_QUOTES,'UTF-8');}}
 final class EmailManager {public static bool $on=true,$fail=false;public static function enabled():bool{return self::$on;}public static function queue(...$args):bool{if(self::$fail)throw new \RuntimeException('Fixture queue failure');Database::connection()->prepare('INSERT INTO captured_messages(text_body) VALUES(?)')->execute([$args[4]]);return true;}}
}
namespace {
 use App\Core\{Database,EmailTokens,Redirect};$root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/EmailTokens.php';require $root.'/app/Controllers/EmailController.php';
 $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
 if(($argv[1]??'')==='--worker'){$db=$argv[2]??'';if(!preg_match('/^ema_smoke_recovery_[a-f0-9]{10}$/D',$db))throw new RuntimeException('Disposable schema only');Database::$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);try{(new App\Controllers\EmailController())->requestRecovery();}catch(Redirect $e){echo $e->getMessage();}exit;}
 $admin=new PDO('mysql:host=127.0.0.1;port=33317','root','',$options);$db='ema_smoke_recovery_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');$workers=[];
 try{
  $pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);Database::$pdo=$pdo;
  $pdo->exec("CREATE TABLE users(id INT PRIMARY KEY,name TEXT,email VARCHAR(190),password_hash TEXT,is_active INT,email_verified_at DATETIME);CREATE TABLE deleted_users(user_id INT);CREATE TABLE email_tokens(id INT AUTO_INCREMENT PRIMARY KEY,user_id INT,purpose VARCHAR(30),selector VARCHAR(32) UNIQUE,token_hash VARCHAR(64),expires_at DATETIME,created_by INT,requested_ip TEXT,created_at DATETIME,used_at DATETIME);CREATE TABLE captured_messages(id INT AUTO_INCREMENT PRIMARY KEY,text_body TEXT)");$pdo->prepare("INSERT INTO users VALUES(1,'Fixture','fixture@example.invalid',?,1,NOW())")->execute([password_hash('Fictional-password',PASSWORD_DEFAULT)]);
  $pdo->beginTransaction();$pdo->query('SELECT id FROM users WHERE id=1 FOR UPDATE')->fetch();
  for($i=0;$i<2;$i++){$pipes=[];$proc=proc_open([PHP_BINARY,'-d','extension_dir='.ini_get('extension_dir'),'-d','extension=pdo_mysql',__FILE__,'--worker',$db],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($proc))throw new RuntimeException('Worker startup failed');fclose($pipes[0]);$workers[]=[$proc,$pipes];}
  $deadline=microtime(true)+15;do{$q=$admin->prepare("SELECT COUNT(*) FROM information_schema.PROCESSLIST WHERE DB=? AND INFO LIKE 'SELECT %FROM users%FOR UPDATE'");$q->execute([$db]);$blocked=(int)$q->fetchColumn();if($blocked===2)break;usleep(50000);}while(microtime(true)<$deadline);if($blocked!==2)throw new RuntimeException('Both requests did not reach account lock');$pdo->commit();
  foreach($workers as [$proc,$pipes]){$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($proc)!==0||$out!=='login'||$err!=='')throw new RuntimeException('Unexpected recovery worker outcome');}$workers=[];
  $messages=$pdo->query('SELECT text_body FROM captured_messages')->fetchAll(PDO::FETCH_COLUMN);$valid=0;foreach($messages as $body){if(!preg_match('/token=([a-f0-9.]+)/',$body,$match))throw new RuntimeException('Captured link missing');if(EmailTokens::find($match[1],'recovery'))$valid++;}
  if($valid!==1)throw new RuntimeException('Recovery successor validity changed');if(($argv[1]??'')==='--assert-rate'&&count($messages)!==1)throw new RuntimeException('Recovery cooldown bypass reproduced');
  $request=static function():array{App\Core\Session::$flashes=[];try{(new App\Controllers\EmailController())->requestRecovery();throw new RuntimeException('Missing public redirect');}catch(Redirect $e){if($e->getMessage()!=='login')throw $e;}return App\Core\Session::$flashes;};
  $generic=$request();$originalCount=(int)$pdo->query('SELECT COUNT(*) FROM captured_messages')->fetchColumn();
  foreach(['unknown','invalid','inactive','unverified','email_disabled'] as $kind){$pdo->exec('UPDATE users SET is_active=1,email_verified_at=NOW()');App\Core\Request::$email=match($kind){'unknown'=>'missing@example.invalid','invalid'=>'not-an-address',default=>'fixture@example.invalid'};App\Core\EmailManager::$on=$kind!=='email_disabled';if($kind==='inactive')$pdo->exec('UPDATE users SET is_active=0');if($kind==='unverified')$pdo->exec('UPDATE users SET email_verified_at=NULL');if($request()!==$generic||$pdo->inTransaction()||(int)$pdo->query('SELECT COUNT(*) FROM captured_messages')->fetchColumn()!==$originalCount)throw new RuntimeException('Generic or denied recovery behavior changed');}
  App\Core\Request::$email='fixture@example.invalid';App\Core\EmailManager::$on=true;$pdo->exec('UPDATE users SET is_active=1,email_verified_at=NOW();UPDATE email_tokens SET created_at=DATE_SUB(NOW(),INTERVAL 6 MINUTE)');if($request()!==$generic||(int)$pdo->query('SELECT COUNT(*) FROM captured_messages')->fetchColumn()!==$originalCount+1)throw new RuntimeException('Eligible request after cooldown rejected');
  $pdo->exec('DELETE FROM email_tokens');App\Core\EmailManager::$fail=true;try{$request();throw new RuntimeException('Queue exception ignored');}catch(RuntimeException $e){if($e->getMessage()!=='Fixture queue failure')throw $e;}if($pdo->inTransaction()||(int)$pdo->query('SELECT COUNT(*) FROM email_tokens')->fetchColumn()!==0)throw new RuntimeException('Queue failure did not roll token issuance back');
  echo '2 concurrent recovery requests; captured notices: '.count($messages).'; valid links: '.$valid.". Generic/eligibility/cooldown and queue rollback controls passed. Real controller/token helpers and native MySQL; transport/CSRF adapters, no mail sent.\n";
 }finally{if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();foreach($workers as [$proc,$pipes]){proc_terminate($proc);foreach([1,2] as $index)fclose($pipes[$index]);proc_close($proc);}$admin->exec('DROP DATABASE `'.$db.'`');}
}
