<?php
use App\Core\Database;
try {
 $pdo=Database::connection();
 $tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('erg_editions','erg_guides','erg_materials','erg_incident_links','erg_import_runs','erg_validation_results','erg_green_table1_groups','erg_green_table3_rows','erg_green_reviews')")->fetchColumn();
 if($tables!==9)return ['status'=>'error','message'=>'Apply all Emergency Response Guidebook module migrations.'];
 $edition=$pdo->query("SELECT source_status,pdf_page_count FROM erg_editions WHERE edition_key='erg-2024-en'")->fetch();
 $materials=(int)$pdo->query('SELECT COUNT(*) FROM erg_materials')->fetchColumn();
 $guides=(int)$pdo->query('SELECT COUNT(*) FROM erg_guides')->fetchColumn();
 if(!$edition||$materials===0||$guides!==64)return ['status'=>'warning','message'=>'ERG framework ready; apply the verified ERG 2024 reference-data migration.'];
 $failed=(int)$pdo->query("SELECT COUNT(*) FROM erg_validation_results WHERE status='failed'")->fetchColumn();
 $crossCheck=(int)$pdo->query("SELECT COUNT(*) FROM erg_validation_results WHERE check_key='yellow-blue-cross-index' AND status='pass'")->fetchColumn();
 if($failed>0||$crossCheck!==1)return ['status'=>'error','message'=>'ERG reference-data validation requires administrator review.'];
 $table1=(int)$pdo->query('SELECT COUNT(*) FROM erg_green_table1_groups')->fetchColumn();$table3=(int)$pdo->query('SELECT COUNT(*) FROM erg_green_table3_rows')->fetchColumn();
 if($table1!==369||$table3!==22)return ['status'=>'error','message'=>'ERG Green Table review data is incomplete; reapply the review-data migration.'];
 return ['status'=>'healthy','message'=>sprintf('ERG 2024 reference ready: %d materials, %d guides, and complete review-only Green Table data; operational distance tools remain disabled.',$materials,$guides)];
} catch(Throwable $error) {
 return ['status'=>'error','message'=>'ERG health check failed: '.$error->getMessage()];
}
