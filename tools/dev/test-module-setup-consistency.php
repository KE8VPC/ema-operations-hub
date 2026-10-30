<?php
declare(strict_types=1);
namespace App\Core {
    class Auth {
        public static bool $admin = true;
        public static array $denied = [];
        public static function isSystemAdmin(): bool { return self::$admin; }
        public static function can(string $permission): bool { return !in_array($permission, self::$denied, true); }
        public static function requirePermission(string $permission): void {}
    }
    class SingleAgencyMode { public static function enabled(): bool { return true; } }
    class ModuleRegistry { public static function requireActive(string $id): void {} }
    class Csrf {
        public static bool $valid = true;
        public static function verify(): void { if (!self::$valid) throw new HttpException(419, 'Invalid CSRF'); }
    }
    class Database { public static function connection(): never { throw new \RuntimeException('Obsolete settings reached the database'); } }
    class Request { public static array $data = []; public static function input(string $key, mixed $default = null): mixed { return self::$data[$key] ?? $default; } }
    class Url { public static function redirect(string $path): never { throw new \TestRedirect($path); } }
}
namespace {
    class TestRedirect extends RuntimeException {}
    $root = dirname(__DIR__, 2);
    require $root.'/app/Core/HttpException.php';
    require $root.'/modules/weather/src/Controllers/WorkspaceController.php';
    require $root.'/modules/weather-alerts/src/Controllers/WeatherAlertController.php';
    require $root.'/modules/utility-outages/src/Controllers/UtilityController.php';
    require $root.'/modules/agency-procedures/src/Controllers/ProcedureController.php';
    $weather = new Modules\Weather\Controllers\WorkspaceController();
    $alerts = new Modules\WeatherAlerts\Controllers\WeatherAlertController();
    $utility = new Modules\UtilityOutages\Controllers\UtilityController();
    $calls = [[$weather, 'saveDefaults'], [$weather, 'saveSite'], [$weather, 'saveCocorahsJob'],
        [$alerts, 'saveSettings'], [$alerts, 'saveAgencyMonitoring'], [$utility, 'defaults']];
    $checks = 0;
    foreach ($calls as $call) {
        try { $call(); throw new RuntimeException('Obsolete settings were accepted'); }
        catch (App\Core\HttpException $error) {
            if ($error->status !== 409 || !str_contains($error->getMessage(), 'settings')) throw $error;
            $checks++;
        }
        App\Core\Csrf::$valid = false;
        try { $call(); throw new RuntimeException('CSRF was skipped'); }
        catch (App\Core\HttpException $error) { if ($error->status !== 419) throw $error; $checks++; }
        App\Core\Csrf::$valid = true;
    }
    $documents = new Modules\AgencyProcedures\Controllers\ProcedureController();
    App\Core\Request::$data = ['id'=>'12','q'=>'Policy & procedure','page'=>'2'];
    try { $documents->legacyIndex(); throw new RuntimeException('Legacy document URL did not redirect'); }
    catch (TestRedirect $redirect) {
        if ($redirect->getMessage() !== 'admin/document-library?id=12&q=Policy%20%26%20procedure&page=2') throw $redirect;
        $checks++;
    }
    App\Core\Auth::$denied = ['procedures.manage','procedures.approve'];
    try { $documents->legacyIndex(); throw new RuntimeException('Reader entered administration'); }
    catch (App\Core\HttpException $error) { if ($error->status !== 403) throw $error; $checks++; }
    App\Core\Auth::$denied = []; App\Core\Request::$data = ['q'=>['invalid']];
    try { $documents->legacyIndex(); throw new RuntimeException('Invalid query accepted'); }
    catch (App\Core\HttpException $error) { if ($error->status !== 422) throw $error; $checks++; }
    echo "$checks obsolete-form/CSRF/document-navigation checks passed; database access is forbidden in this fixture.\n";
}
