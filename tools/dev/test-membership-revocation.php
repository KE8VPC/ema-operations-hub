<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Session {public static array $data=['user_id'=>7,'agency_workspace_id'=>1,'agency_workspace_selected'=>true];public static function get(string $k,mixed $d=null):mixed{return self::$data[$k]??$d;}public static function put(string $k,mixed $v):void{self::$data[$k]=$v;}public static function forget(string $k):void{unset(self::$data[$k]);}public static function destroy():void{self::$data=[];}}
 final class SessionRegistry {public static function valid(int $id):bool{return true;}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{return $table==='agency_user_roles';}}
 final class ModuleRegistry {public static function enabled():array{return ['incidents'=>[]];}}
 final class AgencyModules {public static function permissionAllowed(string $p,int $id):bool{return true;}}
 final class AgencyPreview {public static function active():bool{return false;}public static function reset():void{}public static function effectiveUser(array $u):array{return $u;}}
 final class Audit {public static function log(string $action,string $entity,?int $id=null,array $details=[]):void{}}
}
namespace {
 $root=dirname(__DIR__,2);foreach(['HttpException','AgencyWorkspace','AgencyScope','Auth','Request','Csrf'] as $class)require $root.'/app/Core/'.$class.'.php';
 use App\Core\{Auth,AgencyWorkspace,AgencyScope,Database,Session,Request,HttpException};
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE users(id INT,organization_id INT,name TEXT,is_active INT);INSERT INTO users VALUES(7,1,'Member',1);
 CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1);
 CREATE TABLE roles(id INT,slug TEXT,name TEXT);INSERT INTO roles VALUES(1,'agency-admin','Agency Administrator'),(2,'viewer','Viewer'),(3,'system-admin','Site Administrator');
 CREATE TABLE user_roles(user_id INT,role_id INT);INSERT INTO user_roles VALUES(7,2);
 CREATE TABLE permissions(id INT,slug TEXT);INSERT INTO permissions VALUES(1,'agency_admin.manage'),(2,'incidents.view'),(3,'roles.manage');
 CREATE TABLE role_permissions(role_id INT,permission_id INT);INSERT INTO role_permissions VALUES(1,1),(1,2),(1,3),(2,2),(3,3);
 CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,is_primary INT,can_manage_users INT,can_view_incidents INT,can_view_restricted INT,can_create_incidents INT,can_update_incidents INT);
 INSERT INTO user_organizations VALUES(7,1,1,1,1,1,0,1,1),(7,2,1,0,0,1,0,0,0);
 CREATE TABLE agency_user_roles(user_id INT,organization_id INT,role_id INT);INSERT INTO agency_user_roles VALUES(7,1,1),(7,2,2);");
 $count=0;$check=static function(bool $ok,string $label)use(&$count):void{if(!$ok)throw new RuntimeException($label);$count++;};
 // Auth::refresh models a new PHP request after persistent database changes.
 $context=static function(int $agency):void{Session::put('agency_workspace_id',$agency);Session::put('agency_workspace_selected',true);Auth::refresh();};
 $platform=['modules.manage','scheduler.manage','roles.manage','users.manage','organizations.manage','security.2fa.manage','email.manage','settings.footer','settings.public_home','changelog.manage','audit.view','health.view','incident_config.manage','backups.manage_site'];
 $insertPermission=$pdo->prepare('INSERT INTO permissions VALUES(?,?)');$assignPermission=$pdo->prepare('INSERT INTO role_permissions VALUES(1,?)');foreach($platform as $i=>$permission){$insertPermission->execute([100+$i,$permission]);$assignPermission->execute([100+$i]);}
 $context(1);foreach($platform as $permission)$check(!Auth::can($permission),'Polluted agency role cannot grant platform permission '.$permission);
 $pdo->exec("INSERT INTO users VALUES(8,NULL,'Site operator',1);INSERT INTO user_roles VALUES(8,3)");Session::put('user_id',8);$context(0);foreach($platform as $permission)$check(Auth::can($permission),'Site Administration retains '.$permission);
 Session::put('agency_workspace_support',true);Session::put('agency_workspace_expires_at',time()+300);$context(1);$check(AgencyWorkspace::support()&&!Auth::isSystemAdmin(),'Support context suppresses platform bypass');foreach($platform as $permission)$check(!Auth::can($permission),'Support cannot inherit polluted platform permission '.$permission);$check(Auth::can('agency_admin.manage')&&(int)Auth::realUser()['id']===8,'Support retains agency administration and real actor');
 Session::forget('agency_workspace_support');Session::forget('agency_workspace_expires_at');Session::put('user_id',7);
 // Real workspace switching invalidates forms from the prior agency, including
 // the switch back to an agency whose old page is still open in another tab.
 $context(1);$tokenA=App\Core\Csrf::token();AgencyWorkspace::switchTo(2);$tokenB=App\Core\Csrf::token();
 $check(strlen($tokenB)===64&&ctype_xdigit($tokenB)&&$tokenA!==$tokenB,'Agency switch generates a fresh form token');
 $rejectToken=static function(array $post,array $get=[])use($check):void{$_POST=$post;$_GET=$get;try{App\Core\Csrf::verify();throw new RuntimeException('Stale form token accepted');}catch(HttpException $e){$check($e->status===419,'Invalid context token rejected');}};
 $rejectToken(['_csrf'=>$tokenA]);$rejectToken([]);$rejectToken(['_csrf'=>'']);
 $_POST=['_csrf'=>$tokenB];$_GET=[];App\Core\Csrf::verify();$check(true,'Current agency token accepted');
 $rejectToken(['_csrf'=>$tokenA],['_csrf'=>$tokenB]);
 AgencyWorkspace::switchTo(1);$freshA=App\Core\Csrf::token();$check($freshA!==$tokenA&&$freshA!==$tokenB,'Returning to an agency does not revive previous form tokens');
 $rejectToken(['_csrf'=>$tokenA]);$rejectToken(['_csrf'=>$tokenB]);
 $_POST=['_csrf'=>$freshA];$_GET=[];App\Core\Csrf::verify();$check(true,'New token after return accepted');$_POST=[];
 $context(1);$check(Auth::can('agency_admin.manage'),'Active agency administrator');$check(!Auth::can('roles.manage'),'Platform role permission stripped from agency role');$check(AgencyWorkspace::canManage(1),'Current agency manageable');
 $context(2);$check(!Auth::can('agency_admin.manage'),'Admin role does not follow user to second agency');$check(Auth::can('incidents.view'),'Second agency viewer retained');$check(!AgencyWorkspace::canManage(1),'Cannot manage previous agency');
 $pdo->exec('UPDATE user_organizations SET is_active=0 WHERE organization_id=1');$context(1);
 $check((Auth::user()['organization_id']??null)===null,'Revoked membership clears effective agency');$check(!Auth::can('agency_admin.manage'),'Retained role rows do not revive revoked membership');$check(AgencyScope::organizationIds()===[],'No primary agency fallback after explicit revocation');
 $check(!in_array(1,array_map('intval',array_column(AgencyWorkspace::choices(Auth::realUser()),'id')),true),'Revoked agency absent from choices');
 $context(2);$check(Auth::can('incidents.view'),'Other active membership remains usable');
 $pdo->exec('UPDATE organizations SET is_active=0 WHERE id=2');$context(2);$check((Auth::user()['organization_id']??null)===null,'Inactive agency clears effective context');$check(!Auth::can('incidents.view'),'Inactive agency permission denied');
 $pdo->exec('UPDATE organizations SET is_active=1;UPDATE user_organizations SET is_active=1');
 $context(1);$_SERVER['REQUEST_METHOD']='POST';$pdo->exec('DELETE FROM user_organizations WHERE organization_id=1');Auth::refresh();
 try{AgencyWorkspace::guard('/agency-admin');throw new RuntimeException('Stale form accepted');}catch(HttpException $e){$check($e->status===409,'Stale POST after membership removal fails closed');}$_SERVER['REQUEST_METHOD']='GET';
 $pdo->exec('UPDATE users SET is_active=0');Auth::refresh();$check(Auth::user()===null,'Inactive account loses authenticated identity despite valid session adapter');
 echo "$count membership revocation checks passed (real Auth/AgencyWorkspace/AgencyScope; SQLite, session/module adapters).\n";
}
