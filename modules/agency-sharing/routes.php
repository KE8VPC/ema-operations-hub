<?php
return [
 ['GET','/admin/agency-links',\Modules\AgencySharing\LinkController::class,'index','agency_sharing.manage'],
 ['POST','/admin/agency-links',\Modules\AgencySharing\LinkController::class,'save','agency_sharing.manage'],
];
