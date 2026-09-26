<?php
return [
 ['GET','/procedures',Modules\AgencyProcedures\Controllers\ReaderController::class,'index','procedures.view'],
 ['GET','/procedures/agreements',Modules\AgencyProcedures\Controllers\AgreementController::class,'index','procedures.view'],
 ['GET','/procedures/view',Modules\AgencyProcedures\Controllers\ReaderController::class,'show','procedures.view'],
 ['GET','/procedures/report',Modules\AgencyProcedures\Controllers\ReaderController::class,'report','procedures.print'],
 ['GET','/procedures/download',Modules\AgencyProcedures\Controllers\ReaderController::class,'download','procedures.view'],
 ['POST','/procedures/acknowledge',Modules\AgencyProcedures\Controllers\ReaderController::class,'acknowledge','procedures.acknowledge'],
 ['GET','/procedures/manage',Modules\AgencyProcedures\Controllers\ProcedureController::class,'index','procedures.view'],
 ['POST','/procedures/manage/save',Modules\AgencyProcedures\Controllers\ProcedureController::class,'save','procedures.manage'],
 ['POST','/procedures/manage/agreement',Modules\AgencyProcedures\Controllers\ProcedureController::class,'saveAgreement','procedures.manage'],
 ['POST','/procedures/manage/workflow',Modules\AgencyProcedures\Controllers\ProcedureController::class,'workflow','procedures.view'],
 ['POST','/procedures/manage/category',Modules\AgencyProcedures\Controllers\ProcedureController::class,'saveCategory','procedures.manage'],
 ['POST','/procedures/manage/upload',Modules\AgencyProcedures\Controllers\ProcedureController::class,'upload','procedures.manage'],
 ['POST','/procedures/manage/relationship',Modules\AgencyProcedures\Controllers\ProcedureController::class,'saveRelationship','procedures.manage'],
 ['POST','/procedures/manage/relationship/remove',Modules\AgencyProcedures\Controllers\ProcedureController::class,'removeRelationship','procedures.manage'],
];
