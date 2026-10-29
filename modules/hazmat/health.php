<?php
try {
    $metadata=(new \Modules\Hazmat\RegulatoryCatalog())->metadata();
    if (!\App\Core\HazmatEvidence::ready()) return ['status'=>'warning','message'=>'Local EPA catalog available; apply the pending HazMat fixed-reference migration before attaching evidence.'];
    return ['status'=>'healthy','message'=>'EPA main-table catalog: '.$metadata['count'].' rows, '.$metadata['source']['edition'].'; '.$metadata['backend'].'. Other references retain their own availability and permissions.'];
} catch (\Throwable) {
    return ['status'=>'warning','message'=>'The bundled EPA main-table catalog is unavailable or failed integrity checks. Other references retain their own availability and permissions.'];
}
