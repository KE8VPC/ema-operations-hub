<?php
use Modules\WindConditions\Controller;
return [
 ['GET','/weather/wind',Controller::class,'index','wind.view'],
 ['GET','/weather/wind/map',Controller::class,'stationMap','wind.view'],
 ['GET','/agency-admin/weather/wind-monitoring',Controller::class,'adminSettings','wind.manage'],
 ['POST','/agency-admin/weather/wind-monitoring/save',Controller::class,'save','wind.manage'],
 ['POST','/agency-admin/weather/wind-monitoring/zip',Controller::class,'postalLookup','wind.manage'],
 ['POST','/agency-admin/weather/wind-monitoring/discover',Controller::class,'discover','wind.manage'],
 ['POST','/agency-admin/weather/wind-monitoring/stations',Controller::class,'stations','wind.manage'],
 ['GET','/weather/wind/settings',Controller::class,'settings','wind.manage'],
 ['POST','/weather/wind/discover',Controller::class,'discover','wind.manage'],
 ['POST','/weather/wind/stations',Controller::class,'stations','wind.manage'],
 ['POST','/weather/wind/settings',Controller::class,'save','wind.manage'],
 ['POST','/weather/wind/check',Controller::class,'check','wind.manage'],
 ['POST','/weather/wind/manual',Controller::class,'retiredManual','wind.manage'],
 ['POST','/weather/wind/manual/delete',Controller::class,'retiredManual','wind.manage'],
 ['POST','/weather/wind/forecast',Controller::class,'forecast','wind.manage'],
 ['POST','/weather/wind/snapshot',Controller::class,'snapshot','weather.snapshots']
];
