<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

final class OhgoClient
{
    private const BASE_URL = 'https://publicapi.ohgo.com/api/v1/';
    private const MAX_BYTES = 8388608;

    public function request(string $resource, array $query, #[\SensitiveParameter] string $apiKey): array
    {
        if (!in_array($resource, ['incidents', 'construction'], true)) throw new \InvalidArgumentException('Unsupported OHGO resource.');
        if ($apiKey === '' || preg_match('/[\r\n]/', $apiKey)) throw new \RuntimeException('The OHGO API key is unavailable or invalid.');
        $url = self::BASE_URL . $resource . '?' . http_build_query($query, '', '&', PHP_QUERY_RFC3986);
        $body = '';
        $ch = curl_init($url);
        if ($ch === false) throw new \RuntimeException('Unable to initialize the OHGO request.');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 35,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: APIKEY ' . $apiKey, 'User-Agent: EMA-Operations-Hub-OHGO/1.0'],
            CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$body): int {
                if (strlen($body) + strlen($chunk) > self::MAX_BYTES) return 0;
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        $ok = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        if ($ok === false) throw new \RuntimeException($error !== '' ? 'OHGO request failed: ' . $error : 'OHGO response exceeded the permitted size.');
        if ($status !== 200) throw new \RuntimeException(match ($status) {
            401 => 'OHGO rejected the API key.',
            403 => 'OHGO denied this request.',
            429 => 'OHGO rate limit reached; the next scheduled attempt will retry.',
            default => 'OHGO returned HTTP ' . $status . '.',
        });
        $decoded = json_decode($body, true, 128, JSON_THROW_ON_ERROR);
        if (!is_array($decoded)) throw new \RuntimeException('OHGO returned an unexpected response structure.');
        $results = $this->field($decoded, 'results');
        if (!is_array($results)) throw new \RuntimeException('OHGO returned an unexpected response structure.');
        return [
            'Results' => $results,
            'LastUpdated' => (string)($this->field($decoded, 'lastUpdated') ?? ''),
            'TotalResultCount' => (int)($this->field($decoded, 'totalResultCount') ?? count($results)),
            'CurrentResultCount' => (int)($this->field($decoded, 'currentResultCount') ?? count($results)),
            'TotalPageCount' => (int)($this->field($decoded, 'totalPageCount') ?? 1),
        ];
    }

    private function field(array $source, string $wanted): mixed
    {
        foreach ($source as $key => $value) if (strcasecmp((string)$key, $wanted) === 0) return $value;
        return null;
    }
}
