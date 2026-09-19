<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;
use App\Core\{Auth,HttpException,Request};
use Modules\OperationalMap\GisOverlay;
final class GisOverlayController
{
    public function data():void
    {
        Auth::requirePermission('mapping.view');
        header('Content-Type: application/json');header('Cache-Control: no-store, private');header('X-Content-Type-Options: nosniff');
        try{echo json_encode(GisOverlay::active((string)Request::input('layer')),JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);}
        catch(HttpException $e){http_response_code($e->status);echo json_encode(['error'=>$e->getMessage()],JSON_THROW_ON_ERROR);}
    }
}
