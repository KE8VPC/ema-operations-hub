<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;
use App\Core\{AgencyScope,Auth,Database,ErrorHandler,ModuleRegistry,Settings,Url};

use Modules\OperationalMap\MapData;

/** Current source context only; never included in a saved SITREP or revision. */
final class SitrepOperationalContext
{
    public static function forIncident(int $incidentId): ?array
    {
        if ($incidentId < 1 || !Auth::can('incidents.view') || !AgencyScope::incidentCan($incidentId, 'view')) return null;
        $pdo = Database::connection();
        [$scope, $args] = AgencyScope::restrictionSql('i');
        $statement = $pdo->prepare("SELECT i.id FROM incidents i WHERE i.id=? AND i.voided_at IS NULL AND $scope");
        $statement->execute([$incidentId, ...$args]);
        if (!$statement->fetchColumn()) return null;

        $enabled = ModuleRegistry::enabled();
        $empty = ['state'=>'unavailable', 'items'=>[], 'more'=>false];
        $context = ['damage'=>$empty, 'closures'=>$empty, 'weather'=>$empty, 'location'=>null, 'map_url'=>null];
        if (Auth::can('damage_assessment.view') && isset($enabled['damage-assessment'])) {
            $context['damage'] = self::source(static function () use ($pdo, $incidentId): array {
                $statement = $pdo->prepare("SELECT d.id,d.status,d.assessment_type,d.severity,d.verified_severity,
                    d.address,d.location_description,d.updated_at,o.name organization_name
                    FROM damage_assessments d JOIN organizations o ON o.id=d.organization_id
                    WHERE d.incident_id=? AND d.deleted_at IS NULL ORDER BY d.updated_at DESC,d.id DESC LIMIT 26");
                $statement->execute([$incidentId]);
                return $statement->fetchAll();
            });
        }
        if (!Auth::can('mapping.view') || !isset($enabled['operational-map']) || !class_exists(MapData::class)) return $context;

        $context['map_url'] = Url::to('operational-map/incidents');
        // Linked map features use incident access, including restricted access, as in MapData::rowVisible.
        // Active collection and owning-organization requirements also match MapData::features.
        $context['closures'] = self::source(static function () use ($pdo, $incidentId): array {
            $statement = $pdo->prepare("SELECT f.id,f.name,f.properties_json,f.updated_at,o.name organization_name
                FROM operational_map_features f JOIN operational_map_collections c ON c.id=f.collection_id
                JOIN organizations o ON o.id=f.organization_id
                WHERE f.incident_id=? AND f.category='road_closure' AND f.is_active=1 AND c.is_active=1 AND o.is_active=1
                ORDER BY f.updated_at DESC,f.id DESC LIMIT 26");
            $statement->execute([$incidentId]);
            $rows = $statement->fetchAll();
            foreach ($rows as &$row) {
                $properties = json_decode((string)$row['properties_json'], true);
                foreach (['reason','effective_at','expected_reopen_at'] as $key) {
                    $row[$key] = is_array($properties) && is_string($properties[$key] ?? null) ? $properties[$key] : null;
                }
                unset($row['properties_json']);
            }
            unset($row);
            return $rows;
        });
        if (!Auth::can('weather_alerts.view') || !isset($enabled['weather-alerts'])) return $context;
        try {
            $locations = MapData::incidents($incidentId);
            if (!$locations) {
                $context['weather']['state'] = 'no_location';
                return $context;
            }
            $context['location'] = $locations[0];
            $weather = MapData::weatherAtPoint((float)$locations[0]['longitude'], (float)$locations[0]['latitude']);
            if ($weather['available']) {
                $context['weather'] = ['state'=>'ready', 'items'=>$weather['features'], 'more'=>false,
                    'sync_delayed'=>$weather['sync_delayed'],
                    'last_success_at'=>(string)Settings::get('weather_alerts.last_success_at', '')];
            }
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'sitrep-operational-context');
            $context['weather']['state'] = 'error';
        }
        return $context;
    }

    private static function source(callable $load): array
    {
        try {
            $rows = $load();
            return ['state'=>'ready', 'items'=>array_slice($rows, 0, 25), 'more'=>count($rows)>25];
        } catch (\Throwable $error) {
            ErrorHandler::log($error, 'sitrep-operational-context');
            return ['state'=>'error', 'items'=>[], 'more'=>false];
        }
    }
}
