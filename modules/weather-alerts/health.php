<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('weather_alerts','weather_alert_revisions','weather_alert_acknowledgments','cocorahs_observations','cocorahs_observation_revisions','cocorahs_stations','cocorahs_snapshots')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('weather_alerts.view','weather_alerts.manage')")->fetchColumn();
$job=(int)$pdo->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key IN ('weather_alert_poll','cocorahs_daily_poll')")->fetchColumn();
$geometry=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_alerts' AND COLUMN_NAME='geometry_json'")->fetchColumn();
$curl=function_exists('curl_init');
$healthy=$tables===7&&$permissions===2&&$job===2&&$geometry===1&&$curl&&function_exists('simplexml_load_string');
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'NWS and CoCoRaHS storage, station graphs, reporting snapshots and scheduled checks ready':(!$curl?'PHP cURL is required for NWS polling':'Apply Weather migrations and confirm the PHP SimpleXML extension is enabled')];
