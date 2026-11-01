<?php
declare(strict_types=1);
namespace Modules\Weather;

use App\Core\{HttpException,WeatherPreferences};

final class RadarSources
{
    public static function defaults(): array
    {
        return [['label'=>'NWS Radar','url'=>'https://radar.weather.gov/','mode'=>'iframe']];
    }

    public static function forOrganization(int $organization): array
    {
        $settings = WeatherPreferences::settings($organization, 'radar');
        return self::validate($settings['sources'] ?? self::defaults());
    }

    /** Public browser destinations only; OPSHUB never fetches these URLs. */
    public static function validate(mixed $rows): array
    {
        if (!is_array($rows) || count($rows) > 10) {
            throw new HttpException(422, 'Configure up to ten radar sources.');
        }
        $sources = [];
        foreach ($rows as $row) {
            if (!is_array($row) || !is_string($row['label'] ?? null) || !is_string($row['url'] ?? null) || !is_string($row['mode'] ?? null)) {
                throw new HttpException(422, 'Enter a radar label, HTTPS URL and display type.');
            }
            $label = trim($row['label']);
            $url = trim($row['url']);
            if ($label === '' && $url === '') continue;
            $parts = parse_url($url);
            $host = strtolower($parts['host'] ?? '');
            if ($label === '' || strlen($label) > 100 || preg_match('/[\x00-\x1f\x7f]/', $label)
                || strlen($url) > 2048 || !filter_var($url, FILTER_VALIDATE_URL)
                || ($parts['scheme'] ?? '') !== 'https' || isset($parts['user']) || isset($parts['pass'])
                || (isset($parts['port']) && $parts['port'] !== 443) || preg_match('/[\s\\\\]/', $url)
                || !filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME) || !str_contains($host, '.')
                || filter_var($host, FILTER_VALIDATE_IP) || preg_match('/(?:^|\.)(?:localhost|local|internal|test|invalid|example)$/D', $host)
                || !in_array($row['mode'], ['iframe','image','link'], true)) {
                throw new HttpException(422, 'Use a label of up to 100 characters, a public HTTPS URL without credentials, and a valid display type.');
            }
            $sources[] = ['label'=>$label, 'url'=>$url, 'mode'=>$row['mode']];
        }
        return $sources;
    }
}
