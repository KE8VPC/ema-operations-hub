<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/active911-cad/src/RouteMatch.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/RouteResolver.php';
use Modules\Active911Cad\RouteMatch;
use Modules\Active911Cad\RouteResolver;
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Routing match failed');$n++;}
$values=['unit'=>'151, 641, 750, CERT, VBTFD','pagegroup'=>'TEAM_A','details'=>"[CERT]\r\nDispatched: 14:10:31\n[14:02:38] 750 ACK\n[14:04:54] 750 ONS/SMOKE SHOWING"];
foreach(['151','750','cert','VBTFD'] as $unit)check(RouteMatch::matches('unit',$unit,$values));
foreach(['75','50','151, 750'] as $unit)check(!RouteMatch::matches('unit',$unit,$values));
check(RouteMatch::matches('dispatch_label','CERT',$values));
check(RouteMatch::matches('dispatch_label','[CERT]',$values));
check(!RouteMatch::matches('dispatch_label','750',$values));
check(!RouteMatch::matches('dispatch_label','CERT',['details'=>'Call from [CERT] member']));
check(RouteMatch::matches('details','smoke showing',$values));
check(RouteMatch::matches('pagegroup','team_a',$values));
check(!RouteMatch::matches('pagegroup','TEAM',$values));
$p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$p->exec("CREATE TABLE cad_provider_connections(id INTEGER,organization_id INTEGER,connection_name TEXT);CREATE TABLE cad_connection_routes(id INTEGER,connection_id INTEGER,match_kind TEXT,match_value TEXT,organization_id INTEGER,priority INTEGER,is_active INTEGER);CREATE TABLE cad_connection_members(id INTEGER,connection_id INTEGER,member_type TEXT,external_key TEXT,organization_id INTEGER,display_name TEXT,is_active INTEGER);CREATE TABLE cad_connection_route_participants(route_id INTEGER,organization_id INTEGER,id INTEGER);INSERT INTO cad_provider_connections VALUES(1,99,'Test');INSERT INTO cad_connection_routes VALUES(1,1,'dispatch_label','CERT',2,10,1),(2,1,'unit','750',3,20,1),(3,1,'fallback','',4,100,1)");
$resolver=new RouteResolver();$parsed=['details'=>$values['details'],'unit_text'=>$values['unit'],'pagegroup'=>'TEAM_A'];
$r=$resolver->resolve($p,1,$parsed);check($r['organization_id']===2&&$r['matched_route_id']===1);
$p->exec('UPDATE cad_connection_routes SET priority=5 WHERE id=2');check($resolver->resolve($p,1,$parsed)['organization_id']===3);
$r=$resolver->resolve($p,1,['details'=>'No markers']);check($r['organization_id']===4);
$p->exec('DELETE FROM cad_connection_routes WHERE id=3');check($resolver->resolve($p,1,['details'=>'No markers'])['organization_id']===99);
echo "$n routing match and precedence checks passed.\n";
