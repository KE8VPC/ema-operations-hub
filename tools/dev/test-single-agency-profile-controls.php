<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $allowed=true;public static int $owner=1;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function user():array{return ['id'=>7,'organization_id'=>self::$owner];}public static function isSystemAdmin():bool{return true;}}
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class AgencyWorkspace {public static function canManage(int $id):bool{return $id===1;}}
 class SingleAgencyMode {public static function enabled():bool{return true;}public static function organizationId():int{return 1;}}
 class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
 class Request {public static array $data=[];public static function input(string $k,mixed $default=''):mixed{return self::$data[$k]??$default;}}
 class Audit {public static function log(...$args):void{}}
 class Session {public static function flash(...$args):void{}}
 class Redirect extends \RuntimeException {}
 class Url {public static function redirect(string $p):never{throw new Redirect($p);}}
}
namespace Modules\SituationalAwareness {
 class DashboardRepository {public static ?array $tile=null;public static function find(int $id):?array{return ['id'=>$id,'owner_organization_id'=>1];}public static function tile(int $id):?array{return self::$tile;}}
}
namespace {
 require __DIR__.'/../../app/Core/HttpException.php';require __DIR__.'/../../app/Controllers/AgencyAdminController.php';require __DIR__.'/../../modules/situational-awareness/src/Controllers/DashboardAdminController.php';
 use App\Core\{Auth,Csrf,Database,HttpException,Request,Redirect};
 $p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$p->sqliteCreateFunction('NOW',fn()=>'2026-10-26');Database::$pdo=$p;
 $p->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,is_active INTEGER,abbreviation TEXT,contact_name TEXT,non_emergency_phone TEXT,dispatch_phone TEXT,contact_email TEXT,website TEXT,mailing_address TEXT,physical_address TEXT,county TEXT,state TEXT,allow_shared_dispatch_incident_creation INTEGER,updated_at TEXT);INSERT INTO organizations(id,is_active,abbreviation,allow_shared_dispatch_incident_creation) VALUES(1,1,'OLD',1),(2,1,'FOREIGN',1)");
 $n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
 $deny=static function(callable $fn,int $status)use($check):void{try{$fn();throw new RuntimeException('Expected denial');}catch(HttpException $e){$check($e->status===$status,'Expected '.$status.' got '.$e->status);}};
 $controller=new App\Controllers\AgencyAdminController();Request::$data=['abbreviation'=>'NEW'];try{$controller->save();}catch(Redirect){}
 $check($p->query('SELECT abbreviation FROM organizations WHERE id=1')->fetchColumn()==='NEW','Local contact save retained');
 $check((int)$p->query('SELECT allow_shared_dispatch_incident_creation FROM organizations WHERE id=1')->fetchColumn()===1,'Historical flag not rewritten by contact edits');
 Request::$data=['abbreviation'=>'FORGED','allow_shared_dispatch_incident_creation'=>'1'];$deny(fn()=>$controller->save(),422);
 $check($p->query('SELECT abbreviation FROM organizations WHERE id=1')->fetchColumn()==='NEW','Rejected old shared-dispatch form made no changes');
 Request::$data=['abbreviation'=>'BLOCKED'];Csrf::$valid=false;$deny(fn()=>$controller->save(),419);Csrf::$valid=true;
 Auth::$owner=2;$deny(fn()=>$controller->save(),403);$check($p->query('SELECT abbreviation FROM organizations WHERE id=2')->fetchColumn()==='FOREIGN','Foreign profile unchanged');Auth::$owner=1;
 Auth::$allowed=false;$deny(fn()=>$controller->save(),403);Auth::$allowed=true;
 $dashboard=new Modules\SituationalAwareness\Controllers\DashboardAdminController();Request::$data=['dashboard_id'=>1,'title'=>'Test','tile_type'=>'agency_activity'];$deny(fn()=>$dashboard->saveTile(),422);
 Request::$data['id']=8;Modules\SituationalAwareness\DashboardRepository::$tile=['dashboard_id'=>2,'tile_type'=>'agency_activity'];$deny(fn()=>$dashboard->saveTile(),422);
 Modules\SituationalAwareness\DashboardRepository::$tile=['dashboard_id'=>1,'tile_type'=>'external'];$deny(fn()=>$dashboard->saveTile(),422);
 echo "$n single-agency profile/legacy tile checks passed (real controllers; SQLite, no hosted writes).\n";
}
