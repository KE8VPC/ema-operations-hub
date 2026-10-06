<?php
declare(strict_types=1);
namespace App\Core {class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}class Url {public static function to(string $p):string{return './'.$p;}}}
namespace {
require __DIR__.'/../../app/Core/Appearance.php';$root=dirname(__DIR__,2);$directory=$root.'/outputs/theme-preview';if(!is_dir($directory))mkdir($directory,0750,true);
foreach(array_keys(App\Core\Appearance::THEMES) as $theme)foreach(['sidebar','top'] as $layout){$brand='Operations Hub';ob_start();require $root.'/app/Views/admin/appearance-preview.php';$content=ob_get_clean();ob_start();require $root.'/app/Views/layouts/appearance-preview.php';file_put_contents($directory.'/'.$theme.'-'.$layout.'.html',ob_get_clean());}
echo "Static theme/layout previews rendered.\n";
}
