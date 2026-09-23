<?php
use App\Core\Database;
use App\Core\Settings;
$pdo=Database::connection();
$needed=['cad_provider_profiles','cad_agency_mappings','cad_events','cad_event_revisions','cad_incident_links','cad_value_mappings','cad_event_agency_proposals','cad_event_actions'];
$marks=implode(',',array_fill(0,count($needed),'?'));
$stmt=$pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($marks)");$stmt->execute($needed);
$present=$stmt->fetchAll(PDO::FETCH_COLUMN);$ready=count($present)===count($needed);
$mode=Settings::get('active911.mode','offline');
return ['status'=>$ready&&$mode==='offline'?'healthy':($ready?'warning':'error'),'message'=>!$ready?'Apply all module migrations.':($mode==='offline'?'Offline reviewed CAD workflow ready; no provider traffic, automatic incidents, or outbound alerts are enabled.':'Unsupported live mode selected; return the module to offline mode.')];
