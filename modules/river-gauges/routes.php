<?php
use Modules\RiverGauges\Controllers\GaugeController;
return [
 ['POST','/river-gauges/snapshot/delete',\Modules\RiverGauges\Controllers\SnapshotController::class,'delete','river_gauges.manage'],
 ['POST','/river-gauges/snapshot/save',\Modules\RiverGauges\Controllers\SnapshotController::class,'save','river_gauges.manage'],
 ['GET','/river-gauges/snapshot',\Modules\RiverGauges\Controllers\SnapshotController::class,'view','river_gauges.view'],
 ['GET','/river-gauges/csv',\Modules\RiverGauges\Controllers\ManualCsvController::class,'index','river_gauges.manage'],
 ['POST','/river-gauges/csv/upload',\Modules\RiverGauges\Controllers\ManualCsvController::class,'upload','river_gauges.manage'],
 ['POST','/river-gauges/csv/preview',\Modules\RiverGauges\Controllers\ManualCsvController::class,'preview','river_gauges.manage'],
 ['POST','/river-gauges/csv/commit',\Modules\RiverGauges\Controllers\ManualCsvController::class,'commit','river_gauges.manage'],
 ['POST','/river-gauges/alert/save',GaugeController::class,'saveAlert','river_gauges.manage'],
 ['POST','/river-gauges/alert/delete',GaugeController::class,'deleteAlert','river_gauges.manage'],
 ['POST','/admin/river-gauges/discover',GaugeController::class,'discover','river_gauges.manage'],
 ['GET','/river-gauges/view',GaugeController::class,'detail','river_gauges.view'],
 ['GET','/admin/river-gauges',GaugeController::class,'administration',null],
 ['POST','/river-gauges/check',GaugeController::class,'check','river_gauges.manage'],
 ['GET','/river-gauges',GaugeController::class,'index','river_gauges.view'],
 ['POST','/river-gauges/history',GaugeController::class,'history','river_gauges.manage'],
 ['POST','/river-gauges/add',GaugeController::class,'add','river_gauges.manage'],
 ['POST','/river-gauges/manual',GaugeController::class,'manual','river_gauges.manage'],
 ['POST','/river-gauges/delete',GaugeController::class,'delete','river_gauges.manage'],
 ['POST','/river-gauges/settings',GaugeController::class,'settings','river_gauges.configure'],
 ['POST','/river-gauges/run',GaugeController::class,'run','river_gauges.configure'],
];
