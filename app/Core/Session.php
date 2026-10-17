<?php
declare(strict_types=1);

namespace App\Core;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) return;
        // Private application responses must not depend on hosting cache defaults.
        session_cache_limiter('nocache');
        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_name((string) Config::get('app.session_name', 'county_ema_session'));
        session_set_cookie_params(['lifetime' => 0, 'path' => (string) Config::get('app.base_path', '/') ?: '/', 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_start();
        if (!isset($_SESSION['_created'])) $_SESSION['_created'] = time();
        if (time() - (int) $_SESSION['_created'] > 1800) {
            $previousSessionId = session_id();
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            session_regenerate_id(true);
            $_SESSION['_created'] = time();
            if ($userId && !SessionRegistry::rotate($userId, $previousSessionId)) {
                unset($_SESSION['user_id']);
                self::flash('error', 'Your secure session could not be refreshed. Please sign in again.');
            }
        }
    }

    public static function get(string $key, mixed $default = null): mixed { return $_SESSION[$key] ?? $default; }
    public static function put(string $key, mixed $value): void { $_SESSION[$key] = $value; }
    public static function forget(string $key): void { unset($_SESSION[$key]); }
    public static function flash(string $key, mixed $value): void { $_SESSION['_flash'][$key] = $value; }
    public static function pullFlash(string $key): mixed { $v = $_SESSION['_flash'][$key] ?? null; unset($_SESSION['_flash'][$key]); return $v; }
    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $parameters = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $parameters['path'],
                'domain' => $parameters['domain'] ?? '',
                'secure' => (bool) $parameters['secure'],
                'httponly' => (bool) $parameters['httponly'],
                'samesite' => $parameters['samesite'] ?? 'Lax',
            ]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) session_destroy();

        // Authentication may reject a stale registered session and render a
        // replacement login form during the same request. Start a new anonymous
        // session so flash messages and the new CSRF token are actually saved.
        session_id('');
        session_start();
        session_regenerate_id(true);
        $_SESSION['_created'] = time();
    }
}
