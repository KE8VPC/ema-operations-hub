<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT_PATH . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();
        require ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
    }
    public static function renderModule(string $moduleId,string $view,array $data=[],string $layout='app'):void
    {
        $module=ModuleRegistry::get($moduleId);if(!$module||!$module['enabled'])throw new HttpException(404,'Module view is unavailable.');
        $relative=trim(str_replace('\\','/',$view),'/');if($relative===''||str_contains($relative,'..'))throw new HttpException(400,'Invalid module view.');
        $file=$module['path'].'/Views/'.$relative.'.php';$root=realpath($module['path'].'/Views');$parent=realpath(dirname($file));if(!$root||!$parent||!str_starts_with(str_replace('\\','/',$parent).'/',str_replace('\\','/',$root).'/')||!is_file($file))throw new HttpException(404,'Module view was not found.');
        extract($data,EXTR_SKIP);ob_start();require $file;$content=ob_get_clean();require ROOT_PATH.'/app/Views/layouts/'.$layout.'.php';
    }
    public static function renderModulePartial(string $moduleId,string $view,array $data=[]):void
    {
        $module=ModuleRegistry::get($moduleId);if(!$module||!$module['enabled'])throw new HttpException(404,'Module view is unavailable.');
        $relative=trim(str_replace('\\','/',$view),'/');if($relative===''||str_contains($relative,'..'))throw new HttpException(400,'Invalid module view.');
        $file=$module['path'].'/Views/'.$relative.'.php';$root=realpath($module['path'].'/Views');$parent=realpath(dirname($file));if(!$root||!$parent||!str_starts_with(str_replace('\\','/',$parent).'/',str_replace('\\','/',$root).'/')||!is_file($file))throw new HttpException(404,'Module view was not found.');
        extract($data,EXTR_SKIP);require $file;
    }
    public static function e(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
}
