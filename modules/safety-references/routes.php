<?php
return [
 ['GET','/safety-references',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'index','safety_references.view'],
 ['GET','/safety-references/view',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'show','safety_references.view'],
 ['GET','/safety-references/export',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'export','safety_references.export'],
 ['GET','/admin/safety-references',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'manage','safety_references.manage'],
 ['GET','/admin/safety-references/form',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'form','safety_references.manage'],
 ['POST','/admin/safety-references/save',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'save','safety_references.manage'],
 ['POST','/admin/safety-references/status',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'status','safety_references.manage'],
 ['POST','/admin/safety-references/verify',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'verify','safety_references.verify'],
 ['POST','/admin/safety-references/import-niosh',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'importNiosh','safety_references.manage'],
 ['POST','/safety-references/link',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'link','safety_references.link'],
 ['POST','/safety-references/unlink',Modules\SafetyReferences\Controllers\SafetyReferenceController::class,'unlink','safety_references.link']
];
