<?php
declare(strict_types=1);
require __DIR__.'/test-neris-foundation.php';
use App\Core\{NerisResponseDetails,NerisIncidentTypes,Request};
$start=$checks;$pdo->exec('ALTER TABLE neris_reports RENAME COLUMN missing_types TO incident_types_json');
$catalog=NerisIncidentTypes::catalog();$actions=NerisResponseDetails::options('TypeActionTacticValue');
foreach(NerisResponseDetails::suggestionRules() as $rule){
    check(!array_diff($rule['actions'],$actions),'Suggested actions are pinned official identifiers');
    if($rule['prefix']!=='')check((bool)array_filter($catalog,static fn($entry)=>$entry['status']==='current'&&str_starts_with($entry['code'],$rule['prefix'])),'Suggestion prefix matches a current reporting type');
}
$rendered=json_decode(file_get_contents(ROOT_PATH.'/outputs/neris-actions-ui-post.json'),true,32,JSON_THROW_ON_ERROR);
Request::$values=$rendered;saved(fn()=>$controller->save());$report=$pdo->query('SELECT * FROM neris_reports')->fetch();$response=NerisResponseDetails::saved($report);
check(in_array('FORCIBLE_ENTRY',$response['actions'],true)&&in_array('EMERGENCY_MEDICAL_CARE||PATIENT_ASSESSMENT',$response['actions'],true),'Actual browser-picked actions saved by controller');
check($response['action_status']==='taken'&&$response['no_action_reason']===null,'Inactive no-action reason not posted');
check(count(NerisIncidentTypes::saved($report))===2,'Type choices retained');
Request::$values=array_replace($rendered,['action_status'=>'none','response_actions'=>[],'no_action_reason'=>'CANCELLED']);saved(fn()=>$controller->save());$response=NerisResponseDetails::saved($pdo->query('SELECT * FROM neris_reports')->fetch());check($response['actions']===[]&&$response['no_action_reason']==='CANCELLED','Explicit no-action decision replaces selected actions on save');
echo 'NERIS action suggestions: '.($checks-$start)." additional checks passed, including browser-form/controller round trip.\n";
