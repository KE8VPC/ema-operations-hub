<?php
return [
 ['GET','/situational-awareness/incident-summary',Modules\SituationalAwareness\Controllers\DashboardController::class,'incidentSummary','incidents.view'],
 ['GET','/situational-awareness',Modules\SituationalAwareness\Controllers\DashboardController::class,'index','situational_awareness.view'],
 ['GET','/situational-awareness/wallboard',Modules\SituationalAwareness\Controllers\DashboardController::class,'wallboard','situational_awareness.wallboard'],
 ['GET','/admin/situational-awareness',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'index','situational_awareness.manage'],
 ['POST','/admin/situational-awareness/dashboard',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'saveDashboard','situational_awareness.manage'],
 ['POST','/admin/situational-awareness/dashboard/status',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'dashboardStatus','situational_awareness.manage'],
 ['POST','/admin/situational-awareness/tile',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'saveTile','situational_awareness.layouts.manage'],
 ['POST','/admin/situational-awareness/tile/status',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'tileStatus','situational_awareness.layouts.manage'],
 ['POST','/admin/situational-awareness/tile/delete',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'deleteTile','situational_awareness.layouts.manage'],
 ['POST','/admin/situational-awareness/source',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'saveSource','situational_awareness.sources.manage'],
 ['POST','/admin/situational-awareness/source/status',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'sourceStatus','situational_awareness.sources.manage'],
 ['POST','/admin/situational-awareness/source/delete',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'deleteSource','situational_awareness.sources.manage'],
 ['POST','/admin/situational-awareness/source/test',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'testSource','situational_awareness.sources.manage'],
 ['POST','/admin/situational-awareness/reliability',Modules\SituationalAwareness\Controllers\DashboardAdminController::class,'saveReliability','situational_awareness.manage'],
];
