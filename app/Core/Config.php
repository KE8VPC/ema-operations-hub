<?php
declare(strict_types=1);

namespace App\Core;

final class Config
{
    private static array $values = [];

    public static function load(): void
    {
        $defaults = require ROOT_PATH . '/config/defaults.php';
        $localFile = ROOT_PATH . '/config/app.php';
        $local = is_file($localFile) ? require $localFile : [];
        self::$values = array_replace_recursive($defaults, is_array($local) ? $local : []);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::$values;
        foreach (explode('.', $key) as $part) {
            if (!is_array($value) || !array_key_exists($part, $value)) return $default;
            $value = $value[$part];
        }
        return $value;
    }

    public static function installed(): bool
    {
        return is_file(ROOT_PATH . '/config/app.php') && (bool) self::get('app.installed', false);
    }

    /** Request-local settings for first-run setup; does not write credentials to disk. */
    public static function merge(array $values): void
    {
        self::$values = array_replace_recursive(self::$values, $values);
    }

    public static function all(): array { return self::$values; }
}
