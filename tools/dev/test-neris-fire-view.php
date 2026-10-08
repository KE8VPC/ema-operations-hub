<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisFireDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional fire view'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=['incident_types_json'=>json_encode([['type'=>'FIRE||STRUCTURE_FIRE||ROOM_AND_CONTENTS_FIRE','primary'=>true]])];
$fireDetails=App\Core\NerisFireDetails::normalize(['fire_location_type'=>'STRUCTURE','fire_structure'=>['floor_of_origin'=>'0','progression_evident'=>'no'],'fire_outside'=>['acres_burned'=>'0'],'fire_water_supply'=>'TANK_WATER','fire_investigation_types'=>['NONE'],'fire_reviewed'=>'1','fire_verification_notes'=>'Saved <fire> notes']);
ob_start();App\Core\View::render('neris/fire',compact('incident','agency','report','fireDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'value="TANK_WATER" selected'),'Saved fire selection survives production renderer');check(str_contains($html,'name="fire_structure[floor_of_origin]" value="0"'),'Origin floor zero survives renderer');check(str_contains($html,'Saved &lt;fire&gt; notes'),'Saved notes escaped and retained');check(str_contains($html,'name="fire_outside[acres_burned]" value="0"'),'Inactive outside draft survives rendering');
preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique form labels and IDs');file_put_contents(ROOT_PATH.'/outputs/neris-fire-view-fixture.html',$html);echo "NERIS production fire view passed.\n";
