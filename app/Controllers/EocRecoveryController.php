<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,HttpException};
/** Legacy integration bridge; registered recovery routes belong to the active EOC module. */
final class EocRecoveryController
{
    private function controller():\Modules\EocCoordination\Controllers\EocRecoveryController
    {
        Auth::requirePermission('eoc.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'EOC recovery requires Site Administrator access.');\App\Core\ModuleRegistry::requireActive('eoc-coordination');$bridge=ROOT_PATH.'/modules/eoc-coordination/compatibility.php';if(!is_file($bridge))throw new HttpException(404,'The EOC module is not installed.');require_once $bridge;return new \Modules\EocCoordination\Controllers\EocRecoveryController();
    }
    public function index():void{$this->controller()->index();}
    public function delete():void{$this->controller()->delete();}
}
