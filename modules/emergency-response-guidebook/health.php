<?php
use App\Core\Database;
try {
 $pdo=Database::connection();
 $tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('erg_editions','erg_guides','erg_materials','erg_incident_links','erg_import_runs','erg_validation_results')")->fetchColumn();
 if($tables!==6)return ['status'=>'error','message'=>'Apply all Emergency Response Guidebook module migrations.'];
 $edition=$pdo->query("SELECT source_status,pdf_page_count FROM erg_editions WHERE edition_key='erg-2024-en'")->fetch();
 $materials=(int)$pdo->query('SELECT COUNT(*) FROM erg_materials')->fetchColumn();
 $guides=(int)$pdo->query('SELECT COUNT(*) FROM erg_guides')->fetchColumn();
 if(!$edition||$materials===0||$guides!==64)return ['status'=>'warning','message'=>'ERG framework ready; apply the verified ERG 2024 reference-data migration.'];
 $failed=(int)$pdo->query("SELECT COUNT(*) FROM erg_validation_results WHERE status='failed'")->fetchColumn();
 $crossCheck=(int)$pdo->query("SELECT COUNT(*) FROM erg_validation_results WHERE check_key='yellow-blue-cross-index' AND status='pass'")->fetchColumn();
 if($failed>0||$crossCheck!==1)return ['status'=>'error','message'=>'ERG reference-data validation requires administrator review.'];
 return ['status'=>'healthy','message'=>sprintf('ERG 2024 searchable reference ready: %d material-name records and %d response guides; source status %s.',$materials,$guides,str_replace('_',' ',$edition['source_status']))];
} catch(Throwable $error) {
 return ['status'=>'error','message'=>'ERG health check failed: '.$error->getMessage()];
}
