<?php
declare(strict_types=1);

namespace App\Core {
    final class ModuleRegistry { public static function boot(): void {} }
}
namespace App\Updates {
    final class Service {
        public static array $directories = [];
        public static bool $fail = false;
        public static function check(): array
        {
            self::$directories[] = getcwd();
            if (self::$fail) throw new \RuntimeException('Fixture release transport failure.');
            return ['build'=>2026111706];
        }
    }
}
namespace {
    use App\Core\Scheduler;
    use App\Updates\Service;

    require dirname(__DIR__, 2).'/app/Core/Scheduler.php';
    $initial = getcwd();
    $home = sys_get_temp_dir().'/opshub-cron-directory-'.bin2hex(random_bytes(6));
    mkdir($home, 0700);
    mkdir($home.'/application', 0700);
    define('ROOT_PATH', $home.'/application');
    $originalDocumentRoot = $_SERVER['DOCUMENT_ROOT'] ?? null;
    $_SERVER['DOCUMENT_ROOT'] = '';
    $checks = 0;
    $check = static function (bool $ok, string $label) use (&$checks): void {
        if (!$ok) throw new \RuntimeException($label);
        ++$checks;
    };
    $execute = new ReflectionMethod(Scheduler::class, 'execute');
    try {
        chdir($home);
        $homePath = getcwd();
        $applicationPath = realpath(ROOT_PATH);
        $result = $execute->invoke(null, 'application_update_check');
        $check(Service::$directories === [$applicationPath], 'Release checks start in the installation directory.');
        $check(getcwd() === $homePath, 'The original cron directory is restored after success.');
        $check($result['scanned'] === 1 && $result['errors'] === 0, 'Successful release-check result is retained.');
        $check(str_contains($result['message'], 'Next compatible build: 2026111706'), 'An upgrade hop is labeled as the next compatible build.');
        $check($_SERVER['DOCUMENT_ROOT'] === '', 'The request document root is not rewritten.');
        Service::$fail = true;
        try {
            $execute->invoke(null, 'application_update_check');
            throw new \LogicException('Expected the transport failure.');
        } catch (\RuntimeException $error) {
            $check($error->getMessage() === 'Fixture release transport failure.', 'Transport failures remain visible to scheduler error handling.');
        }
        $check(getcwd() === $homePath, 'The cron directory is restored after failure.');
        $check(Service::$directories === [$applicationPath, $applicationPath], 'Failed checks also use the installation directory.');
        echo "$checks scheduler release-check directory and failure-restoration checks passed. Local adapters only.\n";
    } finally {
        chdir($initial);
        if ($originalDocumentRoot === null) unset($_SERVER['DOCUMENT_ROOT']);
        else $_SERVER['DOCUMENT_ROOT'] = $originalDocumentRoot;
        rmdir($home.'/application');
        rmdir($home);
    }
}
