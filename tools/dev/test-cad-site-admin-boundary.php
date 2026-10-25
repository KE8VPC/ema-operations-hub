<?php
declare(strict_types=1);
namespace App\Core {
 final class SingleAgencyMode {public static function enabled():bool{return false;}}
 final class Auth {public static bool $site=false;public static bool $allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function isSystemAdmin():bool{return self::$site;}public static function user():array{return ['id'=>7,'organization_id'=>1];}}
 final class Database {public static \PDO $pdo;public static int $reads=0;public static function connection():\PDO{self::$reads++;return self::$pdo;}}
 final class Csrf {public static function verify():void{}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static function flash(...$args):void{}}
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $p):never{throw new Redirect($p);}}
 final class AgencyWorkspace {public static function canManage(int $id):bool{return $id===1;}}
}
namespace {
use App\Core\{Auth,Database,HttpException,Redirect};
$root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';
require ($argv[1]??$root).'/modules/active911-cad/src/Controllers/CadAdminController.php';
Database::$pdo=new \Pdo\Sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo=Database::$pdo;
$pdo->createFunction('NOW',fn()=>'2026-10-15 12:00:00');$pdo->createFunction('IF',fn($condition,$yes,$no)=>$condition?$yes:$no);
$pdo->exec("CREATE TABLE cad_provider_connections(id INTEGER PRIMARY KEY,organization_id INTEGER,is_enabled INTEGER,credential_state TEXT,encrypted_refresh_token TEXT,last_status TEXT,last_error TEXT,updated_by INTEGER,updated_at TEXT);INSERT INTO cad_provider_connections VALUES(22,2,1,'configured','other-agency-secret','ready',NULL,1,NULL);CREATE TABLE cad_provider_adapter_states(connection_id INTEGER,encrypted_access_token TEXT,access_token_expires_at TEXT);INSERT INTO cad_provider_adapter_states VALUES(22,'other-access-secret','2099-01-01')");
$pdo->exec("ALTER TABLE cad_provider_connections ADD COLUMN adapter_mode TEXT DEFAULT 'active911_oauth';INSERT INTO cad_provider_connections(id,organization_id,is_enabled,credential_state) VALUES(11,1,1,'configured');CREATE TABLE organizations(id INTEGER,name TEXT,is_active INTEGER);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1)");
// Permission is deliberately granted. It must not confer site-wide administration.
// Request is the real request parser; only authenticated identity and side effects are stubbed.
require $root.'/app/Core/Request.php';$_POST=['connection_id'=>22];
$checks=0;function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
$denied=false;try{(new Modules\Active911Cad\Controllers\CadAdminController())->connectionState();}catch(HttpException $e){$denied=$e->status===403;}catch(Redirect){}
check($denied,'Agency with manage permission must not disable foreign connection');
check($pdo->query('SELECT encrypted_refresh_token FROM cad_provider_connections WHERE id=22')->fetchColumn()==='other-agency-secret','Foreign credentials preserved');
check(Database::$reads===0,'Rejected before database access');
$navigation=require $root.'/modules/active911-cad/navigation.php';check(!in_array('admin/cad-intake',array_column($navigation,'url'),true),'Agency navigation hides site settings');check(in_array('cad-intake',array_column($navigation,'url'),true),'CAD intake navigation retained');
$routes=require $root.'/modules/active911-cad/routes.php';
foreach($routes as $route){if($route[2]!==Modules\Active911Cad\Controllers\CadAdminController::class)continue;Database::$reads=0;$denied=false;try{$object=new $route[2]();$object->{$route[3]}();}catch(HttpException $e){$denied=$e->status===403;}check($denied&&Database::$reads===0,'Site-only entry point: '.$route[1]);}
require $root.'/app/Controllers/AgencyActive911Controller.php';$agencyController=new App\Controllers\AgencyActive911Controller();$agencyMethod=new ReflectionMethod($agencyController,'organization');$agency=$agencyMethod->invoke($agencyController);check((int)$agency['id']===1,'Own agency administration retained');$owned=new ReflectionMethod($agencyController,'ownedConnection');check((int)$owned->invoke($agencyController,11,$agency)['id']===11,'Own agency connection retained');$denied=false;try{$owned->invoke($agencyController,22,$agency);}catch(HttpException $e){$denied=$e->status===404;}check($denied,'Agency controller still rejects foreign connection');
Auth::$site=true;Database::$reads=0;try{(new Modules\Active911Cad\Controllers\CadAdminController())->connectionState();}catch(Redirect){}
$navigation=require $root.'/modules/active911-cad/navigation.php';check(in_array('admin/cad-intake',array_column($navigation,'url'),true),'Site navigation retains settings');
check($pdo->query('SELECT encrypted_refresh_token FROM cad_provider_connections WHERE id=22')->fetchColumn()===null,'Site Administrator may revoke connection credential');
check($pdo->query('SELECT encrypted_access_token FROM cad_provider_adapter_states')->fetchColumn()===null,'Site revoke clears cached access');
Auth::$allowed=false;$denied=false;try{new Modules\Active911Cad\Controllers\CadAdminController();}catch(HttpException $e){$denied=$e->status===403;}check($denied,'Permission check remains');
echo "$checks CAD site-administration boundary checks passed. No provider or hosted changes.\n";
}
