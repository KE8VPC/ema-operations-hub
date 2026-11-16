<?php
declare(strict_types=1);

namespace Modules\RiverGauges;

use App\Core\{HttpException, SingleAgencyMode};

final class SettingsTransfer
{
    public const MAX_BYTES = 4194304;
    private const MAX_GAUGES = 250;
    private const STATION_FIELDS = 'name,usgs_id,latitude,longitude,reference_description,is_enabled';
    private const RULE_FIELDS = 'name,severity,direction,parameter_code,series_id,unit,threshold_value,stale_minutes,is_enabled';

    public static function export(\PDO $pdo, int $agency): array
    {
        SingleAgencyMode::requireOrganization($agency);
        $stations = self::stations($pdo, $agency);
        $rules = [];
        $q = $pdo->prepare('SELECT r.station_id,r.'.str_replace(',',',r.',self::RULE_FIELDS).'
            FROM river_gauge_alert_rules r JOIN river_gauge_stations s ON s.id=r.station_id
            WHERE s.organization_id=? ORDER BY r.id');
        $q->execute([$agency]);
        foreach ($q->fetchAll() as $rule) {
            $id = $rule['station_id'];
            unset($rule['station_id']);
            $rules[$id][] = $rule;
        }
        foreach ($stations as &$station) {
            $station['alerts'] = $rules[$station['id']] ?? [];
            unset($station['id']);
        }
        unset($station);
        return ['format'=>'opshub-river-gauges','version'=>1,'stations'=>$stations];
    }

    public static function import(\PDO $pdo, int $agency, array $file): array
    {
        SingleAgencyMode::requireOrganization($agency);
        if (($file['format'] ?? '') !== 'opshub-river-gauges' || ($file['version'] ?? null) !== 1
            || !is_array($file['stations'] ?? null) || !array_is_list($file['stations']) || count($file['stations']) > self::MAX_GAUGES) {
            throw new HttpException(422, 'Choose an OPSHUB river gauge settings export.');
        }
        $stations = array_map(self::validatedStation(...), $file['stations']);
        $counts = ['gauges'=>0,'thresholds'=>0,'existing'=>0];
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1 FOR UPDATE');
            $lock->execute([$agency]);
            if (!$lock->fetchColumn()) throw new HttpException(409, 'The installation agency changed. Reload and try again.');
            $current = self::stations($pdo, $agency, true);
            $known = array_fill_keys(array_map(self::identity(...), $current), true);
            $insert = $pdo->prepare('INSERT INTO river_gauge_stations(organization_id,'.self::STATION_FIELDS.',created_at) VALUES(?,?,?,?,?,?,?,NOW())');
            $insertRule = $pdo->prepare('INSERT INTO river_gauge_alert_rules(station_id,'.self::RULE_FIELDS.',updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW())');
            foreach ($stations as $station) {
                $identity = self::identity($station);
                if (isset($known[$identity])) {
                    $counts['existing']++;
                    continue;
                }
                if (count($current) + $counts['gauges'] >= self::MAX_GAUGES) {
                    throw new HttpException(422, 'The destination would exceed 250 gauges.');
                }
                $alerts = $station['alerts'];
                unset($station['alerts']);
                $insert->execute([$agency,...array_values($station)]);
                $id = (int)$pdo->lastInsertId();
                foreach ($alerts as $alert) {
                    $insertRule->execute([$id,...$alert]);
                    $counts['thresholds']++;
                }
                $known[$identity] = true;
                $counts['gauges']++;
            }
            $pdo->commit();
            return $counts;
        } catch (\Throwable $error) {
            $pdo->rollBack();
            throw $error;
        }
    }

    private static function stations(\PDO $pdo, int $agency, bool $lock = false): array
    {
        $q = $pdo->prepare('SELECT id,'.self::STATION_FIELDS.' FROM river_gauge_stations WHERE organization_id=? ORDER BY id LIMIT 251'.($lock?' FOR UPDATE':''));
        $q->execute([$agency]);
        $rows = $q->fetchAll();
        if (count($rows) > self::MAX_GAUGES) throw new HttpException(422, 'River gauge transfer supports up to 250 gauges.');
        return $rows;
    }

    private static function identity(array $station): string
    {
        return empty($station['usgs_id'])
            ? 'local:'.mb_strtolower(trim($station['name']))."\0".mb_strtolower(trim($station['reference_description']))
            : 'usgs:'.UsgsClient::stationId($station['usgs_id']);
    }

    private static function validatedStation(mixed $station): array
    {
        if (!is_array($station) || array_diff(array_keys($station), [...explode(',', self::STATION_FIELDS), 'alerts'])
            || !is_array($station['alerts'] ?? null) || !array_is_list($station['alerts']) || count($station['alerts']) > 20) {
            throw new HttpException(422, 'The export contains an invalid gauge or alert list.');
        }
        $usgsId = $station['usgs_id'] ?? null;
        return [
            'name'=>self::text($station['name'] ?? null, 190),
            'usgs_id'=>$usgsId === null ? null : UsgsClient::stationId(self::text($usgsId, 24)),
            'latitude'=>self::coordinate($station['latitude'] ?? null, 90),
            'longitude'=>self::coordinate($station['longitude'] ?? null, 180),
            'reference_description'=>self::text($station['reference_description'] ?? null, 500, true),
            'is_enabled'=>self::flag($station['is_enabled'] ?? null),
            'alerts'=>array_map(self::validatedRule(...), $station['alerts']),
        ];
    }

    private static function validatedRule(mixed $rule): array
    {
        if (!is_array($rule) || array_diff(array_keys($rule), explode(',', self::RULE_FIELDS))) {
            throw new HttpException(422, 'The export contains an invalid alert threshold.');
        }
        $severity = $rule['severity'] ?? '';
        $direction = $rule['direction'] ?? '';
        $code = $rule['parameter_code'] ?? '';
        $minutes = filter_var($rule['stale_minutes'] ?? null, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>10080]]);
        if (!is_string($severity) || !isset(AlertStatus::LEVELS[$severity]) || !in_array($direction, ['above','below'], true)
            || !is_string($code) || !preg_match('/\A[0-9]{5}\z/D', $code) || $minutes === false) {
            throw new HttpException(422, 'The export contains an invalid alert threshold.');
        }
        return [
            self::text($rule['name'] ?? null, 100), $severity, $direction, $code,
            self::text($rule['series_id'] ?? null, 80, true), self::text($rule['unit'] ?? null, 30),
            ManualReading::value(self::text($rule['threshold_value'] ?? null, 40), 'm'),
            $minutes, self::flag($rule['is_enabled'] ?? null),
        ];
    }

    private static function text(mixed $value, int $max, bool $empty = false): string
    {
        if (!is_string($value) || (!$empty && trim($value) === '') || mb_strlen($value) > $max || str_contains($value, "\0")) {
            throw new HttpException(422, 'The export contains an invalid gauge or alert field.');
        }
        return $value;
    }

    private static function coordinate(mixed $value, int $limit): ?string
    {
        if ($value === null) return null;
        if (!is_numeric($value) || !is_finite((float)$value) || abs((float)$value) > $limit) {
            throw new HttpException(422, 'The export contains an invalid gauge coordinate.');
        }
        return (string)$value;
    }

    private static function flag(mixed $value): int
    {
        if (!in_array($value, [0,1,'0','1'], true)) throw new HttpException(422, 'The export contains an invalid enabled setting.');
        return (int)$value;
    }
}
