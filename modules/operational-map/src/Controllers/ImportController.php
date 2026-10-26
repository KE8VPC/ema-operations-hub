<?php
declare(strict_types=1);

namespace Modules\OperationalMap\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use Modules\OperationalMap\MapUploadParser;
use Modules\OperationalMap\MapData;

final class ImportController
{
    public function index(): void
    {
        $organizations = MapData::manageableOrganizations();
        $incidents = MapData::manageableIncidents();
        $categories = MapData::categories();
        $visibilities = MapData::visibilities();
        $imports = $this->visibleImports($organizations);
        View::renderModule('operational-map', 'imports', compact('organizations', 'incidents', 'categories', 'visibilities', 'imports'));
    }

    public function stage(): void
    {
        Csrf::verify();
        $organizationId = (int) Request::input('organization_id');
        $incidentId = (int) Request::input('incident_id') ?: null;
        MapData::requireImportScope($organizationId, $incidentId);
        $category = MapData::validateCategory(trim((string) Request::input('category', 'other')));
        $visibility = MapData::validateVisibility(trim((string) Request::input('visibility', 'organization')), $incidentId);
        $destination = trim((string) Request::input('destination_type', 'feature_layer'));
        if (!in_array($destination, ['feature_layer', 'facilities'], true)) {
            throw new HttpException(422, 'Choose a supported import destination.');
        }
        if ($destination === 'facilities') {
            if ($incidentId !== null) {
                throw new HttpException(422, 'Organization facilities cannot be attached directly to an incident.');
            }
            if ($visibility === 'incident') {
                throw new HttpException(422, 'Choose organization or authorized visibility for facilities.');
            }
            $category = 'facility';
        }

        $upload = $_FILES['map_file'] ?? null;
        if (!is_array($upload) || (int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            throw new HttpException(422, $this->uploadError((int) ($upload['error'] ?? UPLOAD_ERR_NO_FILE)));
        }
        $temporaryPath = (string) ($upload['tmp_name'] ?? '');
        $sourceName = basename(str_replace('\\', '/', trim((string) ($upload['name'] ?? 'map.kml'))));
        $format = strtolower(pathinfo($sourceName, PATHINFO_EXTENSION));
        if ($sourceName === '' || !in_array($format, ['kml', 'kmz', 'geojson', 'json'], true)) {
            throw new HttpException(422, 'Choose a .kml, .kmz, .geojson, or .json file.');
        }
        if (!is_uploaded_file($temporaryPath)) {
            throw new HttpException(422, 'The map upload could not be verified.');
        }
        $hash = hash_file('sha256', $temporaryPath);
        if (!is_string($hash)) {
            throw new HttpException(422, 'The map upload could not be verified.');
        }
        $pdo = Database::connection();
        $duplicate = $pdo->prepare("SELECT import_uuid,status FROM operational_map_imports WHERE organization_id=? AND source_sha256=? AND destination_type=? AND incident_id <=> ? AND status IN('staged','imported') ORDER BY id DESC LIMIT 1");
        $duplicate->execute([$organizationId, $hash, $destination, $incidentId]);
        if ($existing = $duplicate->fetch()) {
            throw new HttpException(409, 'This exact map file was already ' . ($existing['status'] === 'imported' ? 'imported' : 'staged for review') . '.');
        }

        $parsed = (new MapUploadParser())->parse($temporaryPath, $format);
        if ($destination === 'facilities') {
            $valid = 0;
            $errors = 0;
            foreach ($parsed['rows'] as &$row) {
                if ($row['error'] === null && $row['geometry_type'] !== 'Point') {
                    $row['geometry_type'] = null;
                    $row['geometry'] = null;
                    $row['error'] = 'Only Point placemarks can be imported as organization facilities.';
                }
                $row['error'] === null ? $valid++ : $errors++;
            }
            unset($row);
            $parsed['feature_count'] = $valid;
            $parsed['error_count'] = $errors;
        }
        $userId = (int) Auth::user()['id'];
        $uuid = MapData::uuid();
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('INSERT INTO operational_map_imports(import_uuid,organization_id,incident_id,source_name,source_format,source_sha256,document_name,default_category,destination_type,visibility,status,feature_count,error_count,created_by,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,\'staged\',?,?,?,NOW())');
            $statement->execute([$uuid, $organizationId, $incidentId, $this->truncate($sourceName, 255), $format, $hash, $parsed['document_name'], $category, $destination, $visibility, $parsed['feature_count'], $parsed['error_count'], $userId]);
            $importId = (int) $pdo->lastInsertId();
            $rowStatement = $pdo->prepare('INSERT INTO operational_map_import_rows(import_id,source_row_number,name,folder_path,geometry_type,geometry_json,properties_json,status,error_message,created_at) VALUES(?,?,?,?,?,?,?,?,?,NOW())');
            foreach ($parsed['rows'] as $row) {
                $rowStatement->execute([
                    $importId, $row['source_row_number'], $row['name'], $row['folder_path'], $row['geometry_type'],
                    $row['geometry'] === null ? null : json_encode($row['geometry'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    json_encode($row['properties'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                    $row['error'] === null ? 'pending' : 'error', $row['error'],
                ]);
            }
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('mapping.import_staged', 'operational_map_import', $importId, ['import_uuid' => $uuid, 'organization_id' => $organizationId, 'incident_id' => $incidentId, 'destination_type' => $destination, 'feature_count' => $parsed['feature_count'], 'error_count' => $parsed['error_count'], 'source_sha256' => $hash]);
        Session::flash('success', strtoupper($format) . ' staged. Review the parsed features before importing them.');
        Url::redirect('operational-map/imports/review?id=' . $importId);
    }

    public function review(): void
    {
        $import = $this->importRecord((int) Request::input('id'));
        MapData::requireImportRecord($import);
        $statement = Database::connection()->prepare('SELECT * FROM operational_map_import_rows WHERE import_id=? ORDER BY source_row_number');
        $statement->execute([$import['id']]);
        $rows = $statement->fetchAll();
        $categories = MapData::categories();
        $visibilities = MapData::visibilities();
        $organizations = MapData::manageableOrganizations();
        $labelFields = $this->labelFields($rows);
        View::renderModule('operational-map', 'import-review', compact('import', 'rows', 'categories', 'visibilities', 'organizations', 'labelFields'));
    }

    public function commit(): void
    {
        Csrf::verify();
        $importId = (int) Request::input('import_id');
        $selected = Request::input('rows', []);
        $selectedIds = array_values(array_unique(array_filter(array_map('intval', is_array($selected) ? $selected : []), static fn (int $id): bool => $id > 0)));
        if (!$selectedIds) {
            throw new HttpException(422, 'Select at least one valid feature to import.');
        }
        $name = trim((string) Request::input('collection_name'));
        $description = trim((string) Request::input('description'));

        $pdo = Database::connection();
        $userId = (int) Auth::user()['id'];
        $inserted = 0;
        $collectionId = null;
        $pdo->beginTransaction();
        try {
            $statement = $pdo->prepare('SELECT * FROM operational_map_imports WHERE id=? FOR UPDATE');
            $statement->execute([$importId]);
            $import = $statement->fetch();
            if (!$import) {
                throw new HttpException(404, 'Map import not found.');
            }
            MapData::requireImportRecord($import);
            if ($import['status'] !== 'staged') {
                throw new HttpException(409, 'This map import has already been completed.');
            }
            if ($import['destination_type'] === 'feature_layer' && ($name === '' || $this->length($name) > 190)) {
                throw new HttpException(422, 'Enter a layer name no longer than 190 characters.');
            }
            if ($this->length($description) > 1000) {
                throw new HttpException(422, 'The layer description cannot exceed 1,000 characters.');
            }
            $category = MapData::validateCategory(trim((string) Request::input('category', $import['default_category'])));
            $visibility = MapData::validateVisibility(trim((string) Request::input('visibility', $import['visibility'])), $import['incident_id'] === null ? null : (int) $import['incident_id']);

            $reviewLabels=(array)Request::input('row_labels',[]);$reviewDetails=(array)Request::input('row_details',[]);$reviewCustomFields=(array)Request::input('row_custom_fields',[]);

            $rowStatement = $pdo->prepare('SELECT * FROM operational_map_import_rows WHERE import_id=? ORDER BY source_row_number FOR UPDATE');
            $rowStatement->execute([$importId]);
            $rows = $rowStatement->fetchAll();
            $labelFields = $this->labelFields($rows);
            $primaryLabelField = trim((string) Request::input('primary_label_field', '__source_name'));
            $secondaryLabelField = trim((string) Request::input('secondary_label_field'));
            if (!in_array($primaryLabelField, $labelFields, true)) {
                throw new HttpException(422, 'Choose a primary label source from the imported fields.');
            }
            if ($secondaryLabelField !== '' && !in_array($secondaryLabelField, $labelFields, true)) {
                throw new HttpException(422, 'Choose a secondary label source from the imported fields.');
            }
            if ($secondaryLabelField !== '' && $secondaryLabelField === $primaryLabelField) {
                throw new HttpException(422, 'Choose a different secondary label source or leave it blank.');
            }
            $validSelected = array_values(array_filter($rows, static fn (array $row): bool => in_array((int) $row['id'], $selectedIds, true) && $row['status'] === 'pending' && $row['geometry_json'] !== null));
            if (!$validSelected) {
                throw new HttpException(422, 'None of the selected rows are valid pending features.');
            }

            if ($import['destination_type'] === 'facilities') {
                $inserted = $this->importFacilities($validSelected, $visibility, $userId);
            } else {
                $collectionUuid = MapData::uuid();
                $collection = $pdo->prepare('INSERT INTO operational_map_collections(collection_uuid,organization_id,incident_id,source_import_id,name,category,visibility,description,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,1,?,?,NOW(),NOW())');
                $collection->execute([$collectionUuid, $import['organization_id'], $import['incident_id'], $importId, $name, $category, $visibility, $description === '' ? null : $description, $userId, $userId]);
                $collectionId = (int) $pdo->lastInsertId();
                $featureStatement = $pdo->prepare('INSERT INTO operational_map_features(feature_uuid,collection_id,organization_id,incident_id,name,category,geometry_type,geometry_json,properties_json,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,1,?,?,NOW(),NOW())');
                $rowImported = $pdo->prepare("UPDATE operational_map_import_rows SET status='imported',feature_id=? WHERE id=?");
                foreach ($validSelected as $row) {
                    $geometry = json_decode((string) $row['geometry_json'], true, 512, JSON_THROW_ON_ERROR);
                    MapData::validateGeometry($geometry);
                    $reviewLabel=trim((string)($reviewLabels[(string)$row['id']]??$reviewLabels[(int)$row['id']]??''));$reviewDetail=trim((string)($reviewDetails[(string)$row['id']]??$reviewDetails[(int)$row['id']]??''));if(mb_strlen($reviewLabel)>190||mb_strlen($reviewDetail)>190)throw new HttpException(422,'Reviewer-supplied map labels and details must be 190 characters or fewer.');$customFields=$this->reviewerFields($reviewCustomFields[(string)$row['id']]??$reviewCustomFields[(int)$row['id']]??[]);$properties=json_decode((string)$row['properties_json'],true,64,JSON_THROW_ON_ERROR);if(!is_array($properties))$properties=[];$selectedLabel=$this->labelValue($row,$primaryLabelField);$selectedDetail=$secondaryLabelField!==''?$this->labelValue($row,$secondaryLabelField):'';$properties['ema_import_source_name']=(string)$row['name'];$properties['ema_import_primary_label_field']=$primaryLabelField;$properties['ema_import_secondary_label_field']=$secondaryLabelField?:null;if($reviewLabel!=='')$properties['ema_reviewer_label']=$reviewLabel;if($reviewDetail!=='')$properties['ema_reviewer_detail']=$reviewDetail;if($customFields)$properties['ema_reviewer_fields']=$customFields;if($selectedDetail!=='')$properties['ema_import_secondary_label']=$selectedDetail;$featureName=$reviewLabel!==''?$reviewLabel:($selectedLabel!==''?$selectedLabel:(string)$row['name']);
                    $featureStatement->execute([MapData::uuid(), $collectionId, $import['organization_id'], $import['incident_id'], $featureName, $category, $row['geometry_type'], $row['geometry_json'], json_encode($properties,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR), $userId, $userId]);
                    $featureId = (int) $pdo->lastInsertId();
                    $rowImported->execute([$featureId, $row['id']]);
                    $inserted++;
                }
            }
            $placeholders = implode(',', array_fill(0, count($selectedIds), '?'));
            $skip = $pdo->prepare("UPDATE operational_map_import_rows SET status='skipped' WHERE import_id=? AND status='pending' AND id NOT IN ($placeholders)");
            $skip->execute(array_merge([$importId], $selectedIds));
            $pdo->prepare("UPDATE operational_map_imports SET status='imported',feature_count=?,imported_by=?,imported_at=NOW() WHERE id=?")->execute([$inserted, $userId, $importId]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('mapping.import_completed', 'operational_map_import', $importId, ['destination_type' => $import['destination_type'], 'collection_id' => $collectionId, 'feature_count' => $inserted]);
        $label = $import['destination_type'] === 'facilities' ? 'organization facilit' . ($inserted === 1 ? 'y' : 'ies') : 'map feature' . ($inserted === 1 ? '' : 's');
        Session::flash('success', $inserted . ' ' . $label . ' imported.');
        Url::redirect('operational-map');
    }

    private function importRecord(int $id): array
    {
        if ($id < 1) {
            throw new HttpException(404, 'Map import not found.');
        }
        $statement = Database::connection()->prepare('SELECT mi.*,o.name organization_name,i.incident_number,i.name incident_name FROM operational_map_imports mi JOIN organizations o ON o.id=mi.organization_id LEFT JOIN incidents i ON i.id=mi.incident_id WHERE mi.id=?');
        $statement->execute([$id]);
        $import = $statement->fetch();
        if (!$import) {
            throw new HttpException(404, 'Map import not found.');
        }
        return $import;
    }

    private function visibleImports(array $organizations): array
    {
        $ids = array_map(static fn (array $organization): int => (int) $organization['id'], $organizations);
        if (!$ids) {
            return [];
        }
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $statement = Database::connection()->prepare("SELECT mi.*,o.name organization_name,i.incident_number,i.organization_id incident_organization_id,i.is_restricted incident_restricted FROM operational_map_imports mi JOIN organizations o ON o.id=mi.organization_id LEFT JOIN incidents i ON i.id=mi.incident_id WHERE mi.organization_id IN ($placeholders) ORDER BY mi.created_at DESC,mi.id DESC LIMIT 50");
        $statement->execute($ids);
        return array_values(array_filter($statement->fetchAll(), static fn (array $import): bool => $import['incident_id'] === null || \App\Core\AgencyScope::incidentCan((int) $import['incident_id'], 'manager') && (!$import['incident_restricted'] || \App\Core\AgencyScope::canViewRestricted((int) $import['incident_organization_id']))));
    }

    private function uploadError(int $error): string
    {
        return match ($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The KML file is larger than the upload limit.',
            UPLOAD_ERR_PARTIAL => 'The KML file upload was incomplete.',
            UPLOAD_ERR_NO_FILE => 'Choose a KML file to upload.',
            default => 'The KML file could not be uploaded.',
        };
    }

    private function importFacilities(array $rows, string $visibility, int $userId): int
    {
        if (!in_array($visibility, ['organization', 'authorized'], true)) {
            throw new HttpException(422, 'Choose organization or authorized visibility for facilities.');
        }
        $organizations = Request::input('row_organizations', []);
        $rowTypes = Request::input('row_types', []);
        $types = ['station', 'fire_station', 'ems_station', 'combined_station', 'eoc', 'office', 'point_of_interest'];
        if (!is_array($organizations) || !is_array($rowTypes)) {
            throw new HttpException(422, 'Choose an owning organization and type for every selected facility.');
        }
        $pdo = Database::connection();
        $duplicate = $pdo->prepare('SELECT id,name FROM organization_facilities WHERE organization_id=? AND is_active=1 AND (LOWER(name)=LOWER(?) OR (latitude BETWEEN ? AND ? AND longitude BETWEEN ? AND ?)) LIMIT 1');
        $insert = $pdo->prepare('INSERT INTO organization_facilities(organization_id,name,facility_type,latitude,longitude,is_primary,map_visibility,is_active,notes,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,0,?,1,?,?,?,NOW(),NOW())');
        $rowImported = $pdo->prepare("UPDATE operational_map_import_rows SET status='imported',facility_id=? WHERE id=?");
        $inserted = 0;
        foreach ($rows as $row) {
            $organizationId = (int) ($organizations[(string) $row['id']] ?? $organizations[(int) $row['id']] ?? 0);
            if ($organizationId !== \App\Core\SingleAgencyMode::organizationId()) throw new HttpException(403, 'Facilities belong to the configured agency.');
            $facilityType = trim((string) ($rowTypes[(string) $row['id']] ?? $rowTypes[(int) $row['id']] ?? ''));
            if (!in_array($facilityType, $types, true)) {
                throw new HttpException(422, 'Choose a supported facility type for every selected facility.');
            }
            MapData::requireImportScope($organizationId, null);
            $geometry = json_decode((string) $row['geometry_json'], true, 512, JSON_THROW_ON_ERROR);
            MapData::validateGeometry($geometry);
            if ($geometry['type'] !== 'Point') {
                throw new HttpException(422, 'Only point placemarks can be imported as facilities.');
            }
            $longitude = (float) $geometry['coordinates'][0];
            $latitude = (float) $geometry['coordinates'][1];
            $duplicate->execute([$organizationId, $row['name'], $latitude - 0.00001, $latitude + 0.00001, $longitude - 0.00001, $longitude + 0.00001]);
            if ($existing = $duplicate->fetch()) {
                throw new HttpException(409, 'A matching facility already exists for ' . $row['name'] . '. Remove that row from the import or update the existing facility.');
            }
            $notes = $row['folder_path'] ? 'Imported from KML folder: ' . $row['folder_path'] : 'Imported from reviewed KML.';
            $insert->execute([$organizationId, $row['name'], $facilityType, $latitude, $longitude, $visibility, $notes, $userId, $userId]);
            $facilityId = (int) $pdo->lastInsertId();
            $rowImported->execute([$facilityId, $row['id']]);
            $inserted++;
        }
        return $inserted;
    }

    private function truncate(string $value, int $length): string
    {
        return function_exists('mb_substr') ? mb_substr($value, 0, $length) : substr($value, 0, $length);
    }

    private function length(string $value): int
    {
        return function_exists('mb_strlen') ? mb_strlen($value) : strlen($value);
    }

    /** Validate up to two additional field/value pairs supplied during review. */
    private function reviewerFields(mixed $submitted): array
    {
        if (!is_array($submitted)) return [];
        $fields = [];
        foreach (array_slice($submitted, 0, 2) as $entry) {
            if (!is_array($entry)) continue;
            $key = trim((string) ($entry['key'] ?? ''));
            $value = trim((string) ($entry['value'] ?? ''));
            if ($key === '' && $value === '') continue;
            if ($key === '' || $value === '') throw new HttpException(422, 'Enter both a field name and value for each reviewer-supplied map value.');
            if ($this->length($key) > 60 || !preg_match('/^[A-Za-z0-9][A-Za-z0-9 _.-]*$/', $key) || $this->length($value) > 500) throw new HttpException(422, 'Reviewer-supplied field names may use letters, numbers, spaces, dots, dashes, or underscores and values must be 500 characters or fewer.');
            $fields[$key] = $value;
        }
        return $fields;
    }

    /** Return the available scalar source fields plus the KML placemark name. */
    private function labelFields(array $rows): array
    {
        $fields = ['__source_name'];
        foreach ($rows as $row) {
            try {
                $properties = json_decode((string) ($row['properties_json'] ?? ''), true, 64, JSON_THROW_ON_ERROR);
            } catch (\Throwable) {
                $properties = [];
            }
            if (!is_array($properties)) continue;
            foreach ($properties as $key => $value) {
                if (is_string($key) && $key !== '' && is_scalar($value)) $fields[] = $key;
            }
        }
        $fields = array_values(array_unique($fields));
        sort($fields, SORT_NATURAL | SORT_FLAG_CASE);
        if (($key = array_search('__source_name', $fields, true)) !== false) {
            unset($fields[$key]);
            array_unshift($fields, '__source_name');
        }
        return $fields;
    }

    private function labelValue(array $row, string $field): string
    {
        if ($field === '__source_name') return $this->truncate(trim((string) ($row['name'] ?? '')), 190);
        try {
            $properties = json_decode((string) ($row['properties_json'] ?? ''), true, 64, JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            return '';
        }
        $value = is_array($properties) ? ($properties[$field] ?? null) : null;
        return is_scalar($value) ? $this->truncate(trim((string) $value), 190) : '';
    }
}
