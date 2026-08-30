<?php
use App\Core\Database;
$count=(int)Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('damage_assessments','damage_assessment_photos','field_devices','damage_sync_receipts','damage_assessment_conflicts')")->fetchColumn();
return ['status'=>$count===5?'healthy':'error','message'=>$count===5?'Online and offline field tables ready':'Apply the module migration'];
