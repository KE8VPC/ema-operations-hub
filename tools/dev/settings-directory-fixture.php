<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $allowed=true;public static function isSystemAdmin():bool{return true;}public static function can(string $p):bool{return self::$allowed;}public static function user():array{return ['organization_id'=>1];}}
 class SingleAgencyMode {public static function enabled():bool{return true;}}
 class ModuleRegistry {public static function available():array{return ['weather'=>[],'eoc-coordination'=>[]];}}
 class Url {public static function to(string $p):string{return '/hub/'.$p;}}
 class View {public static function e(mixed $s):string{return htmlspecialchars((string)$s,ENT_QUOTES);}}
}
namespace {
 $root=dirname(__DIR__,2);require $root.'/app/Core/AdministrationNavigation.php';
 $groups=App\Core\AdministrationNavigation::groups([['label'=>'Weather','url'=>'agency-admin/weather','module_id'=>'weather','permission'=>'weather.manage'],['label'=>'Weather duplicate','url'=>'agency-admin/weather','module_id'=>'weather','permission'=>'weather.manage']]);
 echo '<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="container-fluid p-3">';
 require $root.'/app/Views/admin/settings.php';echo '</main></body></html>';
}
