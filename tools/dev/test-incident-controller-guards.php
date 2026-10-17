<?php
declare(strict_types=1);

// Negative-path controller checks only. No application boot or database access.
namespace App\Core {
    final class GuardStopped extends \RuntimeException {}
    final class Auth {
        public static bool $allow = false;
        public static bool $site = false;
        public static array $permissions = [];
        public static function requirePermission(string $permission): void {
            self::$permissions[] = $permission;
            if (!self::$allow) throw new GuardStopped('permission');
        }
        public static function isSystemAdmin(): bool { return self::$site; }
        public static function user(): array { return ['id' => 7]; }
    }
    final class Csrf {
        public static bool $allow = false;
        public static function verify(): void { if (!self::$allow) throw new GuardStopped('csrf'); }
    }
    final class Request {
        public static array $values = ['id' => 12];
        public static function input(string $key, mixed $default = null): mixed { return self::$values[$key] ?? $default; }
        public static function isPost(): bool { return true; }
    }
    final class Session {
        public static mixed $pending = null;
        public static function get(string $key): mixed { return self::$pending; }
    }
    final class Database {
        public static function connection(): never { throw new \RuntimeException('Unexpected database access'); }
    }
}

namespace {
    use App\Core\{Auth, Csrf, GuardStopped, HttpException, Request, Session};
    $root = dirname(__DIR__, 2);
    foreach (['Core/HttpException', 'Core/IncidentDeletion', 'Core/IncidentReassignment',
        'Controllers/IncidentController', 'Controllers/NarrativeController',
        'Controllers/RecordLifecycleController', 'Controllers/IncidentRecoveryController'] as $file) {
        require $root . '/app/' . $file . '.php';
    }
    $checks = 0;
    function expectFailure(callable $action, string $kind, ?string $permission = null): void {
        global $checks;
        Auth::$permissions = [];
        try { $action(); }
        catch (GuardStopped $error) {
            if ($error->getMessage() !== $kind) throw new RuntimeException('Wrong guard');
            if ($permission !== null && Auth::$permissions !== [$permission]) throw new RuntimeException('Wrong permission');
            $checks++;
            return;
        }
        catch (HttpException $error) {
            if ((string)$error->status !== $kind) throw $error;
            $checks++;
            return;
        }
        throw new RuntimeException('Expected rejection');
    }
    $incident = new App\Controllers\IncidentController();
    $actions = [
        'store' => 'incidents.create', 'update' => 'incidents.update',
        'addActivity' => 'incident_activity.create', 'addParticipant' => 'incidents.assign',
        'addAssignment' => 'incidents.assign', 'revokeShare' => 'incidents.share',
        'addRelationship' => 'incidents.relate', 'correctActivity' => 'incident_activity.correct',
        'completeAssignment' => 'incidents.assign_complete', 'classify' => 'incidents.update',
        'upload' => 'incident_files.upload',
    ];
    $calls = [];
    foreach ($actions as $method => $permission) $calls[] = [[$incident, $method], $permission];
    $calls[] = [[new App\Controllers\NarrativeController(), 'save'], 'incident_narratives.create'];
    $calls[] = [[new App\Controllers\RecordLifecycleController(), 'voidIncident'], 'incidents.void'];
    $calls[] = [[new App\Controllers\RecordLifecycleController(), 'restoreIncident'], 'incidents.restore'];
    foreach ($calls as [$action, $permission]) {
        Auth::$allow = false;
        expectFailure($action, 'permission', $permission);
        Auth::$allow = true;
        expectFailure($action, 'csrf', $permission);
    }
    $recovery = new App\Controllers\IncidentRecoveryController();
    foreach (['delete', 'reassign'] as $method) {
        Auth::$allow = false;
        expectFailure([$recovery, $method], 'permission', 'incidents.update');
        Auth::$allow = true;
        Auth::$site = false;
        expectFailure([$recovery, $method], '403');
        Auth::$site = true;
        Csrf::$allow = false;
        expectFailure([$recovery, $method], 'csrf', 'incidents.update');
        Csrf::$allow = true;
        Request::$values = ['id' => 12, 'destination_id' => 24, 'keep_previous' => '1'];
        $valid = ['id' => 12, 'user_id' => 7, 'expires' => time() + 600,
            'destination_id' => 24, 'keep_previous' => true, 'fingerprint' => 'fixture'];
        $invalid = [null, [], array_replace($valid, ['id' => 13]),
            array_replace($valid, ['user_id' => 8]), array_replace($valid, ['expires' => time() - 60])];
        if ($method === 'reassign') {
            $invalid[] = array_replace($valid, ['destination_id' => 25]);
            $invalid[] = array_replace($valid, ['keep_previous' => false]);
        }
        foreach ($invalid as $pending) {
            Session::$pending = $pending;
            expectFailure([$recovery, $method], '409');
        }
        Csrf::$allow = false;
    }
    echo "$checks incident controller guard checks passed.\n";
}
