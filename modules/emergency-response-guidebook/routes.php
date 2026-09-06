<?php
return [
 ['GET','/erg',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'index','erg.view'],
 ['GET','/erg/material',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'material','erg.view'],
 ['GET','/erg/guide',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'guide','erg.view'],
 ['GET','/erg/incident-links',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'incidentLinks','erg.view'],
 ['GET','/erg/export',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'export','erg.export'],
 ['POST','/erg/link',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'link','erg.link'],
 ['POST','/erg/unlink',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'unlink','erg.link'],
 ['GET','/admin/erg',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'manage','erg.manage'],
 ['POST','/admin/erg/green-review',Modules\EmergencyResponseGuidebook\Controllers\ErgController::class,'reviewGreen','erg.manage'],
];
