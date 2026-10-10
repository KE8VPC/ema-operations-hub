<?php
use Modules\Epcr\Controllers\DraftController;
return [
 ['GET','/epcr',DraftController::class,'index','epcr.view'],
 ['GET','/epcr/new',DraftController::class,'create','epcr.manage'],
 ['GET','/epcr/view',DraftController::class,'show','epcr.view'],
 ['GET','/epcr/edit',DraftController::class,'edit','epcr.manage'],
 ['POST','/epcr/save',DraftController::class,'save','epcr.manage'],
 ['POST','/epcr/delete',DraftController::class,'delete','epcr.manage'],
];
