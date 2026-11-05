<?php
declare(strict_types=1);
namespace App\Core {
    class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
    class Auth {public static array $permissions=['utility_outages.manage','incidents.update','sitreps.update','eoc.manage'];public static function isSystemAdmin():bool{return true;}public static function can(string $permission):bool{return in_array($permission,self::$permissions,true);}public static function requirePermission(string $permission):void{if(!self::can($permission))throw new HttpException(403,'Denied');}}
    class SingleAgencyMode {public static function enabled():bool{return true;}public static function organizationId():int{return 1;}}
    class AgencyModules {public static function allows(string $module,int $org):bool{return $org===1;}}
    class AgencyScope {public static function ownsOrganization(int $org,string $capability='view'):bool{return $org===1;}public static function incidentCan(int $id,string $capability):bool{return $id===1;}public static function canManageEoc(int $org):bool{return $org===1;}public static function canViewRestricted(int $org):bool{return false;}}
    class ModuleRegistry {public static array $modules=['incidents'=>[],'eoc-coordination'=>[]];public static function enabled():array{return self::$modules;}public static function requireActive(string $module):void{}}
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{$q=$pdo->prepare("SELECT 1 FROM sqlite_master WHERE type='table' AND name=?");$q->execute([$table]);return (bool)$q->fetchColumn();}}
    class View {public static array $data=[];public static function renderModule(string $module,string $view,array $data):void{self::$data=$data;}}
}
namespace {
    use App\Core\{Auth,Database,ModuleRegistry,View};
    $root=dirname(__DIR__,2);require $root.'/app/Core/UtilityEvidence.php';require $root.'/modules/utility-outages/src/Controllers/EvidenceController.php';
    Database::$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    Database::$pdo->exec("CREATE TABLE organizations(id INTEGER,is_active INTEGER);INSERT INTO organizations VALUES(1,1),(2,1);
        CREATE TABLE utility_snapshots(id INTEGER,organization_id INTEGER,is_restricted INTEGER);
        CREATE TABLE incidents(id INTEGER,organization_id INTEGER,incident_number TEXT,name TEXT,voided_at TEXT,is_restricted INTEGER);
        INSERT INTO incidents VALUES(1,1,'TEST-1','Local',NULL,0),(2,1,'TEST-2','Voided','2026-11-05',0),(3,2,'OTHER','Foreign',NULL,0),(4,1,'TEST-4','Restricted',NULL,1);
        CREATE TABLE situation_reports(id INTEGER,organization_id INTEGER,report_number TEXT,title TEXT,workflow_status TEXT,distribution_classification TEXT);
        INSERT INTO situation_reports VALUES(1,1,'SITREP-1','Draft','draft','internal'),(2,1,'SITREP-2','Approved','approved','internal'),(3,2,'OTHER','Foreign','draft','internal'),(4,1,'SITREP-4','Restricted','draft','restricted');
        CREATE TABLE eoc_activations(id INTEGER,organization_id INTEGER,activation_number TEXT,name TEXT,voided_at TEXT,is_restricted INTEGER);
        INSERT INTO eoc_activations VALUES(1,1,'EOC-1','Local',NULL,0),(2,1,'EOC-2','Voided','2026-11-05',0),(3,2,'OTHER','Foreign',NULL,0),(4,1,'EOC-4','Restricted',NULL,1);");
    $controller=new \Modules\UtilityOutages\Controllers\EvidenceController();$checks=0;
    $check=static function(bool $ok,string $message)use(&$checks):void{if(!$ok)throw new RuntimeException($message);$checks++;};
    $controller->index();$targets=array_column(View::$data['targets'],'value');sort($targets);
    $check($targets===['eoc:1','incident:1','sitrep:1'],'Only accessible, local, non-voided/draft destinations appear without a SITREP voided_at column');
    $check(View::$data['org']===1&&View::$data['organizations']===[],'Configured agency is selected without an agency switcher');
    ModuleRegistry::$modules=['incidents'=>[]];$controller->index();$check(array_column(View::$data['targets'],'value')===['incident:1'],'Disabled EOC module offers neither activation nor SITREP targets');
    ModuleRegistry::$modules=['incidents'=>[],'eoc-coordination'=>[]];Auth::$permissions=['utility_outages.manage','incidents.update'];$controller->index();$check(array_column(View::$data['targets'],'value')===['incident:1'],'Destination permissions still filter choices');
    Auth::$permissions=[];$controller->index();$check(View::$data['targets']===[],'View-only account receives no attach destinations');
    echo "PASS $checks actual utility snapshot controller/target checks against disposable SQLite schema; no hosted writes or native MySQL acceptance.\n";
}
