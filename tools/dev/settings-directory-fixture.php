<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $allowed=true;public static function requireLogin():void{}public static function isSystemAdmin():bool{return true;}public static function can(string $p):bool{return self::$allowed;}public static function user():array{return ['organization_id'=>1];}}
 class SingleAgencyMode {public static function enabled():bool{return true;}}
 class ModuleRegistry {public static function available():array{return ['weather'=>[],'eoc-coordination'=>[],'river-gauges'=>[]];}public static function navigation():array{return [['label'=>'Weather','url'=>'agency-admin/weather','module_id'=>'weather','permission'=>'weather.manage'],['label'=>'Weather duplicate','url'=>'agency-admin/weather','module_id'=>'weather','permission'=>'weather.manage']];}}
 class Url {public static function to(string $p):string{return '/hub/'.$p;}}
 class View {public static function e(mixed $s):string{return htmlspecialchars((string)$s,ENT_QUOTES);}public static function render(string $view,array $data):void{extract($data);require dirname(__DIR__,2).'/app/Views/'.$view.'.php';}}
}
namespace {
 $root=dirname(__DIR__,2);require $root.'/app/Core/AdministrationNavigation.php';require $root.'/app/Controllers/SettingsController.php';
 echo '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="container-fluid p-3">';
 (new App\Controllers\SettingsController())->index();echo '</main></body></html>';
}
