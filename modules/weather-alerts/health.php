<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('weather_alerts','weather_alert_revisions')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('weather_alerts.view','weather_alerts.manage')")->fetchColumn();
$job=(int)$pdo->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn();
$curl=function_exists('curl_init');
$healthy=$tables===2&&$permissions===2&&$job===1&&$curl;
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'Official NWS alert storage, polling job, and internal display ready':(!$curl?'PHP cURL is required for NWS polling':'Apply all Weather and Alerts migrations and reactivate the module')];
