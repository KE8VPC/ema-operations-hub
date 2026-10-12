<?php
return [
 ['GET','/weather/cocorahs/station',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'station','cocorahs.view'],
 ['GET','/weather/cocorahs/station/print',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'printStation','cocorahs.view'],
 ['POST','/weather/cocorahs/snapshot',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'capture','cocorahs.manage'],
 ['GET','/weather/cocorahs/snapshot',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'snapshot','cocorahs.view'],
 ['GET','/weather/cocorahs',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'index','cocorahs.view'],
 ['POST','/weather/cocorahs/settings',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'save','cocorahs.manage'],
 ['POST','/weather/cocorahs/run',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'run','cocorahs.manage'],
 ['POST','/weather/cocorahs/discover',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'discover','cocorahs.manage'],
 ['POST','/weather/cocorahs/stations',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'saveStations','cocorahs.manage'],
 ['POST','/weather/cocorahs/county/remove',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'removeCounty','cocorahs.manage'],
 ['POST','/weather/cocorahs/station/delete',Modules\CoCoRaHS\Controllers\CoCoRaHSController::class,'deleteStation','cocorahs.manage'],
];
