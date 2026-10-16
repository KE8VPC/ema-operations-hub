<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static bool $site=true;public static function isSystemAdmin():bool{return self::$site;}}
 final class AgencyModules {public static function forUser(string $id):bool{return true;}}
 final class ErrorHandler {public static function log(...$args):void{throw new \RuntimeException('Unexpected module failure');}}
}
namespace {
 use App\Core\{Auth,ModuleRegistry};
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/ModuleRegistry.php';
 $modules=[];foreach(['active911-cad','situational-awareness','utility-outages'] as $id){$path=ROOT_PATH.'/modules/'.$id;if(!is_file($path.'/navigation.php'))continue;$modules[$id]=['id'=>$id,'path'=>$path,'enabled'=>true,'compatible'=>true,'dependencies_ok'=>true];}
 $property=new ReflectionProperty(ModuleRegistry::class,'manifests');$property->setValue(null,$modules);
 $checks=0;function check(bool $ok,string $message):void{global $checks;if(!$ok)throw new RuntimeException($message);$checks++;}
 foreach([true,false] as $site){Auth::$site=$site;$items=ModuleRegistry::navigation();$urls=array_column($items,'url');check(count(array_filter($urls,fn($url)=>$url==='situational-awareness'))===1,'One dashboard entry');check(in_array('admin/situational-awareness',$urls,true)===$site,'Settings retain site admin restriction');foreach($items as $item){check(isset($item['module_id'],$item['order']),'Every item is registered with module metadata');}check(count($urls)===count(array_unique($urls)),'No duplicate destinations');check((bool)array_filter($items,fn($item)=>$item['module_id']==='active911-cad'),'Earlier CAD navigation survives subsequent files');}
 echo "$checks module navigation isolation checks passed.\n";
}
