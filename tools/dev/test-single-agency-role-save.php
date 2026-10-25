<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class Settings {public static function get($key,$default=''){return $key==='installation.mode'?'single_agency':($key===SiteDefaultAgency::KEY?'1':$default);}}
    class SiteDefaultAgency {const KEY='site.default_agency';}
    class Auth {public static function requireLogin():void{}public static function can($p):bool{return true;}public static function isSystemAdmin($id=null):bool{return $id===null||$id===7;}public static function user():array{return ['id'=>7];}}
    class AgencyWorkspace {public static function ready():bool{return true;}}
    class DeletedUsers {public static function assertEditable($id):void{}}
    class Csrf {public static function verify():void{}}
    class Request {public static array $data=[];public static function input($key,$default=null){return self::$data[$key]??$default;}}
    class Session {public static function flash(...$args):void{}}
    class SessionRegistry {public static array $revoked=[];public static function revokeUser($id,$except=null):void{self::$revoked[]=$id;}}
    class EmailTokens {public static function revokeUser($id):void{}}
    class Audit {public static function log(...$args):void{}}
    class Redirect extends \RuntimeException{}
    class Url {public static function redirect($path):never{throw new Redirect($path);}}
}
namespace {
    use App\Core\{Database, Redirect, Request, SessionRegistry};
    $root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/SingleAgencyMode.php';require $root.'/app/Controllers/AdminController.php';
    class FixtureDb extends \Pdo\Sqlite {
        public function prepare(string $sql,array $options=[]):PDOStatement|false{return parent::prepare(str_replace([' FOR UPDATE','INSERT IGNORE'],['','INSERT OR IGNORE'],$sql),$options);}
        public function query(string $sql,?int $mode=null,mixed ...$args):PDOStatement|false{if(str_contains($sql,'information_schema.TABLES'))$sql='SELECT 1';return $mode===null?parent::query($sql):parent::query($sql,$mode,...$args);}
    }
    $pdo=new FixtureDb('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;$pdo->createFunction('NOW',static fn()=>'2026-10-25 12:00:00');
    $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT,allows_user_accounts INT);INSERT INTO organizations VALUES(1,'Configured',1,1),(2,'Legacy',1,1);
        CREATE TABLE roles(id INT,slug TEXT);INSERT INTO roles VALUES(1,'agency-admin'),(2,'operator'),(3,'viewer'),(4,'system-admin');
        CREATE TABLE users(id INT,organization_id INT,name TEXT,email TEXT,email_verified_at TEXT,is_active INT,must_change_password INT,updated_at TEXT);INSERT INTO users VALUES(8,1,'Test member','member@example.invalid','2026-01-01',1,0,NULL);
        CREATE TABLE user_roles(user_id INT,role_id INT);INSERT INTO user_roles VALUES(8,1);
        CREATE TABLE user_organizations(user_id INT,organization_id INT,membership_role TEXT,unit_identifier TEXT,is_primary INT,is_active INT,can_view_incidents INT,can_create_incidents INT,can_update_incidents INT,can_view_restricted INT,can_manage_users INT,created_by INT,updated_by INT,created_at TEXT,updated_at TEXT);
        INSERT INTO user_organizations(user_id,organization_id,is_active) VALUES(8,1,1),(8,2,1);
        CREATE TABLE agency_user_roles(user_id INT,organization_id INT,role_id INT,updated_at TEXT,UNIQUE(user_id,organization_id,role_id));INSERT INTO agency_user_roles VALUES(8,1,1,NULL),(8,1,2,NULL),(8,2,1,NULL);");
    $controller=new App\Controllers\AdminController();$n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
    foreach([3,2,1,4] as $role){
        Request::$data=['id'=>8,'name'=>'Test member','email'=>'member@example.invalid','organization_id'=>2,'role_id'=>$role,'is_active'=>1,'password'=>'','password_confirmation'=>''];
        try{$controller->update();throw new RuntimeException('No redirect');}catch(Redirect $e){$check($e->getMessage()==='admin/users','Saved account');}
        $check((int)$pdo->query('SELECT role_id FROM user_roles WHERE user_id=8')->fetchColumn()===$role,'Account role saved');
        $actual=array_map('intval',$pdo->query('SELECT role_id FROM agency_user_roles WHERE user_id=8 AND organization_id=1')->fetchAll(PDO::FETCH_COLUMN));
        $check($actual===($role===4?[]:[$role]),'Old sole-agency roles removed, selected role takes effect');
        $check((int)$pdo->query('SELECT organization_id FROM users WHERE id=8')->fetchColumn()===1,'Forged owning agency ignored');
        $check((int)$pdo->query('SELECT role_id FROM agency_user_roles WHERE user_id=8 AND organization_id=2')->fetchColumn()===1,'Legacy agency roles preserved but not activated');
        $check((int)$pdo->query('SELECT COUNT(*) FROM user_organizations WHERE user_id=8 AND organization_id=2')->fetchColumn()===1,'Legacy membership retained');
    }
    $check(SessionRegistry::$revoked===[8,8,8,8],'Role saves revoke target sessions');
    echo "$n single-agency account/agency role save checks passed (real controller, SQLite lock/INSERT dialect adapters).\n";
}
