<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('situational_dashboards','situational_dashboard_tiles','situational_dashboard_sources')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('situational_awareness.view','situational_awareness.wallboard','situational_awareness.manage','situational_awareness.sources.manage','situational_awareness.layouts.manage')")->fetchColumn();
$checkColumns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_sources' AND COLUMN_NAME IN ('check_status','check_message','last_checked_at','last_success_at','last_http_status','last_content_type')")->fetchColumn();
$tileTypeColumns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboard_tiles' AND COLUMN_NAME='tile_type'")->fetchColumn();
$curl=function_exists('curl_init');$healthy=$tables===3&&$permissions===5&&$checkColumns===6&&$tileTypeColumns===1&&$curl;
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'Dashboard profiles, source policy, internal weather tiles, persisted health checks, portal view, and wallboard ready':(!$curl?'PHP cURL is required for protected source checks':'Apply all Situational Awareness migrations and reactivate the module')];
