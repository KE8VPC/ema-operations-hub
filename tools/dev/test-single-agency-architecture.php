<?php
declare(strict_types=1);
namespace App\Core {
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class Settings {public static array $values=[];public static function get(string $key,mixed $default=''):mixed{return self::$values[$key]??$default;}}
    class SiteDefaultAgency {const KEY='administration.default_agency_id';}
    class Auth {public static bool $admin=true;public static bool $permission=true;public static function requireLogin():void{}public static function user():array{return ['id'=>7,'organization_id'=>1,'organization_name'=>'Local agency'];}public static function isSystemAdmin():bool{return self::$admin;}public static function can(string $permission):bool{return self::$permission;}public static function requirePermission(string $permission):void{if(!self::$permission)throw new HttpException(403,'Denied');}}
    class AgencyScope {public static function organizationIds():array{return [1];}public static function incidentSql(string $alias):array{return ["$alias.organization_id=?",[SingleAgencyMode::organizationId()]];}public static function restrictionSql(string $alias):array{return ['1=1',[]];}public static function incidentCan(int $id,string $level):bool{return true;}}
    class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{$q=$pdo->prepare("SELECT 1 FROM sqlite_master WHERE type='table' AND name=?");$q->execute([$table]);return (bool)$q->fetchColumn();}}
    class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
    class ModuleRegistry {public static bool $active=true;public static function requireActive(string $id):void{if(!self::$active)throw new HttpException(409,'Disabled');}}
    class AgencyModules {public static function requireForUser(string $id):void{}}
    class Request {public static function isPost():bool{return true;}public static array $data=[];public static function input(string $key,mixed $default=null):mixed{return self::$data[$key]??$default;}}
    class Audit {public static function log(...$args):void{}}
    class Session {public static function flash(...$args):void{}}
    class Redirect extends \RuntimeException {}
    class Url {public static function redirect(string $path):never{throw new Redirect($path);}}
}
namespace {
    use App\Core\{Auth,Csrf,Database,HttpException,InstallationBoundary,ModuleRegistry,ParticipatingAgencies,Redirect,Request,Settings,SingleAgencyMode};
    use Modules\AgencySharing\LinkController;
    define('ROOT_PATH',dirname(__DIR__,2));
    foreach(['HttpException','SingleAgencyMode','InstallationBoundary','ParticipatingAgencies'] as $file)require ROOT_PATH.'/app/Core/'.$file.'.php';require ROOT_PATH.'/modules/agency-sharing/src/LinkController.php';
    class FixturePdo extends \Pdo\Sqlite {
        public function prepare(string $sql,array $options=[]):\PDOStatement|false{
            if(str_contains($sql,'ON DUPLICATE KEY UPDATE')){
                $conflict=str_contains($sql,'INSERT INTO incident_participating_agencies')?'incident_id,participating_agency_id':'participating_agency_id';
                $sql=str_replace('ON DUPLICATE KEY UPDATE','ON CONFLICT('.$conflict.') DO UPDATE SET',$sql);
                $sql=preg_replace('/VALUES\(([a-z_]+)\)/','excluded.$1',$sql);
            }
            return parent::prepare($sql,$options);
        }
    }
    $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;$pdo->createFunction('NOW',fn()=>'2026-10-26 15:00:00');
    $pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INT);INSERT INTO organizations VALUES(1,'Local agency',1),(2,'Legacy unrelated tenant',1);
        CREATE TABLE users(id INTEGER PRIMARY KEY,organization_id INT);INSERT INTO users VALUES(7,1),(8,2);
        CREATE TABLE user_organizations(user_id INT,organization_id INT,is_active INT);
        CREATE TABLE incidents(id INT PRIMARY KEY,organization_id INT);INSERT INTO incidents VALUES(1,1),(2,2);
        CREATE TABLE incident_organizations(id INT,incident_id INT,organization_id INT,participation_status TEXT);INSERT INTO incident_organizations VALUES(42,1,2,'released');
        CREATE TABLE incident_shares(incident_id INT,organization_id INT);INSERT INTO incident_shares VALUES(1,2);
        CREATE TABLE participating_agencies(id INTEGER PRIMARY KEY,owner_organization_id INT,name TEXT,abbreviation TEXT,notes TEXT,is_active INT,created_by INT,updated_by INT,created_at TEXT,updated_at TEXT);
        CREATE TABLE incident_participating_agencies(id INTEGER PRIMARY KEY,incident_id INT,participating_agency_id INT,agency_name TEXT,role_name TEXT,participation_type TEXT,participation_status TEXT,dispatched_at TEXT,arrived_at TEXT,released_at TEXT,updated_by INT,created_at TEXT,updated_at TEXT,UNIQUE(incident_id,participating_agency_id));
        CREATE TABLE agency_peer_links(id INTEGER PRIMARY KEY,owner_organization_id INT,participating_agency_id INT UNIQUE,installation_url TEXT,updated_by INT,created_at TEXT,updated_at TEXT);");
    $n=0;$check=static function(bool $ok,string $message)use(&$n):void{if(!$ok)throw new RuntimeException($message);$n++;};
    $denied=static function(callable $fn,int $status)use($check):void{try{$fn();throw new RuntimeException('Missing denial');}catch(HttpException $e){$check($e->status===$status,'Expected denial '.$status);}};
    Settings::$values=['installation.mode'=>'multi_agency',SingleAgencyMode::KEY=>'1'];
    $check(SingleAgencyMode::enabled(),'Legacy mode setting cannot enable multiple agencies');
    $check(SingleAgencyMode::organizationId()===1,'Configured identifier preserved');
    $check(array_column(SingleAgencyMode::organizations(),'id')===[1],'Directory does not expose legacy tenants');
    $check(!SingleAgencyMode::canCreateAgency(),'Second local tenant cannot be created');
    $check(SingleAgencyMode::allowsUser(7)&&!SingleAgencyMode::allowsUser(8),'Accounts remain scoped to the configured agency');
    unset(Settings::$values[SingleAgencyMode::KEY]);$check(SingleAgencyMode::organizationId()===0,'Ambiguous legacy database fails closed');
    Settings::$values[SingleAgencyMode::KEY]='999';$check(SingleAgencyMode::organizationId()===0,'Invalid explicit identity never falls back to another agency');
    Settings::$values[SingleAgencyMode::KEY]='1';
    foreach(['/workspaces','/workspaces/default-agency/enter','/admin/agency-preview/start','/admin/agency-relationships','/admin/organizations/transfer','/admin/incidents/reassign','/incidents/share/revoke','/cad-intake/add-routed-participant','/operational-map/workspaces/sharing','/admin/situational-awareness/dashboard/shares'] as $path)$check(InstallationBoundary::retired($path),'Retired endpoint '.$path);
    foreach(['incidents.share','agency_relationships.manage','mapping.workspaces.share'] as $permission)$check(InstallationBoundary::retiredPermission($permission),'Retired grant is ineffective '.$permission);
    $check(!InstallationBoundary::retiredPermission('agency_sharing.manage'),'Prepared API-link permission is separate from old sharing grants');
    $denied(fn()=>InstallationBoundary::guard('/workspaces'),410);$denied(fn()=>InstallationBoundary::guard('/admin/agency-relationships'),410);
    foreach(['/incidents/create','/admin/participating-agencies','/admin/agency-links','/operational-map/workspaces','/account/two-factor/setup'] as $path)$check(!InstallationBoundary::retired($path),'Operational/security endpoint preserved '.$path);
    $agency=ParticipatingAgencies::saveDirectory(0,'Manual Mutual Aid','MMA','Recorded by local operator',true,7);
    $data=['role'=>'Support','type'=>'mutual_aid','status'=>'on_scene','dispatched'=>null,'arrived'=>null,'released'=>null];
    ParticipatingAgencies::saveParticipation(1,$agency,$data,7);
    $check((int)$pdo->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===2,'Manual record creates no tenant');
    $check((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn()===2,'Manual record creates no user');
    $check((int)$pdo->query('SELECT COUNT(*) FROM incident_shares')->fetchColumn()===1,'Manual record grants no access and preserves old share evidence');
    $check(count(ParticipatingAgencies::forIncident(1))===2,'Manual and historical participation both retained');
    $denied(fn()=>ParticipatingAgencies::forIncident(2),404);$denied(fn()=>ParticipatingAgencies::saveParticipation(2,$agency,$data,7),404);
    $pdo->exec("INSERT INTO participating_agencies(id,owner_organization_id,name,is_active) VALUES(99,2,'Other tenant directory',1)");
    $check(count(ParticipatingAgencies::directory())===1,'Foreign directory records excluded');
    $denied(fn()=>ParticipatingAgencies::saveDirectory(99,'Changed','','',true,7),404);$denied(fn()=>ParticipatingAgencies::saveParticipation(1,99,$data,7),422);
    ParticipatingAgencies::saveDirectory($agency,'Renamed directory','','',true,7);ParticipatingAgencies::saveParticipation(1,$agency,$data,7);
    $check($pdo->query('SELECT agency_name FROM incident_participating_agencies')->fetchColumn()==='Manual Mutual Aid','Saved participation name is fixed source evidence');
    ParticipatingAgencies::saveDirectory($agency,'Renamed directory','','',false,7);$check(ParticipatingAgencies::directory()===[],'Inactive contact not selectable');
    $check(count(ParticipatingAgencies::forIncident(1))===2,'Deactivation retains incident evidence');
    ParticipatingAgencies::saveDirectory($agency,'Manual Mutual Aid','','',true,7);
    $check(LinkController::EXCHANGE_ENABLED===false,'No exchange can be enabled');
    foreach(['http://agency.example/hub','https://u:p@agency.example/hub','https://agency.example/hub?token=secret','https://agency.example/hub#fragment'] as $url)$denied(fn()=>LinkController::validateUrl($url),422);
    $check(LinkController::validateUrl('https://agency.example/hub/')==='https://agency.example/hub','Final installation path preserved');
    $controller=new LinkController();Request::$data=['participating_agency_id'=>$agency,'installation_url'=>'https://agency.example/hub'];try{$controller->save();}catch(Redirect){}
    $check((int)$pdo->query('SELECT COUNT(*) FROM agency_peer_links')->fetchColumn()===1,'Prepared link saved locally');
    Request::$data['enable_exchange']='1';$denied(fn()=>$controller->save(),422);unset(Request::$data['enable_exchange']);Request::$data['participating_agency_id']=99;$denied(fn()=>$controller->save(),422);
    Csrf::$valid=false;$denied(fn()=>$controller->save(),419);Csrf::$valid=true;Auth::$permission=false;$denied(fn()=>new LinkController(),403);Auth::$permission=true;ModuleRegistry::$active=false;$denied(fn()=>new LinkController(),409);
    ModuleRegistry::$active=true;
    require ROOT_PATH.'/app/Controllers/IncidentController.php';
    $pdo->exec("ALTER TABLE incidents ADD COLUMN type_id INT DEFAULT 1;ALTER TABLE incidents ADD COLUMN status_id INT DEFAULT 1;ALTER TABLE incidents ADD COLUMN priority_id INT DEFAULT 1;
        CREATE TABLE incident_types(id INT,name TEXT,color TEXT);INSERT INTO incident_types VALUES(1,'Test','blue');
        CREATE TABLE incident_statuses(id INT,name TEXT,slug TEXT,color TEXT,is_closed INT);INSERT INTO incident_statuses VALUES(1,'Open','open','blue',0);
        CREATE TABLE incident_priorities(id INT,name TEXT,color TEXT);INSERT INTO incident_priorities VALUES(1,'Normal','blue');");
    $incidentController=new App\Controllers\IncidentController();
    $date=new ReflectionMethod($incidentController,'date');$coordinate=new ReflectionMethod($incidentController,'coordinate');
    $check($date->invoke($incidentController,'')===null,'Incident date helper retained');
    $check($coordinate->invoke($incidentController,'40.5',-90,90,'latitude')==='40.5000000','Incident coordinate validation retained');
    Request::$data=['incident_id'=>1,'agency_name'=>'Controller-entered outside agency','participation_type'=>'mutual_aid','participation_status'=>'assigned'];
    try{$incidentController->addParticipant();}catch(Redirect){}
    $check((int)$pdo->query('SELECT COUNT(*) FROM incident_participating_agencies')->fetchColumn()===2,'Real incident controller saves manual participation');
    $check((int)$pdo->query('SELECT COUNT(*) FROM incident_shares')->fetchColumn()===1,'Real incident controller adds no access grant');
    Request::$data['organization_id']=2;$denied(fn()=>$incidentController->addParticipant(),422);unset(Request::$data['organization_id']);
    Request::$data['grant_access']='1';$denied(fn()=>$incidentController->addParticipant(),422);unset(Request::$data['grant_access']);
    Request::$data['incident_id']=2;$denied(fn()=>$incidentController->addParticipant(),404);Request::$data['incident_id']=1;
    Request::$data['dispatched_at']='2026-10-26T15:00';Request::$data['released_at']='2026-10-26T14:00';$denied(fn()=>$incidentController->addParticipant(),422);unset(Request::$data['dispatched_at'],Request::$data['released_at']);
    Csrf::$valid=false;$denied(fn()=>$incidentController->addParticipant(),419);Csrf::$valid=true;Auth::$permission=false;$denied(fn()=>$incidentController->addParticipant(),403);Auth::$permission=true;
    require ROOT_PATH.'/modules/agency-procedures/src/DocumentChangePolicy.php';
    $reviewer=new ReflectionMethod(Modules\AgencyProcedures\DocumentChangePolicy::class,'external');
    $check($reviewer->invoke(null,['owner_organization_id'=>1])===true,'Existing administrator review authority retained');
    $check($reviewer->invoke(null,['owner_organization_id'=>2])===false,'Administrator cannot review another legacy tenant through document workflow');
    Auth::$admin=false;$check($reviewer->invoke(null,['owner_organization_id'=>1,'requested_by'=>7])===false,'Requester cannot self-approve');$check($reviewer->invoke(null,['owner_organization_id'=>1,'requested_by'=>8])===true,'Another local approver may review');Auth::$admin=true;
    $pdo->exec('CREATE TABLE document_library_change_requests(id INT)');
    $denied(fn()=>Modules\AgencyProcedures\DocumentChangePolicy::create(['id'=>1,'organization_id'=>1],'revision','Outside review',2),422);
    echo "$n permanent single-agency/manual participation/link preparation checks passed (real helpers, SQLite dialect adapter; no provider or hosted traffic).\n";
}
