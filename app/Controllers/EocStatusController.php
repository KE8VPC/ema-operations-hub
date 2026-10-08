<?php
declare(strict_types=1);
// Compatibility bridge; EOC implementation belongs to its optional module.
require_once dirname(__DIR__,2).'/modules/eoc-coordination/compatibility.php';
require_once dirname(__DIR__,2).'/modules/eoc-coordination/src/Controllers/EocStatusController.php';
class_alias(\Modules\EocCoordination\Controllers\EocStatusController::class, 'App\\Controllers\\EocStatusController');
