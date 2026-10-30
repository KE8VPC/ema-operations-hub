<?php
declare(strict_types=1);
namespace App\Core;

final class SessionRegistry
{
    public static function register(int $userId): bool
    {
        try {
            $stmt = Database::connection()->prepare('INSERT INTO app_sessions(session_id,user_id,ip_address,user_agent,created_at,last_activity_at,revoked_at) VALUES(?,?,?,?,NOW(),NOW(),NULL) ON DUPLICATE KEY UPDATE user_id=VALUES(user_id),ip_address=VALUES(ip_address),user_agent=VALUES(user_agent),last_activity_at=NOW(),revoked_at=NULL');
            return $stmt->execute([session_id(), $userId, self::ip(), substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)]);
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'sessions');
            return false;
        }
    }

    public static function rotate(int $userId, string $previousSessionId): bool
    {
        if ($userId <= 0 || $previousSessionId === '' || session_id() === '' || $previousSessionId === session_id()) return false;
        try {
            $pdo = Database::connection();
            $pdo->beginTransaction();
            // Rotation transfers existing authority; it must never create it from a revoked cookie.
            $lifetime = max(300, min(86400, (int) Config::get('security.session_lifetime', 7200)));
            $previous = $pdo->prepare('SELECT revoked_at,(TIMESTAMPDIFF(SECOND,last_activity_at,NOW()) > ?) AS is_expired FROM app_sessions WHERE session_id=? AND user_id=? FOR UPDATE');
            $previous->execute([$lifetime, $previousSessionId, $userId]);
            $row = $previous->fetch();
            if (!$row || $row['revoked_at'] || (bool) $row['is_expired']) { $pdo->rollBack(); return false; }
            $stmt = $pdo->prepare('INSERT INTO app_sessions(session_id,user_id,ip_address,user_agent,created_at,last_activity_at,revoked_at) VALUES(?,?,?,?,NOW(),NOW(),NULL)');
            $stmt->execute([session_id(), $userId, self::ip(), substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 500)]);
            $retire = $pdo->prepare('UPDATE app_sessions SET revoked_at=NOW() WHERE session_id=? AND user_id=? AND revoked_at IS NULL');
            $retire->execute([$previousSessionId, $userId]);
            if ($retire->rowCount() !== 1) { $pdo->rollBack(); return false; }
            $pdo->commit();
            return true;
        } catch (\Throwable $error) {
            try { if (Database::connection()->inTransaction()) Database::connection()->rollBack(); } catch (\Throwable) {}
            ErrorHandler::log($error, 'sessions');
            return false;
        }
    }

    public static function valid(int $userId): bool
    {
        try {
            $lifetime = max(300, min(86400, (int) Config::get('security.session_lifetime', 7200)));
            $stmt = Database::connection()->prepare('SELECT revoked_at,last_activity_at,TIMESTAMPDIFF(SECOND,last_activity_at,NOW()) AS inactive_seconds,(TIMESTAMPDIFF(SECOND,last_activity_at,NOW()) > ?) AS is_expired FROM app_sessions WHERE session_id=? AND user_id=?');
            $stmt->execute([$lifetime, session_id(), $userId]);
            $row = $stmt->fetch();
            if (!$row || $row['revoked_at']) return false;
            // Keep both sides of the inactivity comparison on the database
            // clock. MySQL DATETIME values do not carry a timezone, and parsing
            // them with PHP can immediately expire new sessions when the PHP
            // and MySQL timezone settings differ.
            if ((bool) $row['is_expired']) {
                Database::connection()->prepare('UPDATE app_sessions SET revoked_at=NOW() WHERE session_id=? AND revoked_at IS NULL')->execute([session_id()]);
                return false;
            }
            if ((int) $row['inactive_seconds'] >= 60) {
                $update = Database::connection()->prepare('UPDATE app_sessions SET last_activity_at=NOW() WHERE session_id=? AND user_id=? AND revoked_at IS NULL');
                $update->execute([session_id(), $userId]);
            }
            // MySQL reports zero changed rows when registration and validation
            // occur within the same second. The selected, non-revoked registry
            // row above is the authorization decision; this update only touches
            // its activity timestamp.
            return true;
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'sessions');
            return false;
        }
    }

    /** Strict mode lets credential changes roll back when session revocation fails. */
    public static function revokeUser(int $userId, ?string $except = null, bool $strict = false): void
    {
        try {
            $sql = 'UPDATE app_sessions SET revoked_at=NOW() WHERE user_id=? AND revoked_at IS NULL' . ($except ? ' AND session_id<>?' : '');
            $arguments = [$userId];
            if ($except) $arguments[] = $except;
            Database::connection()->prepare($sql)->execute($arguments);
        } catch (\Throwable $error) { ErrorHandler::log($error, 'sessions'); if ($strict) throw $error; }
    }

    public static function revokeCurrent(): void
    {
        try { Database::connection()->prepare('UPDATE app_sessions SET revoked_at=NOW() WHERE session_id=?')->execute([session_id()]); }
        catch (\Throwable $error) { ErrorHandler::log($error, 'sessions'); }
    }

    private static function ip(): ?string
    {
        $value = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
        return filter_var($value, FILTER_VALIDATE_IP) ? $value : null;
    }
}
