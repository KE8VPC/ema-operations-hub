<?php
declare(strict_types=1);
namespace App\Core {
    class Url {public static function to($path){return '/hub/'.ltrim($path,'/');}}
    class View {public static function e($value){return htmlspecialchars((string)$value,ENT_QUOTES);}}
    class AdministrationNavigation {public static function groups($items){return ['System'=>[['url'=>'health','label'=>'System health'],['url'=>'admin/application-updates','label'=>'Application updates']],'Core settings'=>[['url'=>'admin/settings','label'=>'Settings']]];}}
}
namespace {
    use App\Core\{Url,View};
    $root=dirname(__DIR__,2);$source=file_get_contents($root.'/app/Views/layouts/app.php');
    preg_match('~<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom app-admin-navigation".*?</nav>~s',$source,$match);
    if(empty($match[0]))throw new RuntimeException('Administration navbar not found');
    $allAdministrationActive=false;$currentPath='/incidents';$showUpdateNotice=($argv[1]??'admin')==='admin';$helpNavigation=[];$moduleSettingsNavigation=[];$totalUpdateCount=0;$pathActive=static fn($paths)=>false;
    echo '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body>';
    eval('use App\\Core\\{Url,View}; ?>'.$match[0]);
    echo '<main><h1>Test page</h1></main><script src="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.bundle.min.js"></script><script src="/hub/public/assets/application-update-notice.js"></script></body></html>';
}
