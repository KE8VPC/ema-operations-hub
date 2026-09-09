<?php
\App\Core\Database::connection()->query('SELECT id,organization_id,revision,status FROM help_local_procedures LIMIT 0')->closeCursor();
return ['status'=>'healthy','message'=>'Agency procedure storage ready'];

