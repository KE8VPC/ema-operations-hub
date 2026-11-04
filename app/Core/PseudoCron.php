<?php
declare(strict_types=1);
namespace App\Core;

final class PseudoCron
{
    public static function register(): void
    {
        if (PHP_SAPI === 'cli' || !Config::installed()) return;
        register_shutdown_function([self::class, 'tick']);
    }

    public static function tick(): void
    {
        try {
            if (\App\Updates\Gate::maintenance() || str_starts_with(Request::path(), '/admin/application-updates')) return;
            if ((is_array(Session::get('agency_preview'))||AgencyWorkspace::support())) return;
            if (Request::method() !== 'GET' || str_starts_with(Request::path(), '/install') || Request::path() === '/pager-audio/play') return;
            $cache = ROOT_PATH . '/storage/cache/pseudo-cron-check.timestamp';
            if (is_file($cache) && time() - (int) filemtime($cache) < 30) return;
            $handle = @fopen(ROOT_PATH . '/storage/cache/pseudo-cron-check.lock', 'c');
            if (!$handle || !flock($handle, LOCK_EX | LOCK_NB)) { if ($handle) fclose($handle); return; }
            try {
                clearstatcache(true, $cache);
                if (Settings::get('scheduler.pseudo_cron_enabled', '0') !== '1') { @touch($cache); return; }
                $interval = min(600, max(30, (int) Settings::get('scheduler.check_interval_seconds', '60')));
                if (is_file($cache) && time() - (int) filemtime($cache) < $interval) return;
                @touch($cache);
                if (function_exists('fastcgi_finish_request')) @fastcgi_finish_request();
                Scheduler::runDue('pseudo_cron', 1);
            } finally {
                flock($handle, LOCK_UN);
                fclose($handle);
            }
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'pseudo-cron');
        }
    }
}
