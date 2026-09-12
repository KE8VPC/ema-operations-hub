<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;
    private static ?string $sessionOffset = null;

    public static function connection(?array $override = null): PDO
    {
        if ($override === null && self::$pdo) {
            self::alignClock(self::$pdo);
            return self::$pdo;
        }
        $db = $override ?? Config::get('db');
        $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'], $db['port'] ?? 3306, $db['name'], $db['charset'] ?? 'utf8mb4');
        $pdo = new PDO($dsn, $db['user'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        self::alignClock($pdo, true);
        if ($override === null) self::$pdo = $pdo;
        return $pdo;
    }

    /** First-run modules must use the very same database as the installer. */
    public static function useConnection(PDO $pdo): void
    {
        self::$pdo = $pdo;
        self::alignClock($pdo, true);
    }

    private static function alignClock(PDO $pdo, bool $force = false): void
    {
        // Opt-in written only by the fresh installer; never reinterpret an existing install.
        if (Config::get('app.clock_policy') !== Clock::POLICY) return;
        $offset = Clock::offset((string) Config::get('app.timezone', 'America/New_York'));
        if (!$force && self::$sessionOffset === $offset) return;
        // Numeric offsets work on hosts without populated MySQL timezone tables.
        $pdo->exec('SET SESSION time_zone = '.$pdo->quote($offset));
        self::$sessionOffset = $offset;
    }

    public static function available(): bool
    {
        try { $statement=self::connection()->query('SELECT 1');$statement->fetchColumn();$statement->closeCursor();return true; } catch (PDOException) { return false; }
    }

    public static function executeScript(PDO $pdo,string $sql): void
    {
        $statements=array_filter(array_map('trim',preg_split('/;\s*(?:\r?\n|$)/',$sql)));
        foreach($statements as $sqlStatement){
            $statement=$pdo->prepare($sqlStatement);
            $statement->execute();
            do { if($statement->columnCount()>0)$statement->fetchAll(); } while($statement->nextRowset());
            $statement->closeCursor();
        }
    }
}
