<?php
declare(strict_types=1);
namespace App\Core {
class SingleAgencyMode {public static function organizationId():int{return 1;}}
class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
class Auth {public static bool $permission=true;public static function requirePermission(string $p):void{if(!self::$permission)throw new HttpException(403,'Denied');}public static function isSystemAdmin():bool{return true;}public static function user():array{return ['id'=>1];}}
class AgencyScope {public static bool $manager=true;public static bool $restricted=true;public static function incidentCan(int $id,string $level):bool{return self::$manager;}public static function canViewRestricted(int $id):bool{return self::$restricted;}}
class Csrf {public static function verify():void{}}
class Request {public static array $data=[];public static function input(string $key,mixed $default=null):mixed{return self::$data[$key]??$default;}}
class Audit {public static function log(...$args):void{}}
class Session {public static function flash(...$args):void{}}
class Redirect extends \RuntimeException {}
class Url {public static function redirect(string $url):void{throw new Redirect($url);}}
}
namespace {
require dirname(__DIR__,2).'/modules/active911-cad/src/EventScope.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/Controllers/CadController.php';
use App\Core\{Database,Auth,AgencyScope,Request,HttpException,Redirect};
$p=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$p;
$fixtureSchema='ema_active911_acceptance_'.bin2hex(random_bytes(6));$p->exec('CREATE DATABASE `'.$fixtureSchema.'`');$p->exec('USE `'.$fixtureSchema.'`');
try{
foreach([
'organizations'=>'id INT,name VARCHAR(100)',
'cad_provider_profiles'=>'id INT,display_name VARCHAR(100)',
'cad_provider_connections'=>'id INT,organization_id INT DEFAULT 1,connection_name VARCHAR(100),adapter_mode VARCHAR(50)',
'cad_event_sources'=>'id INT,cad_event_id INT,connection_id INT',
'cad_events'=>'id INT,organization_id INT,provider_profile_id INT,latitude DOUBLE,longitude DOUBLE',
'incidents'=>'id INT,organization_id INT,is_restricted INT,voided_at DATETIME NULL,latitude DOUBLE,longitude DOUBLE,updated_by INT,updated_at DATETIME',
'cad_incident_links'=>'cad_event_id INT,incident_id INT,unlinked_at DATETIME NULL',
'cad_event_actions'=>'cad_event_id INT,incident_id INT,action_type VARCHAR(100),action_note TEXT,acted_by INT,acted_at DATETIME'
] as $table=>$columns)$p->exec("CREATE TABLE $table($columns)");
$p->exec("INSERT INTO organizations VALUES(1,'Test');INSERT INTO cad_provider_profiles VALUES(1,'Test');INSERT INTO cad_events VALUES(1,1,1,40.49520825,-84.3772546);INSERT INTO incidents VALUES(2,1,0,NULL,40.198452,-84.2858468,NULL,NULL);INSERT INTO cad_incident_links VALUES(1,2,NULL)");
Request::$data=['event_id'=>1,'incident_id'=>2];$controller=new \Modules\Active911Cad\Controllers\CadController();$n=0;
function check(bool $ok):void{global $n;if(!$ok)throw new \RuntimeException('Coordinate application failed');$n++;}
function denied($controller,int $status):void{try{$controller->applyCoordinates();}catch(HttpException $e){check($e->status===$status);return;}throw new \RuntimeException('Expected denial');}
Auth::$permission=false;denied($controller,403);Auth::$permission=true;
AgencyScope::$manager=false;denied($controller,403);AgencyScope::$manager=true;
$p->exec('UPDATE incidents SET is_restricted=1');AgencyScope::$restricted=false;denied($controller,404);AgencyScope::$restricted=true;
$p->exec('DELETE FROM cad_incident_links');denied($controller,404);
check((float)$p->query('SELECT latitude FROM incidents')->fetchColumn()===40.198452);
$p->exec('INSERT INTO cad_incident_links VALUES(1,2,NULL)');
try{$controller->applyCoordinates();}catch(Redirect){}
check((float)$p->query('SELECT latitude FROM incidents')->fetchColumn()===40.49520825);
check((int)$p->query('SELECT COUNT(*) FROM cad_event_actions')->fetchColumn()===1);
$p->exec('UPDATE cad_events SET latitude=NULL');denied($controller,422);
echo "$n reviewed coordinate application and access checks passed; disposable MySQL database only.\n";

}finally{$p->exec('DROP DATABASE `'.$fixtureSchema.'`');}
}
