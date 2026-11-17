<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/Core/HttpException.php';
require dirname(__DIR__,2).'/modules/active911-cad/src/DispatchParticipation.php';
use Modules\Active911Cad\DispatchParticipation;
$p=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$p->exec("CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,access_level TEXT,revoked_at TEXT);INSERT INTO incident_shares VALUES(9,3,'manager',NULL),(9,4,'view','2020-01-01');CREATE TABLE incident_organizations(incident_id INTEGER,organization_id INTEGER,participation_status TEXT);INSERT INTO incident_organizations VALUES(9,3,'dispatched')");
$n=0;function check(bool $ok,string $label):void{global $n;if(!$ok)throw new RuntimeException($label);$n++;}
$shares=$p->query('SELECT * FROM incident_shares')->fetchAll(PDO::FETCH_ASSOC);
$participants=$p->query('SELECT * FROM incident_organizations')->fetchAll(PDO::FETCH_ASSOC);
foreach([[1,2,3,4],[2,2],[]] as $ids){DispatchParticipation::shareNewParticipants($p,9,1,$ids,1);check($p->query('SELECT * FROM incident_shares')->fetchAll(PDO::FETCH_ASSOC)===$shares,'Retired automatic sharing preserves legacy rows');}
check(DispatchParticipation::review($p,9,[['organization_id'=>7,'proposal_state'=>'pending']],7)===[],'Retired agency grants have no review actions');
foreach([[1,9,7],[1,9,1],[1,99,7]] as [$event,$incident,$agency]){try{DispatchParticipation::addReviewed($p,$event,$incident,$agency,1);throw new RuntimeException('Retired grant unexpectedly succeeded');}catch(App\Core\HttpException $e){check($e->status===410,'Retired grant returns Gone');}}
check($p->query('SELECT * FROM incident_shares')->fetchAll(PDO::FETCH_ASSOC)===$shares,'No grants changed');
check($p->query('SELECT * FROM incident_organizations')->fetchAll(PDO::FETCH_ASSOC)===$participants,'Original participants preserved');
echo "$n retired dispatch-grant and legacy-preservation checks passed.\n";
