<?php
namespace App\Core {class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}}
namespace {
require dirname(__DIR__,2).'/modules/active911-cad/src/IncidentPriority.php';
use Modules\Active911Cad\IncidentPriority;
$p=new PDO('sqlite::memory:');$p->exec("CREATE TABLE incident_priorities(id INTEGER,name TEXT,level INTEGER,is_active INTEGER);CREATE TABLE cad_value_mappings(id INTEGER,provider_profile_id INTEGER,mapping_kind TEXT,external_value TEXT,incident_priority_id INTEGER,is_active INTEGER);INSERT INTO incident_priorities VALUES(1,'Low',1,1),(2,'Normal',2,1),(3,'High',3,1),(4,'Critical',4,0);INSERT INTO cad_value_mappings VALUES(1,1,'priority','URGENT',3,1),(2,1,'priority','STOPPED',4,1),(3,1,'priority','OLD',1,0),(4,2,'priority','OTHER AGENCY',1,1),(5,1,'priority','',1,1)");
$count=0;function check($value,$label){global $count;if(!$value)throw new RuntimeException($label);$count++;}
foreach([null,'','   ','unknown','STOPPED','OLD','OTHER AGENCY'] as $value)check(IncidentPriority::resolve($p,1,$value)===2,'Normal fallback');check(IncidentPriority::resolve($p,1,'urgent')===3,'Active mapped priority wins');$p->exec('UPDATE incident_priorities SET is_active=0 WHERE id=2');try{IncidentPriority::resolve($p,1,null);throw new RuntimeException('Expected missing Normal rejection');}catch(App\Core\HttpException $e){check($e->status===409,'No silent Low fallback');}check(IncidentPriority::resolve($p,1,'urgent')===3,'Valid mapping independent of missing Normal');echo "$count Active911 incident priority checks passed.\n";
}
