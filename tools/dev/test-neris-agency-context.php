<?php
declare(strict_types=1);
// Real context SQL in an in-memory fixture; upstream identity/scope are adapters.
namespace App\Core {
    final class Auth {
        public static bool $site=false, $edit=true;
        public static function isSystemAdmin():bool{return self::$site;}
        public static function can(string $permission):bool{return self::$edit;}
        public static function user():array{return ['id'=>7,'organization_id'=>2];}
    }
    final class SingleAgencyMode {public static bool $enabled=false;public static function enabled():bool{return self::$enabled;}public static function organizationId():int{return 1;}}
    final class AgencyWorkspace {public static bool $ready=true;public static function ready():bool{return self::$ready;}}
    final class AgencyPreview {public static function active():bool{return false;}}
    final class ModuleRegistry {public static bool $enabled=true;public static function requireActive(string $id):void{if(!self::$enabled)throw new HttpException(409,'Disabled');}}
    final class AgencyScope {
        public static bool $view=true,$participate=true,$update=true,$restricted=false;
        public static function incidentCan(int $id,string $level):bool{return $level==='view'?self::$view:self::$participate;}
        public static function organizationIds():array{return [2];}
        public static function ownsOrganization(int $id,string $capability):bool{return $id===2&&self::$update;}
        public static function canViewRestricted(int $id):bool{return self::$restricted;}
    }
    final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
}
namespace {
    use App\Core\{Auth,AgencyWorkspace,AgencyScope,Database,HttpException,ModuleRegistry};
    use Modules\NerisReporting\Core\NerisAgencyReports as Reports;
    $root=dirname(__DIR__,2);
    require $root.'/app/Core/HttpException.php';
    require $root.'/modules/neris-reporting/src/Core/NerisUnitMedicalDetails.php';
    require $root.'/modules/neris-reporting/src/Core/NerisAgencyReports.php';
    $pdo=new \Pdo\Sqlite('sqlite::memory:');Database::$pdo=$pdo;
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);
    $pdo->createFunction('NOW',static fn()=>'2026-10-17 12:00:00',0);
    $pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INTEGER);
        CREATE TABLE incident_types(id INTEGER PRIMARY KEY,name TEXT);
        CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INTEGER,type_id INTEGER,is_restricted INTEGER,voided_at TEXT);
        CREATE TABLE neris_reports(id INTEGER PRIMARY KEY,incident_id INTEGER,organization_id INTEGER,unit_entries_migrated_at TEXT,ownership_confirmed_at TEXT);
        CREATE TABLE neris_unit_responses(id INTEGER,revision INTEGER,med_transport_json TEXT);
        CREATE TABLE incident_organizations(incident_id INTEGER,organization_id INTEGER);
        CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,access_level TEXT,revoked_at TEXT,expires_at TEXT);
        CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER,can_view_incidents INTEGER,can_update_incidents INTEGER);
        INSERT INTO organizations VALUES(1,'Owner',1),(2,'Shared agency',1),(3,'Unrelated',1);
        INSERT INTO incident_types VALUES(1,'Fixture');
        INSERT INTO incidents VALUES(12,1,1,0,NULL);
        INSERT INTO user_organizations VALUES(7,2,1,1,1);
        INSERT INTO incident_shares VALUES(12,2,'participate',NULL,NULL);");
    $checks=0;
    function allowed(int $agency,bool $edit,int $expected):void{global $checks;[, $row]=Reports::context(12,$agency,$edit);if((int)$row['id']!==$expected)throw new RuntimeException('Wrong agency');$checks++;}
    function denied(int $agency,bool $edit,int $status):void{global $checks;try{Reports::context(12,$agency,$edit);}catch(HttpException $e){if($e->status!==$status)throw $e;$checks++;return;}throw new RuntimeException('Expected denial');}
    allowed(2,true,2);allowed(0,false,2);denied(1,true,404);denied(3,false,404);
    Auth::$edit=false;allowed(2,false,2);denied(2,true,403);Auth::$edit=true;
    AgencyScope::$update=false;denied(2,true,403);AgencyScope::$update=true;
    AgencyScope::$participate=false;allowed(2,false,2);denied(2,true,403);AgencyScope::$participate=true;
    AgencyScope::$view=false;denied(2,false,404);AgencyScope::$view=true;
    ModuleRegistry::$enabled=false;denied(2,false,409);ModuleRegistry::$enabled=true;
    $pdo->exec('UPDATE organizations SET is_active=0 WHERE id=2');denied(2,false,404);$pdo->exec('UPDATE organizations SET is_active=1 WHERE id=2');
    $pdo->exec('UPDATE incidents SET is_restricted=1');denied(2,false,404);AgencyScope::$restricted=true;allowed(2,false,2);AgencyScope::$restricted=false;$pdo->exec('UPDATE incidents SET is_restricted=0');
    $pdo->exec("UPDATE incidents SET voided_at='2026-10-17'");denied(2,false,404);$pdo->exec('UPDATE incidents SET voided_at=NULL');
    AgencyWorkspace::$ready=false;
    allowed(2,true,2);denied(1,false,404);denied(3,true,404);
    $pdo->exec("UPDATE incident_shares SET access_level='view'");allowed(2,false,2);denied(2,true,403);
    $pdo->exec("UPDATE incident_shares SET access_level='participate',expires_at='2026-10-16 12:00:00'");denied(2,false,404);
    $pdo->exec("UPDATE incident_shares SET expires_at=NULL,revoked_at='2026-10-17'");denied(2,false,404);
    $pdo->exec('UPDATE incident_shares SET revoked_at=NULL');
    $pdo->exec('UPDATE user_organizations SET is_active=0');denied(2,false,404);$pdo->exec('UPDATE user_organizations SET is_active=1,can_update_incidents=0');allowed(2,false,2);denied(2,true,403);
    $pdo->exec('UPDATE user_organizations SET can_update_incidents=1,can_view_incidents=0');denied(2,false,404);
    Auth::$site=true;allowed(0,true,1);allowed(2,true,2);denied(3,false,404);
    $pdo->exec('INSERT INTO incident_organizations VALUES(12,3)');allowed(3,true,3);
    \App\Core\SingleAgencyMode::$enabled=true;allowed(0,true,1);denied(2,false,404);denied(3,true,404);
    echo "$checks NERIS agency-context checks passed.\n";
}
