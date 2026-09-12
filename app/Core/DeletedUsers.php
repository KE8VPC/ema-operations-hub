<?php
declare(strict_types=1);
namespace App\Core;

final class DeletedUsers
{
    public static function ids(): array
    {
        $pdo=Database::connection();
        // Permit the existing administration screen while migration 048 is pending.
        if (!(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='deleted_users'")->fetchColumn()) return [];
        return array_map('intval', $pdo->query('SELECT user_id FROM deleted_users')->fetchAll(\PDO::FETCH_COLUMN));
    }
    public static function assertEditable(int $id): void
    {
        if (in_array($id,self::ids(),true)) throw new HttpException(409,'Restore the deleted account before editing it.');
    }
}
