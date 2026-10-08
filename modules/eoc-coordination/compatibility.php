<?php
declare(strict_types=1);
// Keep the established App class names usable by integrations and legacy tests.
// Loading a class does not enable routes or grant reporting permissions.
spl_autoload_register(static function(string $class):void {
    $prefix='Modules\\EocCoordination\\';
    if(!str_starts_with($class,$prefix))return;
    $relative=str_replace('\\','/',substr($class,strlen($prefix)));
    if(!preg_match('~^(Core|Controllers)/[A-Za-z0-9_]+$~',$relative))return;
    $file=__DIR__.'/src/'.$relative.'.php';
    if(is_file($file))require_once $file;
});
