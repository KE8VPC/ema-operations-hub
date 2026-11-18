<?php
return [
 ['GET','/reports/damage',Modules\ReportsAnalytics\Controllers\ReportController::class,'damage','reports.run_organization'],
 ['GET','/reports/damage/print',Modules\ReportsAnalytics\Controllers\ReportController::class,'printDamage','reports.print'],
 ['GET','/reports/damage/export',Modules\ReportsAnalytics\Controllers\ReportController::class,'exportDamage','reports.export'],
 ['GET','/reports/eoc',Modules\ReportsAnalytics\Controllers\ReportController::class,'eoc','reports.run_organization'],
 ['GET','/reports/eoc/print',Modules\ReportsAnalytics\Controllers\ReportController::class,'printEoc','reports.print'],
 ['GET','/reports/eoc/export',Modules\ReportsAnalytics\Controllers\ReportController::class,'exportEoc','reports.export'],
 ['GET','/reports',Modules\ReportsAnalytics\Controllers\ReportController::class,'index','reports.view'],
 ['GET','/reports/incidents',Modules\ReportsAnalytics\Controllers\ReportController::class,'incidents','reports.run_organization'],
 ['GET','/reports/incidents/print',Modules\ReportsAnalytics\Controllers\ReportController::class,'printIncidents','reports.print'],
 ['GET','/reports/incidents/export',Modules\ReportsAnalytics\Controllers\ReportController::class,'exportIncidents','reports.export'],
 ['GET','/reports/unit-activity',Modules\ReportsAnalytics\Controllers\ReportController::class,'unitActivity','reports.run_organization'],
 ['GET','/reports/unit-activity/print',Modules\ReportsAnalytics\Controllers\ReportController::class,'printUnitActivity','reports.print'],
 ['GET','/reports/unit-activity/export',Modules\ReportsAnalytics\Controllers\ReportController::class,'exportUnitActivity','reports.export'],
];
