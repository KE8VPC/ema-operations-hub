<?php
declare(strict_types=1);
namespace App\Core {
 final class SingleAgencyMode {public static function enabled():bool{return false;}}
 final class Auth {public static bool $site=false;public static bool $allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function can(string $p):bool{return self::$allowed;}public static function isSystemAdmin():bool{return self::$site;}public static function user():array{return ['id'=>7,'organization_id'=>1];}}
 final class Database {public static \PDO $pdo;public static int $reads=0;public static function connection():\PDO{self::$reads++;return self::$pdo;}}
 final class Csrf {public static function verify():void{}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static function flash(...$args):void{}}
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $p):never{throw new Redirect($p);}public static function to(string $p):string{return '/OPSHUB/'.$p;}}
 final class ModuleRegistry {public static function available():array{return [];}}
}
namespace {
use App\Core\{Auth,Database,HttpException,Redirect};
$root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/Request.php';
require $root.'/modules/situational-awareness/src/DashboardRepository.php';require $root.'/modules/situational-awareness/src/Controllers/DashboardAdminController.php';
$pdo=new \Pdo\Sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;$pdo->createFunction('NOW',fn()=>'2026-10-15 12:00:00');
$pdo->exec("CREATE TABLE situational_dashboards(id INTEGER PRIMARY KEY,owner_organization_id INTEGER,is_enabled INTEGER,updated_by INTEGER,updated_at TEXT);INSERT INTO situational_dashboards VALUES(11,1,1,1,NULL),(22,2,1,1,NULL);CREATE TABLE organizations(id INTEGER,name TEXT,is_active INTEGER);INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1)");
$_POST=['id'=>22,'enabled'=>'0'];$checks=0;function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
$denied=false;try{(new Modules\SituationalAwareness\Controllers\DashboardAdminController())->dashboardStatus();}catch(HttpException $e){$denied=$e->status===403;}catch(Redirect){}
check($denied,'Agency role must not disable foreign dashboard');check((int)$pdo->query('SELECT is_enabled FROM situational_dashboards WHERE id=22')->fetchColumn()===1,'Foreign dashboard unchanged');check(Database::$reads===0,'Denied before database access');
$routes=require $root.'/modules/situational-awareness/routes.php';foreach($routes as $route){if($route[2]!==Modules\SituationalAwareness\Controllers\DashboardAdminController::class)continue;$denied=false;Database::$reads=0;try{$object=new $route[2]();$object->{$route[3]}();}catch(HttpException $e){$denied=$e->status===403;}check($denied&&Database::$reads===0,'Site-only entry point: '.$route[1]);}
$navigation=require $root.'/modules/situational-awareness/navigation.php';check(!in_array('admin/situational-awareness',array_column($navigation,'url'),true),'Global navigation hidden');check(in_array('situational-awareness',array_column($navigation,'url'),true),'Viewer navigation retained');
$dashboard=null;$dashboards=[];$formalStatus=null;ob_start();require $root.'/modules/situational-awareness/Views/index.php';$page=ob_get_clean();check(!str_contains($page,'/admin/situational-awareness'),'Agency view omits global settings link');
require $root.'/modules/situational-awareness/src/Controllers/AgencyDashboardController.php';$agencyController=new Modules\SituationalAwareness\Controllers\AgencyDashboardController();$organization=(new ReflectionMethod($agencyController,'org'))->invoke($agencyController);$owned=new ReflectionMethod($agencyController,'owned');check((int)$owned->invoke($agencyController,11,$organization)['id']===11,'Agency editor retains own dashboard');$denied=false;try{$owned->invoke($agencyController,22,$organization);}catch(HttpException $e){$denied=$e->status===404;}check($denied,'Agency editor rejects foreign dashboard');
Auth::$site=true;try{(new Modules\SituationalAwareness\Controllers\DashboardAdminController())->dashboardStatus();}catch(Redirect){}check((int)$pdo->query('SELECT is_enabled FROM situational_dashboards WHERE id=22')->fetchColumn()===0,'Site administrator may disable dashboard');$navigation=require $root.'/modules/situational-awareness/navigation.php';check(in_array('admin/situational-awareness',array_column($navigation,'url'),true),'Site settings navigation retained');
ob_start();require $root.'/modules/situational-awareness/Views/index.php';$page=ob_get_clean();check(str_contains($page,'/admin/situational-awareness'),'Site view retains settings link');
Auth::$allowed=false;$denied=false;try{new Modules\SituationalAwareness\Controllers\DashboardAdminController();}catch(HttpException $e){$denied=$e->status===403;}check($denied,'Permission check retained');
echo "$checks dashboard administration boundary checks passed. No hosted changes or source requests.\n";
}
