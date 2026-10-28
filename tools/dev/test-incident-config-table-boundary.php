<?php
declare(strict_types=1);
namespace App\Core {
    class Database
    {
        public static \PDO $pdo;
        public static int $connections = 0;
        public static function connection(): \PDO { self::$connections++; return self::$pdo; }
    }
}
namespace {
    require dirname(__DIR__,2).'/app/Core/HttpException.php';
    require dirname(__DIR__,2).'/app/Controllers/IncidentConfigController.php';
    \App\Core\Database::$pdo = new PDO('sqlite::memory:');
    foreach (['incident_types','incident_statuses','incident_priorities','incident_response_categories'] as $table) {
        \App\Core\Database::$pdo->exec("CREATE TABLE $table (id INTEGER PRIMARY KEY, name TEXT); INSERT INTO $table VALUES (1, 'Fixture');");
    }
    $controller = new \App\Controllers\IncidentConfigController();
    $method = new ReflectionMethod($controller, 'find');
    $checks = 0;
    foreach (['incident_types','incident_statuses','incident_priorities','incident_response_categories'] as $table) {
        if ($method->invoke($controller, $table, 1)['name'] !== 'Fixture') throw new RuntimeException('Allowed reference lookup failed.');
        $checks++;
    }
    foreach (['users','incidents','incident_types WHERE 1=1 --','incident_types; DROP TABLE users',''] as $table) {
        $connections = \App\Core\Database::$connections;
        $blocked = false;
        try { $method->invoke($controller, $table, 1); }
        catch (\App\Core\HttpException $error) { $blocked = $error->status === 400; }
        if (!$blocked || $connections !== \App\Core\Database::$connections) throw new RuntimeException('Unapproved table reached the database.');
        $checks++;
    }
    echo "$checks incident configuration table checks passed using disposable SQLite.\n";
}
