<?php
declare(strict_types=1);
namespace App\Core {
    class Database { public static \PDO $pdo; public static function connection(): \PDO { return self::$pdo; } }
    class Auth {
        public static array $permissions = ['incidents.view','damage_assessment.view','mapping.view','weather_alerts.view'];
        public static bool $admin = false;
        public static function can(string $permission): bool { return in_array($permission, self::$permissions, true); }
        public static function isSystemAdmin(): bool { return self::$admin; }
        public static function user(): array { return ['id'=>1]; }
    }
    class ModuleRegistry { public static array $modules = ['damage-assessment'=>[], 'operational-map'=>[], 'weather-alerts'=>[]]; public static function enabled(): array { return self::$modules; } public static function available():array{return self::$modules;} }
    class IncidentAvailability {public static bool $active=true;public static function forUser():bool{return self::$active;}public static function forAgency(int $id):bool{return self::$active;}}
    class SingleAgencyMode {public static bool $active=false;public static function enabled():bool{return self::$active;}public static function organizationId():int{return 1;}public static function allowsOrganization(int $id):bool{return $id===1;}}
    class AgencyWorkspace {public static function ready():bool{return false;}public static function id():int{return 1;}}
    class Session {public static function get(string $key):mixed{return null;}}
    // This harness covers live context/reference scope; retained evidence has separate tests.
    class WeatherEvidence {public static function forTarget(...$args):array{return [];}}
    class UtilityEvidence {public static function forTarget(...$args):array{return [];}}
    class HazmatEvidence {public static function forTarget(...$args):array{return [];}public static function render(array $copies):void{if($copies)throw new \RuntimeException('Unexpected evidence outside context fixture');}}
    class Settings { public static array $values=[]; public static function get(string $key, mixed $default=null): mixed { return self::$values[$key] ?? $default; } }
    class Url { public static function to(string $path): string { return '/EOCHUB/'.$path; } }
    class ErrorHandler { public static array $errors=[]; public static function log(\Throwable $error, string $context): void { self::$errors[]=$context.': '.$error->getMessage(); } }
}
namespace {
    use App\Core\AgencyScope;
    use App\Core\Auth;
    use App\Core\Database;
    use App\Core\ModuleRegistry;
    use App\Core\Settings;
    use App\Core\SitrepOperationalContext;
    $root=dirname(__DIR__,2);
    define('ROOT_PATH',$root);
    foreach (['AgencyScope','HttpException','View','SitrepOperationalContext','SitrepDetails'] as $class) require $root.'/app/Core/'.$class.'.php';
    require $root.'/modules/operational-map/src/MapData.php';
    require $root.'/app/Controllers/SitrepController.php';
    $count=0;
    function check(bool $ok,string $label): void { global $count; if (!$ok) throw new \RuntimeException($label.'; captured fixture errors: '.json_encode(\App\Core\ErrorHandler::$errors)); ++$count; echo "PASS $label\n"; }
    function resetScope(): void { foreach (['organizationCache','incidentAccessCache'] as $field) { $property=new \ReflectionProperty(AgencyScope::class,$field); $property->setValue(null,[]); } }
    $pdoClass=class_exists(\Pdo\Sqlite::class) ? \Pdo\Sqlite::class : \PDO::class;
    $pdo=new $pdoClass('sqlite::memory:',null,null,[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,\PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC]);
    Database::$pdo=$pdo;
    $functionMethod=method_exists($pdo,'createFunction') ? 'createFunction' : 'sqliteCreateFunction';
    $pdo->$functionMethod('NOW',static fn()=>date('Y-m-d H:i:s'));
    $pdo->$functionMethod('DATABASE',static fn()=>'fixture');
    $pdo->$functionMethod('FIELD',static fn($value,...$values)=>(array_search($value,$values,true) === false ? 0 : array_search($value,$values,true)+1));
    $pdo->exec("CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INTEGER,is_restricted INTEGER,voided_at TEXT,incident_number TEXT,name TEXT,address TEXT,location_description TEXT,latitude REAL,longitude REAL,opened_at TEXT,type_id INTEGER,status_id INTEGER,priority_id INTEGER);
        CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER,can_view_incidents INTEGER,can_update_incidents INTEGER,can_view_restricted INTEGER);
        CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,access_level TEXT,revoked_at TEXT,expires_at TEXT);
        CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INTEGER);
        CREATE TABLE incident_types(id INTEGER,name TEXT);
        CREATE TABLE incident_statuses(id INTEGER,name TEXT,color TEXT);
        CREATE TABLE incident_priorities(id INTEGER,name TEXT,color TEXT);
        CREATE TABLE organization_facilities(id INTEGER,organization_id INTEGER,is_primary INTEGER,is_active INTEGER,map_visibility TEXT,latitude REAL,longitude REAL,name TEXT);
        CREATE TABLE damage_assessments(id INTEGER PRIMARY KEY,incident_id INTEGER,organization_id INTEGER,status TEXT,assessment_type TEXT,severity TEXT,verified_severity TEXT,address TEXT,location_description TEXT,updated_at TEXT,deleted_at TEXT);
        CREATE TABLE operational_map_collections(id INTEGER PRIMARY KEY,is_active INTEGER);
        CREATE TABLE operational_map_features(id INTEGER PRIMARY KEY,incident_id INTEGER,organization_id INTEGER,collection_id INTEGER,name TEXT,category TEXT,is_active INTEGER,properties_json TEXT,updated_at TEXT);
        CREATE TABLE weather_alerts(id INTEGER PRIMARY KEY,event_name TEXT,headline TEXT,area_description TEXT,severity TEXT,certainty TEXT,urgency TEXT,effective_at TEXT,onset_at TEXT,expires_at TEXT,ends_at TEXT,geometry_json TEXT,is_active INTEGER,provider_status TEXT);
        CREATE TABLE scheduled_jobs(job_key TEXT,interval_seconds INTEGER);
        ATTACH DATABASE ':memory:' AS information_schema;
        CREATE TABLE information_schema.COLUMNS(TABLE_SCHEMA TEXT,TABLE_NAME TEXT,COLUMN_NAME TEXT);
        INSERT INTO information_schema.COLUMNS VALUES('fixture','weather_alerts','geometry_json');
        INSERT INTO user_organizations VALUES(1,1,1,1,1,0);
        INSERT INTO organizations VALUES(1,'Agency A',1),(2,'Agency B',1),(3,'Inactive agency',0);
        INSERT INTO incident_types VALUES(1,'Test');
        INSERT INTO incident_statuses VALUES(1,'Open','blue');
        INSERT INTO incident_priorities VALUES(1,'Routine','blue');
        INSERT INTO incidents VALUES(1,1,0,NULL,'TEST-1','Fictional incident','','',40,-84,'2026-09-01',1,1,1),(2,2,0,NULL,'TEST-2','Other organization','','',40,-84,'2026-09-01',1,1,1);
        INSERT INTO operational_map_collections VALUES(1,1),(2,0);
        INSERT INTO scheduled_jobs VALUES('weather_alert_poll',300);");
    $insert=$pdo->prepare('INSERT INTO damage_assessments VALUES(?,?,?,?,?,?,?,?,?,?,?)');
    $insert->execute([1,1,1,'submitted','residential','major',null,'<script>unsafe</script>','',date('Y-m-d H:i:s'),null]);
    $insert->execute([2,1,1,'draft','residential','minor',null,'Deleted','',date('Y-m-d H:i:s'),'2026-01-01']);
    $insert->execute([3,2,2,'draft','residential','minor',null,'Unrelated','',date('Y-m-d H:i:s'),null]);
    $insert=$pdo->prepare('INSERT INTO operational_map_features VALUES(?,?,?,?,?,?,?,?,?)');
    foreach ([[1,1,1,1,1,'road_closure'],[2,1,1,1,0,'road_closure'],[3,2,2,1,1,'road_closure'],[4,1,1,2,1,'road_closure'],[5,1,3,1,1,'road_closure'],[6,1,1,1,1,'hazard']] as [$id,$incident,$org,$collection,$active,$category]) {
        $insert->execute([$id,$incident,$org,$collection,'Closure '.$id,$category,$active,json_encode(['reason'=>'Flooding','effective_at'=>'2026-01-01 00:00:00','expected_reopen_at'=>'2026-01-02 00:00:00']),date('Y-m-d H:i:s')]);
    }
    $geometry=['type'=>'Polygon','coordinates'=>[[[-85,39],[-83,39],[-83,41],[-85,41],[-85,39]]]];
    $outside=['type'=>'Polygon','coordinates'=>[[[-80,39],[-79,39],[-79,41],[-80,41],[-80,39]]]];
    $insert=$pdo->prepare('INSERT INTO weather_alerts VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
    foreach ([[1,1,'Actual',3600,$geometry,null],[2,1,'Actual',-3600,$geometry,null],[3,1,'Actual',3600,$outside,null],[4,0,'Actual',3600,$geometry,null],[5,1,'Test',3600,$geometry,null],[6,1,'Actual',3600,$geometry,date('Y-m-d H:i:s',time()-60)]] as [$id,$active,$status,$offset,$shape,$ends]) {
        $insert->execute([$id,'Alert '.$id,'Headline','Area','Severe','Observed','Immediate',date('Y-m-d H:i:s'),null,date('Y-m-d H:i:s',time()+$offset),$ends,json_encode($shape),$active,$status]);
    }
    Settings::$values['weather_alerts.last_success_at']=date('Y-m-d H:i:s');
    $context=SitrepOperationalContext::forIncident(1);
    $referenceMethod=new \ReflectionMethod(\App\Controllers\SitrepController::class,'visibleIncidentReference');
    function reference(int $id): array {
        global $referenceMethod;
        return $referenceMethod->invoke(new \App\Controllers\SitrepController(),['primary_incident_id'=>$id,'incident_number'=>'SECRET-NUMBER','incident_name'=>'SECRET-TITLE','current_situation'=>'Saved narrative']);
    }
    check(reference(1)['incident_name']==='SECRET-TITLE','Owned incident reference remains visible');
    check(reference(2)['incident_name']===null && reference(2)['incident_number']===null && reference(2)['primary_incident_id']===2 && reference(2)['current_situation']==='Saved narrative','Cross-organization metadata hidden without changing saved link or narrative');
    $hiddenReference=reference(2);
    require $root.'/app/Core/Migrations.php'; require $root.'/app/Core/SafeHtml.php';
    foreach(['index','show','report'] as $template){
        $source=file_get_contents($root.'/modules/eoc-coordination/Views/sitreps/'.$template.'.php');
        preg_match_all('/\$report\[\x27([^\x27]+)\x27\]/',$source,$keys);
        $base=array_fill_keys([...$keys[1],'executive_summary','impacts','actions_completed','planned_actions','resource_status','unmet_needs','weather_summary'],'');
        $base=array_merge($base,['id'=>9,'title'=>'Visible report','workflow_status'=>'draft','distribution_classification'=>'internal','revision_number'=>1,'period_start'=>'2026-09-01','period_end'=>'2026-09-02']);
        foreach([false,true] as $allowed){
            $report=array_merge($base,$allowed?reference(1):$hiddenReference);$reports=[$report];$revisions=[];$savedRiverSnapshots=[];
            $linkedContext=['formal_status'=>null,'activation'=>null,'period'=>null,'incident'=>null];
            ob_start();require $root.'/app/Views/sitreps/'.$template.'.php';$rendered=ob_get_clean();
            check($allowed ? str_contains($rendered,$template==='index'?'SECRET-NUMBER':'SECRET-TITLE') : (!str_contains($rendered,'SECRET-NUMBER')&&!str_contains($rendered,'SECRET-TITLE')&&!str_contains($rendered,'incidents/view?id=2')), $template.' renders authorized reference and suppresses denied metadata: '.($allowed?'allowed':'denied'));
        }
    }
    check(count($context['damage']['items'])===1 && $context['damage']['items'][0]['id']===1,'Non-deleted incident assessments include records without coordinates');
    check(count($context['closures']['items'])===1 && $context['closures']['items'][0]['id']===1,'Only incident-linked active closures in active collections and organizations appear');
    check($context['closures']['items'][0]['expected_reopen_at']==='2026-01-02 00:00:00','Past estimated reopening does not silently clear a local record');
    check(count($context['weather']['items'])===1 && $context['weather']['items'][0]['properties']['alert_id']===1,'Polygon matching excludes expired, ended, inactive, test and non-containing alerts');
    check(!$context['weather']['sync_delayed'] && $context['map_url']==='/EOCHUB/operational-map/incidents','Freshness and subfolder-safe map link');
    check(SitrepOperationalContext::forIncident(0)===null && SitrepOperationalContext::forIncident(2)===null,'Unlinked and cross-organization incidents expose no context');
    $pdo->exec("INSERT INTO incident_shares VALUES(2,1,'view',NULL,NULL)"); resetScope();
    check(reference(2)['incident_name']==='SECRET-TITLE','Active view share retains reference');
    check(SitrepOperationalContext::forIncident(2)['damage']['items'][0]['id']===3,'Explicit incident sharing follows existing assessment access');
    $pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=2'); resetScope();
    check(reference(2)['incident_name']===null,'Shared restricted reference is hidden');
    check(SitrepOperationalContext::forIncident(2)===null,'Shared access alone does not expose restricted incident sources');
    Auth::$permissions[]='incidents.view_restricted';
    check(SitrepOperationalContext::forIncident(2)===null,'Restricted permission also requires authorized owning-organization membership');
    $pdo->exec('INSERT INTO user_organizations VALUES(1,2,1,1,0,1)'); resetScope();
    check(SitrepOperationalContext::forIncident(2)!==null,'Restricted owning-organization access permits context');
    $pdo->exec('DELETE FROM user_organizations WHERE organization_id=2; UPDATE incidents SET is_restricted=0 WHERE id=2');
    $pdo->exec("UPDATE incident_shares SET expires_at='2000-01-01'"); resetScope();
    check(reference(2)['incident_name']===null,'Expired share hides reference');
    check(SitrepOperationalContext::forIncident(2)===null,'Expired sharing removes context');
    $pdo->exec("UPDATE incident_shares SET expires_at=NULL,revoked_at='2026-01-01'"); resetScope();
    check(reference(2)['incident_name']===null,'Revoked share hides reference');
    check(SitrepOperationalContext::forIncident(2)===null,'Revoked sharing removes context');
    $pdo->exec("UPDATE incidents SET voided_at='2026-01-01' WHERE id=1");
    check(reference(1)['incident_name']===null,'Voided reference is hidden');
    check(SitrepOperationalContext::forIncident(1)===null,'Voided incident is excluded');
    $pdo->exec('UPDATE incidents SET voided_at=NULL WHERE id=1');
    $permissions=Auth::$permissions; Auth::$permissions=[];
    check(reference(1)['incident_name']===null,'Missing incident permission hides owned reference');
    check(SitrepOperationalContext::forIncident(1)===null,'Incident permission is mandatory');
    Auth::$permissions=['incidents.view'];
    $restricted=SitrepOperationalContext::forIncident(1);
    check($restricted['damage']['state']==='unavailable' && !$restricted['damage']['items'] && !$restricted['map_url'],'Source permissions are enforced independently');
    Auth::$permissions=$permissions;
    Auth::$permissions=array_values(array_diff($permissions,['mapping.view']));
    $withoutMap=SitrepOperationalContext::forIncident(1);
    check($withoutMap['damage']['state']==='ready' && $withoutMap['closures']['state']==='unavailable' && $withoutMap['weather']['state']==='unavailable','Damage remains available without map permission; geographic context does not');
    Auth::$permissions=array_values(array_diff($permissions,['weather_alerts.view']));
    $withoutWeather=SitrepOperationalContext::forIncident(1);
    check($withoutWeather['closures']['state']==='ready' && $withoutWeather['weather']['state']==='unavailable' && $withoutWeather['location']===null,'Weather permission gates alerts and matching location');
    Auth::$permissions=$permissions;
    $modules=ModuleRegistry::$modules; ModuleRegistry::$modules=[];
    $disabled=SitrepOperationalContext::forIncident(1);
    check($disabled['damage']['state']==='unavailable' && !$disabled['map_url'],'Disabled modules expose no source records or links');
    ModuleRegistry::$modules=$modules;
    unset(ModuleRegistry::$modules['weather-alerts']);
    check(SitrepOperationalContext::forIncident(1)['weather']['state']==='unavailable','Disabled weather module does not expose its retained cache');
    ModuleRegistry::$modules=$modules;
    $pdo->exec('UPDATE incidents SET latitude=NULL,longitude=NULL WHERE id=1');
    $noLocation=SitrepOperationalContext::forIncident(1);
    check($noLocation['weather']['state']==='no_location' && count($noLocation['damage']['items'])===1 && count($noLocation['closures']['items'])===1,'Missing map location does not suppress damage or closures');
    $pdo->exec("INSERT INTO organization_facilities VALUES(1,1,1,1,'organization',40,-84,'Primary facility')");
    $fallback=SitrepOperationalContext::forIncident(1);
    check($fallback['location']['location_is_approximate'] && count($fallback['weather']['items'])===1,'Authorized facility fallback retains approximate provenance');
    $pdo->exec("UPDATE organization_facilities SET map_visibility='hidden'");
    check(SitrepOperationalContext::forIncident(1)['weather']['state']==='no_location','Hidden facility cannot supply weather location');
    $pdo->exec('UPDATE incidents SET latitude=40,longitude=-84 WHERE id=1');
    Settings::$values['weather_alerts.last_success_at']='2000-01-01';
    check(SitrepOperationalContext::forIncident(1)['weather']['sync_delayed'],'Delayed synchronization is explicit');
    for($i=10;$i<37;$i++) $pdo->exec("INSERT INTO damage_assessments SELECT $i,incident_id,organization_id,status,assessment_type,severity,verified_severity,address,location_description,updated_at,deleted_at FROM damage_assessments WHERE id=1");
    $limited=SitrepOperationalContext::forIncident(1);
    check(count($limited['damage']['items'])===25 && $limited['damage']['more'],'Bounded assessment list exposes overflow instead of false totals');
    for($i=10;$i<37;$i++) $pdo->exec("INSERT INTO operational_map_features SELECT $i,incident_id,organization_id,collection_id,name,category,is_active,properties_json,updated_at FROM operational_map_features WHERE id=1");
    $limited=SitrepOperationalContext::forIncident(1);
    check(count($limited['closures']['items'])===25 && $limited['closures']['more'],'Closure list is independently bounded and reports overflow');
    $linkedContext=['operational'=>$fallback,'generated_at'=>date('Y-m-d H:i:s')];$report=['period_start'=>'2026-09-01 00:00:00','period_end'=>'2026-09-02 00:00:00'];
    ob_start();require $root.'/app/Views/sitreps/operational-context.php';$html=ob_get_clean();
    check(!str_contains($html,'<script>unsafe</script>') && str_contains($html,'&lt;script&gt;unsafe'),'Source text is HTML escaped');
    check(str_contains($html,'Approximate location:') && str_contains($html,'not historical conditions') && str_contains($html,'/EOCHUB/damage-assessments/form?id=1'),'Rendered provenance, reporting-period separation and subfolder links');
    foreach (['description','incident_commander','reported_at','contained_at','closed_at','updated_at'] as $column) $pdo->exec('ALTER TABLE incidents ADD COLUMN '.$column.' TEXT');
    $pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=1');
    resetScope();
    $linkedMethod=new \ReflectionMethod(\App\Controllers\SitrepController::class,'linkedContext');
    $deniedContext=$linkedMethod->invoke(new \App\Controllers\SitrepController(),['organization_id'=>1,'activation_id'=>null,'operational_period_id'=>null,'primary_incident_id'=>1,'period_start'=>'2026-09-01','period_end'=>'2026-09-02']);
    check($deniedContext['incident']===null && !$deniedContext['activities'] && $deniedContext['operational']===null,'Controller also suppresses existing incident details and activity without restricted membership');
    $pdo->exec('UPDATE incidents SET is_restricted=0 WHERE id=1');
    resetScope();
    \App\Core\SingleAgencyMode::$active=true;
    $pdo->exec("UPDATE incident_shares SET revoked_at=NULL,expires_at=NULL WHERE incident_id=2");
    foreach([false,true] as $administrator){
        Auth::$admin=$administrator;resetScope();
        check(SitrepOperationalContext::forIncident(1)['damage']['state']==='ready','Configured agency remains accessible: '.($administrator?'administrator':'member'));
        check(SitrepOperationalContext::forIncident(2)===null&&reference(2)['incident_name']===null,'Configured agency rejects foreign legacy share: '.($administrator?'administrator':'member'));
    }
    \App\Core\IncidentAvailability::$active=false;resetScope();
    check(SitrepOperationalContext::forIncident(1)===null&&reference(1)['incident_name']===null,'Disabled incidents hide both live context and reference metadata');
    \App\Core\IncidentAvailability::$active=true;\App\Core\SingleAgencyMode::$active=false;Auth::$admin=false;resetScope();
    $pdo->exec('DROP TABLE damage_assessments');
    $failure=SitrepOperationalContext::forIncident(1);
    check($failure['damage']['state']==='error' && $failure['closures']['state']==='ready' && count(\App\Core\ErrorHandler::$errors)===1,'Missing source table fails independently and logs without exposing details');
    $print=file_get_contents($root.'/app/Views/sitreps/report.php');
    check(!str_contains($print,'linked-context') && !str_contains($print,'operational-context'),'Printable product does not include live context');
    echo "$count SITREP context checks passed using disposable in-memory SQLite fixtures and the real access-scope and map matching code. MySQL and hosted acceptance remain separate.\n";
}
