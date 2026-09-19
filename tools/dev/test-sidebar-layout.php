<?php
declare(strict_types=1);
namespace App\Core {
    class Auth {public static bool $admin=true; public static function user(){return ['name'=>'Test operator','organization_name'=>'Test agency'];} public static function can($p){return self::$admin;} public static function isSystemAdmin(){return self::$admin;}}
    class Config {public static function get($k){return 'Operations Hub';}}
    class Csrf {public static function field(){return '<input type="hidden" name="csrf" value="fixture">';}}
    class Migrations {const APP_VERSION='1.3.42'; public static function pending(){return [];}}
    class ModuleMigrator {public static function pending($m){return [];}}
    class ModuleRegistry {public static function all(){return [];} public static function navigation(){return [['module_id'=>'operational-map','label'=>'Map','url'=>'operational-map','permission'=>'map.view']];}}
    class Request {public static function path(){return '/dashboard';}}
    class SafeHtml {public static function footer($s){return htmlspecialchars($s);}}
    class Session {public static function pullFlash($s){return null;}}
    class Settings {public static function get($k,$d=null){return $d;}}
    class Url {public static string $base='/EOCHUB'; public static function to($s){return self::$base.'/'.ltrim($s,'/');}}
    class View {public static function e($s){return htmlspecialchars((string)$s,ENT_QUOTES);}}
}
namespace {
    $count=0;
    function check($ok,$label){global $count;if(!$ok)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
    $root=dirname(__DIR__,2);
    foreach(['/EOCHUB',''] as $base) {
        \App\Core\Url::$base=$base;
        foreach([true,false] as $admin) {
            \App\Core\Auth::$admin=$admin;
            $content='<h1>Fixture dashboard</h1>';ob_start();require $root.'/app/Views/layouts/app.php';$html=ob_get_clean();
            check(str_contains($html,'app-navigation')&&str_contains($html,'id="main-content"'),'Shared sidebar and skip target render');
            check(str_contains($html,'href="'.$base.'/public/assets/navigation.css"'),'Base-path-safe stylesheet');
            check(str_contains($html,'data-bs-target="#primary-navigation"'),'Mobile collapse retained');
            check(str_contains($html,'href="'.$base.'/admin/users"')===$admin,'User administration permission gate retained');
            check(str_contains($html,'href="'.$base.'/operational-map"')===$admin,'Module permission gate retained');
            check(str_contains($html,'action="'.$base.'/logout"')&&str_contains($html,'name="csrf"'),'POST logout and CSRF retained');
            check(substr_count($html,'aria-label="Primary navigation"')===1,'No duplicate navigation tree');
            $navs=explode('</nav>',$html);
            check(count($navs)===3,'Two separate navigation landmarks');
            check(!str_contains($navs[0],'/admin/')&&!str_contains($navs[0],'/logout'),'Sidebar contains no administration/logout links');
            check(str_contains($navs[1],'administration-navigation')&&str_contains($navs[1],'/logout'),'Top navigation contains account and independent mobile control');
            check(str_contains($navs[1],'/admin/operational-map')===$admin,'Map settings in permitted top navigation');
        }
    }
    $css=file_get_contents($root.'/public/assets/navigation.css');
    check(str_contains($css,'min-width: 992px')&&str_contains($css,'max-width: 991.98px'),'Desktop/mobile boundary defined');
    check(str_contains($css,'position: static !important')&&str_contains($css,'overflow-y: auto'),'Inline submenus and scrolling defined');
    check(str_contains($css,'@media print')&&str_contains($css,'.app-shell { padding-left: 0; }'),'Printed page removes sidebar space');
    foreach(['guest','public','print','wallboard','installer'] as $layout)check(!str_contains(file_get_contents($root.'/app/Views/layouts/'.$layout.'.php'),'navigation.css'),'Independent '.$layout.' layout unchanged');
    echo "$count render/static checks passed; visual browser acceptance remains required.\n";
}
