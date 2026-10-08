<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisBaseDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional base reporting'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=[];
$baseDetails=App\Core\NerisBaseDetails::normalize(['incident_number'=>'AGENCY-125','people_present'=>'no','animals_rescued'=>'0','displacement_count'=>'0','outcome_narrative'=>'Saved <outcome>']);
ob_start();App\Core\View::render('neris/base',compact('incident','agency','report','baseDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'value="no" selected'),'Saved No survives renderer');check(str_contains($html,'name="animals_rescued" value="0"'),'Zero animals retained');check(str_contains($html,'Saved &lt;outcome&gt;'),'Narrative escaped');check(str_contains($html,'value="AGENCY-125"'),'Agency number separate');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique field labels');file_put_contents(ROOT_PATH.'/outputs/neris-base-view-fixture.html',$html);echo "NERIS production base view passed.\n";
