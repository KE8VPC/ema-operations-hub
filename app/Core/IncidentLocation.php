<?php
namespace App\Core;

final class IncidentLocation
{
    public static function saved(array $incident): string
    {
        return self::join($incident['address'] ?? '', $incident['location_description'] ?? '');
    }

    /** Caller must authorize incident access and CAD visibility before reading linked locations. */
    public static function linkedCad(\PDO $pdo, int $incidentId): string
    {
        return self::linkedCadMany($pdo, [$incidentId])[$incidentId] ?? '';
    }

    public static function linkedCadMany(\PDO $pdo, array $incidentIds): array
    {
        $incidentIds = array_values(array_unique(array_filter(array_map('intval', $incidentIds), static fn(int $id): bool => $id > 0)));
        if (!$incidentIds) return [];
        $names = ['cad_incident_links', 'cad_events'];
        $sql = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'sqlite'
            ? "SELECT name FROM sqlite_master WHERE type='table' AND name IN (?,?)"
            : 'SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN (?,?)';
        $q = $pdo->prepare($sql);
        $q->execute($names);
        if (count($q->fetchAll(\PDO::FETCH_COLUMN)) !== 2) return [];
        $marks = implode(',', array_fill(0, count($incidentIds), '?'));
        $q = $pdo->prepare("SELECT l.incident_id,e.address,e.city FROM cad_incident_links l JOIN cad_events e ON e.id=l.cad_event_id WHERE l.incident_id IN ($marks) AND l.unlinked_at IS NULL AND TRIM(COALESCE(e.address,''))<>'' ORDER BY l.incident_id,CASE WHEN l.link_type='primary' THEN 0 ELSE 1 END,COALESCE(e.dispatched_at,e.first_seen_at) DESC,e.id DESC");
        $q->execute($incidentIds);
        $locations = [];
        while ($event = $q->fetch(\PDO::FETCH_ASSOC)) {
            $id = (int) $event['incident_id'];
            if (!isset($locations[$id])) $locations[$id] = self::join($event['address'], $event['city']);
        }
        return $locations;
    }

    private static function join(mixed $address, mixed $detail): string
    {
        return implode(', ', array_filter([trim((string) $address), trim((string) $detail)], static fn(string $part): bool => $part !== ''));
    }
}
