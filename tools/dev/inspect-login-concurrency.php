<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Config {public static function get(string $k,mixed $d=null):mixed{return $d;}}
 final class Audit {public static function log(...$args):void{}}
}
namespace {
 require dirname(__DIR__,2).'/app/Core/Auth.php';
 $options=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
 if(($argv[1]??'')==='--worker'){$db=$argv[2]??'';if(!preg_match('/^ema_smoke_login_[a-f0-9]{10}$/D',$db))throw new RuntimeException('Disposable database only');App\Core\Database::$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);echo App\Core\Auth::attempt('fixture@example.invalid','wrong')?'accepted':'denied';exit;}
 $admin=new PDO('mysql:host=127.0.0.1;port=33317','root','',$options);$db='ema_smoke_login_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');$workers=[];
 try{
  $pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',$options);
  $pdo->exec('CREATE TABLE users(id INT PRIMARY KEY,email VARCHAR(190),is_active INT,password_hash TEXT,locked_until DATETIME,failed_login_attempts INT,email_verified_at DATETIME,organization_id INT);CREATE TABLE organizations(id INT,name TEXT);CREATE TABLE user_roles(user_id INT,role_id INT);CREATE TABLE roles(id INT,name TEXT)');
  $pdo->prepare('INSERT INTO users VALUES(1,?,1,?,NULL,0,NULL,NULL)')->execute(['fixture@example.invalid',password_hash('Fictional-password',PASSWORD_DEFAULT)]);
  $initial=max(0,min(4,(int)($argv[2]??0)));$pdo->exec('UPDATE users SET failed_login_attempts='.$initial);$pdo->beginTransaction();$pdo->query('SELECT id FROM users WHERE id=1 FOR UPDATE')->fetch();
  for($i=0;$i<2;$i++){$pipes=[];$proc=proc_open([PHP_BINARY,'-d','extension_dir='.ini_get('extension_dir'),'-d','extension=pdo_mysql',__FILE__,'--worker',$db],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($proc))throw new RuntimeException('Worker failed');fclose($pipes[0]);$workers[]=[$proc,$pipes];}
  $deadline=microtime(true)+15;$blocked=0;do{$q=$admin->prepare("SELECT COUNT(*) FROM information_schema.PROCESSLIST WHERE DB=? AND INFO LIKE 'UPDATE users SET %'");$q->execute([$db]);$blocked=(int)$q->fetchColumn();if($blocked===2)break;usleep(50000);}while(microtime(true)<$deadline);
  if($blocked!==2)throw new RuntimeException('Both real workers did not reach blocked updates');$pdo->commit();
  foreach($workers as [$proc,$pipes]){$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($proc);if($exit!==0||$out!=='denied'||$err!=='')throw new RuntimeException('Unexpected worker result');}$workers=[];
  $count=(int)$pdo->query('SELECT failed_login_attempts FROM users WHERE id=1')->fetchColumn();if(($argv[1]??'')==='--assert'&&$count!==$initial+2)throw new RuntimeException('Concurrent failures were lost');if($count>=5&&!$pdo->query('SELECT locked_until FROM users WHERE id=1')->fetchColumn())throw new RuntimeException('Threshold crossing did not lock');echo "Diagnostic: 2 simultaneous denied sign-ins; recorded failures: $count. ".($count===$initial+2?'No lost increment in this run.':'Lost increment reproduced.')." Real MySQL and Auth; forced row-lock overlap; fictional account, no email.\n";
 }finally{if(isset($pdo)&&$pdo->inTransaction())$pdo->rollBack();foreach($workers as [$proc,$pipes]){proc_terminate($proc);foreach([1,2] as $index)fclose($pipes[$index]);proc_close($proc);}$admin->exec('DROP DATABASE `'.$db.'`');}
}
