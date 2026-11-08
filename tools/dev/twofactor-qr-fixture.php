<?php
declare(strict_types=1);
namespace App\Core {
    class Url {public static function to(string $path):string{return ($GLOBALS['fixtureBase']??'').'/'.$path;}}
    class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}}
    class Csrf {public static function field():string{return '<input name="_csrf" type="hidden" value="synthetic-csrf">';}}
}
namespace {
    $fixtureBase=$argv[1]??'';if(!in_array($fixtureBase,['','/hub'],true))throw new RuntimeException('Invalid fixture path');
    // Public synthetic fixture only. Never supply a real enrollment key to this renderer.
    $secret='JBSWY3DPEHPK3PXP';$uri='otpauth://totp/TEST%20ONLY%3Asynthetic%40example.invalid?secret='.$secret.'&issuer=TEST%20ONLY';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.$fixtureBase.'/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="container py-3">';
    require dirname(__DIR__,2).'/app/Views/account/two-factor-setup.php';echo '</main></body></html>';
}
