<?php
declare(strict_types=1);
require __DIR__.'/test-neris-foundation.php';

use App\Core\{Audit,Request};
use Modules\NerisReporting\Core\NerisDraftVersion;

$start=$checks;
$pdo->exec('ALTER TABLE neris_reports RENAME COLUMN missing_types TO incident_types_json');
$current=static fn()=> $pdo->query('SELECT * FROM neris_reports WHERE incident_id=1 AND organization_id=1')->fetch();
$first=$current();
$version=NerisDraftVersion::fingerprint($first);
check(strlen($version)===64,'Main-form version is bounded');
check($version===NerisDraftVersion::fingerprint([...$first,'fire_details_json'=>'unrelated detail edit']),'Independent detail fields do not invalidate the main form');
check($version!==NerisDraftVersion::fingerprint([...$first,'organization_id'=>2]),'Version is bound to its reporting owner');
check($version!==NerisDraftVersion::fingerprint([...$first,'incident_id'=>2]),'Version is bound to its incident');
Request::$values=[...$input,'draft_version'=>$version,'actions_tactics_text'=>'Fictional newer reporting summary'];
saved($controller->save(...),false);
$saved=$current();
check($saved['actions_tactics_text']==='Fictional newer reporting summary','Current form saves its summary');
$snapshots=$pdo->query('SELECT * FROM neris_report_snapshots')->fetchAll();
$auditCount=count(Audit::$events);
Request::$values=[...$input,'draft_version'=>$version,'actions_tactics_text'=>'Stale summary must not overwrite newer facts'];
denied($controller->save(...),409,false);
check($current()===$saved,'Stale form preserves the complete saved draft');
check(!$pdo->inTransaction(),'Stale-form failure releases transaction locks');
check(count(Audit::$events)===$auditCount,'Rejected form records no successful save');
check($pdo->query('SELECT * FROM neris_report_snapshots')->fetchAll()===$snapshots,'Existing snapshots are unchanged');
foreach([null,'','bad',strtoupper($version),[$version]] as $invalid){
    Request::$values=[...$input,'draft_version'=>$invalid];
    denied($controller->save(...),409,false);
}
check($current()===$saved,'Malformed or legacy forms leave the draft intact');
Request::$values=[...$input,'draft_version'=>NerisDraftVersion::fingerprint($saved),'actions_tactics_text'=>'Fictional refreshed reporting summary'];
saved($controller->save(...),false);
check($current()['actions_tactics_text']==='Fictional refreshed reporting summary','Reopened form can save');
$detailVersion=NerisDraftVersion::fingerprint($current());$supplement='{}';$pdo->prepare('UPDATE neris_reports SET fire_details_json=? WHERE incident_id=1')->execute([$supplement]);Request::$values=[...$input,'draft_version'=>$detailVersion,'actions_tactics_text'=>'Main summary after independent section edit'];saved($controller->save(...),false);check($current()['fire_details_json']===$supplement,'Main save preserves independent detail changes');
$beforeWorkflow=NerisDraftVersion::fingerprint($current());$pdo->exec("UPDATE neris_reports SET workflow_status='validation_ready' WHERE incident_id=1");Request::$values=[...$input,'draft_version'=>$beforeWorkflow];denied($controller->save(...),409,false);check($current()['workflow_status']==='validation_ready','Stale main form cannot reset a newer validation state');
$_before=$current();$pdo->exec('UPDATE neris_reports SET incident_id=99 WHERE incident_id=1');
$empty=NerisDraftVersion::fingerprint(null);
Request::$values=[...$input,'draft_version'=>$empty,'actions_tactics_text'=>'First new-draft tab'];
saved($controller->save(...),false);
check($current()['actions_tactics_text']==='First new-draft tab','A new form creates its own draft');
Request::$values=[...$input,'draft_version'=>$empty,'actions_tactics_text'=>'Second old new-draft tab'];
denied($controller->save(...),409,false);
check($current()['actions_tactics_text']==='First new-draft tab','Another empty-form tab cannot overwrite the new draft');
check((int)$pdo->query('SELECT COUNT(*) FROM neris_reports')->fetchColumn()===2,'Prior reporting draft is retained in the fixture');
echo 'NERIS main-draft version: '.($checks-$start)." additional checks passed. SQLite adaptation; native locking requires the MySQL workflow test.\n";
