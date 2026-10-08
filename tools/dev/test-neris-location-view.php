<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';
require ROOT_PATH.'/app/Core/NerisLocationDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional location test','address'=>'Original address text','location_description'=>'Existing reference','latitude'=>0,'longitude'=>0];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=null;
$locationDetails=App\Core\NerisLocationDetails::normalize(['dispatch_location_mode'=>'same','locations'=>['incident'=>['complete_number'=>'0012','street'=>'Example','postal_code'=>'00501','state'=>'OH','confirmed'=>'1'],'dispatch'=>['street'=>'Previous dispatch street']]]);
ob_start();App\Core\View::render('neris/location',compact('incident','agency','report','locationDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'value="0012"')&&str_contains($html,'value="00501"'),'Saved address fields survive the production renderer.');
check(str_contains($html,'Original address text'),'Shared address appears as reference.');
check(str_contains($html,'Previous dispatch street'),'Separate dispatch draft remains rendered.');
preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Incident and dispatch controls have unique IDs.');
file_put_contents(ROOT_PATH.'/outputs/neris-location-view-fixture.html',$html);
echo "NERIS production location view passed.\n";
