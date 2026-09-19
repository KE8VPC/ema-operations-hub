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
        try{$viewport=[$this->coordinate('west',-180,180),$this->coordinate('south',-90,90),$this->coordinate('east',-180,180),$this->coordinate('north',-90,90)];if($viewport[0]>=$viewport[2]||$viewport[1]>=$viewport[3])throw new HttpException(422,'Choose a valid visible map area.');echo json_encode(GisOverlay::active((string)Request::input('layer'),$viewport),JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES);}
        catch(HttpException $e){http_response_code($e->status);echo json_encode(['error'=>$e->getMessage()],JSON_THROW_ON_ERROR);}
    }
    private function coordinate(string $key,float $minimum,float $maximum):float{$value=Request::input($key);if(!is_numeric($value))throw new HttpException(422,'Visible map coordinates are required.');$coordinate=(float)$value;if(!is_finite($coordinate)||$coordinate<$minimum||$coordinate>$maximum)throw new HttpException(422,'Visible map coordinates are outside the permitted range.');return round($coordinate,7);}
}
