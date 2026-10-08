<?php
declare(strict_types=1);
require __DIR__.'/test-neris-foundation.php';
use App\Core\{NerisAgencyReports,NerisLocalReview,Request,Auth,Csrf};
$start=$checks;$pdo->exec('ALTER TABLE neris_reports RENAME COLUMN missing_types TO incident_types_json');$pdo->exec("UPDATE reporting_system_entities SET enrollment_status='enrolled',reporting_enabled=1 WHERE organization_id=1");Request::$values=$input;saved(fn()=>$controller->save());Request::$values=['incident_id'=>1,'organization_id'=>1];saved(fn()=>$controller->validateAndSnapshot());
function reviewState():array {global $pdo;[$i,$a]=NerisAgencyReports::context(1,1);$r=NerisAgencyReports::report($pdo,1,1);return NerisLocalReview::state($pdo,$r,$i,NerisAgencyReports::units($pdo,(int)$r['id']));}
function reviewInput(string $action):array {return ['incident_id'=>1,'organization_id'=>1,'review_action'=>$action,'review_version'=>reviewState()['version'],'review_confirmed'=>'1','review_notes'=>'Fictional review'];}
$reviewController=new App\Controllers\NerisReviewController();$state=reviewState();check($state['snapshot_current'],'Passing snapshot matches current content');
Request::$values=reviewInput('requested');saved(fn()=>$reviewController->save());check(reviewState()['status']==='requested','Request transitions to review');$old=Request::$values;
Request::$values=$old;denied(fn()=>$reviewController->save(),409);
Request::$values=reviewInput('returned');Request::$values['review_notes']='';denied(fn()=>$reviewController->save(),422);
Request::$values=reviewInput('returned');saved(fn()=>$reviewController->save());check(reviewState()['status']==='returned','Return records changes');
Request::$values=reviewInput('requested');saved(fn()=>$reviewController->save());
Request::$values=reviewInput('reviewed');unset(Request::$values['review_confirmed']);denied(fn()=>$reviewController->save(),422);
Request::$values=reviewInput('reviewed');saved(fn()=>$reviewController->save());check(reviewState()['status']==='reviewed','Local review completed');check(count(reviewState()['history'])===4,'Append-only review history');
Request::$values=reviewInput('reopened');saved(fn()=>$reviewController->save());check(reviewState()['status']==='reopened','Explicit reopen');
Request::$values=reviewInput('requested');saved(fn()=>$reviewController->save());$stale=reviewInput('reviewed');
$pdo->exec("UPDATE incidents SET name='Changed incident details' WHERE id=1");check(reviewState()['status']==='outdated','Changed shared incident invalidates review');Request::$values=$stale;denied(fn()=>$reviewController->save(),409);
Request::$values=['incident_id'=>1,'organization_id'=>1];saved(fn()=>$controller->validateAndSnapshot());Request::$values=reviewInput('requested');saved(fn()=>$reviewController->save());$stale=reviewInput('reviewed');
$pdo->exec('UPDATE neris_unit_responses SET revision=revision+1');check(reviewState()['status']==='outdated','Unit revision invalidates review');Request::$values=$stale;denied(fn()=>$reviewController->save(),409);
Request::$values=['incident_id'=>1,'organization_id'=>1];saved(fn()=>$controller->validateAndSnapshot());Request::$values=reviewInput('requested');saved(fn()=>$reviewController->save());
Request::$values=reviewInput('reviewed');Auth::$permissions=['neris_reports.view','neris_reports.edit'];denied(fn()=>$reviewController->save(),403);Auth::$permissions=['neris_reports.view','neris_reports.edit','neris_reports.validate'];
Request::$values=reviewInput('reviewed');Request::$values['organization_id']=2;denied(fn()=>$reviewController->save(),404);
Request::$values=reviewInput('reviewed');Csrf::$ok=false;denied(fn()=>$reviewController->save(),419);Csrf::$ok=true;
Request::$values=reviewInput('reviewed');Request::$values['review_notes']=str_repeat('x',2001);denied(fn()=>$reviewController->save(),422);
$pdo->exec("UPDATE reporting_system_entities SET reporting_enabled=0 WHERE organization_id=1");check(!reviewState()['snapshot_current'],'Entity enablement change invalidates snapshot');
Request::$values=reviewInput('reviewed');denied(fn()=>$reviewController->save(),409);
$history=$pdo->query('SELECT COUNT(*) FROM neris_report_reviews')->fetchColumn();check((int)$history===8,'Rejected actions add no review rows');
$pdo->exec('ALTER TABLE neris_report_reviews RENAME TO missing_reviews');denied(fn()=>reviewState(),409);
echo 'NERIS local review: '.($checks-$start)." additional checks passed.\n";
