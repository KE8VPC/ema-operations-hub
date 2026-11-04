<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) return;
    $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) require $file;
});
spl_autoload_register([App\Core\ModuleRegistry::class,'autoload']);

App\Core\Config::load();
App\Core\ErrorHandler::register();
App\Updates\Gate::enter();
App\Core\SecurityHeaders::send();
App\Core\PseudoCron::register();
