<?php
declare(strict_types=1);

namespace Modules\OperationalMap;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\ModuleRegistry;
use App\Core\Settings;
use App\Core\Url;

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
            if (!\App\Core\SingleAgencyMode::allowsOrganization((int)$row['organization_id'])) continue;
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
                'organization_type' => implode(' ',array_filter([$row['organization_type'],$row['facility_type'],$row['name']])), 'name' => $row['name'], 'station_number' => $row['station_number'],
                'facility_type' => $row['facility_type'], 'address' => trim(implode(', ', array_filter([$row['address_line1'], $row['address_line2'], $row['city'], $row['county'], $row['state'], $row['postal_code']]))),
                'phone' => $row['phone'], 'latitude' => $latitude, 'longitude' => $longitude, 'visibility' => $row['map_visibility'],
                'is_primary' => (bool) $row['is_primary'], 'is_external' => (bool) $row['is_external'],
            ];
        }
        return $facilities;
    }

    public static function editableFacilities(): array
    {
        if (!Auth::can('organizations.manage')) {
            return [];
        }
        $rows = Database::connection()->query(
            "SELECT f.id,f.name,f.station_number,f.facility_type,f.latitude,f.longitude,f.is_primary,f.is_active,
                    o.id organization_id,o.name organization_name
             FROM organization_facilities f
             JOIN organizations o ON o.id=f.organization_id
             WHERE o.is_active=1
             ORDER BY o.name,f.is_primary DESC,f.is_active DESC,f.name"
        )->fetchAll();
        return array_values(array_filter($rows, static fn(array $row):bool => \App\Core\SingleAgencyMode::allowsOrganization((int)$row['organization_id'])));
    }

    public static function features(?array $onlyCategories = null, ?bool $incidentLinked = null, ?int $incidentId = null): array
    {
        $pdo = Database::connection();
        $membershipIds = array_fill_keys(AgencyScope::organizationIds(), true);
        $where = ['f.is_active=1', 'c.is_active=1', 'o.is_active=1'];
        $params = [];
        if ($onlyCategories !== null) {
            $onlyCategories = array_values(array_intersect(array_keys(self::categories()), array_unique($onlyCategories)));
            if ($onlyCategories === []) {
                return [];
            }
            $where[] = 'f.category IN (' . implode(',', array_fill(0, count($onlyCategories), '?')) . ')';
            array_push($params, ...$onlyCategories);
        }
        if ($incidentLinked === true) {
            $where[] = 'f.incident_id IS NOT NULL';
        } elseif ($incidentLinked === false) {
            $where[] = 'f.incident_id IS NULL';
        }
        if ($incidentId !== null) {
            $where[] = 'f.incident_id=?';
            $params[] = $incidentId;
        }
        $stmt = $pdo->prepare("SELECT f.id,f.feature_uuid,f.name,f.category,f.geometry_type,f.geometry_json,f.properties_json,f.organization_id,f.incident_id,c.name collection_name,c.visibility,o.name organization_name,i.incident_number,i.name incident_name,i.is_restricted incident_restricted,i.organization_id incident_organization_id FROM operational_map_features f JOIN operational_map_collections c ON c.id=f.collection_id JOIN organizations o ON o.id=f.organization_id LEFT JOIN incidents i ON i.id=f.incident_id WHERE " . implode(' AND ', $where) . " ORDER BY c.name,f.name");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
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
                    'organization_id' => (int) $row['organization_id'],
                    'collection' => $row['collection_name'],
                    'incident_id' => $row['incident_id'] === null ? null : (int)$row['incident_id'],
                    'incident_number' => $row['incident_number'],
                    'incident_name' => $row['incident_name'],
                    'edit_url' => Auth::can('mapping.import') && AgencyScope::ownsOrganization((int)$row['organization_id'],'update') ? match($category){
                        'hydrant'=>Url::to('operational-map/hydrants/edit?id='.(int)$row['id']),
                        'road_closure'=>Url::to('operational-map/road-closures/edit?id='.(int)$row['id']),
                        default=>null,
                    } : null,
                ]),
            ];
        }
        return $features;
    }

    public static function incidents(?int $onlyId=null): array
    {
        [$scope,$scopeArgs]=AgencyScope::incidentSql('i');
        [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
        $statement = Database::connection()->prepare(
            "SELECT i.id,i.incident_number,i.name,i.address,i.location_description,i.latitude,i.longitude,
                    i.is_restricted,i.organization_id,i.opened_at,t.name type_name,s.name status_name,
                    s.color status_color,p.name priority_name,p.color priority_color,o.name organization_name,
                    pf.name fallback_facility_name,pf.map_visibility fallback_visibility,
                    pf.latitude fallback_latitude,pf.longitude fallback_longitude
             FROM incidents i
             JOIN incident_types t ON t.id=i.type_id
             JOIN incident_statuses s ON s.id=i.status_id
             JOIN incident_priorities p ON p.id=i.priority_id
             JOIN organizations o ON o.id=i.organization_id
             LEFT JOIN organization_facilities pf ON pf.organization_id=i.organization_id AND pf.is_primary=1
                  AND pf.is_active=1 AND pf.map_visibility<>'hidden'
                  AND pf.latitude IS NOT NULL AND pf.longitude IS NOT NULL
                  AND pf.id=(SELECT MIN(pf2.id) FROM organization_facilities pf2 WHERE pf2.organization_id=i.organization_id
                             AND pf2.is_primary=1 AND pf2.is_active=1 AND pf2.map_visibility<>'hidden'
                             AND pf2.latitude IS NOT NULL AND pf2.longitude IS NOT NULL)
             WHERE i.voided_at IS NULL AND $scope AND $restriction".($onlyId!==null?' AND i.id=?':'')."
               AND ((i.latitude IS NOT NULL AND i.longitude IS NOT NULL) OR pf.id IS NOT NULL)
             ORDER BY i.opened_at DESC,i.id DESC LIMIT 2000"
        );
        $statement->execute([...$scopeArgs,...$restrictionArgs,...($onlyId!==null?[$onlyId]:[])]);
        $rows=$statement->fetchAll();
        $incidents = [];
        $membershipIds = array_fill_keys(AgencyScope::organizationIds(), true);
        foreach ($rows as $row) {
            $incidentId = (int) $row['id'];
            $usesFallback = $row['latitude'] === null || $row['longitude'] === null;
            if ($usesFallback && $row['fallback_visibility'] === 'organization'
                && !Auth::isSystemAdmin() && !isset($membershipIds[(int) $row['organization_id']])) {
                continue;
            }
            $latitude = (float) ($usesFallback ? $row['fallback_latitude'] : $row['latitude']);
            $longitude = (float) ($usesFallback ? $row['fallback_longitude'] : $row['longitude']);
            if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
                continue;
            }
            $incidents[] = [
                'id' => $incidentId,
                'number' => $row['incident_number'],
                'name' => $row['name'],
                'display_label' => \App\Core\View::incidentLabel((string)$row['incident_number'],(string)$row['name'],(string)$row['opened_at']),
                'organization' => $row['organization_name'],
                'organization_id' => (int) $row['organization_id'],
                'type' => $row['type_name'],
                'status' => $row['status_name'],
                'status_color' => $row['status_color'],
                'priority' => $row['priority_name'],
                'priority_color' => $row['priority_color'],
                'address' => trim(implode(' · ', array_filter([$row['address'], $row['location_description']]))),
                'location_is_approximate' => $usesFallback,
                'fallback_facility_name' => $usesFallback ? (string) $row['fallback_facility_name'] : null,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'opened_at' => $row['opened_at'],
                'detail_url' => Url::to('incidents/view?id=' . $incidentId),
            ];
        }
        return $incidents;
    }

    public static function incidentMap(int $incidentId): array
    {
        if($incidentId<1||!AgencyScope::incidentCan($incidentId,'view'))throw new HttpException(404,'Incident map is unavailable.');
        $incidents=self::incidents($incidentId);if(!$incidents)throw new HttpException(404,'Incident map is unavailable.');
        $features=array_values(array_filter(self::features(),static fn(array $feature):bool=>(int)($feature['properties']['incident_id']??0)===$incidentId));
        $assessments=array_values(array_filter(self::damageAssessments(),static fn(array $assessment):bool=>(int)$assessment['incident_id']===$incidentId));
        $weather=self::weatherAtPoint((float)$incidents[0]['longitude'],(float)$incidents[0]['latitude']);
        $weatherFeatures=$weather['features'];
        return [
            'incident'=>$incidents[0],
            'features'=>self::renderFeatures($features),
            'damage_assessments'=>$assessments,
            'weather_alerts'=>$weatherFeatures,
            'weather_status'=>['available'=>(bool)$weather['available'],'sync_delayed'=>(bool)$weather['sync_delayed']],
            'settings'=>self::displaySettings(),
        ];
    }

    public static function displaySettings():array
    {
        $styles=['liberty'=>'Liberty','positron'=>'Positron','bright'=>'Bright','dark'=>'Dark','fiord'=>'Fiord'];
        $style=(string)Settings::get('mapping.openfreemap_style','liberty');if(!isset($styles[$style]))$style='liberty';
        return ['provider'=>'openfreemap','basemap_enabled'=>(string)Settings::get('mapping.basemap_enabled','1')==='1','openfreemap_style'=>$style,'style_url'=>'https://tiles.openfreemap.org/styles/'.$style,'styles'=>$styles,'max_zoom'=>min(22,max(1,(int)Settings::get('mapping.max_zoom','19'))),'default_latitude'=>(string)Settings::get('mapping.default_latitude',''),'default_longitude'=>(string)Settings::get('mapping.default_longitude',''),'default_zoom'=>min(22,max(1,(int)Settings::get('mapping.default_zoom','9')))];
    }

    public static function damageAssessments(): array
    {
        if (!Auth::can('damage_assessment.view')) {
            return [];
        }
        $pdo = Database::connection();
        $available = (int) $pdo->query(
            "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE()
             AND TABLE_NAME IN ('damage_assessments','damage_assessment_photos')"
        )->fetchColumn();
        if ($available !== 2) {
            return [];
        }
        $photoLifecycleReady = (int) $pdo->query(
            "SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
             AND TABLE_NAME='damage_assessment_photos' AND COLUMN_NAME='deleted_at'"
        )->fetchColumn();
        if ($photoLifecycleReady !== 1) {
            return [];
        }
        [$incidentScope,$incidentArgs]=AgencyScope::incidentSql('i');
        [$restrictionScope,$restrictionArgs]=AgencyScope::restrictionSql('i');
        $statement = $pdo->prepare(
            "SELECT d.id,d.assessment_uuid,d.incident_id,d.organization_id,d.status,d.assessment_type,d.severity,
                    d.verified_severity,d.address,d.location_description,d.latitude,d.longitude,d.gps_accuracy_meters,
                    d.location_source,d.updated_at,i.incident_number,i.name incident_name,i.is_restricted,
                    i.organization_id incident_organization_id,o.name organization_name,
                    (SELECT p.id FROM damage_assessment_photos p
                     WHERE p.assessment_id=d.id AND p.deleted_at IS NULL ORDER BY p.created_at,p.id LIMIT 1) photo_id
             FROM damage_assessments d JOIN incidents i ON i.id=d.incident_id
             JOIN organizations o ON o.id=d.organization_id
             WHERE d.deleted_at IS NULL AND i.voided_at IS NULL AND d.latitude IS NOT NULL AND d.longitude IS NOT NULL
               AND $incidentScope AND $restrictionScope
             ORDER BY d.updated_at DESC LIMIT 2000"
        );
        $statement->execute([...$incidentArgs,...$restrictionArgs]);
        $rows=$statement->fetchAll();
        $assessments = [];
        foreach ($rows as $row) {
            $incidentId = (int) $row['incident_id'];
            $latitude = (float) $row['latitude'];
            $longitude = (float) $row['longitude'];
            if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
                continue;
            }
            $severity = (string) ($row['verified_severity'] ?: $row['severity']);
            $assessments[] = [
                'id' => (int) $row['id'],
                'uuid' => $row['assessment_uuid'],
                'incident_id' => $incidentId,
                'incident_number' => $row['incident_number'],
                'incident_name' => $row['incident_name'],
                'incident_label' => \App\Core\View::incidentLabel((string)$row['incident_number'],(string)$row['incident_name']),
                'organization' => $row['organization_name'],
                'status' => $row['status'],
                'type' => $row['assessment_type'],
                'severity' => $severity,
                'address' => $row['address'],
                'location_description' => $row['location_description'],
                'latitude' => $latitude,
                'longitude' => $longitude,
                'accuracy' => $row['gps_accuracy_meters'] === null ? null : (float) $row['gps_accuracy_meters'],
                'location_source' => $row['location_source'],
                'updated_at' => $row['updated_at'],
                'color' => self::damageSeverityColor($severity),
                'detail_url' => Url::to('damage-assessments/form?id=' . (int) $row['id']),
                'photo_url' => $row['photo_id'] ? Url::to('damage-assessments/photo?id=' . (int) $row['photo_id']) : null,
            ];
        }
        return $assessments;
    }

    public static function weatherAlerts(): array
    {
        $result=['available'=>false,'stale'=>false,'sync_delayed'=>false,'features'=>[]];
        if(!Auth::can('weather_alerts.view')||!isset(ModuleRegistry::enabled()['weather-alerts']))return $result;
        $pdo=Database::connection();
        $column=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='weather_alerts' AND COLUMN_NAME='geometry_json'")->fetchColumn();
        if($column!==1)return $result;
        $result['available']=true;
        $last=(string)Settings::get('weather_alerts.last_success_at','');
        $interval=(int)($pdo->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);
        $result['sync_delayed']=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);
        $rows=$pdo->query("SELECT id,event_name,headline,area_description,severity,certainty,urgency,effective_at,onset_at,expires_at,ends_at,geometry_json FROM weather_alerts WHERE is_active=1 AND provider_status='Actual' AND geometry_json IS NOT NULL AND (COALESCE(ends_at,expires_at) IS NULL OR COALESCE(ends_at,expires_at)>NOW()) ORDER BY FIELD(severity,'Extreme','Severe','Moderate','Minor','Unknown'),COALESCE(onset_at,effective_at) DESC LIMIT 250")->fetchAll();
        foreach($rows as $row){
            try{$geometry=json_decode((string)$row['geometry_json'],true,64,JSON_THROW_ON_ERROR);self::validateWeatherGeometry($geometry);}catch(\Throwable){continue;}
            $severity=in_array($row['severity'],['Extreme','Severe','Moderate','Minor'],true)?$row['severity']:'Unknown';
            $result['features'][]=['type'=>'Feature','id'=>'weather-'.(int)$row['id'],'geometry'=>$geometry,'properties'=>[
                'alert_id'=>(int)$row['id'],'event_name'=>(string)$row['event_name'],'headline'=>(string)($row['headline']?:$row['area_description']),
                'area_description'=>(string)$row['area_description'],'severity'=>$severity,'certainty'=>(string)$row['certainty'],'urgency'=>(string)$row['urgency'],
                'effective_at'=>$row['effective_at'],'onset_at'=>$row['onset_at'],'expires_at'=>$row['ends_at']?:$row['expires_at'],
                'color'=>self::weatherSeverityColor($severity),'detail_url'=>Url::to('weather-alerts'),
            ]];
        }
        $result['stale']=$result['sync_delayed']&&!$result['features'];
        return $result;
    }

    public static function weatherAtPoint(float $longitude, float $latitude): array
    {
        $weather = self::weatherAlerts();
        $weather['features'] = array_values(array_filter($weather['features'],
            static fn(array $feature): bool => self::weatherGeometryContainsPoint($feature['geometry'] ?? [], $longitude, $latitude)));
        return $weather;
    }

    public static function ohgoTraffic(): array
    {
        $result=['available'=>false,'enabled'=>false,'stale'=>false,'sync_delayed'=>false,'last_success_at'=>'','features'=>[]];
        $pdo=Database::connection();
        $table=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='ohgo_provider_records'")->fetchColumn();
        if($table!==1)return $result;
        $result['available']=true;$result['enabled']=Settings::get('mapping.ohgo.enabled','0')==='1';
        $last=(string)Settings::get('mapping.ohgo.last_success_at','');$result['last_success_at']=$last;
        $interval=(int)($pdo->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='ohgo_traffic_poll'")->fetchColumn()?:300);
        $result['sync_delayed']=$last===''||time()-(int)strtotime($last)>max(900,$interval*3);
        $rows=$pdo->query("SELECT id,resource_type,provider_id,title,description,category,route_name,direction,road_status,geometry_json,start_at,end_at,provider_updated_at,last_seen_at,source_url FROM ohgo_provider_records WHERE is_active=1 AND (end_at IS NULL OR end_at>NOW()) ORDER BY resource_type,title LIMIT 1000")->fetchAll();
        foreach($rows as $row){
            try{$geometry=json_decode((string)$row['geometry_json'],true,64,JSON_THROW_ON_ERROR);self::validateOhgoGeometry($geometry);}catch(\Throwable){continue;}
            $resource=$row['resource_type']==='construction'?'construction':'incidents';
            $result['features'][]=['type'=>'Feature','id'=>'ohgo-'.(int)$row['id'],'geometry'=>$geometry,'properties'=>[
                'record_id'=>(int)$row['id'],'provider_id'=>(string)$row['provider_id'],'resource_type'=>$resource,'title'=>(string)$row['title'],
                'description'=>(string)$row['description'],'category'=>(string)$row['category'],'route_name'=>(string)$row['route_name'],
                'direction'=>(string)$row['direction'],'road_status'=>(string)$row['road_status'],'start_at'=>$row['start_at'],'end_at'=>$row['end_at'],
                'provider_updated_at'=>$row['provider_updated_at'],'last_seen_at'=>$row['last_seen_at'],'source_url'=>(string)$row['source_url'],
                'source_name'=>'Ohio Department of Transportation / OHGO','color'=>$resource==='construction'?'#fd7e14':'#dc3545',
            ]];
        }
        $result['stale']=$result['sync_delayed']&&!$result['features'];
        return $result;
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
            return \App\Core\SingleAgencyMode::organizations('id,name,type');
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

    public static function featureMetadataVisible(array $row): bool
    {
        return self::rowVisible($row, array_fill_keys(AgencyScope::organizationIds(), true));
    }

    private static function rowVisible(array $row, array $membershipIds): bool
    {
        if (!\App\Core\SingleAgencyMode::allowsOrganization((int)$row['organization_id'])) return false;
        if (\App\Core\SingleAgencyMode::enabled() && $row['incident_id'] !== null && !AgencyScope::incidentCan((int)$row['incident_id'], 'view')) return false;
        if (Auth::isSystemAdmin()) {
            return true;
        }
        if ($row['incident_id'] !== null) {
            return AgencyScope::incidentCan((int) $row['incident_id'], 'view')
                && (!$row['incident_restricted'] || AgencyScope::canViewRestricted((int) $row['incident_organization_id']));
        }
        return $row['visibility'] === 'authorized' || ($row['visibility'] === 'organization' && isset($membershipIds[(int) $row['organization_id']]));
    }

    private static function damageSeverityColor(string $severity): string
    {
        return match ($severity) {
            'destroyed' => '#6f1d1b',
            'major' => '#dc3545',
            'moderate' => '#fd7e14',
            'minor' => '#ffc107',
            'affected' => '#0dcaf0',
            'none' => '#198754',
            default => '#6c757d',
        };
    }

    private static function weatherSeverityColor(string $severity): string
    {
        return match($severity){'Extreme'=>'#7f1d1d','Severe'=>'#dc3545','Moderate'=>'#fd7e14','Minor'=>'#ffc107',default=>'#6c757d'};
    }

    private static function validateWeatherGeometry(mixed $geometry): void
    {
        if(!is_array($geometry)||!in_array($geometry['type']??null,['Polygon','MultiPolygon'],true)||!is_array($geometry['coordinates']??null))throw new \InvalidArgumentException('Invalid weather geometry.');
        self::validateCoordinates($geometry['coordinates'],0);
    }

    private static function weatherGeometryContainsPoint(array $geometry,float $longitude,float $latitude):bool
    {
        $type=$geometry['type']??'';$coordinates=$geometry['coordinates']??null;
        if(!is_array($coordinates))return false;
        if($type==='Polygon')return self::polygonContainsPoint($coordinates,$longitude,$latitude);
        if($type==='MultiPolygon'){
            foreach($coordinates as $polygon)if(is_array($polygon)&&self::polygonContainsPoint($polygon,$longitude,$latitude))return true;
        }
        return false;
    }

    private static function polygonContainsPoint(array $rings,float $longitude,float $latitude):bool
    {
        if(!$rings||!is_array($rings[0]??null)||!self::ringContainsPoint($rings[0],$longitude,$latitude))return false;
        foreach(array_slice($rings,1) as $hole)if(is_array($hole)&&self::ringContainsPoint($hole,$longitude,$latitude))return false;
        return true;
    }

    private static function ringContainsPoint(array $ring,float $longitude,float $latitude):bool
    {
        $inside=false;$count=count($ring);if($count<3)return false;
        for($i=0,$j=$count-1;$i<$count;$j=$i++){
            $a=$ring[$i]??null;$b=$ring[$j]??null;
            if(!is_array($a)||!is_array($b)||!is_numeric($a[0]??null)||!is_numeric($a[1]??null)||!is_numeric($b[0]??null)||!is_numeric($b[1]??null))continue;
            $xi=(float)$a[0];$yi=(float)$a[1];$xj=(float)$b[0];$yj=(float)$b[1];
            $crosses=(($yi>$latitude)!==($yj>$latitude))&&($longitude<($xj-$xi)*($latitude-$yi)/(($yj-$yi)?:PHP_FLOAT_EPSILON)+$xi);
            if($crosses)$inside=!$inside;
        }
        return $inside;
    }

    private static function validateOhgoGeometry(mixed $geometry): void
    {
        if(!is_array($geometry)||!in_array($geometry['type']??null,['Point','LineString','MultiLineString'],true)||!is_array($geometry['coordinates']??null))throw new \InvalidArgumentException('Invalid OHGO geometry.');
        self::validateCoordinates($geometry['coordinates'],0);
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
