<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>7,'organization_id'=>1];}public static function realUser():array{return self::user();}public static function refresh():void{}}
 final class AgencyWorkspace {public static bool $manage=true;public static function canManage(int $id):bool{return self::$manage&&$id===1;}public static function ready():bool{return true;}public static function support():bool{return false;}}
 final class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'Invalid token');}}
 final class Request {public static array $data=[];public static function input(string $key,mixed $default=null):mixed{return self::$data[$key]??$default;}}
 final class Audit {public static array $entries=[];public static function log(...$args):void{self::$entries[]=$args;}}
 final class Session {public static function flash(...$args):void{}}
 final class Redirected extends \RuntimeException {}
 final class Url {public static function redirect(string $path):never{throw new Redirected($path);}}
}
namespace {
 require dirname(__DIR__,2).'/app/Core/HttpException.php';
 require dirname(__DIR__,2).'/app/Controllers/WorkspaceController.php';
 use App\Core\{Auth,AgencyWorkspace,Csrf,Database,HttpException,Request,Redirected};
 // SQLite executes the real controller queries; only MySQL's row-lock suffix is adapted.
 class_alias(class_exists('Pdo\\Sqlite')?'Pdo\\Sqlite':PDO::class,'FixtureDriver');
 final class FixturePdo extends FixtureDriver {public function prepare(string $query,array $options=[]):PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$query),$options);}}
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 if(method_exists($pdo,'createFunction'))$pdo->createFunction('NOW',static fn()=>'2026-10-16 16:00:00');
 else $pdo->sqliteCreateFunction('NOW',static fn()=>'2026-10-16 16:00:00');
 $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1);
 CREATE TABLE roles(id INT,slug TEXT);INSERT INTO roles VALUES(1,'agency-admin'),(2,'operator'),(3,'viewer'),(4,'system-admin'),(5,'custom-role');
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_manage_users INT,updated_by INT,updated_at TEXT);
 INSERT INTO user_organizations VALUES(7,1,1,1,NULL,NULL),(8,1,1,0,NULL,NULL),(8,2,1,1,NULL,NULL),(9,2,1,0,NULL,NULL);
 CREATE TABLE agency_user_roles(user_id INT,organization_id INT,role_id INT,updated_by INT,updated_at TEXT);
 INSERT INTO agency_user_roles VALUES(7,1,1,NULL,NULL),(8,1,3,NULL,NULL),(8,2,1,NULL,NULL),(9,2,3,NULL,NULL);
 CREATE TABLE user_roles(user_id INT,role_id INT);INSERT INTO user_roles VALUES(8,3);");
 $controller=new App\Controllers\WorkspaceController();$checks=0;
 $check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
 $state=static fn()=>[$pdo->query('SELECT * FROM agency_user_roles ORDER BY user_id,organization_id')->fetchAll(),$pdo->query('SELECT * FROM user_organizations ORDER BY user_id,organization_id')->fetchAll(),$pdo->query('SELECT * FROM user_roles')->fetchAll()];
 $reject=static function(array $input,int $status)use($controller,$check,$state):void{$before=$state();Request::$data=$input;try{$controller->saveRole();throw new RuntimeException('Request unexpectedly allowed');}catch(HttpException $e){$check($e->status===$status,'Expected denial status');}$check($state()===$before,'Rejected request preserves every assignment');$check(!Database::$pdo->inTransaction(),'Rejected request leaves no transaction');};
 $reject(['user_id'=>9,'role_id'=>2],404);
 foreach([4,5,999] as $role)$reject(['user_id'=>8,'role_id'=>$role],422);
 $reject(['user_id'=>7,'role_id'=>3],409);
 Csrf::$valid=false;$reject(['user_id'=>8,'role_id'=>2],419);Csrf::$valid=true;
 Auth::$allowed=false;$reject(['user_id'=>8,'role_id'=>2],403);Auth::$allowed=true;
 AgencyWorkspace::$manage=false;$reject(['user_id'=>8,'role_id'=>2],403);AgencyWorkspace::$manage=true;
 foreach([2,1,3] as $role){Request::$data=['user_id'=>8,'role_id'=>$role];try{$controller->saveRole();throw new RuntimeException('Missing redirect');}catch(Redirected $e){$check($e->getMessage()==='agency-admin/access','Agency redirect');}
 $check((int)$pdo->query('SELECT role_id FROM agency_user_roles WHERE user_id=8 AND organization_id=1')->fetchColumn()===$role,'Selected agency role changed');
 $check((int)$pdo->query('SELECT can_manage_users FROM user_organizations WHERE user_id=8 AND organization_id=1')->fetchColumn()===($role===1?1:0),'Agency management capability follows role');
 $check((int)$pdo->query('SELECT role_id FROM agency_user_roles WHERE user_id=8 AND organization_id=2')->fetchColumn()===1,'Secondary agency untouched');
 $check((int)$pdo->query('SELECT role_id FROM user_roles WHERE user_id=8')->fetchColumn()===3,'Global role untouched');
 $check((int)$pdo->query('SELECT updated_by FROM agency_user_roles WHERE user_id=8 AND organization_id=1')->fetchColumn()===7,'Actual actor retained');}
 $check(count(App\Core\Audit::$entries)===3,'Only successful changes audited');
 echo "$checks agency role boundary checks passed (real controller, SQLite with lock syntax adapter; identity/CSRF/workspace mocked).\n";
}
