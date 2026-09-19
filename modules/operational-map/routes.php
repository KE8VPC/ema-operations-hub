<?php
return [
 ['GET','/operational-map/gis/data',Modules\OperationalMap\Controllers\GisOverlayController::class,'data','mapping.view'],
 ['GET','/admin/operational-map/gis',Modules\OperationalMap\Controllers\GisController::class,'index','mapping.import'],
 ['POST','/admin/operational-map/gis',Modules\OperationalMap\Controllers\GisController::class,'action','mapping.import'],
 ['GET','/admin/operational-map/gis/download',Modules\OperationalMap\Controllers\GisController::class,'download','mapping.import'],
 ['GET','/operational-map',Modules\OperationalMap\Controllers\MapController::class,'index','mapping.view'],
 ['GET','/operational-map/incident-panel',Modules\OperationalMap\Controllers\IncidentMapController::class,'panel','mapping.view'],
 ['GET','/operational-map/imports',Modules\OperationalMap\Controllers\ImportController::class,'index','mapping.import'],
 ['POST','/operational-map/imports/stage',Modules\OperationalMap\Controllers\ImportController::class,'stage','mapping.import'],
 ['GET','/operational-map/imports/review',Modules\OperationalMap\Controllers\ImportController::class,'review','mapping.import'],
 ['POST','/operational-map/imports/commit',Modules\OperationalMap\Controllers\ImportController::class,'commit','mapping.import'],
 ['GET','/operational-map/export.kml',Modules\OperationalMap\Controllers\ExportController::class,'kml','mapping.export'],
 ['GET','/operational-map/hydrants/edit',Modules\OperationalMap\Controllers\HydrantController::class,'form','mapping.import'],
 ['POST','/operational-map/hydrants/edit',Modules\OperationalMap\Controllers\HydrantController::class,'save','mapping.import'],
 ['GET','/admin/operational-map',Modules\OperationalMap\Controllers\MapController::class,'settings','mapping.manage'],
 ['POST','/admin/operational-map',Modules\OperationalMap\Controllers\MapController::class,'saveSettings','mapping.manage'],
];
