<?php
declare(strict_types=1);
namespace App\Core {
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class Settings {public static function get(string $key,mixed $default=''):mixed{return $key==='installation.agency_id'?'1':$default;}}
 class SiteDefaultAgency {const KEY='administration.default_agency_id';}
 class TwoFactor {public static function decrypt(string $value):string{return 'decoded-'.$value;}}
 class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return $table==='agency_user_roles';}}
}
namespace {
 require __DIR__.'/../../app/Core/HttpException.php';
 require __DIR__.'/../../app/Core/SingleAgencyMode.php';
 require __DIR__.'/../../app/Core/AccessTransfer.php';
 class FixturePdo extends PDO {
  public function query(string $query,?int $fetchMode=null,mixed ...$args):PDOStatement|false {
   if(preg_match('/^SHOW COLUMNS FROM `([a-z_]+)`$/',$query,$m))$query="SELECT name AS Field FROM pragma_table_info('".$m[1]."')";
   return $fetchMode===null?parent::query($query):parent::query($query,$fetchMode,...$args);
  }
 }
 $pdo=new FixturePdo('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);\App\Core\Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE organizations(id INTEGER,is_active INTEGER);INSERT INTO organizations VALUES(1,1),(2,1);
 CREATE TABLE users(id INTEGER,organization_id INTEGER,name TEXT,email TEXT,password_hash TEXT,two_factor_enabled INTEGER,two_factor_secret TEXT);
 INSERT INTO users VALUES(1,NULL,'Admin','admin@example.invalid','admin-hash',0,NULL),(2,1,'Local','local@example.invalid','local-hash',1,'local-secret'),(3,2,'Foreign','foreign@example.invalid','foreign-secret-hash',1,'foreign-secret'),(4,2,'Local member','member@example.invalid','member-hash',0,NULL);
 CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER);INSERT INTO user_organizations VALUES(2,1,1),(3,2,1),(4,1,1),(2,2,1);
 CREATE TABLE roles(id INTEGER,name TEXT,slug TEXT,description TEXT,is_system INTEGER);INSERT INTO roles VALUES(1,'Viewer','viewer','',0);
 CREATE TABLE permissions(id INTEGER,slug TEXT);INSERT INTO permissions VALUES(1,'incidents.view');
 CREATE TABLE role_permissions(role_id INTEGER,permission_id INTEGER);INSERT INTO role_permissions VALUES(1,1);
 CREATE TABLE user_roles(user_id INTEGER,role_id INTEGER);INSERT INTO user_roles VALUES(2,1),(3,1),(4,1);
 CREATE TABLE two_factor_recovery_codes(user_id INTEGER,code_hash TEXT,used_at TEXT);INSERT INTO two_factor_recovery_codes VALUES(2,'local-recovery',NULL),(3,'foreign-recovery',NULL);
 CREATE TABLE email_notification_preferences(user_id INTEGER,category TEXT,is_enabled INTEGER);INSERT INTO email_notification_preferences VALUES(2,'incident',1),(3,'incident',1);
 CREATE TABLE agency_user_roles(user_id INTEGER,organization_id INTEGER,role_id INTEGER);INSERT INTO agency_user_roles VALUES(2,1,1),(3,2,1),(2,2,1);");
 $export=\App\Core\AccessTransfer::export($pdo,1);$checks=0;
 $assert=static function(bool $pass,string $message)use(&$checks):void{if(!$pass)throw new RuntimeException($message);$checks++;};
 $assert(array_column($export['users'],'id')===[1,2,4],'Only admin and configured-agency users export');
 foreach(['assignments','memberships','recovery_codes','notifications','agency_assignments'] as $section){foreach($export[$section] as $row)$assert((int)$row['user_id']!==3,'Foreign credentials or access rows exported');}
 foreach(['memberships','agency_assignments'] as $section)foreach($export[$section] as $row)$assert((int)$row['organization_id']===1,'Foreign membership exported');
 $assert(!str_contains(json_encode($export),'foreign-secret'),'Foreign password/authenticator material exported');
 $assert(!str_contains(json_encode($export),'foreign-recovery'),'Foreign recovery codes exported');
 $assert($export['users'][2]['organization_id']===1,'Local member primary owner must normalize in archive');
 $assert((int)$pdo->query('SELECT organization_id FROM users WHERE id=4')->fetchColumn()===2,'Source identity was changed');
 $assert($export['users'][1]['two_factor_secret']==='decoded-local-secret','Local authenticator export preserved');
 echo "PASS: $checks single-agency account export assertions (SQLite fixture).\n";
}
