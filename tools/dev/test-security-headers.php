<?php
declare(strict_types=1);
namespace App\Core {
    $captured=[];$sent=false;
    function headers_sent():bool { global $sent; return $sent; }
    function header(string $value,bool $replace=true):void { global $captured; $captured[]=[$value,$replace]; }
}
namespace {
    require dirname(__DIR__,2).'/app/Core/SecurityHeaders.php';
    \App\Core\SecurityHeaders::send();
    if ($captured !== [["Content-Security-Policy: base-uri 'self'; object-src 'none'; frame-ancestors 'self'",false]]) throw new RuntimeException('Baseline policy or append semantics changed.');
    $sent=true;\App\Core\SecurityHeaders::send();
    if (count($captured)!==1) throw new RuntimeException('Headers emitted after output.');
    $bootstrap=file_get_contents(dirname(__DIR__,2).'/app/bootstrap.php');
    if (strpos($bootstrap,'SecurityHeaders::send()')>strpos($bootstrap,'PseudoCron::register()')) throw new RuntimeException('Headers must precede scheduled work.');
    if (str_contains(\App\Core\SecurityHeaders::BASELINE_CSP,'script-src') || str_contains(\App\Core\SecurityHeaders::BASELINE_CSP,'connect-src')) throw new RuntimeException('Broad source restrictions require separate acceptance.');
    echo "4 baseline CSP emission, compatibility and initialization checks passed. No HSTS or production settings changed.\n";
}
