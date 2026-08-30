<?php
declare(strict_types=1);

namespace App\Core;

final class Url
{
    public static function to(string $path = ''): string
    {
        $base = rtrim((string) Config::get('app.base_url', ''), '/');
        $configuredPath = rtrim((string) Config::get('app.base_path', ''), '/');
        if ($base === '') {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
            $base = ($https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
        }
        if ($configuredPath !== '') {
            $urlPath = rtrim((string) (parse_url($base, PHP_URL_PATH) ?? ''), '/');
            if ($urlPath !== $configuredPath && !str_ends_with($urlPath, $configuredPath)) $base .= $configuredPath;
        }
        return $base . '/' . ltrim($path, '/');
    }

    public static function redirect(string $path): never
    {
        header('Location: ' . self::to($path), true, 302);
        exit;
    }

    public static function detectBasePath(): string
    {
        $script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        return $script === '/' || $script === '.' ? '' : rtrim($script, '/');
    }
}
