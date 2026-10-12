<?php
use App\Core\Database;
$p=Database::connection();
$t=(int)$p->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('cocorahs_observations','cocorahs_observation_revisions','cocorahs_stations','cocorahs_snapshots')")->fetchColumn();
$j=(int)$p->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key='cocorahs_daily_poll'")->fetchColumn();
$ok=$t===4&&$j===1&&function_exists('curl_init')&&function_exists('simplexml_load_string');
return ['status'=>$ok?'healthy':'error','message'=>$ok?'CoCoRaHS observations, station graphs, snapshots and scheduled checks ready':'Apply CoCoRaHS migrations and enable PHP cURL and SimpleXML'];
