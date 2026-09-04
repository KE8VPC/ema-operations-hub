<?php
return [
 ['GET','/weather-alerts',Modules\WeatherAlerts\Controllers\WeatherAlertController::class,'index','weather_alerts.view'],
 ['GET','/admin/weather-alerts',Modules\WeatherAlerts\Controllers\WeatherAlertController::class,'settings','weather_alerts.manage'],
 ['POST','/admin/weather-alerts/settings',Modules\WeatherAlerts\Controllers\WeatherAlertController::class,'saveSettings','weather_alerts.manage'],
 ['POST','/admin/weather-alerts/run',Modules\WeatherAlerts\Controllers\WeatherAlertController::class,'runNow','weather_alerts.manage'],
];
