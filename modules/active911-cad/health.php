<?php
use App\Core\Database;
use App\Core\Settings;
$pdo=Database::connection();
$needed=['cad_provider_profiles','cad_agency_mappings','cad_events','cad_event_revisions','cad_incident_links','cad_value_mappings','cad_event_agency_proposals','cad_event_actions','cad_provider_connections','cad_connection_routes','cad_event_sources','cad_duplicate_proposals','cad_connection_members','cad_event_routing_decisions','cad_provider_adapter_states','cad_provider_adapter_previews'];
$marks=implode(',',array_fill(0,count($needed),'?'));
$stmt=$pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($marks)");$stmt->execute($needed);
$present=$stmt->fetchAll(PDO::FETCH_COLUMN);$ready=count($present)===count($needed);
$mode=Settings::get('active911.mode','offline');
return ['status'=>$ready&&$mode==='offline'?'healthy':($ready?'warning':'error'),'message'=>!$ready?'Apply all module migrations.':($mode==='offline'?'Offline provider-adapter contract ready; polling and connections remain disabled, and no provider traffic, automatic incidents, or outbound alerts are enabled.':'Unsupported live mode selected; return the module to offline mode.')];
