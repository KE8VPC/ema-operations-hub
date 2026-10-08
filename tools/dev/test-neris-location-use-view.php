<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisLocationDetails.php';require ROOT_PATH.'/app/Core/NerisLocationUseDetails.php';
$incident=['id'=>125,'name'=>'Fictional primary use'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=[];
$locationUseDetails=App\Core\NerisLocationUseDetails::normalize(['location_use_status'=>'recorded','use_type'=>'RESIDENTIAL||DETACHED_SINGLE_FAMILY_DWELLING','in_use'=>'no','location_use_notes'=>'Saved <review>']);
ob_start();App\Core\View::render('neris/location-use',compact('incident','agency','report','locationUseDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'Saved &lt;review&gt;'),'Notes escaped');check(str_contains($html,'value="RESIDENTIAL||DETACHED_SINGLE_FAMILY_DWELLING" selected'),'Primary use selected');check(!str_contains($html,'DETATCHED'),'Deprecated misspelled options absent');check(str_contains($html,'location_use_version'),'Stale edit token');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique field labels');file_put_contents(ROOT_PATH.'/outputs/neris-location-use-view-fixture.html',$html);echo "NERIS production primary-location-use view passed.\n";
