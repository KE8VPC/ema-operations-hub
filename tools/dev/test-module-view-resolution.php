<?php
declare(strict_types=1);
namespace App\Core { class ModuleRegistry { public static array $modules=[]; public static function get(string $id):?array{return self::$modules[$id]??null;} } }
namespace {
require dirname(__DIR__,2).'/app/Core/HttpException.php';
require dirname(__DIR__,2).'/app/Core/View.php';
$root=sys_get_temp_dir().'/opshub-view-'.bin2hex(random_bytes(6));define('ROOT_PATH',$root);
mkdir($root.'/module/Views/sub',0777,true);mkdir($root.'/app/Views/layouts',0777,true);
file_put_contents($root.'/module/Views/sub/example.php','<?php echo "view:".\App\Core\View::e($label);');
file_put_contents($root.'/app/Views/layouts/app.php','<?php echo "layout:".$content;');
App\Core\ModuleRegistry::$modules=['enabled'=>['enabled'=>true,'path'=>$root.'/module'],'disabled'=>['enabled'=>false,'path'=>$root.'/module']];
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('View check failed');$n++;}
try {
ob_start();App\Core\View::renderModule('enabled','sub/example',['label'=>'<test>']);check(ob_get_clean()==='layout:view:&lt;test&gt;');
ob_start();App\Core\View::renderModulePartial('enabled','sub/example',['label'=>'partial']);check(ob_get_clean()==='view:partial');
foreach(['renderModule','renderModulePartial'] as $method)foreach([['disabled','sub/example',404],['missing','sub/example',404],['enabled','../example',400],['enabled','',400],['enabled','sub/missing',404]] as [$module,$view,$status]){
$blocked=false;try{App\Core\View::$method($module,$view);}catch(App\Core\HttpException $e){$blocked=$e->status===$status;}check($blocked);
}
echo "$n module view rendering and boundary checks passed.\n";
} finally {unlink($root.'/module/Views/sub/example.php');unlink($root.'/app/Views/layouts/app.php');rmdir($root.'/module/Views/sub');rmdir($root.'/module/Views');rmdir($root.'/module');rmdir($root.'/app/Views/layouts');rmdir($root.'/app/Views');rmdir($root.'/app');rmdir($root);}
}
