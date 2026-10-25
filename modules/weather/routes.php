<?php
use Modules\Weather\Controllers\WorkspaceController;
use Modules\Weather\Controllers\EvidenceController;
return [
 ['GET','/agency-admin/weather/wind-conditions',WorkspaceController::class,'windSettings','agency_admin.manage'],
 ['GET','/weather',WorkspaceController::class,'index','weather.view'],
 ['GET','/agency-admin/weather/alerts',WorkspaceController::class,'alertsSettings','agency_admin.manage'],
 ['GET','/agency-admin/weather/river-gauges',WorkspaceController::class,'riverSettings','agency_admin.manage'],
 ['GET','/agency-admin/weather/cocorahs',WorkspaceController::class,'cocoSettings','agency_admin.manage'],
 ['GET','/agency-admin/weather/areas',WorkspaceController::class,'areas','agency_admin.manage'],
 ['GET','/agency-admin/weather',WorkspaceController::class,'settings','agency_admin.manage'],
 ['POST','/agency-admin/weather',WorkspaceController::class,'save','agency_admin.manage'],
 ['POST','/agency-admin/weather/discover',WorkspaceController::class,'discover','cocorahs.manage'],
 ['POST','/agency-admin/weather/stations',WorkspaceController::class,'stations','cocorahs.manage'],
 ['GET','/admin/weather',WorkspaceController::class,'site','modules.manage'],
 ['GET','/admin/weather/areas',WorkspaceController::class,'areas','modules.manage'],
 ['POST','/admin/weather/defaults',WorkspaceController::class,'saveDefaults','modules.manage'],
 ['POST','/admin/weather/cocorahs-job',WorkspaceController::class,'saveCocorahsJob','modules.manage'],
 ['POST','/admin/weather/cocorahs-run',WorkspaceController::class,'runCocorahs','modules.manage'],
 ['POST','/admin/weather',WorkspaceController::class,'saveSite','modules.manage'],
 ['GET','/weather/snapshots',EvidenceController::class,'index','weather.view'],
 ['POST','/weather/snapshots/import',EvidenceController::class,'import','weather.snapshots'],
 ['POST','/weather/snapshots/alert',EvidenceController::class,'alert','weather.snapshots'],
 ['POST','/weather/snapshots/attach',EvidenceController::class,'attach','weather.snapshots'],
 ['POST','/weather/snapshots/detach',EvidenceController::class,'detach','weather.snapshots'],
 ['POST','/weather/snapshots/delete',EvidenceController::class,'delete','weather.snapshots'],
 ['GET','/weather/snapshots/view',EvidenceController::class,'view','weather.view'],
];
