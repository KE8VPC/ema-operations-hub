<?php
declare(strict_types=1);

namespace Modules\OperationalMap;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;

final class MapData
{
    public static function categories(): array
    {
        return [
            'facility' => ['label' => 'Facility or point of interest', 'color' => '#0d6efd'],
            'hydrant' => ['label' => 'Fire hydrant', 'color' => '#dc3545'],
            'tornado_siren' => ['label' => 'Tornado siren', 'color' => '#ffc107'],
            'search_area' => ['label' => 'Search area', 'color' => '#fd7e14'],
            'search_track' => ['label' => 'Search track', 'color' => '#20c997'],
            'hazard' => ['label' => 'Hazard', 'color' => '#6f42c1'],
            'road_closure' => ['label' => 'Road closure', 'color' => '#212529'],
            'resource' => ['label' => 'Operational resource', 'color' => '#198754'],
            'other' => ['label' => 'Other map feature', 'color' => '#6c757d'],
        ];
    }

    public static function visibilities(): array
    {
        return [
            'organization' => 'Owning organization only',
            'authorized' => 'All operational-map users',
            'incident' => 'Authorized incident participants',
        ];
    }

    public static function facilities(): array
    {
        $pdo = Database::connection();
        $membershipIds = array_fill_keys(AgencyScope::organizationIds(), true);
        $rows = $pdo->query("SELECT f.id,f.organization_id,f.name,f.station_number,f.facility_type,f.address_line1,f.address_line2,f.city,f.county,f.state,f.postal_code,f.phone,f.latitude,f.longitude,f.map_visibility,f.is_primary,o.name organization_name,o.type organization_type,o.is_external FROM organization_facilities f JOIN organizations o ON o.id=f.organization_id WHERE f.is_active=1 AND o.is_active=1 AND f.latitude IS NOT NULL AND f.longitude IS NOT NULL AND f.map_visibility<>'hidden' ORDER BY o.name,f.is_primary DESC,f.name")->fetchAll();
        $facilities = [];
        foreach ($rows as $row) {
            if ($row['map_visibility'] === 'organization' && !Auth::isSystemAdmin() && !isset($membershipIds[(int) $row['organization_id']])) {
                continue;
            }
            $latitude = (float) $row['latitude'];
            $longitude = (float) $row['longitude'];
            if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
                continue;
            }
            $facilities[] = [
                'id' => (int) $row['id'], 'organization_id' => (int) $row['organization_id'], 'organization' => $row['organization_name'],
                'organization_type' => $row['organization_type'], 'name' => $row['name'], 'station_number' => $row['station_number'],
                'facility_type' => $row['facility_type'], 'address' => trim(implode(', ', array_filter([$row['address_line1'], $row['address_line2'], $row['city'], $row['county'], $row['state'], $row['postal_code']]))),
                'phone' => $row['phone'], 'latitude' => $latitude, 'longitude' => $longitude, 'visibility' => $row['map_visibility'],
                'is_primary' => (bool) $row['is_primary'], 'is_external' => (bool) $row['is_external'],
            ];
        }
        return $facilities;
    }

    public static function features(): array
    {
        $pdo = Database::connection();
        $membershipIds = array_fill_keys(AgencyScope::organizationIds(), true);
        $rows = $pdo->query("SELECT f.id,f.feature_uuid,f.name,f.category,f.geometry_type,f.geometry_json,f.properties_json,f.organization_id,f.incident_id,c.name collection_name,c.visibility,o.name organization_name,i.incident_number,i.name incident_name,i.is_restricted incident_restricted,i.organization_id incident_organization_id FROM operational_map_features f JOIN operational_map_collections c ON c.id=f.collection_id JOIN organizations o ON o.id=f.organization_id LEFT JOIN incidents i ON i.id=f.incident_id WHERE f.is_active=1 AND c.is_active=1 AND o.is_active=1 ORDER BY c.name,f.name")->fetchAll();
        $features = [];
        $categories = self::categories();
        foreach ($rows as $row) {
            if (!self::rowVisible($row, $membershipIds)) {
                continue;
            }
            try {
                $geometry = json_decode((string) $row['geometry_json'], true, 512, JSON_THROW_ON_ERROR);
                self::validateGeometry($geometry);
                $properties = $row['properties_json'] ? json_decode((string) $row['properties_json'], true, 512, JSON_THROW_ON_ERROR) : [];
            } catch (\Throwable) {
                continue;
            }
            if (!is_array($properties)) {
                $properties = [];
            }
            $category = isset($categories[$row['category']]) ? $row['category'] : 'other';
            $features[] = [
                'type' => 'Feature',
                'id' => (int) $row['id'],
                'geometry' => $geometry,
                'properties' => array_merge($properties, [
                    'feature_id' => (int) $row['id'],
                    'feature_uuid' => $row['feature_uuid'],
                    'name' => $row['name'],
                    'category' => $category,
                    'category_label' => $categories[$category]['label'],
                    'color' => $categories[$category]['color'],
                    'organization' => $row['organization_name'],
                    'collection' => $row['collection_name'],
                    'incident_number' => $row['incident_number'],
                    'incident_name' => $row['incident_name'],
                ]),
            ];
        }
        return $features;
    }

    public static function renderFeatures(array $features): array
    {
        $renderable = [];
        foreach ($features as $feature) {
            $geometries = [];
            self::flattenGeometry($feature['geometry'], $geometries);
            foreach ($geometries as $index => $geometry) {
                $renderFeature = $feature;
                $renderFeature['id'] = count($geometries) === 1 ? $feature['id'] : $feature['id'] . ':' . $index;
                $renderFeature['geometry'] = $geometry;
                $renderable[] = $renderFeature;
            }
        }
        return $renderable;
    }

    public static function manageableOrganizations(): array
    {
        $pdo = Database::connection();
        if (Auth::isSystemAdmin()) {
            return $pdo->query('SELECT id,name,type FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
        }
        $ids = AgencyScope::organizationIds(null, 'update');
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = $pdo->prepare("SELECT id,name,type FROM organizations WHERE is_active=1 AND id IN ($placeholders) ORDER BY name");
        $statement->execute($ids);
        return $statement->fetchAll();
    }

    public static function manageableIncidents(): array
    {
        $pdo = Database::connection();
        [$scope, $args] = AgencyScope::incidentSql('i');
        $statement = $pdo->prepare("SELECT i.id,i.incident_number,i.name,i.organization_id,i.is_restricted FROM incidents i WHERE i.voided_at IS NULL AND $scope ORDER BY i.opened_at DESC,i.id DESC LIMIT 250");
        $statement->execute($args);
        return array_values(array_filter($statement->fetchAll(), static function (array $incident): bool {
            return AgencyScope::incidentCan((int) $incident['id'], 'manager')
                && (!$incident['is_restricted'] || AgencyScope::canViewRestricted((int) $incident['organization_id']));
        }));
    }

    public static function requireImportScope(int $organizationId, ?int $incidentId): void
    {
        if ($organizationId < 1 || !AgencyScope::ownsOrganization($organizationId, 'update')) {
            throw new HttpException(403, 'You cannot import map data for that organization.');
        }
        $statement = Database::connection()->prepare('SELECT id,organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');
        if ($incidentId !== null) {
            $statement->execute([$incidentId]);
            $incident = $statement->fetch();
            if (!$incident || !AgencyScope::incidentCan($incidentId, 'manager') || ($incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id']))) {
                throw new HttpException(403, 'You cannot import map data for that incident.');
            }
        }
    }

    public static function requireImportRecord(array $import): void
    {
        self::requireImportScope((int) $import['organization_id'], $import['incident_id'] === null ? null : (int) $import['incident_id']);
    }

    public static function validateCategory(string $category): string
    {
        if (!array_key_exists($category, self::categories())) {
            throw new HttpException(422, 'Choose a supported map category.');
        }
        return $category;
    }

    public static function validateVisibility(string $visibility, ?int $incidentId): string
    {
        if (!array_key_exists($visibility, self::visibilities())) {
            throw new HttpException(422, 'Choose a supported map visibility.');
        }
        if ($visibility === 'incident' && $incidentId === null) {
            throw new HttpException(422, 'Incident visibility requires an incident.');
        }
        if ($incidentId !== null && $visibility !== 'incident') {
            return 'incident';
        }
        return $visibility;
    }

    public static function validateGeometry(mixed $geometry, int $depth = 0): void
    {
        if (!is_array($geometry) || !isset($geometry['type']) || $depth > 8) {
            throw new \InvalidArgumentException('Invalid GeoJSON geometry.');
        }
        $type = (string) $geometry['type'];
        if ($type === 'GeometryCollection') {
            if (!isset($geometry['geometries']) || !is_array($geometry['geometries']) || !$geometry['geometries']) {
                throw new \InvalidArgumentException('Invalid geometry collection.');
            }
            foreach ($geometry['geometries'] as $child) {
                self::validateGeometry($child, $depth + 1);
            }
            return;
        }
        if (!in_array($type, ['Point', 'LineString', 'Polygon'], true) || !isset($geometry['coordinates']) || !is_array($geometry['coordinates'])) {
            throw new \InvalidArgumentException('Unsupported GeoJSON geometry.');
        }
        self::validateCoordinates($geometry['coordinates'], 0);
    }

    public static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }

    private static function rowVisible(array $row, array $membershipIds): bool
    {
        if (Auth::isSystemAdmin()) {
            return true;
        }
        if ($row['incident_id'] !== null) {
            return AgencyScope::incidentCan((int) $row['incident_id'], 'view')
                && (!$row['incident_restricted'] || AgencyScope::canViewRestricted((int) $row['incident_organization_id']));
        }
        return $row['visibility'] === 'authorized' || ($row['visibility'] === 'organization' && isset($membershipIds[(int) $row['organization_id']]));
    }

    private static function validateCoordinates(array $coordinates, int $depth): void
    {
        if ($depth > 8 || !$coordinates) {
            throw new \InvalidArgumentException('Invalid GeoJSON coordinates.');
        }
        if (is_numeric($coordinates[0] ?? null)) {
            if (count($coordinates) < 2 || !is_numeric($coordinates[1])) {
                throw new \InvalidArgumentException('Invalid GeoJSON position.');
            }
            $longitude = (float) $coordinates[0];
            $latitude = (float) $coordinates[1];
            if (!is_finite($longitude) || !is_finite($latitude) || $longitude < -180 || $longitude > 180 || $latitude < -90 || $latitude > 90) {
                throw new \InvalidArgumentException('GeoJSON position is outside the permitted range.');
            }
            return;
        }
        foreach ($coordinates as $child) {
            if (!is_array($child)) {
                throw new \InvalidArgumentException('Invalid GeoJSON coordinate structure.');
            }
            self::validateCoordinates($child, $depth + 1);
        }
    }

    private static function flattenGeometry(array $geometry, array &$output): void
    {
        if (($geometry['type'] ?? null) !== 'GeometryCollection') {
            $output[] = $geometry;
            return;
        }
        foreach ($geometry['geometries'] as $child) {
            self::flattenGeometry($child, $output);
        }
    }
}
