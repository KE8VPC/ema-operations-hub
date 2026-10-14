<?php
use Modules\WindConditions\Controller;
return [
 ['GET','/weather/wind',Controller::class,'index','wind.view'],
 ['GET','/weather/wind/settings',Controller::class,'settings','wind.manage'],
 ['POST','/weather/wind/discover',Controller::class,'discover','wind.manage'],
 ['POST','/weather/wind/stations',Controller::class,'stations','wind.manage'],
 ['POST','/weather/wind/settings',Controller::class,'save','wind.manage'],
 ['POST','/weather/wind/check',Controller::class,'check','wind.manage'],
 ['POST','/weather/wind/manual',Controller::class,'manual','wind.manage'],
 ['POST','/weather/wind/manual/delete',Controller::class,'delete','wind.manage'],
 ['POST','/weather/wind/forecast',Controller::class,'forecast','wind.manage'],
 ['POST','/weather/wind/snapshot',Controller::class,'snapshot','weather.snapshots']
];
