<?php
declare(strict_types=1);
namespace App\Core;

/** Formatting and capture-time metadata only; never fetches or rewrites evidence. */
final class WeatherForecast
{
    public static function temperatureF(array $period): ?float
    {
        $value = $period['temperature'] ?? null;
        $unit = $period['temperatureUnit'] ?? null;
        if (is_array($value)) {
            $unit = match ($value['unitCode'] ?? '') {
                'wmoUnit:degC' => 'C', 'wmoUnit:degF' => 'F', default => null,
            };
            $value = $value['value'] ?? null;
        }
        if (!is_numeric($value) || !is_finite((float)$value) || !in_array($unit, ['C', 'F'], true)) return null;
        $fahrenheit = $unit === 'C' ? (float)$value * 9 / 5 + 32 : (float)$value;
        return $fahrenheit >= -148 && $fahrenheit <= 176 ? round($fahrenheit, 1) : null;
    }

    public static function precipitationChance(array $period): ?float
    {
        $quantity = $period['probabilityOfPrecipitation'] ?? null;
        if (is_array($quantity) && ($quantity['unitCode'] ?? 'wmoUnit:percent') !== 'wmoUnit:percent') return null;
        $value = is_array($quantity) ? ($quantity['value'] ?? null) : $quantity;
        return is_numeric($value) && is_finite((float)$value) && $value >= 0 && $value <= 100 ? (float)$value : null;
    }

    private static function utcTime(mixed $value): ?int
    {
        if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}[ T]\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})?$/D', $value)) return null;
        try {
            $date = new \DateTimeImmutable($value, new \DateTimeZone('UTC'));
            $errors = \DateTimeImmutable::getLastErrors();
            return $errors && ($errors['warning_count'] || $errors['error_count']) ? null : $date->getTimestamp();
        } catch (\Exception) { return null; }
    }

    public static function captureStatus(array $saved, int $capturedAt): array
    {
        $issued = self::utcTime($saved['issued_at_utc'] ?? null);
        $periods = $saved['data']['periods'] ?? [];
        $ends = array_map(static fn(array $period): ?int => self::utcTime($period['endTime'] ?? null), $periods);
        $knownEnd = $ends && !in_array(null, $ends, true);
        return [
            'stale_at_capture' => $issued === null ? null : $capturedAt - $issued > 6 * 3600,
            'issue_time_unavailable' => $issued === null || $issued > $capturedAt + 300,
            'expired_at_capture' => $knownEnd ? max($ends) <= $capturedAt : null,
        ];
    }
}
