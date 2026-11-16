<?php
declare(strict_types=1);

namespace Plugins\GpimsInventory;

final class Client
{
    private const MAX_RESPONSE = 2097152;
    private int $requests = 0;
    private readonly string $base;
    private readonly string $host;
    private readonly string $ip;
    private readonly float $deadline;

    public static function baseUrl(string $url): string
    {
        if (strlen($url) > 255 || !preg_match('~\Ahttps://([a-z0-9](?:[a-z0-9.-]*[a-z0-9])?)(/(?:[a-z0-9_-]+/)*api/v1)/?\z~i', trim($url), $match)
            || !filter_var($match[1], FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME)
            || !preg_match('/\.[a-z]{2,63}$/iD', $match[1])) {
            throw new ApiException('Enter the public HTTPS GPIMS API URL ending in /api/v1/.');
        }
        return 'https://' . strtolower($match[1]) . $match[2] . '/';
    }

    public static function tokenValid(string $token): bool
    {
        return preg_match('/\A[!-~]{16,512}\z/D', $token) === 1;
    }

    public function __construct(string $base, private readonly string $token)
    {
        if (!function_exists('curl_init') || !self::tokenValid($token)) {
            throw new ApiException('GPIMS HTTPS support or a valid token is unavailable.');
        }
        $this->base = self::baseUrl($base);
        $this->host = (string)parse_url($this->base, PHP_URL_HOST);
        $addresses = gethostbynamel($this->host) ?: [];
        foreach ($addresses as $ip) {
            if (!self::publicAddress($ip)) {
                throw new ApiException('GPIMS must resolve to a public address.');
            }
        }
        $this->ip = $addresses[0] ?? throw new ApiException('The GPIMS hostname could not be resolved.');
        $this->deadline = microtime(true) + 45;
    }

    private static function publicAddress(string $ip): bool
    {
        $flags = FILTER_FLAG_IPV4 | FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE;
        if (!filter_var($ip, FILTER_VALIDATE_IP, $flags)) {
            return false;
        }
        [$first, $second] = array_map('intval', explode('.', $ip));
        if ($first === 0 || $first >= 224) {
            return false;
        }
        if (defined('FILTER_FLAG_GLOBAL_RANGE')) {
            return filter_var($ip, FILTER_VALIDATE_IP, $flags | constant('FILTER_FLAG_GLOBAL_RANGE')) !== false;
        }
        return !($first === 100 && $second >= 64 && $second <= 127)
            && !($first === 169 && $second === 254)
            && !($first === 192 && in_array($second, [0, 88], true))
            && !($first === 198 && in_array($second, [18, 19, 51], true))
            && !($first === 203 && $second === 0);
    }

    public function get(string $path, array $query = []): array
    {
        if (!preg_match('~\A(?:meta|items(?:/changes|/[1-9][0-9]*)?|transactions|people|checkouts)\z~D', $path)) {
            throw new \InvalidArgumentException('Unknown GPIMS endpoint.');
        }
        return $this->request($path, $query);
    }

    public function post(string $path, string $body, string $key): array
    {
        if (!preg_match('~\A(?:items/[1-9][0-9]*/(?:use|restock|adjust|checkout|return)|transactions/[1-9][0-9]*/undo)\z~D', $path)
            || !preg_match('/\A[a-f0-9]{32}\z/D', $key)) {
            throw new \InvalidArgumentException('Invalid GPIMS inventory action.');
        }
        return $this->request($path, [], $body, $key);
    }

    private function request(string $path, array $query, ?string $payload = null, string $key = ''): array
    {
        $budget = (int)(($this->deadline - microtime(true)) * 1000);
        if (++$this->requests > 80 || $budget < 250) {
            throw new ApiException('GPIMS sync reached its request limit. The last complete inventory was kept.');
        }
        $url = $this->base . $path . ($query ? '?' . http_build_query($query) : '');
        $body = '';
        $curl = curl_init($url);
        $headers = ['Accept: application/json', 'Authorization: Bearer ' . $this->token];
        if ($payload !== null) {
            $headers[] = 'Content-Type: application/json';
            $headers[] = 'Idempotency-Key: ' . $key;
            curl_setopt($curl, CURLOPT_POSTFIELDS, $payload);
        }
        curl_setopt_array($curl, [
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => 'OPSHUB GPIMS Inventory',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROXY => '',
            CURLOPT_RESOLVE => [$this->host . ':443:' . $this->ip],
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_CONNECTTIMEOUT_MS => min(3500, $budget),
            CURLOPT_TIMEOUT_MS => min(8000, $budget),
            CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$body): int {
                if (strlen($body) + strlen($chunk) > self::MAX_RESPONSE) {
                    return 0;
                }
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        $ok = curl_exec($curl);
        $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        if ($ok === false) {
            throw new ApiException('The GPIMS request failed or exceeded its response limit.');
        }
        if ($status !== 200 && !($payload !== null && $status === 201)) {
            $reason = json_decode($body, true, 32)['error']['code'] ?? null;
            throw new ApiException('GPIMS returned HTTP ' . $status . '.', $status, is_string($reason) ? $reason : null);
        }
        try {
            $result = json_decode($body, true, 32, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);
        } catch (\JsonException) {
            throw new ApiException('GPIMS returned invalid JSON.');
        }
        if (!is_array($result) || array_is_list($result)) {
            throw new ApiException('GPIMS returned an unexpected response.');
        }
        return $result;
    }
}
