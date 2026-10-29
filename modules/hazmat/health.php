<?php
try {
    $metadata=(new \Modules\Hazmat\RegulatoryCatalog())->metadata();
    return ['status'=>'healthy','message'=>'EPA main-table catalog: '.$metadata['count'].' rows, '.$metadata['source']['edition'].'; '.$metadata['backend'].'. Other references retain their own availability and permissions.'];
} catch (\Throwable) {
    return ['status'=>'warning','message'=>'The bundled EPA main-table catalog is unavailable or failed integrity checks. Other references retain their own availability and permissions.'];
}
