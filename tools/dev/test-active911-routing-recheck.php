<?php
declare(strict_types=1);
namespace App\Core {
class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
class AgencyModules {public static function allows(string $module,int $agency):bool{return true;}}
}
namespace {
foreach(['CadParser','CadIngest','DispatchCoordinates','DispatchIdentity','RouteResolver','RouteMatch'] as $class)require dirname(__DIR__,2).'/modules/active911-cad/src/'.$class.'.php';
$database=$argv[1]??'';
if(!preg_match('/^ema_smoke_audit_[a-f0-9]{10}$/D',$database))throw new RuntimeException('Supply a newly created disposable audit database.');
$p=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$database,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);\App\Core\Database::$pdo=$p;
foreach([
'organizations'=>'id INT,is_active INT,allow_shared_dispatch_incident_creation INT',
'cad_provider_profiles'=>'id INT,provider_key VARCHAR(100)',
'cad_provider_connections'=>'id INT,organization_id INT NULL,connection_name VARCHAR(100),coordinate_source VARCHAR(20)',
'cad_connection_routes'=>'id INT,connection_id INT,organization_id INT,match_kind VARCHAR(30),match_value VARCHAR(190),priority INT,is_active INT',
'cad_connection_members'=>'id INT,connection_id INT,organization_id INT,member_type VARCHAR(30),external_key VARCHAR(190),display_name VARCHAR(190),is_active INT',
'cad_connection_route_participants'=>'route_id INT,organization_id INT,id INT',
'cad_agency_mappings'=>'provider_profile_id INT,external_agency_key VARCHAR(190),organization_id INT,is_active INT',
'cad_events'=>'id INT,provider_profile_id INT,payload_hash VARCHAR(64),organization_id INT NULL,latitude DOUBLE,longitude DOUBLE,normalized_json TEXT,last_seen_at DATETIME',
'cad_event_agency_proposals'=>'id INT AUTO_INCREMENT PRIMARY KEY,cad_event_id INT,external_agency_key VARCHAR(190),organization_id INT,proposal_role VARCHAR(30),proposal_state VARCHAR(30),reviewed_by INT NULL,reviewed_at DATETIME NULL,UNIQUE(cad_event_id,external_agency_key,organization_id)',
'cad_event_sources'=>'id INT AUTO_INCREMENT PRIMARY KEY,connection_id INT,cad_event_id INT,provider_event_id VARCHAR(190),external_agency_id VARCHAR(190),payload_hash VARCHAR(64),first_seen_at DATETIME,last_seen_at DATETIME,UNIQUE(connection_id,provider_event_id)',
'cad_event_routing_decisions'=>'cad_event_id INT,connection_id INT,organization_id INT NULL,matched_route_id INT NULL,matched_member_id INT NULL,resolution_type VARCHAR(100),explanation TEXT,context_json TEXT,created_at DATETIME'
] as $table=>$cols)$p->exec("CREATE TEMPORARY TABLE $table($cols)");
$p->exec("INSERT INTO organizations VALUES(1,1,1),(2,1,1),(3,1,1),(4,1,1),(5,1,1);INSERT INTO cad_provider_profiles VALUES(1,'active911');INSERT INTO cad_provider_connections VALUES(1,NULL,'Test','provider');INSERT INTO cad_event_agency_proposals(cad_event_id,external_agency_key,organization_id,proposal_role,proposal_state,reviewed_by) VALUES(10,'Shared route',2,'participant','pending',NULL),(10,'Shared route',3,'participant','accepted',1),(10,'Shared route',4,'participant','rejected',1),(10,'Shared route',5,'participant','rejected',NULL)");
$payload=json_encode(['event'=>['provider_event_id'=>'TEST-1','address'=>'Test intersection','city'=>'Example','details'=>'Synthetic','latitude'=>'40.5','longitude'=>'-84.3','dispatched_at'=>'2026-10-11 14:00:00']],JSON_THROW_ON_ERROR);
$q=$p->prepare('INSERT INTO cad_events VALUES(10,1,?,1,NULL,NULL,NULL,NULL)');$q->execute([hash('sha256',$payload)]);
$ingest=new \Modules\Active911Cad\CadIngest();$r=$ingest->fixture($payload,'active911',1,1);$n=0;
function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Routing recheck failed');$n++;}
check($r['state']==='duplicate');check($p->query('SELECT organization_id FROM cad_events')->fetchColumn()===null);check($p->query("SELECT proposal_state FROM cad_event_agency_proposals WHERE organization_id=2")->fetchColumn()==='rejected');check($p->query("SELECT proposal_state FROM cad_event_agency_proposals WHERE organization_id=3")->fetchColumn()==='accepted');
$sync=new ReflectionMethod($ingest,'syncRouteParticipants');$sync->invoke($ingest,$p,10,['participant_organization_ids'=>[2,3,4,5]]);
foreach([2=>'pending',3=>'accepted',4=>'rejected',5=>'pending'] as $id=>$state)check($p->query('SELECT proposal_state FROM cad_event_agency_proposals WHERE organization_id='.$id)->fetchColumn()===$state);
check((int)$p->query('SELECT COUNT(*) FROM cad_event_routing_decisions')->fetchColumn()===1);
echo "$n unmatched-owner, retired-proposal, accepted-history, and reviewer-rejection checks passed; temporary tables only.\n";
}
