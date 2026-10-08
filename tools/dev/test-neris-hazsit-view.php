<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisHazsitDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional hazardous situation'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=['incident_types_json'=>json_encode([['type'=>'HAZSIT||INVESTIGATION||SMOKE_INVESTIGATION','primary'=>true]])];
$hazsitDetails=App\Core\NerisHazsitDetails::normalize(['evacuated'=>'0','disposition'=>'COMPLETED_FIRE_SERVICE_ONLY','chemicals'=>[['name'=>'Test <material>','release_occurred'=>'no']],'hazsit_notes'=>'Saved <hazard> notes']);
ob_start();App\Core\View::render('neris/hazsit',compact('incident','agency','report','hazsitDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'name="evacuated" value="0"'),'Zero evacuation retained');check(str_contains($html,'Saved &lt;hazard&gt; notes')&&str_contains($html,'Test &lt;material&gt;'),'Notes and material escaped');check(str_contains($html,'hazsit_version'),'Stale edit token');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique field labels');check(str_contains($html,'hazsit-material-template'),'Add material template present');file_put_contents(ROOT_PATH.'/outputs/neris-hazsit-view-fixture.html',$html);echo "NERIS hazardous-situation production view passed.\n";
