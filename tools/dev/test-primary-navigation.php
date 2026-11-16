<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static array $denied=[];public static function can(string $p):bool{return !in_array($p,self::$denied,true);}}
 class ModuleRegistry {public static array $enabled=['eoc-coordination'=>[]];public static function available():array{return self::$enabled;}}
}
namespace {
 use App\Core\{Auth,ModuleRegistry,PrimaryNavigation};require dirname(__DIR__,2).'/app/Core/PrimaryNavigation.php';
 $n=0;$check=static function(bool $ok,string $message)use(&$n){if(!$ok)throw new RuntimeException($message);$n++;};
 $items=[['module_id'=>'weather','url'=>'weather','label'=>'Weather','permission'=>'weather.view'],['module_id'=>'agency-procedures','url'=>'procedures','label'=>'Documents','permission'=>'procedures.view'],['module_id'=>'weather','url'=>'agency-admin/weather','label'=>'Settings'],['module_id'=>'custom','url'=>'custom','label'=>'Custom'],['module_id'=>'weather','url'=>'weather','label'=>'Duplicate','permission'=>'weather.view']];
 $items[]=['module_id'=>'reports-analytics','url'=>'reports','label'=>'Reports','permission'=>'reports.view'];
 $items[]=['module_id'=>'gpims','url'=>'gpims','label'=>'GPIMS','permission'=>'gpims.view'];
 $items[]=['module_id'=>'gpims','url'=>'admin/gpims','label'=>'GPIMS settings','permission'=>'gpims.manage'];
 $groups=PrimaryNavigation::groups($items);$check(array_keys($groups)===['Operations','Maps & Monitoring','Personnel & Resources','Modules','Reports','GPIMS'],'Predictable primary groups');
 $links=array_merge(...array_values($groups));$urls=array_column($links,'url');$check(count($urls)===count(array_unique($urls)),'Destinations deduplicated');$check(!in_array('agency-admin/weather',$urls,true),'Settings are centralized');$check(in_array('procedures/forms',$urls,true),'Document shortcuts preserved');
 Auth::$denied=['incidents.view','eoc.view','sitreps.view','weather.view','procedures.view','reports.view','gpims.view'];$groups=PrimaryNavigation::groups($items);$check(array_keys($groups)===['Modules'],'Permission-denied groups removed');
 $check(!isset($groups['Reports']),'Reports permission enforced');
 $check(!isset($groups['GPIMS']),'GPIMS permission enforced');
 Auth::$denied=[];$groups=PrimaryNavigation::groups($items);$check(array_column($groups['Reports'],'url')===['reports'],'Reports has a dedicated destination');$check(!in_array('reports',array_column($groups['Modules'],'url'),true),'Reports is outside Modules');ModuleRegistry::$enabled=[];$groups=PrimaryNavigation::groups([]);$check(array_column($groups['Operations'],'url')===['incidents'],'Disabled EOC does not reappear');
 $groups=PrimaryNavigation::groups($items);$check(array_column($groups['GPIMS'],'url')===['gpims'],'GPIMS has a dedicated destination');$check(!in_array('gpims',array_column($groups['Modules'],'url'),true),'GPIMS is outside Modules');
 echo "$n primary navigation permission/module checks passed.\n";
}
