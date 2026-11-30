<?php
use App\Core\Database;
$pdo=Database::connection();
$tables=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('neris_reports','neris_report_snapshots','neris_unit_responses','neris_report_packages','neris_report_reviews')")->fetchColumn();
$reference=is_file(__DIR__.'/data/reporting-openapi-1.5.1.json');
return ['status'=>$tables===5&&$reference?'healthy':'error','message'=>$tables===5&&$reference?'Agency reporting storage and bundled official references are available. Local reporting only; official submission is not supported.':'Apply pending System Updates and upload the complete Incident Reporting module.'];
