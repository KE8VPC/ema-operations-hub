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
        $url = $base . '/' . ltrim($path, '/');
        // Patch builds can share a displayed version; their static assets must not share a stale cache key.
        if (str_starts_with(ltrim($path, '/'), 'public/assets/')) {
            $releaseFile = ROOT_PATH . '/app/release.json';
            $release = is_file($releaseFile) ? json_decode((string) file_get_contents($releaseFile), true) : null;
            if (is_array($release) && is_int($release['build'] ?? null) && $release['build'] > 0) {
                $parts = explode('#', $url, 2);
                $url = $parts[0] . (str_contains($parts[0], '?') ? '&' : '?') . 'build=' . $release['build'] . (isset($parts[1]) ? '#' . $parts[1] : '');
            }
        }
        return $url;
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
