<?php
declare(strict_types=1);
namespace Modules\Epcr\Controllers;
use App\Core\{Auth,ModuleRegistry,View};
final class InfoController
{
    public function index():void
    {
        ModuleRegistry::requireActive('epcr');
        Auth::requirePermission('epcr.view');
        View::renderModule('epcr','info');
    }
}
