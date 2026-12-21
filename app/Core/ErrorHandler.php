<?php
declare(strict_types=1);
namespace App\Core;

final class ErrorHandler
{
    public static function register(): void
    {
        date_default_timezone_set((string) Config::get('app.timezone', 'UTC'));
        error_reporting(E_ALL); ini_set('display_errors', '0');
        set_error_handler(static fn(int $severity, string $message, string $file, int $line) => throw new \ErrorException($message, 0, $severity, $file, $line));
        set_exception_handler([self::class, 'handle']);
    }
    public static function handle(\Throwable $e): void
    {
        self::log($e);
        if (PHP_SAPI === 'cli') {
            fwrite(STDERR, 'OPSHUB command failed. Check storage/logs/app-'.date('Y-m-d').".log for details.\n");
            exit(1);
        }
        $status = $e instanceof HttpException ? $e->status : 500; http_response_code($status);
        $message = $status === 500 && !Config::get('app.debug') ? 'An unexpected error occurred. The incident was logged.' : $e->getMessage();
        $pageTitle = $status === 404 ? 'Page not found' : 'Something needs attention';
        $bufferLevel = ob_get_level();
        ob_start();
        try {
            $signedIn = Config::installed() && Auth::check();
            $layout = !Config::installed() ? 'installer' : ($signedIn ? 'app' : 'public');
            View::render('errors/error', compact('status','message','pageTitle','signedIn'), $layout);
            ob_end_flush();
        } catch (\Throwable) {
            while (ob_get_level() > $bufferLevel) ob_end_clean();
            echo '<h1>' . htmlspecialchars($pageTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</h1><p>' . htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
        }
    }
    public static function log(\Throwable $e, string $channel = 'app'): void
    {
        $dir = ROOT_PATH . '/storage/logs'; if (!is_dir($dir)) @mkdir($dir, 0750, true);
        $channel=preg_replace('/[^a-z0-9-]/i','-',strtolower($channel))?:'app';
        @error_log(sprintf("[%s] %s: %s in %s:%d\n%s\n", date('c'), get_class($e), $e->getMessage(), $e->getFile(), $e->getLine(), self::traceWithoutArguments($e)), 3, $dir . '/'.$channel.'-' . date('Y-m-d') . '.log');
    }
    private static function traceWithoutArguments(\Throwable $error):string
    {
        $lines=[];
        foreach($error->getTrace() as $index=>$frame){
            $location=isset($frame['file'])?$frame['file'].'('.(int)($frame['line']??0).'): ':'[internal function]: ';
            $lines[]='#'.$index.' '.$location.($frame['class']??'').($frame['type']??'').($frame['function']??'{unknown}').'()';
        }
        $lines[]='#'.count($lines).' {main}';
        return implode("\n",$lines);
    }
}
