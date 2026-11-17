<?php
declare(strict_types=1);
namespace App\Core {class SingleAgencyMode {public static function organizationId():int{return 1;}}class Auth {public static function user():array{return ['id'=>1];}public static function isSystemAdmin():bool{return true;}}}
namespace {
require dirname(__DIR__,2).'/modules/active911-cad/src/RouteMatch.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/EventScope.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/UnitAgencyDirectory.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/ExplicitUnitTimes.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/UnitTimeSuggestions.php';
use Modules\Active911Cad\{ExplicitUnitTimes,UnitTimeSuggestions};
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new \RuntimeException('Explicit unit time assertion failed');$n++;}
$clean="[750]\nDispatched: 14:02:17\nEnroute: 14:04:41\nOn Scene: 14:04:43";
$mixed="[CERT]\nDispatched: 14:10:31\nLATITUDE: 40.4888962\nDispatched: 13:59:03\nWS: TEAM_A\n[14: 02:38] 750 ACK\nEnroute: 14:04:41\nOn Scene: 14:04:43";
$r=ExplicitUnitTimes::parse($clean);check(count($r)===1);check($r[0]['times']===['dispatch'=>'14:02:17','enroute_to_scene'=>'14:04:41','on_scene'=>'14:04:43']);
$r=ExplicitUnitTimes::parse($mixed);check(count($r)===1&&$r[0]['unit']==='CERT');check($r[0]['times']===['dispatch'=>'14:10:31']);
check(ExplicitUnitTimes::parse('[14:04:54] 750 ONS')===[]);check(ExplicitUnitTimes::parse('Wrecker ONS')===[]);
$r=ExplicitUnitTimes::parse($clean."\n[750]\nDispatched: 14:02:18");check(isset($r[0]['conflicts']['dispatch'])&&!isset($r[0]['times']['dispatch']));
$r=ExplicitUnitTimes::parse("[750]\nDispatched: 24:00:00\nEnroute: 14:04:41");check($r[0]['times']===[]);
$r=ExplicitUnitTimes::parse($clean);check(ExplicitUnitTimes::dated($r[0],null)===[]);check(ExplicitUnitTimes::dated($r[0],'2026-02-30 12:00:00')===[]);check(ExplicitUnitTimes::dated($r[0],'2026-10-11 14:00:00')['dispatch']==='2026-10-11T14:02:17');
$p=new \PDO('sqlite::memory:',null,null,[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION]);
$p->exec('CREATE TABLE organizations(id INTEGER,name TEXT);INSERT INTO organizations VALUES(1,\'A\'),(2,\'B\');CREATE TABLE cad_unit_agency_rules(id INTEGER,connection_id INTEGER,match_kind TEXT,unit_value TEXT,range_start INTEGER,range_end INTEGER,organization_id INTEGER,outside_agency_name TEXT);INSERT INTO cad_unit_agency_rules VALUES(1,1,\'exact\',\'750\',NULL,NULL,1,\'\'),(2,1,\'exact\',\'CERT\',NULL,NULL,2,\'\');CREATE TABLE cad_provider_connections(id INTEGER,organization_id INTEGER);INSERT INTO cad_provider_connections VALUES(1,1);CREATE TABLE cad_events(id INTEGER,organization_id INTEGER DEFAULT 1,details TEXT,dispatched_at TEXT,payload_hash TEXT);CREATE TABLE cad_event_sources(id INTEGER,cad_event_id INTEGER,connection_id INTEGER);CREATE TABLE cad_incident_links(incident_id INTEGER,cad_event_id INTEGER,unlinked_at TEXT)');
$q=$p->prepare('INSERT INTO cad_events(id,details,dispatched_at,payload_hash) VALUES(?,?,?,?)');$q->execute([1,$clean."\n".$mixed,'2026-10-11 14:00:00','hash-1']);$p->exec('INSERT INTO cad_event_sources VALUES(1,1,1);INSERT INTO cad_incident_links VALUES(9,1,NULL)');
$a=UnitTimeSuggestions::forIncident($p,9,1);$b=UnitTimeSuggestions::forIncident($p,9,2);check(count($a)===1&&$a[0]['unit']==='750');check($b===[]);check(UnitTimeSuggestions::forIncident($p,9,3)===[]);check(UnitTimeSuggestions::forIncident($p,10,1)===[]);
check(UnitTimeSuggestions::selected($a,1,'750')!==null);check(UnitTimeSuggestions::selected($a,1,'CERT')===null);
$p->exec('UPDATE cad_events SET organization_id=2');check(UnitTimeSuggestions::forIncident($p,9,1)===[]);$p->exec('UPDATE cad_events SET organization_id=NULL');check(count(UnitTimeSuggestions::forIncident($p,9,1))===1);$p->exec('UPDATE cad_provider_connections SET organization_id=2');check(UnitTimeSuggestions::forIncident($p,9,1)===[]);$p->exec('UPDATE cad_provider_connections SET organization_id=1;UPDATE cad_events SET organization_id=1');
$oldHash=$a[0]['hash'];$q=$p->prepare('UPDATE cad_events SET details=? WHERE id=1');$q->execute([str_replace('14:04:43','14:04:44',$clean)]);check(UnitTimeSuggestions::forIncident($p,9,1)[0]['hash']!==$oldHash);
$p->exec("UPDATE cad_incident_links SET unlinked_at='2026-10-11'");check(UnitTimeSuggestions::forIncident($p,9,1)===[]);
echo "$n explicit-unit block, source date, ownership, linked-call, and stale-source checks passed.\n";
}
