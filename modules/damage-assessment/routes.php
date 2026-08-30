<?php
return [
 ['GET','/damage-assessments',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'index','damage_assessment.view'],
 ['GET','/damage-assessments/form',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'form','damage_assessment.view'],
 ['POST','/damage-assessments/save',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'save','damage_assessment.create'],
 ['POST','/damage-assessments/review',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'review','damage_assessment.review'],
 ['POST','/damage-assessments/delete',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'delete','damage_assessment.delete'],
 ['POST','/damage-assessments/restore',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'restore','damage_assessment.restore'],
 ['GET','/damage-assessments/photo',Modules\DamageAssessment\Controllers\DamageAssessmentController::class,'photo','damage_assessment.view'],
 ['GET','/field-assessment',Modules\DamageAssessment\Controllers\FieldController::class,'app','damage_assessment.create'],
 ['POST','/field-assessment/sync',Modules\DamageAssessment\Controllers\FieldController::class,'sync','damage_assessment.create'],
 ['GET','/field-assessment/manifest.webmanifest',Modules\DamageAssessment\Controllers\FieldController::class,'manifest',null],
 ['GET','/field-assessment/service-worker.js',Modules\DamageAssessment\Controllers\FieldController::class,'serviceWorker',null],
 ['GET','/admin/field-devices',Modules\DamageAssessment\Controllers\FieldController::class,'devices','damage_assessment.devices'],
 ['POST','/admin/field-devices',Modules\DamageAssessment\Controllers\FieldController::class,'saveDevice','damage_assessment.devices']
];
