<?php
declare(strict_types=1);
namespace App\Core;

final class SecretBox
{
    public static function available(): bool
    {
        return extension_loaded('sodium') && self::masterKey() !== null;
    }

    public static function encrypt(string $plaintext, string $purpose): string
    {
        $key = self::purposeKey($purpose);
        if ($key === null) throw new HttpException(503, 'Protected secret storage is unavailable. Check System Health.');
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        return 'v1:' . base64_encode($nonce . sodium_crypto_secretbox($plaintext, $nonce, $key));
    }

    public static function decrypt(string $ciphertext, string $purpose): string
    {
        if (!str_starts_with($ciphertext, 'v1:')) throw new HttpException(500, 'The protected secret format is invalid.');
        $key = self::purposeKey($purpose);
        $raw = base64_decode(substr($ciphertext, 3), true);
        if ($key === null || $raw === false || strlen($raw) <= SODIUM_CRYPTO_SECRETBOX_NONCEBYTES) throw new HttpException(500, 'The protected secret could not be read.');
        $nonce = substr($raw, 0, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        $plaintext = sodium_crypto_secretbox_open(substr($raw, SODIUM_CRYPTO_SECRETBOX_NONCEBYTES), $nonce, $key);
        if ($plaintext === false) throw new HttpException(500, 'The protected secret could not be decrypted.');
        return $plaintext;
    }

    private static function purposeKey(string $purpose): ?string
    {
        $master = self::masterKey();
        if ($master === null || $purpose === '') return null;
        return sodium_crypto_generichash('ema-operations-hub:' . $purpose, $master, SODIUM_CRYPTO_SECRETBOX_KEYBYTES);
    }

    private static function masterKey(): ?string
    {
        if (!extension_loaded('sodium')) return null;
        $configured = (string) Config::get('app.key', '');
        $key = ctype_xdigit($configured) && strlen($configured) === 64 ? hex2bin($configured) : null;
        return is_string($key) && strlen($key) === SODIUM_CRYPTO_SECRETBOX_KEYBYTES ? $key : null;
    }
}
