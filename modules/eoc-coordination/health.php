<?php
use App\Core\Database;
$count=(int)Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('eoc_activations','operational_periods','situation_reports','situation_report_revisions')")->fetchColumn();
return ['status'=>$count===4?'healthy':'error','message'=>$count===4?'EOC and situation-report storage is available.':'Apply pending System Updates before using EOC Coordination.'];
