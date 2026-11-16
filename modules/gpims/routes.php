<?php

use Modules\Gpims\Controllers\InventoryController;

return [
    ['GET','/gpims',InventoryController::class,'index','gpims.view'],
    ['GET','/admin/gpims',InventoryController::class,'settings','gpims.manage'],
    ['POST','/admin/gpims',InventoryController::class,'save','gpims.manage'],
    ['POST','/admin/gpims/sync',InventoryController::class,'sync','gpims.manage'],
];
