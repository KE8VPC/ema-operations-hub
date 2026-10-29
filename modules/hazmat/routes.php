<?php
return [
 ['GET','/hazmat',Modules\Hazmat\Controller::class,'index','hazmat.view'],
 ['GET','/hazmat/epa',Modules\Hazmat\Controller::class,'epa','hazmat.view'],
 ['GET','/hazmat/regulatory',Modules\Hazmat\Controller::class,'regulatory','hazmat.view'],
 ['GET','/hazmat/regulatory/print',Modules\Hazmat\Controller::class,'regulatoryPrint','hazmat.view'],
 ['GET','/hazmat/regulatory/download',Modules\Hazmat\Controller::class,'regulatoryDownload','hazmat.view'],
 ['GET','/admin/hazmat',Modules\Hazmat\Controller::class,'manage','modules.manage'],
 ['GET','/hazmat/attachments',Modules\Hazmat\EvidenceController::class,'index','hazmat.view'],
 ['POST','/hazmat/attachments/attach',Modules\Hazmat\EvidenceController::class,'attach','hazmat.link'],
 ['POST','/hazmat/attachments/detach',Modules\Hazmat\EvidenceController::class,'detach','hazmat.link'],
];
