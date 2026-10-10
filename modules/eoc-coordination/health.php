<?php
use App\Core\Database;
$count=(int)Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('eoc_activations','operational_periods','situation_reports','situation_report_revisions','eoc_essential_information','eoc_operational_objectives','eoc_resource_requests','eoc_log_entries','eoc_staffing_assignments')")->fetchColumn();
return ['status'=>$count===9?'healthy':'error','message'=>$count===9?'EOC, situation reports, staffing, objectives, resources and activity storage are available.':'Apply pending System Updates before using EOC Coordination.'];
