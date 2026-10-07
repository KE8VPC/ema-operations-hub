<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,View};

final class AboutController
{
    public function index():void
    {
        Auth::requireLogin();
        $notices=[];
        foreach(['bootstrap-5.3.3.txt'=>'Bootstrap 5.3.3','maplibre-gl-5.12.0.txt'=>'MapLibre GL JS 5.12.0','qrcode-generator-2.0.4.txt'=>'QR Code Generator 2.0.4'] as $file=>$name){
            $path=ROOT_PATH.'/app/Resources/licenses/'.$file;
            $notices[$name]=is_file($path)?(string)file_get_contents($path):'The license notice is missing from this installation. Ask the Site Administrator to upload the complete About package.';
        }
        View::render('about',compact('notices'));
    }
}
