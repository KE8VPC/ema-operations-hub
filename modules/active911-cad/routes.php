<?php
return [
 ['GET','/cad-intake',Modules\Active911Cad\Controllers\CadController::class,'index','active911.view'],
 ['GET','/cad-intake/view',Modules\Active911Cad\Controllers\CadController::class,'show','active911.view'],
 ['GET','/cad-intake/incident-links',Modules\Active911Cad\Controllers\CadController::class,'incidentLinks','active911.view'],
 ['POST','/cad-intake/link',Modules\Active911Cad\Controllers\CadController::class,'link','active911.review'],
 ['POST','/cad-intake/unlink',Modules\Active911Cad\Controllers\CadController::class,'unlink','active911.review'],
 ['POST','/cad-intake/create-incident',Modules\Active911Cad\Controllers\CadController::class,'createIncident','active911.review'],
 ['POST','/cad-intake/apply-update',Modules\Active911Cad\Controllers\CadController::class,'applyUpdate','active911.review'],
 ['POST','/cad-intake/dismiss',Modules\Active911Cad\Controllers\CadController::class,'dismiss','active911.review'],
 ['GET','/admin/cad-intake',Modules\Active911Cad\Controllers\CadAdminController::class,'settings','active911.manage'],
 ['POST','/admin/cad-intake/settings',Modules\Active911Cad\Controllers\CadAdminController::class,'saveSettings','active911.manage'],
 ['POST','/admin/cad-intake/mapping',Modules\Active911Cad\Controllers\CadAdminController::class,'saveMapping','active911.manage'],
 ['POST','/admin/cad-intake/value-mapping',Modules\Active911Cad\Controllers\CadAdminController::class,'saveValueMapping','active911.manage'],
 ['POST','/admin/cad-intake/fixture',Modules\Active911Cad\Controllers\CadAdminController::class,'importFixture','active911.manage'],
];
