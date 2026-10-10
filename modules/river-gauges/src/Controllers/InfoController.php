<?php
declare(strict_types=1);
namespace Modules\RiverGauges\Controllers;
use App\Core\{Auth,ModuleRegistry,View};
final class InfoController
{
    public function index():void
    {
        ModuleRegistry::requireActive('river-gauges');
        Auth::requirePermission('river_gauges.view');
        View::renderModule('river-gauges','info');
    }
}
