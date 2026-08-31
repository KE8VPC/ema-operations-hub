<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('safety_reference_catalogs','safety_references','safety_reference_incidents','safety_reference_verifications')")->fetchColumn();
$permissions=(int)$pdo->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('safety_references.view','safety_references.link','safety_references.manage','safety_references.verify','safety_references.export')")->fetchColumn();
$catalogs=(int)$pdo->query("SELECT COUNT(*) FROM safety_reference_catalogs WHERE catalog_key='niosh-nmam'")->fetchColumn();
$healthy=$tables===4&&$permissions===5&&$catalogs===1;
return ['status'=>$healthy?'healthy':'error','message'=>$healthy?'NIOSH NMAM catalog framework ready; authoritative records are administrator-curated':'Apply the Safety References module migration'];
