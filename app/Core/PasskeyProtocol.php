<?php
declare(strict_types=1);
namespace App\Core;

/** Strict OPSHUB origin/encoding checks around the pinned WebAuthn verifier. */
final class PasskeyProtocol
{
    private \lbuchs\WebAuthn\WebAuthn $verifier;

    public function __construct(private string $origin, private string $rpId, string $name)
    {
        require_once ROOT_PATH.'/app/Libraries/WebAuthn/src/WebAuthn.php';
        $this->verifier = new \lbuchs\WebAuthn\WebAuthn($name, $rpId, ['none'], true);
    }

    public static function encode(string $bytes): string { return rtrim(strtr(base64_encode($bytes), '+/', '-_'), '='); }

    public static function decode(mixed $text, int $limit): string
    {
        if (!is_string($text) || $text === '' || strlen($text) > (int)ceil($limit * 4 / 3) + 2 || !preg_match('/^[A-Za-z0-9_-]+$/D', $text)) throw new HttpException(422, 'Invalid passkey response.');
        $bytes = base64_decode(strtr($text, '-_', '+/').str_repeat('=', (4 - strlen($text) % 4) % 4), true);
        if ($bytes === false || strlen($bytes) > $limit || !hash_equals(self::encode($bytes), $text)) throw new HttpException(422, 'Invalid passkey encoding.');
        return $bytes;
    }

    public function createOptions(string $handle, string $email, string $name, array $exclude): array
    {
        $options = $this->verifier->getCreateArgs($handle, $email, $name, 60, 'required', 'required', null, $exclude);
        $options->publicKey->extensions = (object)['credProps'=>true];
        return ['publicKey'=>json_decode(json_encode($options->publicKey, JSON_THROW_ON_ERROR), true, 32, JSON_THROW_ON_ERROR), 'challenge'=>$this->verifier->getChallenge()->getBinaryString()];
    }

    public function getOptions(): array
    {
        $options = $this->verifier->getGetArgs([], 60, true, true, true, true, true, 'required');
        return ['publicKey'=>json_decode(json_encode($options->publicKey, JSON_THROW_ON_ERROR), true, 32, JSON_THROW_ON_ERROR), 'challenge'=>$this->verifier->getChallenge()->getBinaryString()];
    }

    private function clientData(array $credential, string $type): array
    {
        if (($credential['type'] ?? null) !== 'public-key' || !is_array($credential['response'] ?? null)) throw new HttpException(422, 'Invalid passkey credential.');
        $id = self::decode($credential['rawId'] ?? null, 1024);
        if (!hash_equals(self::encode($id), (string)($credential['id'] ?? ''))) throw new HttpException(422, 'Credential identifiers differ.');
        $json = self::decode($credential['response']['clientDataJSON'] ?? null, 4096);
        try { $client = json_decode($json, true, 16, JSON_THROW_ON_ERROR); }
        catch (\JsonException) { throw new HttpException(422, 'Invalid passkey client data.'); }
        // The upstream library accepts RP suffixes. OPSHUB accepts exactly its
        // configured HTTPS origin, including its nondefault port, and no frames.
        if (!is_array($client) || ($client['type'] ?? null) !== $type || ($client['origin'] ?? null) !== $this->origin
            || (array_key_exists('crossOrigin', $client) && $client['crossOrigin'] !== false) || isset($client['topOrigin'])) throw new HttpException(403, 'The passkey request does not belong to this installation.');
        return [$id, $json];
    }

    public function register(array $credential, string $challenge): array
    {
        [$id, $json] = $this->clientData($credential, 'webauthn.create');
        $object = self::decode($credential['response']['attestationObject'] ?? null, 16384);
        $result = $this->verifier->processCreate($json, $object, $challenge, true, true);
        if (!hash_equals($id, $result->credentialId) || ($result->isBackedUp && !$result->isBackupEligible)) throw new HttpException(403, 'Invalid passkey registration.');
        return ['credential_id'=>$id, 'public_key'=>$result->credentialPublicKey, 'sign_count'=>(int)($result->signatureCounter ?? 0), 'backup_eligible'=>(int)$result->isBackupEligible, 'backed_up'=>(int)$result->isBackedUp];
    }

    public function authenticate(array $credential, string $challenge, array $stored): array
    {
        [$id, $json] = $this->clientData($credential, 'webauthn.get');
        if (!hash_equals((string)$stored['credential_id'], $id)) throw new HttpException(403, 'The passkey was not accepted.');
        $data = self::decode($credential['response']['authenticatorData'] ?? null, 4096);
        $signature = self::decode($credential['response']['signature'] ?? null, 2048);
        if (strlen($data) < 37) throw new HttpException(422, 'Invalid authenticator data.');
        $flags = ord($data[32]); $eligible = (bool)($flags & 8); $backedUp = (bool)($flags & 16);
        if (($backedUp && !$eligible) || $eligible !== (bool)$stored['backup_eligible']) throw new HttpException(403, 'The passkey backup state was not accepted.');
        // Synced passkeys may not have one device-global monotonic counter.
        // Fresh challenges, signatures and UV remain mandatory for every key.
        $this->verifier->processGet($json, $data, $signature, $stored['public_key'], $challenge, $eligible ? null : (int)$stored['sign_count'], true, true);
        $counter = (int)($this->verifier->getSignatureCounter() ?? 0);
        return ['sign_count'=>max((int)$stored['sign_count'], $counter), 'backed_up'=>(int)$backedUp, 'counter_warning'=>$eligible && (int)$stored['sign_count'] > 0 && $counter <= (int)$stored['sign_count']];
    }
}
