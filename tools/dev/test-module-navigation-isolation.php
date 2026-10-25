<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static bool $site=true;public static function isSystemAdmin():bool{return self::$site;}public static function can(string $permission):bool{return true;}public static function user():array{return ['organization_id'=>1];}}
 final class AgencyModules {public static function forUser(string $id):bool{return true;}}
 final class SingleAgencyMode {public static bool $single=false;public static function enabled():bool{return self::$single;}}
 final class ErrorHandler {public static function log(...$args):void{throw new \RuntimeException('Unexpected module failure');}}
}
namespace {
 use App\Core\{AdministrationNavigation,Auth,ModuleRegistry};
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/ModuleRegistry.php';require ROOT_PATH.'/app/Core/AdministrationNavigation.php';
 $modules=[];foreach(['active911-cad','situational-awareness','utility-outages','weather','weather-alerts','river-gauges','cocorahs','wind-conditions','safety-references','emergency-response-guidebook'] as $id){$path=ROOT_PATH.'/modules/'.$id;if(!is_file($path.'/navigation.php'))continue;$modules[$id]=['id'=>$id,'path'=>$path,'enabled'=>true,'compatible'=>true,'dependencies_ok'=>true];}
 $property=new ReflectionProperty(ModuleRegistry::class,'manifests');$property->setValue(null,$modules);
 $checks=0;function check(bool $ok,string $message):void{global $checks;if(!$ok)throw new RuntimeException($message);$checks++;}
 foreach([true,false] as $site){
  Auth::$site=$site;$items=ModuleRegistry::navigation();$urls=array_column($items,'url');
  check(count(array_filter($urls,fn($url)=>$url==='situational-awareness'))===1,'One dashboard entry');
  check(in_array('admin/situational-awareness',$urls,true)===$site,'Settings retain site admin restriction');
  foreach($items as $item){check(isset($item['module_id'],$item['order']),'Every item is registered with module metadata');}
  check(count($urls)===count(array_unique($urls)),'No duplicate destinations');
  check((bool)array_filter($items,fn($item)=>$item['module_id']==='active911-cad'),'Earlier CAD navigation survives subsequent files');
  foreach(['weather','weather-alerts','weather/wind','river-gauges','weather/cocorahs'] as $url)check(in_array($url,$urls,true),'Weather public pages remain navigable');
  check(in_array('agency-admin/weather',$urls,true),'Weather administration hub remains registered');
  foreach(['admin/safety-references','admin/erg'] as $url)check(in_array($url,$urls,true),'Other module configuration remains registered');
  $settings=array_values(array_filter($items,fn($item)=>str_starts_with('/'.trim($item['url'],'/'),'/admin/')||str_starts_with('/'.trim($item['url'],'/'),'/agency-admin/')));
  $groups=AdministrationNavigation::groups($settings);
  $weather=array_values(array_filter($groups['Module administration']??[],fn($item)=>($item['label']??'')==='Weather'));
  check(count($weather)===1,'Weather administration is one direct settings-hub link');
  check($weather[0]['url']==='agency-admin/weather'&&!isset($weather[0]['children']),'Weather link has no nested disclosure menu');
 }
 App\Core\SingleAgencyMode::$single=true;Auth::$site=true;$groups=AdministrationNavigation::groups([]);$all=[];foreach($groups as $items)array_push($all,...array_column($items,'url'));
 foreach(['workspaces','admin/agency-preview','admin/agency-relationships'] as $url)check(!in_array($url,$all,true),'Solo admin menu removes '.$url);
 echo "$checks module navigation isolation checks passed.\n";
}
