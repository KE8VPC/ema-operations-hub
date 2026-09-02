<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('situational_dashboards','situational_dashboard_tiles','situational_dashboard_sources')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('situational_awareness.view','situational_awareness.wallboard','situational_awareness.manage','situational_awareness.sources.manage','situational_awareness.layouts.manage')")->fetchColumn();
$healthy=$tables===3&&$permissions===5;
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'Database-backed dashboard profiles, tiles, validated sources, portal view, and wallboard ready':'Apply all Situational Awareness migrations and reactivate the module'];
