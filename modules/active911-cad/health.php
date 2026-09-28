<?php
use App\Core\Database;
use App\Core\Settings;
$pdo=Database::connection();
$needed=['cad_provider_profiles','cad_agency_mappings','cad_events','cad_event_revisions','cad_incident_links','cad_value_mappings','cad_event_agency_proposals','cad_event_actions','cad_provider_connections','cad_connection_routes','cad_event_sources','cad_duplicate_proposals','cad_connection_members','cad_event_routing_decisions','cad_provider_adapter_states','cad_provider_adapter_previews','scheduled_jobs'];
$marks=implode(',',array_fill(0,count($needed),'?'));
$stmt=$pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($marks)");$stmt->execute($needed);
$present=$stmt->fetchAll(PDO::FETCH_COLUMN);$ready=count($present)===count($needed);
$mode=Settings::get('active911.mode','offline');$job=(int)$pdo->query("SELECT COUNT(*) FROM scheduled_jobs WHERE job_key='active911_alert_poll'")->fetchColumn();
return ['status'=>$ready&&$job===1&&$mode==='offline'?'healthy':($ready?'warning':'error'),'message'=>!$ready||$job!==1?'Apply all module migrations.':($mode==='offline'?'Read-only Active911 OAuth adapter is available by explicit administrator configuration. It imports alerts into review only; automatic incidents and outbound actions remain disabled.':'Unsupported provider mode selected; return the module to offline mode.')];
