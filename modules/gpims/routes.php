<?php

use Modules\Gpims\Controllers\{InventoryController, MovementController};

return [
    ['GET','/gpims',InventoryController::class,'index','gpims.view'],
    ['GET','/gpims/item',MovementController::class,'review','gpims.write'],
    ['GET','/gpims/activity',MovementController::class,'activity','gpims.write'],
    ['GET','/gpims/undo',MovementController::class,'undo','gpims.write'],
    ['POST','/gpims/action',MovementController::class,'submit','gpims.write'],
    ['GET','/admin/gpims',InventoryController::class,'settings','gpims.manage'],
    ['POST','/admin/gpims',InventoryController::class,'save','gpims.manage'],
    ['POST','/admin/gpims/sync',InventoryController::class,'sync','gpims.manage'],
    ['POST','/admin/gpims/check-access',InventoryController::class,'checkAccess','gpims.manage'],
];
