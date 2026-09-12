<?php
declare(strict_types=1);
namespace App\Core;

/** Local DATETIME compatibility contract. This is not a historical UTC migration. */
final class Clock
{
    public const POLICY = 'application-local-v1';

    public static function timezone(string $name): \DateTimeZone
    {
        if ($name !== 'UTC' && !in_array($name, \DateTimeZone::listIdentifiers(), true)) {
            throw new \InvalidArgumentException('Choose a named timezone such as America/New_York or UTC.');
        }
        return new \DateTimeZone($name);
    }

    public static function offset(string $name, ?\DateTimeImmutable $instant = null): string
    {
        return ($instant ?? new \DateTimeImmutable('now', new \DateTimeZone('UTC')))
            ->setTimezone(self::timezone($name))->format('P');
    }

    public static function checks(\PDO $pdo): array
    {
        $name = (string) Config::get('app.timezone', 'America/New_York');
        $zone = self::timezone($name);
        $before = microtime(true);
        $stmt = $pdo->query("SELECT UTC_TIMESTAMP(6) utc_now, NOW() local_now, @@session.time_zone session_zone, @@global.time_zone global_zone, TIMESTAMPDIFF(SECOND,UTC_TIMESTAMP(),NOW()) offset_seconds");
        $row = $stmt->fetch();
        $stmt->closeCursor();
        $after = microtime(true);
        $utc = new \DateTimeImmutable($row['utc_now'], new \DateTimeZone('UTC'));
        $skew = abs((float) $utc->format('U.u') - ($before + $after) / 2);
        $now = new \DateTimeImmutable('now', $zone);
        $year = $now->format('Y');
        $managed = Config::get('app.clock_policy') === self::POLICY;
        return [
            ['Timestamp policy', $managed ? 'Application-local DATETIME (fresh installation)' : 'Legacy / not aligned by this build', $managed],
            ['Application clock', $now->format('Y-m-d H:i:s P').' · '.$name, true],
            ['Database clock', (string) $row['local_now'].' · session '.$row['session_zone'], (int) $row['offset_seconds'] === $zone->getOffset($now)],
            ['Database server timezone (informational)', (string) $row['global_zone'], true],
            ['PHP / database UTC clock difference', number_format($skew, 2).' seconds (round trip '.number_format($after - $before, 2).'s)', $skew <= 5 + ($after - $before) / 2],
            ['Seasonal timezone offsets', 'January '.self::offset($name, new \DateTimeImmutable($year.'-01-15T12:00:00Z')).'; July '.self::offset($name, new \DateTimeImmutable($year.'-07-15T12:00:00Z')).' · DST automatic', true],
        ];
    }
}
