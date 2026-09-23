<?php
return [
 ['GET','/procedures',Modules\AgencyProcedures\Controllers\ReaderController::class,'index','procedures.view'],
 ['GET','/procedures/view',Modules\AgencyProcedures\Controllers\ReaderController::class,'show','procedures.view'],
 ['GET','/procedures/report',Modules\AgencyProcedures\Controllers\ReaderController::class,'report','procedures.print'],
 ['GET','/procedures/download',Modules\AgencyProcedures\Controllers\ReaderController::class,'download','procedures.view'],
 ['GET','/procedures/manage',Modules\AgencyProcedures\Controllers\ProcedureController::class,'index','procedures.manage'],
 ['POST','/procedures/manage/save',Modules\AgencyProcedures\Controllers\ProcedureController::class,'save','procedures.manage'],
 ['POST','/procedures/manage/category',Modules\AgencyProcedures\Controllers\ProcedureController::class,'saveCategory','procedures.manage'],
 ['POST','/procedures/manage/upload',Modules\AgencyProcedures\Controllers\ProcedureController::class,'upload','procedures.manage'],
];
