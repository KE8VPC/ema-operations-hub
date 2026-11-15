<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $admin=false,$allowed=false,$login=true,$gaugeManage=true;public static function requireLogin():void{if(!self::$login)throw new HttpException(401,'Login');}public static function isSystemAdmin():bool{return self::$admin;}public static function can(string $p):bool{return self::$allowed&&($p!=='river_gauges.manage'||self::$gaugeManage);}public static function user():array{return ['organization_id'=>1];}}
 class ModuleRegistry {public static bool $gauges=true;public static function navigation():array{return [];}public static function available():array{return self::$gauges?['river-gauges'=>[]]:[];}}
 class SingleAgencyMode {public static function enabled():bool{return true;}}
 class View {public static array $data=[];public static function render(string $name,array $data):void{self::$data=$data;}}
}
namespace {
 use App\Core\{Auth,HttpException,View};$root=dirname(__DIR__,2);foreach(['Core/HttpException','Core/AdministrationNavigation','Controllers/SettingsController'] as $file)require $root.'/app/'.$file.'.php';$controller=new App\Controllers\SettingsController();$n=0;
 foreach([false,true] as $signedIn){Auth::$login=$signedIn;try{$controller->index();throw new RuntimeException('Unauthorized settings accepted');}catch(HttpException $e){if($e->status!==($signedIn?403:401))throw $e;$n++;}}
 Auth::$login=true;Auth::$admin=true;Auth::$allowed=true;$controller->index();$urls=array_merge(...array_map(fn($items)=>array_column($items,'url'),array_values(View::$data['groups'])));foreach(['admin/users','admin/roles','admin/application-updates'] as $url){if(!in_array($url,$urls,true))throw new RuntimeException('Missing destination '.$url);$n++;}
 foreach([[true,true],[false,true],[true,false],[false,false]] as [$available,$permission]){
  App\Core\ModuleRegistry::$gauges=$available;Auth::$gaugeManage=$permission;$controller->index();
  $links=array_column(View::$data['groups']['Module administration']??[],'url');
  if(in_array('agency-admin/weather/river-gauges/configuration',$links,true)!==($available&&$permission))throw new RuntimeException('Wrong river alert shortcut visibility');$n++;
 }
 echo "$n settings controller login/permission/destination checks passed.\n";
}
