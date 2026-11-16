<?php
declare(strict_types=1);

namespace Plugins\GpimsInventory;

use App\Core\{AgencyModules, Database, HttpException, ModuleRegistry, SecretBox, SingleAgencyMode};

final class Connection
{
    private const PURPOSE = 'gpims-inventory-token';
    public const JOB = 'gpims_inventory_sync';

    public static function agency(): int
    {
        ModuleRegistry::requireActive('gpims');
        ModuleRegistry::requireActive('gpims-inventory');
        $id = SingleAgencyMode::organizationId();
        if ($id <= 0 || !AgencyModules::allows('gpims', $id)) {
            throw new HttpException(409, 'GPIMS is unavailable for the configured agency.');
        }
        return $id;
    }

    public static function display(int $agency): array
    {
        SingleAgencyMode::requireOrganization($agency);
        $q = Database::connection()->prepare(
            "SELECT base_url, snapshot_json, last_synced_at, last_error, automatic_sync, pending_identity,
                    (SELECT allow_pseudo_cron FROM scheduled_jobs WHERE job_key='gpims_inventory_sync') AS allow_pseudo_cron
             FROM gpims_inventory_connections WHERE organization_id=?"
        );
        $q->execute([$agency]);
        $row = $q->fetch() ?: [];
        $row['items'] = json_decode($row['snapshot_json'] ?? 'null', true, 32, JSON_THROW_ON_ERROR)['items'] ?? [];
        if (!empty($row['pending_identity'])) {
            $row['confirmation'] = hash('sha256', $row['base_url'] . '|' . $row['pending_identity']);
            $row['candidate'] = json_decode($row['pending_identity'], true, 8, JSON_THROW_ON_ERROR);
        }
        unset($row['snapshot_json']);
        return $row;
    }

    public static function save(int $agency, string $base, string $token, bool $automatic, bool $visitor = false): void
    {
        SingleAgencyMode::requireOrganization($agency);
        $base = Client::baseUrl($base);
        self::locked($agency, static function () use ($agency, $base, $token, $automatic, $visitor): void {
            $pdo = Database::connection();
            $old = self::load($agency);
            if ($token === '' && (!$old || $old['base_url'] !== $base)) {
                throw new ApiException('Enter a token for the new GPIMS API URL.');
            }
            if ($token !== '' && (!Client::tokenValid($token) || !SecretBox::available())) {
                throw new ApiException('Enter a valid GPIMS token. Protected secret storage must be available.');
            }
            $encrypted = $token === '' ? $old['encrypted_token'] : SecretBox::encrypt($token, self::PURPOSE . ':' . $agency);
            $changed = $token !== '' || !$old;
            $pdo->beginTransaction();
            try {
                if ($old) {
                    $q = $pdo->prepare('UPDATE gpims_inventory_connections SET base_url=?,encrypted_token=?,automatic_sync=?,
                        pending_identity=IF(?,NULL,pending_identity), last_error=IF(?, ?, last_error) WHERE organization_id=?');
                    $q->execute([$base, $encrypted, (int)$automatic, (int)$changed, (int)$changed,
                        'Connection settings changed. Refresh to validate them.', $agency]);
                } else {
                    $pdo->prepare('INSERT INTO gpims_inventory_connections(organization_id,base_url,encrypted_token,automatic_sync) VALUES(?,?,?,?)')
                        ->execute([$agency, $base, $encrypted, (int)$automatic]);
                }
                $pdo->prepare('UPDATE scheduled_jobs SET is_enabled=?, allow_pseudo_cron=?,
                    next_run_at=IF(?=1,COALESCE(next_run_at,NOW()),NULL),updated_at=NOW() WHERE job_key=?')
                    ->execute([(int)$automatic, (int)($automatic && $visitor), (int)$automatic, self::JOB]);
                $pdo->commit();
            } catch (\Throwable $error) {
                $pdo->rollBack();
                throw $error;
            }
        });
    }

    public static function poll(bool $manual = false, string $confirm = ''): array
    {
        $agency = self::agency();
        return self::locked($agency, static function () use ($agency, $manual, $confirm): array {
            $pdo = Database::connection();
            $row = self::load($agency);
            if (!$row || (!$manual && !$row['automatic_sync'])) {
                throw new ApiException('GPIMS automatic sync is disabled or the connection is missing.');
            }
            $pending = $row['pending_identity'];
            try {
                $token = SecretBox::decrypt($row['encrypted_token'], self::PURPOSE . ':' . $agency);
                $client = new Client($row['base_url'], $token);
                $get = $client->get(...);
                $meta = InventorySync::metadata($get);
                $identity = json_encode($meta['identity'], JSON_THROW_ON_ERROR);
                $previous = json_decode($row['snapshot_json'] ?? 'null', true, 32, JSON_THROW_ON_ERROR);
                $reset = $row['pending_identity'] !== null || ($row['identity_json'] !== null && ($row['identity_json'] !== $identity
                    || ($previous && ($meta['tx'] < $previous['tx'] || $meta['change'] < $previous['change']))));
                if ($reset) {
                    $pending = $identity;
                    $expected = hash('sha256', $row['base_url'] . '|' . $identity);
                    if (!$manual || $row['pending_identity'] !== $pending || !hash_equals($expected, $confirm)) {
                        throw new ApiException('The GPIMS identity or sync position changed. Review the connection and confirm a full refresh.');
                    }
                    $previous = null;
                }
                $full = $manual || !$row['last_full_at'] || strtotime($row['last_full_at']) <= time() - 86400;
                $result = InventorySync::read($get, $meta, $previous, $full);
                $snapshot = json_encode($result, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
                if (strlen($snapshot) > 4194304) {
                    throw new ApiException('The GPIMS inventory exceeds the preview cache size.');
                }
                // One row publishes the inventory, cursors, connection identity and timestamp together.
                $q = $pdo->prepare('UPDATE gpims_inventory_connections SET identity_json=?,snapshot_json=?,
                    last_synced_at=NOW(),last_full_at=IF(?,NOW(),last_full_at),pending_identity=NULL,last_error=NULL WHERE organization_id=?');
                $q->execute([$identity, $snapshot, (int)$result['full'], $agency]);
                return ['message'=>'GPIMS inventory refreshed.', 'scanned'=>count($result['items']), 'errors'=>0];
            } catch (\Throwable $error) {
                if ($error instanceof ApiException && $error->reason === 'cursor_ahead' && isset($identity)) {
                    $pending = $identity;
                    $error = new ApiException('The GPIMS feed reported a backward sync position. Confirm a full refresh after reviewing the connection.');
                }
                $message = $error instanceof ApiException ? $error->getMessage() : 'GPIMS could not finish the refresh.';
                $pdo->prepare('UPDATE gpims_inventory_connections SET last_error=?,pending_identity=? WHERE organization_id=?')
                    ->execute([$message, $pending, $agency]);
                throw new ApiException($message, $error->getCode() === 429 ? 429 : 0);
            }
        });
    }

    /** Keep the same verified connection and token for the duration of an interactive action. */
    public static function withInventoryWriter(int $agency, callable $action): mixed
    {
        if ($agency !== self::agency()) {
            throw new HttpException(403, 'GPIMS is unavailable for this agency.');
        }
        return self::locked($agency, static function () use ($agency, $action): mixed {
            $row = self::load($agency);
            if (!$row || !$row['identity_json'] || $row['pending_identity'] !== null) {
                throw new ApiException('Refresh and verify the GPIMS connection in settings first.');
            }
            $client = new Client($row['base_url'], SecretBox::decrypt($row['encrypted_token'], self::PURPOSE . ':' . $agency));
            $meta = InventorySync::metadata($client->get(...));
            $identity = json_encode($meta['identity'], JSON_THROW_ON_ERROR);
            if (!self::matchesSnapshot($row, $meta, $identity)) {
                throw new ApiException('The GPIMS connection changed. Review it and refresh inventory in settings.');
            }
            $scopes = $meta['scopes'];
            if (!in_array('read', $scopes, true) || !in_array('write', $scopes, true)) {
                throw new ApiException('Inventory actions require a GPIMS token with read and write access.');
            }
            return $action($client, $identity, $scopes);
        });
    }

    public static function checkAccess(int $agency): array
    {
        if ($agency !== self::agency()) {
            throw new HttpException(403, 'GPIMS is unavailable for this agency.');
        }
        return self::locked($agency, static function () use ($agency): array {
            $row = self::load($agency);
            if (!$row) {
                throw new ApiException('Save a GPIMS connection before checking access.');
            }
            try {
                $token = SecretBox::decrypt($row['encrypted_token'], self::PURPOSE . ':' . $agency);
            } catch (HttpException) {
                throw new ApiException('OPSHUB could not read the saved GPIMS token. Save the token again or check System Health.');
            }
            $client = new Client($row['base_url'], $token);
            $meta = InventorySync::metadata($client->get(...));
            $identity = json_encode($meta['identity'], JSON_THROW_ON_ERROR);
            $read = in_array('read', $meta['scopes'], true);
            $write = $read && in_array('write', $meta['scopes'], true);
            return [
                'read'=>$read,
                'write'=>$write,
                'checkout'=>$write && in_array('read_people', $meta['scopes'], true),
                'ready'=>self::matchesSnapshot($row, $meta, $identity),
            ];
        });
    }

    private static function matchesSnapshot(array $row, array $meta, string $identity): bool
    {
        if ($row['pending_identity'] !== null || $identity !== $row['identity_json']) {
            return false;
        }
        $snapshot = json_decode($row['snapshot_json'] ?? 'null', true, 32, JSON_THROW_ON_ERROR);
        return isset($snapshot['tx'], $snapshot['change']) && $meta['tx'] >= $snapshot['tx'] && $meta['change'] >= $snapshot['change'];
    }

    /** Called under the connection lock. Keep the completed feed cursors and refresh time intact. */
    public static function rememberWrittenItem(int $agency, string $identity, array $row): void
    {
        $item = InventorySync::item($row);
        $connection = self::load($agency);
        if (($connection['identity_json'] ?? null) !== $identity) {
            return;
        }
        $snapshot = json_decode($connection['snapshot_json'] ?? 'null', true, 32, JSON_THROW_ON_ERROR);
        $previous = $snapshot['items'][$item['id']] ?? null;
        if (!$previous || $item['rev'] < $previous['rev'] || $item['version'] < $previous['version']) {
            return;
        }
        $snapshot['items'][$item['id']] = $item;
        $json = json_encode($snapshot, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
        if (strlen($json) <= 4194304) {
            Database::connection()->prepare('UPDATE gpims_inventory_connections SET snapshot_json=? WHERE organization_id=? AND identity_json=?')
                ->execute([$json, $agency, $identity]);
        }
    }

    private static function load(int $agency): array
    {
        $q = Database::connection()->prepare('SELECT * FROM gpims_inventory_connections WHERE organization_id=?');
        $q->execute([$agency]);
        return $q->fetch() ?: [];
    }

    private static function locked(int $agency, callable $action): mixed
    {
        $file = fopen(ROOT_PATH . '/storage/cache/gpims-inventory-' . $agency . '.lock', 'c');
        if (!$file || !flock($file, LOCK_EX | LOCK_NB)) {
            if ($file) {
                fclose($file);
            }
            throw new ApiException('A GPIMS refresh or settings change is already running.');
        }
        try {
            return $action();
        } finally {
            flock($file, LOCK_UN);
            fclose($file);
        }
    }
}
