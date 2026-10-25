<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class Settings {public static function get($key,$default=''){return $key==='installation.mode'?'single_agency':($key===SiteDefaultAgency::KEY?'1':$default);}}
    class SiteDefaultAgency {const KEY='site.default_agency';}
    class Auth {
        public static bool $admin=true;public static bool $restricted=true;
        public static function user():array{return ['id'=>7,'organization_id'=>1];}
        public static function isSystemAdmin($id=null):bool{return self::$admin;}
        public static function can($p):bool{return $p!=='incidents.view_restricted'||self::$restricted;}
        public static function requirePermission($p):void{if(!self::can($p))throw new HttpException(403,'Denied');}
    }
    class AgencyWorkspace {
        public static function ready():bool{return true;}public static function id():int{return 1;}
        public static function permissionSql($user,$org,$permission):string{return "EXISTS(SELECT 1 FROM fixture_permissions fp WHERE fp.user_id=$user AND fp.organization_id=$org AND fp.permission='$permission')";}
    }
    class IncidentAvailability {public static function forUser():bool{return true;}public static function forAgency($id):bool{return true;}}
    class ModuleRegistry {public static function requireActive($module):void{}public static function enabled():array{return ['incidents'=>true,'river-gauges'=>true];}}
}
namespace Modules\AgencyProcedures {class DocumentChangePolicy {public static function ready():bool{return true;}}}
namespace {
    use App\Core\{AgencyScope, Auth, Database, HttpException, IncidentNotificationAccess, SingleAgencyMode};
    $root=dirname(__DIR__,2);
    foreach(['HttpException','SingleAgencyMode','AgencyScope','IncidentDeletion','IncidentReassignment','PagerRuleDeletion','IncidentNotificationAccess'] as $file)require $root.'/app/Core/'.$file.'.php';
    foreach(['modules/eoc-coordination/src/Core/EocDeletion.php','modules/agency-procedures/src/DocumentRecovery.php','modules/operational-map/src/WorkspaceRemoval.php','modules/operational-map/src/MapData.php','modules/situational-awareness/src/OperationalMetrics.php','modules/situational-awareness/src/WindMonitor.php','modules/situational-awareness/src/UtilityMonitor.php','modules/situational-awareness/src/RiverMonitor.php'] as $file)require $root.'/'.$file;
    class FixtureDb extends \Pdo\Sqlite {
        public function query(string $sql,?int $mode=null,mixed ...$args):PDOStatement|false{if(str_contains($sql,'information_schema.TABLES'))$sql='SELECT 1';return $mode===null?parent::query($sql):parent::query($sql,$mode,...$args);}
        public function prepare(string $sql,array $options=[]):PDOStatement|false{return parent::prepare(str_replace(' FOR UPDATE','',$sql),$options);}
    }
    $pdo=new FixtureDb('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;$pdo->createFunction('NOW',static fn()=>'2026-10-25 12:00:00');
    $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Configured',1),(2,'Legacy other',1);
        CREATE TABLE users(id INT,organization_id INT,email TEXT,is_active INT,email_verified_at TEXT);INSERT INTO users VALUES(7,1,'local@example.invalid',1,'2026-01-01'),(8,2,'other@example.invalid',1,'2026-01-01'),(9,NULL,'shared@example.invalid',1,'2026-01-01');
        CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT,can_view_incidents INT,can_create_incidents INT,can_update_incidents INT,can_view_restricted INT);INSERT INTO user_organizations VALUES(7,1,1,1,1,1,0),(8,2,1,1,1,1,1),(9,1,1,1,1,1,0);
        CREATE TABLE incident_shares(incident_id INT,organization_id INT,revoked_at TEXT,expires_at TEXT);CREATE TABLE roles(id INT,slug TEXT);INSERT INTO roles VALUES(1,'system-admin');CREATE TABLE user_roles(user_id INT,role_id INT);
        CREATE TABLE fixture_permissions(user_id INT,organization_id INT,permission TEXT);INSERT INTO fixture_permissions VALUES(7,1,'incidents.view'),(7,1,'incidents.view_restricted');
        CREATE TABLE incidents(id INT,organization_id INT,is_restricted INT,voided_at TEXT);INSERT INTO incidents VALUES(1,1,1,NULL),(2,2,1,NULL);
        CREATE TABLE eoc_activations(id INT,organization_id INT);INSERT INTO eoc_activations VALUES(2,2);
        CREATE TABLE help_local_procedures(id INT,organization_id INT);INSERT INTO help_local_procedures VALUES(2,2);
        CREATE TABLE pager_mp3_rules(id INT,organization_id INT);INSERT INTO pager_mp3_rules VALUES(2,2);
        CREATE TABLE operational_map_workspaces(id INT,owner_organization_id INT);INSERT INTO operational_map_workspaces VALUES(2,2);");
    $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
    foreach([true,false] as $admin){
        Auth::$admin=$admin;AgencyScope::resetCaches();
        $check(AgencyScope::incidentCan(1,'view'),'Configured incident readable');
        $check(!AgencyScope::incidentCan(2,'view'),'Other agency direct incident denied');
        [$scope,$args]=AgencyScope::incidentSql('i');[$restricted,$rargs]=AgencyScope::restrictionSql('i');$q=$pdo->prepare('SELECT id FROM incidents i WHERE '.$scope.' AND '.$restricted);$q->execute([...$args,...$rargs]);$check($q->fetchAll(PDO::FETCH_COLUMN)===[1],'List and direct restricted access agree');
    }
    $check(IncidentNotificationAccess::allows(7,'local@example.invalid','incident_created','incident-created-1-7'),'Restricted mail follows sole agency role, not hidden membership flag');
    $pdo->exec("DELETE FROM fixture_permissions WHERE permission='incidents.view_restricted'");
    $check(!IncidentNotificationAccess::allows(7,'local@example.invalid','incident_created','incident-created-1-7'),'Restricted mail rechecks revoked role');
    $pdo->exec('INSERT INTO user_roles VALUES(7,1)');
    $check(!IncidentNotificationAccess::allows(7,'local@example.invalid','incident_created','incident-created-2-7'),'Admin mail cannot escape configured agency');
    Auth::$restricted=false;AgencyScope::resetCaches();$check(!AgencyScope::canViewRestricted(1),'Role removal denies restricted direct read');
    Auth::$restricted=true;$pdo->exec('UPDATE user_organizations SET is_active=0 WHERE user_id=7');AgencyScope::resetCaches();$check(!AgencyScope::canViewRestricted(1),'Inactive membership cannot use restricted role');
    $pdo->exec('UPDATE user_organizations SET is_active=1 WHERE user_id=7');Auth::$admin=true;AgencyScope::resetCaches();
    foreach([
        fn()=>App\Core\IncidentDeletion::preview(2),
        fn()=>Modules\EocCoordination\Core\EocDeletion::preview(2),
        fn()=>Modules\AgencyProcedures\DocumentRecovery::preview(2),
        fn()=>App\Core\PagerRuleDeletion::preview(2),
        fn()=>Modules\OperationalMap\WorkspaceRemoval::preview(2),
        fn()=>SingleAgencyMode::requireOrganization(2),
        fn()=>SingleAgencyMode::requireUser(8),
    ] as $work){try{$work();throw new RuntimeException('Other agency recovery reached dependencies');}catch(HttpException $e){$check($e->status===404,'Other agency recovery/admin target denied before dependent queries');}}
    try{App\Core\IncidentReassignment::preview(1,2);throw new RuntimeException('Solo reassignment allowed');}catch(HttpException $e){$check($e->status===409,'Single agency disables reassignment');}
    $check(SingleAgencyMode::allowsUser(7)&&SingleAgencyMode::allowsUser(9),'Primary and active sole-agency memberships manageable');
    $check(!SingleAgencyMode::allowsOrganization(0),'Missing agency fails closed');
    foreach([1,2] as $id)$check(Modules\OperationalMap\MapData::featureMetadataVisible(['organization_id'=>$id,'incident_id'=>null,'visibility'=>'authorized'])===($id===1),'Map metadata/export boundary constrains administrator');
    $check(!Modules\SituationalAwareness\WindMonitor::allowed(2),'Wind monitor denies legacy agency before data');
    $check(!Modules\SituationalAwareness\UtilityMonitor::allowed(2),'Utility monitor denies legacy agency before data');
    $check(Modules\SituationalAwareness\RiverMonitor::choices(2)===[],'River choices deny legacy agency');
    foreach(['callVolume','roadClosures','activeUsers'] as $metric){$result=$metric==='activeUsers'?Modules\SituationalAwareness\OperationalMetrics::$metric(2,15):Modules\SituationalAwareness\OperationalMetrics::$metric(2);$check($result['state']==='restricted','Legacy dashboard metric cannot target other agency');}
    $condition=SingleAgencyMode::userCondition('u');$check($pdo->query('SELECT id FROM users u WHERE '.$condition.' ORDER BY id')->fetchAll(PDO::FETCH_COLUMN)===[7,9],'Admin directory SQL matches target scope');
    $pdo->exec('UPDATE organizations SET is_active=0 WHERE id=1');$check(SingleAgencyMode::organizationId()===0,'Inactive configured agency does not silently select legacy agency');
    echo "$n single-agency audit boundary checks passed (real scope/recovery/map helpers, SQLite, identity adapters).\n";
}
