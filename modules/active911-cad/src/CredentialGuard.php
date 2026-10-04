<?php
declare(strict_types=1);
namespace Modules\Active911Cad;
use App\Core\Config;
use App\Core\HttpException;

final class CredentialGuard
{
    public static function fingerprint(string $refreshToken): string
    {
        return hash_hmac('sha256',$refreshToken,(string)Config::get('app.key','active911-installation-key'));
    }
    public static function assertAvailable(\PDO $pdo,string $refreshToken,int $connectionId=0): string
    {
        $fingerprint=self::fingerprint($refreshToken);
        $query=$pdo->prepare('SELECT connection_name FROM cad_provider_connections WHERE credential_fingerprint=? AND id<>? LIMIT 1');
        $query->execute([$fingerprint,$connectionId]);
        $other=$query->fetchColumn();
        if($other)throw new HttpException(409,'This Active911 refresh token is already saved for “'.$other.'”. Use its shared call rules to send calls to other agencies instead of saving the same token twice.');
        return $fingerprint;
    }
}