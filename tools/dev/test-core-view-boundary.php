<?php
declare(strict_types=1);

namespace App\Core {
    class ModuleRegistry
    {
        public static function get(string $id): ?array
        {
            return $id === 'fixture' ? ['enabled'=>true, 'path'=>ROOT_PATH.'/module'] : null;
        }
    }
}
namespace {
    require dirname(__DIR__, 2).'/app/Core/HttpException.php';
    require dirname(__DIR__, 2).'/app/Core/View.php';
    define('ROOT_PATH', sys_get_temp_dir().'/opshub-core-view-'.bin2hex(random_bytes(6)));
    $files = [
        '/app/Views/sub/example.php' => '<?php $GLOBALS["viewExecuted"] = true; echo "view:".\App\Core\View::e($label);',
        '/app/Views/layouts/app.php' => '<?php echo "layout:".$content;',
        '/module/Views/example.php' => '<?php echo "module:".\App\Core\View::e($label);',
        '/outside.php' => '<?php throw new \RuntimeException("Outside file executed");',
    ];
    foreach ($files as $path=>$content) {
        if (!is_dir(dirname(ROOT_PATH.$path))) mkdir(dirname(ROOT_PATH.$path), 0700, true);
        file_put_contents(ROOT_PATH.$path, $content);
    }
    $checks = 0;
    $check = static function (bool $condition) use (&$checks): void {
        if (!$condition) throw new RuntimeException('Core view boundary check failed.');
        $checks++;
    };
    try {
        ob_start();
        \App\Core\View::render('sub/example', ['label'=>'<test>', 'viewFile'=>ROOT_PATH.'/outside.php', 'layoutFile'=>ROOT_PATH.'/outside.php']);
        $check(ob_get_clean() === 'layout:view:&lt;test&gt;');
        ob_start();
        \App\Core\View::renderModule('fixture', 'example', ['label'=>'<test>']);
        $check(ob_get_clean() === 'layout:module:&lt;test&gt;');
        foreach (['../outside', 'sub/../../outside', '/outside', 'C:/outside', 'php://filter/resource=outside', "sub\0/example", 'sub\\example', 'sub//example', '', 'sub/example.php'] as $invalid) {
            foreach (['view', 'layout', 'module-layout'] as $kind) {
                $GLOBALS['viewExecuted'] = false;
                $level = ob_get_level();
                $blocked = false;
                try {
                    if ($kind === 'view') \App\Core\View::render($invalid);
                    elseif ($kind === 'layout') \App\Core\View::render('sub/example', ['label'=>'test'], $invalid);
                    else \App\Core\View::renderModule('fixture', 'example', ['label'=>'test'], $invalid);
                } catch (\App\Core\HttpException $error) {
                    $blocked = $error->status === 400;
                }
                $check($blocked && ob_get_level() === $level && !$GLOBALS['viewExecuted']);
            }
        }
        foreach (['view', 'layout'] as $kind) {
            $blocked = false;
            try { \App\Core\View::render($kind === 'view' ? 'missing' : 'sub/example', ['label'=>'test'], $kind === 'layout' ? 'missing' : 'app'); }
            catch (\App\Core\HttpException $error) { $blocked = $error->status === 404; }
            $check($blocked);
        }
        echo "$checks core view and layout boundary checks passed. No private configuration loaded.\n";
    } finally {
        foreach (array_keys($files) as $path) unlink(ROOT_PATH.$path);
        foreach (['/app/Views/sub', '/app/Views/layouts', '/app/Views', '/app', '/module/Views', '/module', ''] as $directory) rmdir(ROOT_PATH.$directory);
    }
}
