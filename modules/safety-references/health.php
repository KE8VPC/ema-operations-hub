<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('safety_reference_catalogs','safety_references','safety_reference_incidents','safety_reference_verifications')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('safety_references.view','safety_references.link','safety_references.manage','safety_references.verify','safety_references.export')")->fetchColumn();
$catalogs=(int)$pdo->query("SELECT COUNT(*) FROM safety_reference_catalogs WHERE catalog_key IN ('niosh-nmam','niosh-npg')")->fetchColumn();
$importColumns=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='safety_references' AND COLUMN_NAME IN ('source_retrieved_at','source_index_url','import_hash','imported_by')")->fetchColumn();
$healthy=$tables===4&&$permissions===5&&$catalogs===2&&$importColumns===4&&function_exists('curl_init')&&class_exists(\DOMDocument::class);
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'Unified NIOSH reference lookup, catalog administration, and controlled official imports ready':'Apply all Safety References migrations and confirm PHP cURL and DOM extensions'];
