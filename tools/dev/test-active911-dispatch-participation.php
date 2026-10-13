<?php
declare(strict_types=1);
namespace App\Core {class IncidentAvailability {public static function forAgency(int $id):bool{return true;}public static function requireAgency(int $id):void{}}}
namespace {
require dirname(__DIR__,2).'/modules/active911-cad/src/DispatchParticipation.php';
use Modules\Active911Cad\DispatchParticipation;
$p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$p->exec("CREATE TABLE organizations(id INTEGER,name TEXT,is_active INTEGER);INSERT INTO organizations VALUES(1,'Owner',1),(2,'Shared A',1),(3,'Shared B',1),(4,'Shared C',1),(5,'Shared D',1),(6,'Inactive',0),(7,'Unrelated',1);CREATE TABLE incidents(id INTEGER,organization_id INTEGER,voided_at TEXT);INSERT INTO incidents VALUES(9,1,NULL);CREATE TABLE incident_organizations(incident_id INTEGER,organization_id INTEGER,participation_status TEXT);INSERT INTO incident_organizations VALUES(9,2,'dispatched'),(9,3,'dispatched'),(9,4,'dispatched'),(9,5,'dispatched'),(9,6,'dispatched');CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,access_level TEXT,share_source TEXT,reason TEXT,shared_by INTEGER,shared_at TEXT,updated_at TEXT,revoked_at TEXT,expires_at TEXT,UNIQUE(incident_id,organization_id));INSERT INTO incident_shares VALUES(9,3,'manager','manual','Keep',1,NULL,NULL,NULL,NULL),(9,4,'view','manual','Revoked',1,NULL,NULL,'2020-01-01',NULL),(9,5,'view','manual','Expired',1,NULL,NULL,NULL,'2020-01-01')");
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Dispatch participation failed');$n++;}
$before=$p->query('SELECT * FROM incident_shares ORDER BY organization_id')->fetchAll(PDO::FETCH_ASSOC);
DispatchParticipation::shareNewParticipants($p,9,1,[1,2,2,3,4,5,6,7],1);
check($p->query('SELECT access_level FROM incident_shares WHERE organization_id=2')->fetchColumn()==='participate');
check($p->query('SELECT * FROM incident_shares WHERE organization_id>=3 ORDER BY organization_id')->fetchAll(PDO::FETCH_ASSOC)===$before);
check((int)$p->query('SELECT COUNT(*) FROM incident_shares WHERE organization_id IN(1,6,7)')->fetchColumn()===0);
DispatchParticipation::shareNewParticipants($p,9,1,[2,3,4,5],1);check((int)$p->query('SELECT COUNT(*) FROM incident_shares')->fetchColumn()===4);
$review=DispatchParticipation::review($p,9,[['organization_id'=>7,'proposal_state'=>'pending','proposal_role'=>'participant']],7);$by=[];foreach($review as $row)$by[$row['organization_id']]=$row;
check($by[1]['can_report']);check($by[2]['can_report']);check($by[3]['access']==='manager'&&$by[3]['can_report']);check($by[4]['access']==='revoked'&&!$by[4]['can_report']);check($by[5]['access']==='expired'&&!$by[5]['can_report']);check($by[7]['access']==='missing'&&$by[7]['participation']==='Not added');
check(DispatchParticipation::review($p,99,[])===[]);
$p->exec('ALTER TABLE incidents ADD is_restricted INTEGER DEFAULT 0;ALTER TABLE incident_organizations ADD role_name TEXT;ALTER TABLE incident_organizations ADD participation_type TEXT;ALTER TABLE incident_organizations ADD dispatched_at TEXT;ALTER TABLE incident_organizations ADD updated_by INTEGER;ALTER TABLE incident_organizations ADD updated_at TEXT;ALTER TABLE incident_organizations ADD created_at TEXT;CREATE TABLE cad_events(id INTEGER,organization_id INTEGER,dispatched_at TEXT);INSERT INTO cad_events VALUES(1,1,\'2026-10-11 14:00:00\');CREATE TABLE cad_incident_links(incident_id INTEGER,cad_event_id INTEGER,unlinked_at TEXT);INSERT INTO cad_incident_links VALUES(9,1,NULL);CREATE TABLE cad_event_agency_proposals(cad_event_id INTEGER,organization_id INTEGER,proposal_state TEXT);INSERT INTO cad_event_agency_proposals VALUES(1,7,\'pending\'),(1,4,\'accepted\')');
DispatchParticipation::addReviewed($p,1,9,7,1);check($p->query('SELECT participation_status FROM incident_organizations WHERE organization_id=7')->fetchColumn()==='dispatched');check($p->query('SELECT access_level FROM incident_shares WHERE organization_id=7')->fetchColumn()==='participate');
DispatchParticipation::addReviewed($p,1,9,4,1);check($p->query('SELECT revoked_at FROM incident_shares WHERE organization_id=4')->fetchColumn()==='2020-01-01');
foreach([[1,9,1],[1,99,7],[1,9,6]] as [$event,$incident,$agency]){try{DispatchParticipation::addReviewed($p,$event,$incident,$agency,1);throw new RuntimeException('Expected participation rejection');}catch(InvalidArgumentException){check(true);}}
$p->exec('UPDATE incidents SET is_restricted=1');try{DispatchParticipation::addReviewed($p,1,9,7,1);throw new RuntimeException('Expected restricted rejection');}catch(InvalidArgumentException){check(true);}
echo "$n participant sharing, ownership, access-preservation, and review checks passed.\n";

}
