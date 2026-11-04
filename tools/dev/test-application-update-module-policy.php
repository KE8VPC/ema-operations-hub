<?php
declare(strict_types=1);
namespace App\Core {class ModuleRegistry {public static array $modules=['weather'=>['id'=>'weather','dependencies'=>[],'minimum_core_version'=>'1.3.0'],'coco'=>['id'=>'coco','component_of'=>'weather','dependencies'=>[],'minimum_core_version'=>'1.3.0'],'dashboard'=>['id'=>'dashboard','dependencies'=>['weather'],'minimum_core_version'=>'1.3.0']];public static function get($id){return self::$modules[$id]??null;}}}
namespace {
    require dirname(__DIR__,2).'/app/Updates/Service.php';$count=0;$path=tempnam(sys_get_temp_dir(),'opshub-module-policy-');unlink($path);
    $check=static function($ok,$label)use(&$count){if(!$ok)throw new RuntimeException($label);$count++;};
    $reject=static function($fn)use($check){$bad=false;try{$fn();}catch(Throwable){$bad=true;}$check($bad,'Module compatibility was accepted');};
    $write=static function($value)use($path){$z=new ZipArchive();$z->open($path,ZipArchive::CREATE|ZipArchive::OVERWRITE);$z->addFromString('payload/modules/weather/module.json',json_encode($value,JSON_THROW_ON_ERROR));$z->close();};
    try{
        $order=App\Updates\Service::moduleOrder(['dashboard','coco','weather']);$check(array_search('weather',$order)<array_search('dashboard',$order),'Dependency order');$check(array_search('weather',$order)<array_search('coco',$order),'Parent/component order');
        $manifest=['version'=>'1.3.57','files'=>[['path'=>'modules/weather/module.json']]];$write(['id'=>'weather','dependencies'=>[],'minimum_core_version'=>'1.3.0']);App\Updates\Service::preflightModules($manifest,$path,['weather','coco','dashboard']);$check(true,'Compatible module release');
        $write(['id'=>'weather','dependencies'=>['unavailable'],'minimum_core_version'=>'1.3.0']);$reject(fn()=>App\Updates\Service::preflightModules($manifest,$path,['weather']));
        $write(['id'=>'weather','dependencies'=>[],'minimum_core_version'=>'99.0.0']);$reject(fn()=>App\Updates\Service::preflightModules($manifest,$path,['weather']));
        $write(['id'=>'renamed','dependencies'=>[]]);$reject(fn()=>App\Updates\Service::preflightModules($manifest,$path,['weather']));
        $write(['id'=>'weather']);App\Updates\Service::preflightModules($manifest,$path,['weather']);$check(true,'Omitted dependency list defaults empty');
        $write(['id'=>'weather','dependencies'=>'malformed']);$reject(fn()=>App\Updates\Service::preflightModules($manifest,$path,['weather']));
        App\Core\ModuleRegistry::$modules['weather']['dependencies']=['dashboard'];$reject(fn()=>App\Updates\Service::moduleOrder(['weather','dashboard']));
        echo "PASS $count module dependency, component and new-manifest compatibility checks. No module activation or provider requests.\n";
    }finally{if(is_file($path))unlink($path);}
}
