<?php
declare(strict_types=1);
namespace App\Core;

final class Migrations
{
    public const APP_VERSION = '1.3.49';
    private static ?array $pendingCache = null;

    public static function ensureLedger(): void
    {
        Database::connection()->exec("CREATE TABLE IF NOT EXISTS migrations (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, migration VARCHAR(190) NOT NULL UNIQUE, applied_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }
    public static function pending(): array
    {
        if (self::$pendingCache !== null) return self::$pendingCache;
        self::ensureLedger(); $applied=Database::connection()->query('SELECT migration FROM migrations')->fetchAll(\PDO::FETCH_COLUMN);
        $files=glob(ROOT_PATH.'/database/migrations/*.sql')?:[]; sort($files); return self::$pendingCache=array_values(array_filter($files,fn($f)=>!in_array(basename($f),$applied,true)));
    }
    public static function apply(): array
    {
        $done=[]; foreach(self::pending() as $file){$sql=file_get_contents($file);Database::executeScript(Database::connection(),(string)$sql);Database::connection()->prepare('INSERT INTO migrations(migration,applied_at) VALUES(?,NOW())')->execute([basename($file)]);$done[]=basename($file);Audit::log('system.migration_applied','migration',null,['migration'=>basename($file)]);}self::$pendingCache=[];return $done;
    }
    public static function appliedCount(): int { try{self::ensureLedger();return (int)Database::connection()->query('SELECT COUNT(*) FROM migrations')->fetchColumn();}catch(\Throwable){return 0;} }
}
