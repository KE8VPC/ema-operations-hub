<?php
declare(strict_types=1);
namespace App\Core {
class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
class AgencyModules {public static function allows(string $module,int $agency):bool{return true;}}
class ModuleRegistry {public static function enabled():array{return ['incidents'=>true];}}
class Audit {public static function log(...$args):void{}}
class EventBus {public static function publish(...$args):void{}}
class OperationalNotifications {public static int $count=0;public static function incidentCreated(...$args):void{self::$count++;}}
class IncidentSharing {public static function applyAutomatic(...$args):void{}}
}
namespace Modules\Active911Cad {
class KeywordClassifier {public static function automaticType(...$args):array{return ['type_id'=>1,'type_name'=>'Test type','source'=>'route'];}public static function record(...$args):void{}}
class IncidentPriority {public static function resolve(...$args):int{return 1;}}
}
namespace {
require dirname(__DIR__,2).'/app/Core/IncidentAvailability.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/DispatchParticipation.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/Active911Importer.php';
use App\Core\{Database,OperationalNotifications};
$database=$argv[1]??'';
if(!preg_match('/^ema_smoke_audit_[a-f0-9]{10}$/D',$database))throw new RuntimeException('Supply a newly created disposable audit database.');
$p=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$database,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$p;
foreach([
'organizations'=>'id INT,name VARCHAR(100),is_active INT,allow_shared_dispatch_incident_creation INT',
'cad_provider_connections'=>'id INT,organization_id INT,updated_by INT',
'cad_events'=>'id INT,provider_profile_id INT,review_state VARCHAR(30),reviewed_by INT,reviewed_at DATETIME,review_note TEXT',
'incident_statuses'=>'id INT,slug VARCHAR(50),is_active INT,sort_order INT',
'incidents'=>'id BIGINT AUTO_INCREMENT PRIMARY KEY,organization_id INT,incident_number VARCHAR(100),name VARCHAR(190),type_id INT,status_id INT,priority_id INT,description TEXT,address VARCHAR(255),location_description VARCHAR(255),latitude DOUBLE,longitude DOUBLE,is_restricted INT,record_classification VARCHAR(50),reported_at DATETIME,opened_at DATETIME,created_by INT,updated_by INT,created_at DATETIME,updated_at DATETIME,voided_at DATETIME NULL',
'cad_incident_links'=>'cad_event_id INT,incident_id INT,link_type VARCHAR(30),linked_by INT,linked_at DATETIME,unlinked_at DATETIME NULL',
'incident_organizations'=>'incident_id INT,organization_id INT,role_name VARCHAR(100),participation_type VARCHAR(30),participation_status VARCHAR(30),dispatched_at DATETIME,updated_by INT,updated_at DATETIME,created_at DATETIME,UNIQUE(incident_id,organization_id)',
'incident_shares'=>'incident_id INT,organization_id INT,access_level VARCHAR(30),share_source VARCHAR(60),reason TEXT,shared_by INT,shared_at DATETIME,updated_at DATETIME,expires_at DATETIME NULL,revoked_at DATETIME NULL,UNIQUE(incident_id,organization_id)'
] as $table=>$cols)$p->exec("CREATE TEMPORARY TABLE $table($cols)");
$p->exec("INSERT INTO organizations VALUES(1,'A',1,1),(2,'B',1,0),(3,'C',1,1);INSERT INTO cad_provider_connections VALUES(1,1,1);INSERT INTO incident_statuses VALUES(1,'open',1,1);INSERT INTO cad_events(id,provider_profile_id,review_state) VALUES(1,1,'pending'),(2,1,'pending'),(3,1,'pending')");
$importer=new \Modules\Active911Cad\Active911Importer();$create=new ReflectionMethod($importer,'createDevelopmentIncident');$event=['dispatched_at'=>'2026-10-11 14:02:17','details'=>'Synthetic test','latitude'=>40.5,'longitude'=>-84.3];$n=0;
function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Automatic agency creation failed');$n++;}
$create->invoke($importer,1,1,1,$event,1,[2]);check((int)$p->query('SELECT COUNT(*) FROM incidents')->fetchColumn()===1);check($p->query('SELECT access_level FROM incident_shares WHERE organization_id=2')->fetchColumn()==='participate');
$create->invoke($importer,1,1,1,$event,1,[2]);check((int)$p->query('SELECT COUNT(*) FROM incidents')->fetchColumn()===1);check(OperationalNotifications::$count===1);
try{$create->invoke($importer,2,2,1,$event,1,[]);throw new Exception('Expected agency consent rejection');}catch(RuntimeException $e){check(str_contains($e->getMessage(),'has not enabled shared dispatch'));}
check((int)$p->query('SELECT COUNT(*) FROM incidents')->fetchColumn()===1);
$p->exec('UPDATE organizations SET allow_shared_dispatch_incident_creation=1 WHERE id=2');
foreach([[3,3],[2,2]] as [$alert,$agency])$create->invoke($importer,$alert,$agency,1,$event,1,[]);
check((int)$p->query('SELECT COUNT(*) FROM incidents')->fetchColumn()===3);
check(array_map('intval',$p->query('SELECT organization_id FROM incidents ORDER BY organization_id')->fetchAll(PDO::FETCH_COLUMN))===[1,2,3]);
check((int)$p->query('SELECT COUNT(DISTINCT cad_event_id) FROM cad_incident_links')->fetchColumn()===3);check(OperationalNotifications::$count===3);
echo "$n automatic creation/share/duplicate/consent checks passed; temporary tables and notification stubs only.\n";
}
