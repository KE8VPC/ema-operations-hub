<?php
declare(strict_types=1);
// Compatibility bridge; EOC implementation belongs to its optional module.
require_once dirname(__DIR__,2).'/modules/eoc-coordination/compatibility.php';
require_once dirname(__DIR__,2).'/modules/eoc-coordination/src/Core/SitrepDetails.php';
class_alias(\Modules\EocCoordination\Core\SitrepDetails::class, 'App\\Core\\SitrepDetails');
