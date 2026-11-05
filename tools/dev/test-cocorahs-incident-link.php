<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
    class Auth {
        public static bool $admin=false;
        public static array $permissions=['cocorahs.manage'=>true,'cocorahs.view'=>true,'incidents.view'=>true,'incidents.update'=>true];
        public static function user(){return ['id'=>1,'organization_id'=>1];}
        public static function isSystemAdmin(){return self::$admin;}
        public static function can($permission){return self::$permissions[$permission]??false;}
        public static function requirePermission($permission){if(!self::can($permission))throw new HttpException(403,'Permission denied');}
    }
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class SingleAgencyMode {public static function enabled(){return true;}public static function organizationId(){return 1;}public static function allowsOrganization($id){return $id===1;}public static function organizations(){return [['id'=>1,'name'=>'Test agency']];}}
    class AgencyWorkspace {public static function id(){return 0;}}
    class AgencyModules {public static function requireForUser($id){}}
    class IncidentAvailability {public static bool $enabled=true;public static function forUser(){return self::$enabled;}public static function forAgency($id){return self::$enabled&&$id===1;}}
    class ModuleRegistry {public static function requireActive($id){}public static function available(){return ['cocorahs'=>[]];}}
    class Request {public static function input($key,$default=null){return $default;}}
    class Appearance {public static function current(){return [];}}
    class View {public static array $data=[];public static function renderModule($module,$view,$data,$layout){self::$data=$data;}}
    class Audit {public static function log(...$args){}}
}
namespace Modules\CoCoRaHS {
    class CoCoRaHSReport {public static function load(...$args){return ['station'=>['station_number'=>'TEST-1'],'rows'=>[['raw'=>'fixture']],'graph_svg'=>'<svg></svg>'];}}
}
namespace {
    use App\Core\{AgencyScope,Auth,Database,HttpException,IncidentAvailability,View};
    use Modules\CoCoRaHS\{CoCoRaHSSnapshots,Controllers\CoCoRaHSController};
    $root=dirname(__DIR__,2);require $root.'/app/Core/AgencyScope.php';require $root.'/modules/cocorahs/src/CoCoRaHSSnapshots.php';require $root.'/modules/cocorahs/src/Controllers/CoCoRaHSController.php';
    $pdo=new PDO('sqlite::memory:');$pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);Database::$pdo=$pdo;
    $pdo->sqliteCreateFunction('DATABASE',static fn()=>'fixture');$pdo->sqliteCreateFunction('NOW',static fn()=>'2026-11-05 12:00:00');
    $pdo->exec("ATTACH DATABASE ':memory:' AS information_schema; CREATE TABLE information_schema.TABLES(TABLE_SCHEMA TEXT,TABLE_NAME TEXT); INSERT INTO information_schema.TABLES VALUES('fixture','cocorahs_snapshots');
        CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Test agency',1),(2,'Other agency',1);
        CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT,can_update_incidents INT);INSERT INTO user_organizations VALUES(1,1,1,1,1);
        CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INT,name TEXT,incident_number TEXT,opened_at TEXT,is_restricted INT,voided_at TEXT);
        INSERT INTO incidents VALUES(1,1,'Test incident','TEST-1','2026-11-05',0,NULL),(2,2,'Other agency incident','TEST-2','2026-11-05',0,NULL),(3,1,'Restricted incident','TEST-3','2026-11-05',1,NULL),(4,1,'Voided incident','TEST-4','2026-11-05',0,'2026-11-05');
        CREATE TABLE cocorahs_snapshots(id INTEGER PRIMARY KEY AUTOINCREMENT,organization_id INT,incident_id INT,station_number TEXT,title TEXT,is_restricted INT,snapshot_json TEXT,snapshot_sha256 TEXT,captured_by INT,captured_at TEXT);");
    $count=0;
    $check=static function(bool $ok,string $label)use(&$count){if(!$ok)throw new RuntimeException($label);$count++;};
    $options=static function(){AgencyScope::resetCaches();(new CoCoRaHSController())->station();return array_column(View::$data['incidents'],'id');};
    $data=\Modules\CoCoRaHS\CoCoRaHSReport::load();
    $deny=static function(int $id)use($data,$check,$pdo){$before=(int)$pdo->query('SELECT COUNT(*) FROM cocorahs_snapshots')->fetchColumn();try{CoCoRaHSSnapshots::capture($data,1,$id,'Test denied link');throw new RuntimeException('Unexpected save');}catch(HttpException $error){$check(in_array($error->status,[403,404,422],true),'Denied with access/validation error');}$check((int)$pdo->query('SELECT COUNT(*) FROM cocorahs_snapshots')->fetchColumn()===$before,'Denied link writes no snapshot');};
    $check(!AgencyScope::incidentCan(1,'update'),'Reproduces unsupported legacy access level');
    $check($options()===[1],'Only writable, unrestricted, nonvoid local incident offered');
    $id=CoCoRaHSSnapshots::capture($data,1,1,'Test linked snapshot');$saved=CoCoRaHSSnapshots::find($id);
    $check((int)$saved['incident_id']===1&&$saved['data']['rows']===$data['rows'],'Authorized snapshot saves exact readings and incident link');
    $deny(2);$deny(3);$deny(4);$deny(999);
    Auth::$permissions['incidents.update']=false;$check($options()===[],'No selector options without update permission');$deny(1);
    Auth::$permissions['incidents.update']=true;$pdo->exec('UPDATE user_organizations SET can_update_incidents=0');$check($options()===[],'View-only membership cannot link');$deny(1);
    $pdo->exec('UPDATE user_organizations SET can_update_incidents=1');Auth::$permissions['incidents.view_restricted']=true;$check($options()===[1,3],'Restricted records require explicit restricted permission');
    $restricted=CoCoRaHSSnapshots::capture($data,1,3,'Restricted test snapshot');$check((int)CoCoRaHSSnapshots::find($restricted)['is_restricted']===1,'Restricted classification preserved');
    IncidentAvailability::$enabled=false;$check($options()===[],'Disabled incidents excluded');$deny(1);
    $standalone=CoCoRaHSSnapshots::capture($data,1,null,'Standalone snapshot');$check(CoCoRaHSSnapshots::find($standalone)['incident_id']===null,'Unlinked snapshots remain supported');
    echo "PASS $count CoCoRaHS selector/save/access checks with actual controller, snapshots and agency scope on disposable SQLite data. Hosted/MySQL acceptance remains separate.\n";
}
