<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {
  public static int $actor=1;
  public static function requireLogin():void{}
  public static function can(string $p):bool{return true;}
  public static function user():array{return ['id'=>self::$actor];}
  public static function isSystemAdmin(?int $id=null):bool{if($id===null)return true;$q=Database::connection()->prepare("SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=? AND r.slug='system-admin'");$q->execute([$id]);return (bool)$q->fetchColumn();}
 }
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Csrf {public static function verify():void{}}
 final class DeletedUsers {public static function assertEditable(int $id):void{}}
 final class EmailTokens {public static function revokeUser(int $id):void{}}
 final class SessionRegistry {public static function revokeUser(int $id,?string $except=null):void{}}
 final class AgencyWorkspace {public static function ready():bool{return false;}}
 final class Session {public static ?string $error=null;public static function flash(string $key,mixed $value):void{if($key==='error')self::$error=(string)$value;}}
 final class Audit {public static function log(...$args):void{}}
 final class Redirect extends \RuntimeException{}
 final class Url {public static function redirect(string $url):never{throw new Redirect($url);}}
}
namespace {
 use App\Core\{Auth,Database,HttpException,Redirect,Session};
 $root=dirname(__DIR__,2);foreach(['app/Core/HttpException.php','app/Core/Request.php','app/Controllers/AdminController.php'] as $file)require $root.'/'.$file;
 function connection(?string $db=null):PDO{return new PDO('mysql:host=127.0.0.1;port=33317'.($db?';dbname='.$db:'').';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
 if(($argv[1]??'')==='--worker'){
  $db=$argv[2]??'';$target=(int)($argv[3]??0);$mode=$argv[4]??'';if(!preg_match('/^ema_smoke_last_admin_[a-f0-9]{10}$/D',$db)||!in_array($target,[1,2],true)||!in_array($mode,['demote','deactivate'],true))throw new RuntimeException('Disposable fixture only');
  Database::$pdo=connection($db);Database::$pdo->exec('SET SESSION innodb_lock_wait_timeout=15');Auth::$actor=3-$target;
  $_POST=['id'=>$target,'name'=>'Fixture '.$target,'email'=>'fixture'.$target.'@example.invalid','organization_id'=>1,'role_id'=>$mode==='demote'?2:1,'password'=>'','password_confirmation'=>'','is_active'=>$mode==='deactivate'?'':'1'];$_GET=[];
  try{(new App\Controllers\AdminController())->update();throw new RuntimeException('Missing redirect');}
  catch(Redirect){echo json_encode(['result'=>Session::$error?'rejected':'saved']);}
  catch(HttpException $e){echo json_encode(['result'=>'rejected','status'=>$e->status]);}
  catch(PDOException $e){if(!in_array((int)($e->errorInfo[1]??0),[1213,1205],true))throw $e;echo json_encode(['result'=>'database_conflict','code'=>(int)$e->errorInfo[1]]);}
  exit;
 }
 $mode=($argv[1]??'')==='--deactivate'?'deactivate':'demote';$admin=connection();$db='ema_smoke_last_admin_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');$workers=[];$pdo=null;$checks=0;
 $check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
 try{
  $pdo=connection($db);
  $pdo->exec("CREATE TABLE organizations(id INT PRIMARY KEY,is_active INT,allows_user_accounts INT) ENGINE=InnoDB;INSERT INTO organizations VALUES(1,1,1);
   CREATE TABLE users(id INT PRIMARY KEY,organization_id INT,name VARCHAR(100),email VARCHAR(190),email_verified_at DATETIME,is_active INT,must_change_password INT,password_hash TEXT,updated_at DATETIME) ENGINE=InnoDB;
   INSERT INTO users VALUES(1,1,'Fixture 1','fixture1@example.invalid',NOW(),1,0,'unused',NOW()),(2,1,'Fixture 2','fixture2@example.invalid',NOW(),1,0,'unused',NOW());
   CREATE TABLE roles(id INT PRIMARY KEY,slug VARCHAR(100)) ENGINE=InnoDB;INSERT INTO roles VALUES(1,'system-admin'),(2,'viewer');
   CREATE TABLE user_roles(user_id INT PRIMARY KEY,role_id INT) ENGINE=InnoDB;INSERT INTO user_roles VALUES(1,1),(2,1);
   CREATE TABLE user_organizations(user_id INT,organization_id INT,membership_role VARCHAR(20),unit_identifier VARCHAR(50),is_primary INT,is_active INT,can_view_incidents INT,can_create_incidents INT,can_update_incidents INT,can_view_restricted INT,can_manage_users INT,created_by INT,updated_by INT,created_at DATETIME,updated_at DATETIME) ENGINE=InnoDB;");
  $pdo->beginTransaction();$pdo->query('SELECT id FROM users ORDER BY id FOR UPDATE')->fetchAll();
  foreach([1,2] as $target){$command=[PHP_BINARY,'-n','-d','extension_dir='.ini_get('extension_dir'),'-d','extension=pdo_mysql','-d','extension=mbstring',__FILE__,'--worker',$db,(string)$target,$mode];$process=proc_open($command,[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('Worker unavailable');fclose($pipes[0]);$workers[]=[$process,$pipes];}
  $deadline=microtime(true)+10;$waiting=0;
  do{$q=$admin->prepare("SELECT COUNT(*) FROM information_schema.PROCESSLIST WHERE DB=? AND INFO LIKE 'SELECT id,email,email_verified_at,is_active FROM users WHERE id=%FOR UPDATE'");$q->execute([$db]);$waiting=(int)$q->fetchColumn();if($waiting===2)break;usleep(25000);}while(microtime(true)<$deadline);
  $check($waiting===2,'Both real controller requests reached locked account edit after preflight');$pdo->commit();
  $results=[];while($workers){[$process,$pipes]=array_shift($workers);$stdout=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($process);$check($exit===0,'Worker failed: '.$stderr);$results[]=json_decode($stdout,true,32,JSON_THROW_ON_ERROR);}
  $remaining=(int)$pdo->query("SELECT COUNT(*) FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.is_active=1 AND r.slug='system-admin'")->fetchColumn();
  $check($remaining===1,'Concurrent demotions must retain one active administrator');$check(count(array_filter($results,static fn($r)=>$r['result']==='saved'))===1,'Exactly one overlapping demotion succeeds');
  echo json_encode(['checks'=>$checks,'mode'=>$mode,'remaining_active_administrators'=>$remaining,'worker_results'=>$results,'scope'=>'real controller and native MySQL locks; identity/CSRF/side-effect adapters'])."\n";
 }finally{
  if($pdo&&$pdo->inTransaction())$pdo->rollBack();
  foreach($workers as [$process,$pipes]){proc_terminate($process);foreach($pipes as $pipe)if(is_resource($pipe))fclose($pipe);proc_close($process);}
  $admin->exec('DROP DATABASE `'.$db.'`');
 }
}
