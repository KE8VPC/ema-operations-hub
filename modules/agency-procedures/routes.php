<?php
return [
 ['GET','/procedures',Modules\AgencyProcedures\Controllers\ReaderController::class,'index','procedures.view'],
 ['GET','/procedures/report',Modules\AgencyProcedures\Controllers\ReaderController::class,'report','procedures.print'],
 ['GET','/procedures/manage',Modules\AgencyProcedures\Controllers\ProcedureController::class,'index','procedures.manage'],
 ['POST','/procedures/manage/save',Modules\AgencyProcedures\Controllers\ProcedureController::class,'save','procedures.manage'],
];

