<?php
declare(strict_types=1);

namespace App\Core;

final class Request
{
    public static function method(): string { return strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET'); }
    public static function input(string $key, mixed $default = null): mixed { return $_POST[$key] ?? $_GET[$key] ?? $default; }
    public static function post(): array { return $_POST; }
    public static function isPost(): bool { return self::method() === 'POST'; }
    public static function path(): string
    {
        $path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
        $base = rtrim((string) Config::get('app.base_path', ''), '/');
        if ($base !== '' && ($path === $base || str_starts_with($path, $base . '/'))) $path = substr($path, strlen($base)) ?: '/';
        return '/' . trim($path, '/');
    }
}
