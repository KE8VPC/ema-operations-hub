<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;

use App\Core\HttpException;

/** Version only the fields owned by the main reporting form. */
final class NerisDraftVersion
{
    private const FIELDS = [
        'id', 'incident_id', 'organization_id', 'reporting_entity_id', 'reportability',
        'workflow_status', 'schema_version', 'external_incident_id', 'source_system',
        'source_event_id', 'incident_type_code', 'incident_types_json',
        'incident_types_catalog_version', 'dispatch_details_json', 'response_details_json',
        'aid_type_code', 'location_use_code', 'dispatch_at', 'arrival_at', 'controlled_at',
        'cleared_at', 'actions_tactics_text', 'casualty_summary', 'ownership_confirmed_at',
        'unit_entries_migrated_at',
    ];

    public static function fingerprint(?array $report): string
    {
        $values = ['exists'=>$report !== null];
        foreach (self::FIELDS as $field) $values[$field] = $report[$field] ?? null;
        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
    }

    public static function requireCurrent(mixed $version, ?array $report): void
    {
        if (!is_string($version) || !preg_match('/^[a-f0-9]{64}$/D', $version)
            || !hash_equals(self::fingerprint($report), $version)) {
            throw new HttpException(409, 'This reporting draft changed or the form is out of date. Reopen it and review the latest information before saving.');
        }
    }
}
