<?php
declare(strict_types=1);

namespace App\Core {
    final class Auth
    {
        public static int $id = 10;
        public static bool $admin = false;
        public static function user(): array { return ['id'=>self::$id]; }
        public static function isSystemAdmin(): bool { return self::$admin; }
    }

    final class Database
    {
        public static \PDO $pdo;
        public static function connection(): \PDO { return self::$pdo; }
    }

    final class Settings
    {
        public static string $agency = '1';
        public static function get(string $key, mixed $default = null): mixed
        {
            return $key === 'installation.agency_id' ? self::$agency : $default;
        }
    }
}

namespace {
    use App\Core\{Auth, Database, Settings};
    use Plugins\PagerAudio\AudioAccess;

    $root = dirname(__DIR__, 2);
    require $root.'/app/Core/SiteDefaultAgency.php';
    require $root.'/app/Core/SingleAgencyMode.php';
    require $root.'/plugins/pager-audio/src/AudioAccess.php';

    $pdo = Database::$pdo = new \PDO('sqlite::memory:');
    $pdo->exec('CREATE TABLE organizations(id INTEGER,is_active INTEGER);
        CREATE TABLE users(id INTEGER,organization_id INTEGER);
        CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER);
        CREATE TABLE pager_audio_files(id INTEGER,organization_id INTEGER,incident_id INTEGER);
        INSERT INTO organizations VALUES(1,1),(2,1);
        INSERT INTO users VALUES(10,1),(11,NULL),(12,2),(13,NULL),(14,2);
        INSERT INTO user_organizations VALUES(12,2,1),(14,1,1);
        INSERT INTO pager_audio_files VALUES(1,1,NULL),(2,1,100),(3,2,100),(4,2,NULL),(5,NULL,NULL),(6,NULL,100);');

    function ids(bool $playback): array
    {
        [$where,$params] = $playback ? AudioAccess::playbackSql() : AudioAccess::sql();
        $statement = Database::$pdo->prepare('SELECT p.id FROM pager_audio_files p WHERE '.$where.' ORDER BY p.id');
        $statement->execute($params);
        return array_map('intval', $statement->fetchAll(\PDO::FETCH_COLUMN));
    }

    $checks = 0;
    function expect(array $expected, string $scenario): void
    {
        if (ids(false) !== $expected || ids(true) !== $expected) {
            throw new \RuntimeException($scenario);
        }
        $GLOBALS['checks'] += 2;
    }

    expect([1,2], 'A local user with no legacy membership can list and play local audio.');
    Auth::$id = 11;
    expect([1,2], 'An installation user without legacy agency assignments can list and play local audio.');
    Auth::$id = 12;
    expect([], 'A legacy user assigned exclusively to a foreign agency cannot list or play local audio.');
    Auth::$id = 14;
    expect([1,2], 'An active local membership grants access to local recordings only.');
    $pdo->exec('UPDATE user_organizations SET is_active=0 WHERE user_id=14');
    expect([], 'Revoking local membership removes access when the primary agency is foreign.');
    Auth::$id = 13;
    Auth::$admin = true;
    expect([1,2,5], 'A system administrator can review local and unassigned, unlinked recordings.');
    $pdo->exec('UPDATE organizations SET is_active=0 WHERE id=1');
    expect([], 'An inactive configured agency cannot expose recordings.');
    $pdo->exec('UPDATE organizations SET is_active=1 WHERE id=1');
    Settings::$agency = '';
    expect([], 'An ambiguous legacy database must select a configured agency before exposing recordings.');
    echo "$checks single-agency Pager Audio queue/playback checks passed.\n";
}
