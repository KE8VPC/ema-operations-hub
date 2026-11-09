<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class Settings {public static function get(string $key,mixed $default=''):mixed{return $key===SingleAgencyMode::KEY?'1':$default;}}
    class SiteDefaultAgency {const KEY='administration.default_agency_id';}
    class Auth {public static function user():array{return ['id'=>7,'organization_id'=>1];}}
    class ModuleRegistry {public static function retired(string $id):bool{return $id==='epcr';}public static function get(string $id):array{return ['dependencies'=>[],'component_of'=>$id==='weather-alerts'?'weather':null];}}
}
namespace {
    use App\Core\{AgencyAutomation,AgencyModules,ConfigurationBackup,Database,HttpException,SingleAgencyMode};
    define('ROOT_PATH',dirname(__DIR__,2));
    foreach(['HttpException','SingleAgencyMode','ConfigurationBackup','AgencyModules','AgencyAutomation'] as $file)require ROOT_PATH.'/app/Core/'.$file.'.php';require ROOT_PATH.'/modules/active911-cad/src/EventScope.php';
    $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
    $pdo->exec("CREATE TABLE organizations(id INT,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Local',1),(2,'Legacy',1);
        CREATE TABLE agency_module_preferences(organization_id INT,module_id TEXT,is_enabled INT);
        CREATE TABLE agency_automation_preferences(organization_id INT,automation_key TEXT,is_enabled INT);
        CREATE TABLE stations(organization_id INT);INSERT INTO stations VALUES(1),(2);
        CREATE TABLE cad_events(id INT,organization_id INT);INSERT INTO cad_events VALUES(1,1),(2,2),(3,NULL),(4,NULL);
        CREATE TABLE cad_provider_connections(id INT,organization_id INT);INSERT INTO cad_provider_connections VALUES(1,1),(2,2);
        CREATE TABLE cad_event_sources(cad_event_id INT,connection_id INT);INSERT INTO cad_event_sources VALUES(3,1),(4,2);");
    $n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
    $rows=static fn(string $sql):array=>array_map('intval',$pdo->query('SELECT organization_id FROM stations s WHERE '.$sql)->fetchAll(PDO::FETCH_COLUMN));
    $check($rows(AgencyModules::sql('weather-alerts','s.organization_id'))===[1],'Provider module query excludes legacy tenants');
    $check(!AgencyModules::allows('weather-alerts',2),'Foreign module settings never become enabled');
    $pdo->exec("INSERT INTO agency_module_preferences VALUES(1,'weather',0)");AgencyModules::reset();
    $check($rows(AgencyModules::sql('weather-alerts','s.organization_id'))===[],'Disabled parent pauses provider section');
    $pdo->exec('DROP TABLE agency_module_preferences');AgencyModules::reset();
    $check($rows(AgencyModules::sql('weather-alerts','s.organization_id'))===[1],'Missing preference table cannot remove installation boundary');
    foreach(['wind','utility','river','active911','audio','backup'] as $key){
        $check($rows(AgencyAutomation::sql($key,'s.organization_id'))===[1],'Automation scope '.$key);
        $check(!AgencyAutomation::allows($key,2),'Foreign automation denied '.$key);
    }
    $pdo->exec("INSERT INTO agency_automation_preferences VALUES(1,'wind',0)");AgencyAutomation::reset();
    $check($rows(AgencyAutomation::sql('wind','s.organization_id'))===[],'Configured pause honored');
    [$where,$args]=Modules\Active911Cad\EventScope::sql('e');$q=$pdo->prepare('SELECT e.id FROM cad_events e WHERE '.$where.' ORDER BY e.id');$q->execute($args);
    $check(array_map('intval',$q->fetchAll(PDO::FETCH_COLUMN))===[1,3],'CAD shows only local events and unresolved calls from local connections');
    $scope=new ReflectionMethod(ConfigurationBackup::class,'exportScope');
    $check($scope->invoke(null,'organizations',['id','name'],1)==='id=1','Configuration export has one agency');
    foreach(['agency_relationships','cad_connection_route_participants','situational_dashboard_agency_shares'] as $table)$check($scope->invoke(null,$table,['organization_id'],1)==='1=0','Retired sharing config omitted '.$table);
    $check(str_contains($scope->invoke(null,'cad_provider_adapter_states',['connection_id'],1),'WHERE organization_id=1'),'Credentials tied to other connections excluded');
    $check(str_contains($scope->invoke(null,'weather_agency_settings',['organization_id'],1),'organization_id=1'),'Weather configuration export scoped');
    $check(str_contains($scope->invoke(null,'reporting_system_facilities',['facility_id'],1),'WHERE organization_id=1'),'Facility configuration export scoped');
    echo "$n single-agency provider, CAD and configuration export scope checks passed (SQLite, no external traffic).\n";
}
