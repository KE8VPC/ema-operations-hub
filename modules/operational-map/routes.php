<?php
return [
 ['GET','/operational-map',Modules\OperationalMap\Controllers\MapController::class,'index','mapping.view'],
 ['GET','/admin/operational-map',Modules\OperationalMap\Controllers\MapController::class,'settings','mapping.manage'],
 ['POST','/admin/operational-map',Modules\OperationalMap\Controllers\MapController::class,'saveSettings','mapping.manage'],
];
