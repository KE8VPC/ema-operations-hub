<?php
$ready=(int)\App\Core\Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='epcr_drafts'")->fetchColumn()===1;
return ['status'=>$ready?'healthy':'error','message'=>$ready?'Initial non-clinical draft pages ready. Clinical charting and external reporting remain planned.':'Apply the ePCR draft module migration.'];
