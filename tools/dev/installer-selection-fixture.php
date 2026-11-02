<?php
declare(strict_types=1);
namespace App\Core {
    class Csrf {public static function field():string{return '<input type="hidden" name="_csrf" value="fixture">';}}
    class Migrations {public const APP_VERSION='1.3.57';}
    class View {public static function e($v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
}
namespace {
    if(PHP_SAPI!=='cli')throw new RuntimeException('CLI only');
    define('ROOT_PATH',dirname(__DIR__,2));
    require ROOT_PATH.'/app/Core/Config.php';require ROOT_PATH.'/app/Core/Url.php';
    // An unconfigured install has no base URL/path, even when served under /hub.
    App\Core\Config::merge(['app'=>['base_url'=>'','base_path'=>'']]);
    $detectedPath=$argv[1]??'';$detectedUrl='https://installer.test'.$detectedPath;
    $_SERVER['SCRIPT_NAME']=$detectedPath.'/index.php';$_SERVER['HTTP_HOST']='installer.test';$_SERVER['HTTPS']='on';
    $checks=[['Synthetic server requirements',true]];$ready=true;
    $extensions=[];
    foreach([['help-center',true,true,[]],['weather',false,true,[]],['dashboard',false,true,['weather']],['documents',false,true,[]],['incompatible',false,false,[]]] as [$id,$core,$compatible,$dependencies])$extensions[]=['id'=>$id,'core'=>$core,'compatible'=>$compatible,'dependencies'=>$dependencies,'name'=>$id,'description'=>'Synthetic capability','type'=>'module','version'=>'1.0'];
    ob_start();require ROOT_PATH.'/app/Views/installer.php';$content=ob_get_clean();require ROOT_PATH.'/app/Views/layouts/installer.php';
}
