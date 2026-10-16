<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {
  public static function requirePermission(string $permission):void{throw new HttpException(403,'Denied');}
  public static function can(string $permission):bool{return false;}
  public static function isSystemAdmin():bool{return false;}
 }
 final class ModuleRegistry {public static function requireActive(string $module):void{}}
 final class Database {public static function connection():\PDO{throw new \RuntimeException('Database reached before permission denial');}}
 final class Csrf {public static function verify():void{}}
}
namespace {
 $root=dirname(__DIR__,2);
 require $root.'/app/Core/HttpException.php';
 $cases=[];
 foreach(glob($root.'/modules/neris-reporting/src/Controllers/Neris*Controller.php') as $file){
  require_once $file;
  $class='Modules\\NerisReporting\\Controllers\\'.basename($file,'.php');
  foreach(['form','save'] as $method)if(method_exists($class,$method))$cases[]=[$class,$method];
 }
 foreach([
  ['river-gauges','GaugeController',['administration']],
  ['situational-awareness','DashboardController',['wind','riverGauges','rss']],
  ['eoc-coordination','EocController',['index']],
  ['eoc-coordination','SitrepController',['index','create','edit']],
 ] as [$module,$name,$methods]){
  require_once $root.'/modules/'.$module.'/src/Controllers/'.$name.'.php';
  $ns=['river-gauges'=>'RiverGauges','situational-awareness'=>'SituationalAwareness','eoc-coordination'=>'EocCoordination'][$module];
  foreach($methods as $method)$cases[]=['Modules\\'.$ns.'\\Controllers\\'.$name,$method];
 }
 $checks=0;
 foreach($cases as [$class,$method]){
  try{(new $class())->$method();throw new RuntimeException($class.'::'.$method.' allowed denied caller');}
  catch(App\Core\HttpException $error){if($error->status!==403)throw $error;$checks++;}
 }
 echo "$checks controller permission gates passed (real methods; denied identity, active module and CSRF adapters; no database).\n";
}
