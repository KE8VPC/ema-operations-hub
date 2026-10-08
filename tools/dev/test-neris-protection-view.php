<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisProtectionDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional structure fire'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=['incident_types_json'=>json_encode([['type'=>'FIRE||STRUCTURE_FIRE||ROOM_AND_CONTENTS_FIRE','primary'=>true]])];
$protectionDetails=App\Core\NerisProtectionDetails::normalize(['protection'=>['smoke_alarm'=>['presence'=>['type'=>'PRESENT','working'=>'no']]],'protection_notes'=>'Saved <alarm> notes']);
ob_start();App\Core\View::render('neris/protection',compact('incident','agency','report','protectionDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'value="no" selected'),'Saved false survives production renderer');check(str_contains($html,'Saved &lt;alarm&gt; notes'),'Notes escaped');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique labels across conditional branches');check(str_contains($html,'protection_version'),'Stale edit token included');file_put_contents(ROOT_PATH.'/outputs/neris-protection-view-fixture.html',$html);echo "NERIS protection production view passed.\n";
