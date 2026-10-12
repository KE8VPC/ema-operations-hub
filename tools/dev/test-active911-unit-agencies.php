<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/active911-cad/src/RouteMatch.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/UnitAgencyDirectory.php';
use Modules\Active911Cad\UnitAgencyDirectory;
$p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$p->exec('CREATE TABLE organizations(id INTEGER,name TEXT,is_active INTEGER);INSERT INTO organizations VALUES(1,\'Agency A\',1),(2,\'Agency B\',1),(3,\'Inactive\',0);CREATE TABLE cad_unit_agency_rules(id INTEGER PRIMARY KEY,connection_id INTEGER,match_kind TEXT,unit_value TEXT,range_start INTEGER,range_end INTEGER,organization_id INTEGER,outside_agency_name TEXT,created_by INTEGER,created_at TEXT,updated_at TEXT)');
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Unit agency check failed');$n++;}
function rejected(callable $call):void{try{$call();}catch(InvalidArgumentException){check(true);return;}throw new RuntimeException('Expected invalid assignment');}
$range=['match_kind'=>'range','range_start'=>100,'range_end'=>199,'organization_id'=>1];UnitAgencyDirectory::save($p,1,7,$range);
UnitAgencyDirectory::save($p,1,7,['match_kind'=>'range','range_start'=>600,'range_end'=>699,'organization_id'=>2]);
UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'CERT','organization_id'=>1]);
UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'VBTFD','outside_agency_name'=>'Outside Mutual Aid']);
$rows=UnitAgencyDirectory::rows($p,1);$audit=UnitAgencyDirectory::inspect('151, 641, CERT, VBTFD, 750, 151',$rows);
check(count($audit)===5);check($audit[0]['organization_id']===1);check($audit[1]['organization_id']===2);check($audit[2]['organization_id']===1);check($audit[3]['outside']&&$audit[3]['agency_name']==='Outside Mutual Aid');check($audit[4]['state']==='unmapped');
UnitAgencyDirectory::save($p,1,7,['match_kind'=>'range','range_start'=>150,'range_end'=>160,'organization_id'=>2]);check(UnitAgencyDirectory::inspect('151',UnitAgencyDirectory::rows($p,1))[0]['state']==='conflict');
UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'151','organization_id'=>2]);$r=UnitAgencyDirectory::inspect('151',UnitAgencyDirectory::rows($p,1))[0];check($r['organization_id']===2&&$r['matched_by']==='exact');
rejected(fn()=>UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'cert','organization_id'=>2]));
rejected(fn()=>UnitAgencyDirectory::save($p,1,7,$range));
rejected(fn()=>UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'A,B','organization_id'=>1]));
rejected(fn()=>UnitAgencyDirectory::save($p,1,7,['match_kind'=>'range','range_start'=>199,'range_end'=>100,'organization_id'=>1]));
rejected(fn()=>UnitAgencyDirectory::save($p,1,7,['match_kind'=>'exact','unit_value'=>'X','organization_id'=>3]));
rejected(fn()=>UnitAgencyDirectory::save($p,2,7,['rule_id'=>1,'match_kind'=>'exact','unit_value'=>'X','outside_agency_name'=>'Outside']));
rejected(fn()=>UnitAgencyDirectory::delete($p,2,1));
UnitAgencyDirectory::save($p,1,7,['rule_id'=>3,'match_kind'=>'exact','unit_value'=>'TEAM_A','organization_id'=>2]);
check(UnitAgencyDirectory::inspect('CERT',UnitAgencyDirectory::rows($p,1))[0]['state']==='unmapped');
check(UnitAgencyDirectory::inspect('team_a',UnitAgencyDirectory::rows($p,1))[0]['organization_id']===2);
UnitAgencyDirectory::delete($p,1,4);check(UnitAgencyDirectory::inspect('VBTFD',UnitAgencyDirectory::rows($p,1))[0]['state']==='unmapped');
check(UnitAgencyDirectory::rows($p,2)===[]);
check(UnitAgencyDirectory::inspect('151A',UnitAgencyDirectory::rows($p,1))[0]['state']==='unmapped');
echo "$n unit ownership/range/outside-agency/edit/delete checks passed.\n";
