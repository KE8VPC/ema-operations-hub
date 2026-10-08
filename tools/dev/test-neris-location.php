<?php
declare(strict_types=1);
require __DIR__.'/test-neris-foundation.php';
use App\Core\{NerisLocationDetails,Request,Csrf,Auth};
$start=$checks;
$locationInput=['incident_id'=>1,'organization_id'=>1,'location_details_present'=>'1','location_version'=>hash('sha256',(string)$pdo->query('SELECT location_details_json FROM neris_reports')->fetchColumn()),'dispatch_location_mode'=>'separate','locations'=>[
    'incident'=>['complete_number'=>'00012A','street'=>'Example','street_postfix'=>'STREET','incorporated_municipality'=>'Example City','township'=>'Example Township','postal_code'=>'00501','state'=>'OH','country'=>'US','latitude'=>'0','longitude'=>'0','confirmed'=>'1','cross_streets'=>[['street'=>'Second','street_postfix'=>'ROAD','cross_street_modifier'=>'CLOSEST']]],
    'dispatch'=>['street'=>'Different Example','state'=>'OH','country'=>'US','confirmed'=>'1','verification_notes'=>'Confirmed fictional dispatch location']
]];
$normalized=NerisLocationDetails::normalize($locationInput);
check($normalized['incident']['address']['complete_number']==='00012A','Street-number formatting retained');
check($normalized['incident']['address']['postal_code']==='00501','Postal leading zeros retained');
check($normalized['incident']['township']==='Example Township','Township separate from municipality');
check($normalized['incident']['point']['latitude']===0.0,'Zero coordinate retained');
check(NerisLocationDetails::errors(['location_details_json'=>json_encode($normalized)])===[],'Reviewed separate locations complete');
foreach([
    ['locations'=>['incident'=>['state'=>'INVALID']]],['locations'=>['incident'=>['latitude'=>'40']]],['locations'=>['incident'=>['latitude'=>'91','longitude'=>'0']]],['locations'=>['incident'=>['street'=>[]]]],['locations'=>['incident'=>['street'=>str_repeat('x',256)]]],['dispatch_location_mode'=>'invented'],['locations'=>['incident'=>['cross_streets'=>[['street'=>'Same'],['street'=>'Same']]]]],['locations'=>['incident'=>['cross_streets'=>[['street_postfix'=>'ROAD']]]]]
] as $change)denied(fn()=>NerisLocationDetails::normalize(array_replace($locationInput,$change)),422);
$sharedBefore=$pdo->query('SELECT address,latitude,longitude FROM incidents')->fetchAll();$snapshotBefore=$pdo->query('SELECT payload_json FROM neris_report_snapshots')->fetchAll();
Request::$values=$locationInput;saved(fn()=>$locationController->save());$report=$pdo->query('SELECT * FROM neris_reports')->fetch();
check(NerisLocationDetails::saved($report)===$normalized,'Actual save and reopen retain reviewed locations');
check(NerisLocationDetails::snapshot($report)['effective_dispatch']['address']['street']==='Different Example','Separate dispatch resolves to its reviewed location');
check($report['workflow_status']==='draft','Location edit resets completeness state');
check($pdo->query('SELECT address,latitude,longitude FROM incidents')->fetchAll()===$sharedBefore,'Shared incident location retained');
check($pdo->query('SELECT payload_json FROM neris_report_snapshots')->fetchAll()===$snapshotBefore,'Earlier snapshots retained');
$before=$report;Request::$values=$locationInput;denied(fn()=>$locationController->save(),409);check($pdo->query('SELECT * FROM neris_reports')->fetch()===$before,'Stale location save preserves newer values');
Request::$values=array_replace($locationInput,['location_version'=>hash('sha256',$report['location_details_json'])]);Request::$values['locations']['incident']['state']='bad';denied(fn()=>$locationController->save(),422);check($pdo->query('SELECT * FROM neris_reports')->fetch()===$before,'Invalid location save preserves prior draft');
Request::$values=array_replace($locationInput,['organization_id'=>2]);denied(fn()=>$locationController->save(),404);
Request::$values=$locationInput;unset(Request::$values['location_details_present']);denied(fn()=>$locationController->save(),409);
Request::$values=$locationInput;Csrf::$ok=false;denied(fn()=>$locationController->save(),419);Csrf::$ok=true;
Auth::$permissions=[];denied(fn()=>$locationController->save(),403);Auth::$permissions=['neris_reports.view','neris_reports.edit','neris_reports.validate'];
Request::$values=array_replace($locationInput,['location_version'=>hash('sha256',$report['location_details_json']),'dispatch_location_mode'=>'same']);saved(fn()=>$locationController->save());$report=$pdo->query('SELECT * FROM neris_reports')->fetch();
check(NerisLocationDetails::saved($report)['dispatch']['address']['street']==='Different Example','Separate dispatch draft retained when mode changes');
check(NerisLocationDetails::snapshot($report)['effective_dispatch']['address']['street']==='Example','Same dispatch resolves to the incident location while retaining its earlier draft');
$pending=NerisLocationDetails::normalize(['locations'=>['incident'=>['street'=>'Example']]]);check(count(NerisLocationDetails::errors(['location_details_json'=>json_encode($pending)]))===2,'Draft retains unresolved confirmation decisions');
Request::$values=['incident_id'=>1,'organization_id'=>1];ob_start();$locationController->form();$html=ob_get_clean();check(str_contains($html,'value="00012A"')&&str_contains($html,'value="00501"'),'Saved fields render after actual controller read');
check(str_contains($html,'Example Township')&&str_contains($html,'Different Example'),'Jurisdiction and retained dispatch draft render');
$pdo->exec('ALTER TABLE neris_reports RENAME COLUMN location_details_json TO missing_location');denied(fn()=>$locationController->form(),409);
echo 'NERIS locations: '.($checks-$start)." additional checks passed.\n";
