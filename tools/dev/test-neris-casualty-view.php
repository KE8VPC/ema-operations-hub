<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisCasualtyDetails.php';
$incident=['id'=>125,'name'=>'Fictional casualty/rescue'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=[];
$casualtyDetails=App\Core\NerisCasualtyDetails::normalize(['casualty_status'=>'entries','people'=>[['type'=>'FF','rank'=>'Test <rank>','years_of_service'=>'0','casualty'=>['injury_or_noninjury'=>['type'=>'INJURED_NONFATAL']]]],'casualty_notes'=>'Saved <review>']);
ob_start();App\Core\View::render('neris/casualty',compact('incident','agency','report','casualtyDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'Test &lt;rank&gt;')&&str_contains($html,'Saved &lt;review&gt;'),'Saved text escaped');check(str_contains($html,'value="FF" selected'),'Person role selected');check(str_contains($html,'casualty_version'),'Stale edit token');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique form and template IDs');check(str_contains($html,'__INDEX__-'),'Template IDs can be made unique per person');file_put_contents(ROOT_PATH.'/outputs/neris-casualty-view-fixture.html',$html);echo "NERIS production casualty view passed.\n";
