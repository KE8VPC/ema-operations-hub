<?php
return [
 ['GET','/reports',Modules\ReportsAnalytics\Controllers\ReportController::class,'index','reports.view'],
 ['GET','/reports/incidents',Modules\ReportsAnalytics\Controllers\ReportController::class,'incidents','reports.run_organization'],
 ['GET','/reports/incidents/print',Modules\ReportsAnalytics\Controllers\ReportController::class,'printIncidents','reports.print'],
 ['GET','/reports/incidents/export',Modules\ReportsAnalytics\Controllers\ReportController::class,'exportIncidents','reports.export'],
];
