<?php
declare(strict_types=1);
namespace App\Core {
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class Settings {public static function get(string $key,mixed $default=''):mixed{return $key===SingleAgencyMode::KEY?'1':$default;}}
 class SiteDefaultAgency {const KEY='default';}
 class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return true;}}
 class Auth {public static function isSystemAdmin(?int $id=null):bool{return false;}}
}
namespace {
 use App\Core\{Database,SingleAgencyMode,AgencyWorkspace};
 $root=dirname(__DIR__,2);foreach(['SingleAgencyMode','AgencyWorkspace'] as $file)require $root.'/app/Core/'.$file.'.php';
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE organizations(id INT,is_active INT);INSERT INTO organizations VALUES(1,1),(2,1);
 CREATE TABLE users(id INT,organization_id INT);INSERT INTO users VALUES(1,NULL),(2,1),(3,2),(4,NULL),(5,NULL);
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT);INSERT INTO user_organizations VALUES(4,2,1),(5,1,0);
 CREATE TABLE roles(id INT,slug TEXT);INSERT INTO roles VALUES(1,'viewer');CREATE TABLE user_roles(user_id INT,role_id INT);INSERT INTO user_roles VALUES(1,1),(3,1),(4,1),(5,1);
 CREATE TABLE permissions(id INT,slug TEXT);INSERT INTO permissions VALUES(1,'incidents.view');CREATE TABLE role_permissions(role_id INT,permission_id INT);INSERT INTO role_permissions VALUES(1,1);
 CREATE TABLE agency_user_roles(user_id INT,organization_id INT,role_id INT);");
 $n=0;$check=static function(bool $ok,string $label)use(&$n){if(!$ok)throw new RuntimeException($label);$n++;};
 foreach([1=>true,2=>true,3=>false,4=>false,5=>false,999=>false] as $id=>$allowed)$check(SingleAgencyMode::allowsUser($id)===$allowed,'Local account boundary '.$id);
 $ids=array_map('intval',$pdo->query('SELECT u.id FROM users u WHERE '.SingleAgencyMode::userCondition())->fetchAll(PDO::FETCH_COLUMN));$check($ids===[1,2],'List and individual account boundary agree');
 $check(AgencyWorkspace::permissions(['id'=>1,'organization_id'=>1])===['incidents.view'=>true],'Unassigned local account uses its existing role');
 foreach([3,4,5] as $id)$check(AgencyWorkspace::permissions(['id'=>$id,'organization_id'=>1])===[],'Foreign/denied membership cannot receive role fallback '.$id);
 $scope=AgencyWorkspace::permissionSql('u.id','1','incidents.view');
 $recipients=array_map('intval',$pdo->query('SELECT u.id FROM users u WHERE '.$scope)->fetchAll(PDO::FETCH_COLUMN));
 $check($recipients===[1],'Background permission SQL agrees with local role fallback');
 $check($pdo->query('SELECT u.id FROM users u WHERE 1=0 AND '.$scope)->fetchAll()===[],'Permission SQL remains grouped with caller restrictions');
 $check((int)$pdo->query('SELECT COUNT(*) FROM user_organizations')->fetchColumn()===2,'No membership rows written');
 $check($pdo->query('SELECT organization_id FROM users WHERE id=1')->fetchColumn()===null,'No historical account reassignment');
 echo "$n local account membership/role checks passed with real helpers and disposable SQLite.\n";
}
