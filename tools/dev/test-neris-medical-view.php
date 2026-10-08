<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisMedicalDetails.php';
$incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional medical response'];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=['incident_types_json'=>json_encode([['type'=>'MEDICAL||ILLNESS||BREATHING_PROBLEMS','primary'=>true]])];
$medicalDetails=App\Core\NerisMedicalDetails::normalize(['patient_care_evaluation'=>'PATIENT_SUPPORT_SERVICES_PROVIDED','patient_status'=>'UNCHANGED','transport_disposition'=>'NO_TRANSPORT','patient_care_report_id'=>'TEST <PCR>','medical_notes'=>'Saved <medical> notes']);
ob_start();App\Core\View::render('neris/medical',compact('incident','agency','report','medicalDetails'),'embed');$html=ob_get_clean();
check(str_contains($html,'value="NO_TRANSPORT" selected'),'Saved no-transport survives renderer');check(str_contains($html,'Saved &lt;medical&gt; notes')&&str_contains($html,'TEST &lt;PCR&gt;'),'Notes and reference escaped');check(str_contains($html,'medical_version'),'Stale edit token');preg_match_all('/\bid="([^"]+)"/',$html,$ids);check(count($ids[1])===count(array_unique($ids[1])),'Unique field labels');file_put_contents(ROOT_PATH.'/outputs/neris-medical-view-fixture.html',$html);echo "NERIS medical production view passed.\n";
