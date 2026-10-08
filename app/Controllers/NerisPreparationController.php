<?php
declare(strict_types=1);
// Compatibility bridge for existing integrations and site-root uploads.
require_once dirname(__DIR__,2).'/modules/neris-reporting/compatibility.php';
require_once dirname(__DIR__,2).'/modules/neris-reporting/src/Controllers/NerisPreparationController.php';
class_alias(\Modules\NerisReporting\Controllers\NerisPreparationController::class, 'App\\Controllers\\NerisPreparationController');
