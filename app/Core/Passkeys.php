<?php
declare(strict_types=1);
namespace App\Core;

/** Account-owned passkeys. No provider requests, biometric storage or implicit enrollment. */
final class Passkeys
{
    private static ?bool $schema = null;
    private static bool $credentialTable = false;
    private static ?\Throwable $schemaError = null;
    private static array $counts = [];
    public const MAX_KEYS = 10;

    public static function ready(): bool
    {
        if (self::$schema !== null) return self::$schema;
        try {
            $pdo = Database::connection();
            self::$credentialTable = ConfigurationBackup::exists($pdo, 'passkey_credentials');
            return self::$schema = self::$credentialTable && ConfigurationBackup::exists($pdo, 'passkey_users') && ConfigurationBackup::exists($pdo, 'passkey_attempts');
        } catch (\Throwable $error) { self::$schemaError = $error; return self::$schema = false; }
    }

    public static function origin(): array
    {
        $parts = parse_url((string)Config::get('app.base_url', ''));
        $host = strtolower((string)($parts['host'] ?? ''));
        if (($parts['scheme'] ?? '') !== 'https' || !$host || !filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment']) || str_ends_with($host, '.')) throw new HttpException(503, 'Passkeys require a configured public HTTPS base URL.');
        $port = (int)($parts['port'] ?? 443);
        return ['rp_id'=>$host, 'origin'=>'https://'.$host.($port === 443 ? '' : ':'.$port)];
    }

    public static function available(): bool
    {
        if (!self::ready() || !extension_loaded('openssl') || !extension_loaded('mbstring') || !preg_match('/^[a-f0-9]{64}$/iD', (string)Config::get('app.key', ''))) return false;
        try { self::origin(); return true; } catch (HttpException) { return false; }
    }

    private static function protocol(): PasskeyProtocol
    {
        if (!self::available()) throw new HttpException(503, 'Passkeys are unavailable. Apply the passkey database update and check HTTPS and PHP requirements. Existing sign-in remains available.');
        $site = self::origin();
        return new PasskeyProtocol($site['origin'], $site['rp_id'], (string)Config::get('app.name', 'OPSHUB'));
    }

    public static function hasForUser(int $id): bool
    {
        if ($id < 1) return false;
        self::ready();
        if (self::$schemaError !== null) throw new HttpException(503, 'Account sign-in protection could not be checked. Please try again later.');
        if (!self::$credentialTable) return false;
        if (!array_key_exists($id, self::$counts)) {
            $query = Database::connection()->prepare('SELECT COUNT(*) FROM passkey_credentials WHERE user_id=? AND revoked_at_utc IS NULL');
            $query->execute([$id]); self::$counts[$id] = (int)$query->fetchColumn();
        }
        return self::$counts[$id] > 0;
    }

    public static function listing(int $id): array
    {
        if (!self::ready()) return [];
        $query = Database::connection()->prepare('SELECT id,label,created_at_utc,last_used_at_utc,backup_eligible,backed_up FROM passkey_credentials WHERE user_id=? AND revoked_at_utc IS NULL ORDER BY id');
        $query->execute([$id]); return $query->fetchAll();
    }

    public static function activeCounts(array $userIds): array
    {
        if (!self::ready()) {
            if (self::$schemaError !== null) throw new HttpException(503, 'Passkey enrollment information could not be checked.');
            if (!self::$credentialTable) return [];
        }
        $ids = array_values(array_unique(array_filter(array_map('intval', $userIds), static fn(int $id): bool => $id > 0))); $counts = [];
        foreach (array_chunk($ids, 500) as $chunk) {
            $query = Database::connection()->prepare('SELECT user_id,COUNT(*) AS total FROM passkey_credentials WHERE revoked_at_utc IS NULL AND user_id IN ('.implode(',', array_fill(0, count($chunk), '?')).') GROUP BY user_id');
            $query->execute($chunk); foreach ($query->fetchAll() as $row) $counts[(int)$row['user_id']] = (int)$row['total'];
        }
        return $counts;
    }

    public static function binding(array $user): string
    {
        $values = [];
        foreach (['id','email','password_hash','two_factor_secret','two_factor_enabled','two_factor_required','is_active','organization_id','must_change_password'] as $key) $values[] = (string)($user[$key] ?? '');
        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
    }

    private static function eligible(array $user): bool
    {
        if (empty($user['is_active']) || (!empty($user['locked_until']) && strtotime($user['locked_until']) > time())) return false;
        return SingleAgencyMode::organizationId() > 0 ? SingleAgencyMode::allowsUser((int)$user['id']) : Auth::isSystemAdmin((int)$user['id']);
    }

    public static function verifiedFor(array $user, bool $recent = false): bool
    {
        $proof = Session::get('passkey_verified');
        if (!is_array($proof) || (int)($proof['user_id'] ?? 0) !== (int)$user['id'] || !hash_equals(self::binding($user), (string)($proof['binding'] ?? ''))
            || ($recent && (int)($proof['verified_at'] ?? 0) < time() - 300) || !self::ready()) return false;
        $query = Database::connection()->prepare('SELECT rp_id FROM passkey_credentials WHERE id=? AND user_id=? AND revoked_at_utc IS NULL');
        $query->execute([(int)$proof['credential_id'], (int)$user['id']]); $rpId = $query->fetchColumn();
        try { return $rpId !== false && hash_equals((string)$rpId, self::origin()['rp_id']); } catch (HttpException) { return false; }
    }

    public static function guardSession(array $user): void
    {
        // A password-only session must not become an MFA recovery/enrollment
        // bypass after that account already owns a passkey.
        if (empty($user['two_factor_enabled']) && self::hasForUser((int)$user['id']) && !self::verifiedFor($user)) {
            Auth::logout(); Session::flash('error', 'Verify your passkey again to continue.'); Url::redirect('login');
        }
    }

    private static function passwordAndStepUp(array $user, string $password, string $code): void
    {
        if (!password_verify($password, (string)$user['password_hash'])) throw new HttpException(403, 'Your current password was not accepted.');
        if (self::verifiedFor($user, true) || TwoFactor::recentlyVerified($user)) return;
        if (!empty($user['two_factor_enabled'])) {
            TwoFactor::verifyAccountStepUp($user, $code);
        } elseif (self::hasForUser((int)$user['id'])) {
            throw new HttpException(403, 'Verify an existing passkey first, then try again within five minutes.');
        }
    }

    private static function rateLimit(string $kind, int $limit, bool $record = true, int $scope = 0): void
    {
        $pdo = Database::connection();
        $ip = hash_hmac('sha256', (string)($_SERVER['REMOTE_ADDR'] ?? 'unknown').'|'.$scope, (string)Config::get('app.key', ''), true);
        $query = $pdo->prepare('SELECT COUNT(*) FROM passkey_attempts WHERE ip_hash=? AND action_kind=? AND created_at_utc>=?');
        $query->execute([$ip, $kind, gmdate('Y-m-d H:i:s', time() - 300)]);
        if ((int)$query->fetchColumn() >= $limit) throw new HttpException(429, 'Too many passkey attempts. Wait five minutes before trying again.');
        if ($record) $pdo->prepare('INSERT INTO passkey_attempts(ip_hash,action_kind,created_at_utc) VALUES(?,?,?)')->execute([$ip, $kind, gmdate('Y-m-d H:i:s')]);
    }

    private static function pendingTag(): string
    {
        return hash('sha256', json_encode(TwoFactor::pending(), JSON_THROW_ON_ERROR));
    }

    private static function saveCeremony(string $kind, string $challenge, array $extra = []): void
    {
        Session::put('passkey_ceremony', ['kind'=>$kind, 'challenge'=>PasskeyProtocol::encode($challenge), 'expires'=>time()+180, 'pending'=>self::pendingTag()] + $extra);
    }

    private static function consume(string $kind): array
    {
        $state = Session::get('passkey_ceremony'); Session::forget('passkey_ceremony');
        if (!is_array($state) || ($state['kind'] ?? '') !== $kind || (int)($state['expires'] ?? 0) < time() || !hash_equals((string)($state['pending'] ?? ''), self::pendingTag())) throw new HttpException(403, 'This passkey request expired or was already used. Start again.');
        return $state;
    }

    public static function registrationOptions(string $label, string $password, string $code): array
    {
        $protocol = self::protocol(); Auth::requireLogin(); $user = Auth::realUser();
        if (!self::eligible($user)) throw new HttpException(403, 'This account cannot enroll a passkey.');
        $label = trim($label);
        if ($label === '' || !mb_check_encoding($label, 'UTF-8') || mb_strlen($label) > 120) throw new HttpException(422, 'Enter a passkey name up to 120 characters.');
        self::rateLimit('enrollment', 15, true, (int)$user['id']); self::passwordAndStepUp($user, $password, $code);
        $pdo = Database::connection(); $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE'); $query->execute([$user['id']]); $current = $query->fetch();
            if (!$current || !self::eligible($current) || !hash_equals(self::binding($user), self::binding($current))) throw new HttpException(403, 'Account security changed. Start again.');
            $query = $pdo->prepare('SELECT credential_id FROM passkey_credentials WHERE user_id=? AND revoked_at_utc IS NULL'); $query->execute([$user['id']]); $exclude = $query->fetchAll(\PDO::FETCH_COLUMN);
            if (count($exclude) >= self::MAX_KEYS) throw new HttpException(422, 'Remove an unused passkey before adding another.');
            $query = $pdo->prepare('SELECT user_handle FROM passkey_users WHERE user_id=?'); $query->execute([$user['id']]); $handle = $query->fetchColumn();
            if ($handle === false) { $handle = random_bytes(32); $pdo->prepare('INSERT INTO passkey_users(user_id,user_handle,created_at_utc) VALUES(?,?,?)')->execute([$user['id'], $handle, gmdate('Y-m-d H:i:s')]); }
            $pdo->commit();
        } catch (\Throwable $error) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $error; }
        $options = $protocol->createOptions($handle, (string)$user['email'], (string)$user['name'], $exclude);
        self::saveCeremony('register', $options['challenge'], ['user_id'=>(int)$user['id'], 'binding'=>self::binding($user), 'label'=>$label]);
        return $options['publicKey'];
    }

    public static function register(array $credential): void
    {
        $state = self::consume('register'); $protocol = self::protocol(); Auth::requireLogin(); $user = Auth::realUser();
        if ((int)$state['user_id'] !== (int)$user['id'] || !hash_equals($state['binding'], self::binding($user))) throw new HttpException(403, 'Account security changed. Start again.');
        $record = $protocol->register($credential, PasskeyProtocol::decode($state['challenge'], 64));
        $pdo = Database::connection(); $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE'); $query->execute([$user['id']]); $current = $query->fetch();
            if (!$current || !self::eligible($current) || !hash_equals($state['binding'], self::binding($current)) || !SessionRegistry::valid((int)$user['id'])) throw new HttpException(403, 'Sign in again before enrolling a passkey.');
            $query = $pdo->prepare('SELECT COUNT(*) FROM passkey_credentials WHERE user_id=? AND revoked_at_utc IS NULL'); $query->execute([$user['id']]);
            if ((int)$query->fetchColumn() >= self::MAX_KEYS) throw new HttpException(422, 'The passkey limit has been reached.');
            $query = $pdo->prepare('SELECT id FROM passkey_credentials WHERE credential_id=?'); $query->execute([$record['credential_id']]);
            if ($query->fetchColumn()) throw new HttpException(409, 'That passkey is already registered.');
            $pdo->prepare('INSERT INTO passkey_credentials(user_id,credential_id,public_key,rp_id,label,sign_count,backup_eligible,backed_up,created_at_utc) VALUES(?,?,?,?,?,?,?,?,?)')->execute([$user['id'], $record['credential_id'], $record['public_key'], self::origin()['rp_id'], $state['label'], $record['sign_count'], $record['backup_eligible'], $record['backed_up'], gmdate('Y-m-d H:i:s')]);
            $id = (int)$pdo->lastInsertId(); $pdo->commit();
        } catch (\Throwable $error) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $error; }
        self::$counts = []; self::markVerified($current, $id); Auth::refresh();
        Audit::log('auth.passkey_registered', 'user', (int)$user['id'], ['passkey_id'=>$id]);
    }

    public static function authenticationOptions(): array
    {
        $protocol = self::protocol(); self::rateLimit('login_start', 600);
        $current = Auth::realUser(); $pending = TwoFactor::pending();
        $options = $protocol->getOptions();
        self::saveCeremony('authenticate', $options['challenge'], ['user_id'=>(int)($current['id'] ?? $pending['user_id'] ?? 0), 'binding'=>$current ? self::binding($current) : null]);
        return $options['publicKey'];
    }

    public static function authenticate(array $credential): void
    {
        $state = self::consume('authenticate'); $protocol = self::protocol(); self::rateLimit('login_fail', 30, false);
        $credentialId = PasskeyProtocol::decode($credential['rawId'] ?? null, 1024);
        $handle = PasskeyProtocol::decode($credential['response']['userHandle'] ?? null, 64);
        $pdo = Database::connection();
        $query = $pdo->prepare('SELECT user_id FROM passkey_credentials WHERE credential_id=? AND revoked_at_utc IS NULL'); $query->execute([$credentialId]); $userId = (int)$query->fetchColumn();
        if (!$userId || (!empty($state['user_id']) && (int)$state['user_id'] !== $userId)) {
            throw new HttpException(403, 'Choose a passkey registered for this account on this installation. If you can sign in another way, review your passkeys in Account Security.');
        }
        $pdo->beginTransaction(); $sessionChanged = false;
        try {
            // Match administrator recovery's lock order: user, then credential.
            $query = $pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE'); $query->execute([$userId]); $user = $query->fetch();
            $query = $pdo->prepare('SELECT c.*,h.user_handle FROM passkey_credentials c JOIN passkey_users h ON h.user_id=c.user_id WHERE c.credential_id=? AND c.user_id=? AND c.revoked_at_utc IS NULL FOR UPDATE'); $query->execute([$credentialId, $userId]); $record = $query->fetch();
            if (!$user || !$record || !self::eligible($user) || $record['rp_id'] !== self::origin()['rp_id'] || !hash_equals($record['user_handle'], $handle)
                || ($state['binding'] !== null && !hash_equals($state['binding'], self::binding($user)))) throw new HttpException(403, 'The passkey or account is no longer available.');
            $pending = TwoFactor::pending();
            if ($pending && !TwoFactor::matchesPasskeyAccount($pending, $user)) throw new HttpException(403, 'Account security changed. Sign in again.');
            $verified = $protocol->authenticate($credential, PasskeyProtocol::decode($state['challenge'], 64), $record);
            $pdo->prepare('UPDATE passkey_credentials SET sign_count=?,backed_up=?,last_used_at_utc=? WHERE id=?')->execute([$verified['sign_count'], $verified['backed_up'], gmdate('Y-m-d H:i:s'), $record['id']]);
            $pdo->prepare('UPDATE users SET failed_login_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?')->execute([$userId]);
            $sessionChanged = true; Auth::completePasskeySession($user, (int)$record['id']); $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            if ($sessionChanged) { Session::forget('user_id'); Session::forget('passkey_verified'); Auth::refresh(); }
            Audit::log('auth.passkey_failed', 'user', $userId); throw $error;
        }
        Audit::log('auth.passkey_login', 'user', $userId, ['passkey_id'=>(int)$record['id'], 'counter_warning'=>$verified['counter_warning']]);
    }

    public static function markVerified(array $user, int $credentialId): void
    {
        Session::put('passkey_verified', ['user_id'=>(int)$user['id'], 'credential_id'=>$credentialId, 'binding'=>self::binding($user), 'verified_at'=>time()]);
    }

    public static function recordFailedAuthentication(): void
    {
        if (!self::ready()) return;
        try { self::rateLimit('login_fail', 30); } catch (HttpException) {}
    }

    public static function revoke(int $id, string $password, string $code): void
    {
        Auth::requireLogin(); $user = Auth::realUser(); self::rateLimit('enrollment', 15, true, (int)$user['id']); self::passwordAndStepUp($user, $password, $code);
        $pdo = Database::connection(); $pdo->beginTransaction();
        try {
            $query = $pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE'); $query->execute([$user['id']]); $current = $query->fetch();
            if (!$current || !self::eligible($current) || !hash_equals(self::binding($user), self::binding($current)) || !SessionRegistry::valid((int)$user['id'])) throw new HttpException(403, 'Account security changed. Sign in again.');
            $query = $pdo->prepare('SELECT id FROM passkey_credentials WHERE user_id=? AND revoked_at_utc IS NULL FOR UPDATE'); $query->execute([$user['id']]); $ids = array_map('intval', $query->fetchAll(\PDO::FETCH_COLUMN));
            if (!in_array($id, $ids, true)) throw new HttpException(404, 'Passkey not found.');
            if (count($ids) === 1 && empty($user['two_factor_enabled']) && (TwoFactor::policyRequired($user) || !empty($user['two_factor_required']))) throw new HttpException(409, 'Set up an authenticator backup or register another passkey before removing your last required sign-in method.');
            $pdo->prepare('UPDATE passkey_credentials SET revoked_at_utc=? WHERE id=? AND user_id=?')->execute([gmdate('Y-m-d H:i:s'), $id, $user['id']]);
            SessionRegistry::revokeUser((int)$user['id'], null, true);
            $pdo->commit();
        } catch (\Throwable $error) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $error; }
        self::$counts = []; Audit::log('auth.passkey_revoked', 'user', (int)$user['id'], ['passkey_id'=>$id]);
        // Retire other sessions too, rather than letting a removed key's
        // previous session retain authority indefinitely.
        Auth::logout();
    }

    /** Called only inside the existing audited administrator MFA-reset transaction. */
    public static function revokeAll(int $userId): void
    {
        self::ready();
        if (self::$schemaError !== null) throw new HttpException(503, 'Account sign-in protection could not be checked. Please try again later.');
        if (!self::$credentialTable) return;
        Database::connection()->prepare('UPDATE passkey_credentials SET revoked_at_utc=? WHERE user_id=? AND revoked_at_utc IS NULL')->execute([gmdate('Y-m-d H:i:s'), $userId]);
        self::$counts = [];
    }
}
