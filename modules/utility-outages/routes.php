<?php
use Modules\UtilityOutages\Controllers\UtilityController;
use Modules\UtilityOutages\Controllers\EvidenceController;
return [
 ['GET','/utility-outages/snapshots',EvidenceController::class,'index','utility_outages.view'],
 ['GET','/utility-outages/snapshots/view',EvidenceController::class,'view','utility_outages.view'],
 ['POST','/utility-outages/snapshots/capture',EvidenceController::class,'capture','utility_outages.manage'],
 ['POST','/utility-outages/snapshots/attach',EvidenceController::class,'attach','utility_outages.manage'],
 ['POST','/utility-outages/snapshots/detach',EvidenceController::class,'detach','utility_outages.manage'],
 ['POST','/utility-outages/snapshots/delete',EvidenceController::class,'delete','utility_outages.manage'],
 ['GET','/utility-outages',UtilityController::class,'index','utility_outages.view'],
 ['GET','/admin/utility-outages',UtilityController::class,'settings','utility_outages.manage'],
 ['POST','/admin/utility-outages',UtilityController::class,'save','utility_outages.manage'],
 ['POST','/admin/utility-outages/discover',UtilityController::class,'discover','utility_outages.manage'],
 ['POST','/admin/utility-outages/defaults',UtilityController::class,'defaults','utility_outages.manage'],
 ['POST','/utility-outages/check',UtilityController::class,'check','utility_outages.manage'],
 ['POST','/utility-outages/manual',UtilityController::class,'manual','utility_outages.manage'],
 ['POST','/utility-outages/manual/delete',UtilityController::class,'deleteManual','utility_outages.manage'],
 ['GET','/utility-outages/export',UtilityController::class,'export','utility_outages.view'],
];
