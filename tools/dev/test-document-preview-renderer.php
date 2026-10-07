<?php
namespace App\Core {
 class ModuleRegistry {public static function get($id){return ['enabled'=>true,'path'=>dirname(__DIR__,2).'/modules/agency-procedures'];}}
 class Url {public static function to($path){return '/EOCHUB/'.$path;}}
}
namespace {
$root=dirname(__DIR__,2);define('ROOT_PATH',$root.'/outputs/document-preview-renderer');@mkdir(ROOT_PATH.'/app/Views/layouts',0750,true);file_put_contents(ROOT_PATH.'/app/Views/layouts/app.php','<?php echo $content;');require $root.'/app/Core/View.php';
$attachment=['id'=>1,'mime_type'=>'application/pdf','caption'=>'Example plan','original_name'=>'Example.pdf','size_bytes'=>100];$document=['id'=>2,'title'=>'Example document'];$managing=false;
ob_start();try{App\Core\View::renderModule('agency-procedures','attachment-preview',compact('attachment','document','managing'));$html=ob_get_clean();if(!str_contains($html,'<iframe'))throw new RuntimeException('Missing viewer');echo "PASS real module renderer PDF preview\n";
$attachment['mime_type']='image/png';$attachment['original_name']='Example.png';ob_start();App\Core\View::renderModule('agency-procedures','attachment-preview',compact('attachment','document','managing'));$imageHtml=ob_get_clean();if(!str_contains($imageHtml,'<img')||str_contains($imageHtml,'<iframe'))throw new RuntimeException('Image preview failed');echo "PASS real module renderer image preview\n";}catch(TypeError $e){while(ob_get_level())ob_end_clean();echo 'REPRODUCED preview failure: '.$e->getMessage()."\n";exit(1);}
}
