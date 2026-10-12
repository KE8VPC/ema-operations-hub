<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/active911-cad/src/RouteOrder.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/MemberEditor.php';
use Modules\Active911Cad\RouteOrder;
use Modules\Active911Cad\MemberEditor;
$p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$p->exec("CREATE TABLE cad_connection_routes(id INTEGER PRIMARY KEY,connection_id INTEGER,priority INTEGER,updated_at TEXT);INSERT INTO cad_connection_routes VALUES(1,1,100,NULL),(2,1,100,NULL),(3,2,10,NULL);CREATE TABLE cad_connection_members(id INTEGER PRIMARY KEY,connection_id INTEGER,member_type TEXT,external_key TEXT,display_name TEXT,organization_id INTEGER,updated_at TEXT);INSERT INTO cad_connection_members VALUES(1,1,'unit','750','Test unit',7,NULL),(2,1,'unit','751','Other unit',7,NULL),(3,2,'unit','750','Foreign',8,NULL)");
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Settings edit assertion failed');$n++;}
function rejected(callable $call):void{try{$call();}catch(InvalidArgumentException){check(true);return;}throw new RuntimeException('Expected rejection');}
$rows=$p->query('SELECT id,priority FROM cad_connection_routes WHERE connection_id=1 ORDER BY priority,id')->fetchAll(PDO::FETCH_ASSOC);$signature=RouteOrder::signature($rows);
rejected(fn()=>RouteOrder::save($p,1,[2,3],$signature));
rejected(fn()=>RouteOrder::save($p,1,[1,1],$signature));
rejected(fn()=>RouteOrder::save($p,1,[1],$signature));
RouteOrder::save($p,1,[2,1],$signature);
check($p->query('SELECT id FROM cad_connection_routes WHERE connection_id=1 ORDER BY priority,id')->fetchAll(PDO::FETCH_COLUMN)===[2,1]);
check((int)$p->query('SELECT priority FROM cad_connection_routes WHERE id=3')->fetchColumn()===10);
rejected(fn()=>RouteOrder::save($p,1,[1,2],$signature));
MemberEditor::save($p,1,1,'752','Corrected unit');
$row=$p->query('SELECT * FROM cad_connection_members WHERE id=1')->fetch(PDO::FETCH_ASSOC);
check($row['external_key']==='752'&&$row['display_name']==='Corrected unit'&&(int)$row['organization_id']===7&&$row['member_type']==='unit');
rejected(fn()=>MemberEditor::save($p,1,3,'753','Foreign edit'));
rejected(fn()=>MemberEditor::save($p,1,1,'751','Duplicate'));
rejected(fn()=>MemberEditor::save($p,1,1,'','Blank'));
check($p->query('SELECT display_name FROM cad_connection_members WHERE id=3')->fetchColumn()==='Foreign');
echo "$n settings ordering, stale-page, and label ownership checks passed.\n";
