<?php
declare(strict_types=1);

namespace Modules\DamageAssessment\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;

final class FieldController
{
    private const DEVICE_HARD_MAX_HOURS = 168;

    public function app(): void
    {
        $context=\App\Core\FieldBrowserContext::current();
        if(!$context['scope'])throw new HttpException(409,'Choose an agency workspace before opening offline field assessment.');
        header('Cache-Control: private, no-store');
        header('X-OPSHUB-Field-Scope: '.$context['scope']);
        $pdo = Database::connection();
        [$scope, $args] = AgencyScope::incidentSql('i');
        $stmt = $pdo->prepare(
            "SELECT i.id, i.incident_number, i.name, o.name organization_name
             FROM incidents i JOIN organizations o ON o.id=i.organization_id
             WHERE i.voided_at IS NULL AND $scope ORDER BY i.opened_at DESC LIMIT 100"
        );
        $stmt->execute($args);
        $incidents = array_values(array_filter(
            $stmt->fetchAll(),
            fn (array $incident): bool => AgencyScope::incidentCan((int) $incident['id'], 'manager')
        ));
        $stmt = $pdo->prepare(
            "SELECT device_uuid, label, offline_authorized_until
             FROM field_devices
             WHERE user_id=? AND organization_id=? AND status='active' AND revoked_at IS NULL AND offline_authorized_until>NOW()
             ORDER BY label"
        );
        $stmt->execute([Auth::user()['id'], (int) (Auth::user()['organization_id'] ?? 0)]);
        $devices = $stmt->fetchAll();
        View::renderModule('damage-assessment', 'field', compact('incidents', 'devices'));
    }

    public function context(): void
    {
        Auth::requirePermission('damage_assessment.create');Csrf::verify();
        $context=\App\Core\FieldBrowserContext::current();
        if(!$context['scope'])throw new HttpException(409,'Choose an agency workspace first.');
        $q=Database::connection()->prepare("SELECT device_uuid FROM field_devices WHERE user_id=? AND organization_id=? AND status='active' AND revoked_at IS NULL AND offline_authorized_until>NOW() ORDER BY device_uuid LIMIT 500");
        $q->execute([$context['user_id'],$context['organization_id']]);
        header('Content-Type: application/json');header('Cache-Control: private, no-store');
        echo json_encode(['scope'=>$context['scope'],'stamp'=>$context['stamp'],'user_id'=>$context['user_id'],'organization_id'=>$context['organization_id'],'devices'=>$q->fetchAll(\PDO::FETCH_COLUMN)],JSON_THROW_ON_ERROR);
    }

    public function sync(): void
    {
        header('Content-Type: application/json');
        try {
            Csrf::verify();
            $serialized = Request::input('payload', '');
            if (!is_string($serialized)) throw new HttpException(422, 'Invalid field payload.');
            // Photos travel separately in multipart uploads, not inside this JSON.
            if (strlen($serialized) > 1048576) throw new HttpException(413, 'The field record exceeds the 1 MiB synchronization limit. Photos must be uploaded separately.');
            try { $payload = json_decode($serialized, true, 64, JSON_THROW_ON_ERROR); }
            catch (\JsonException) { throw new HttpException(422, 'Invalid field payload.'); }
            if (!is_array($payload)) {
                throw new HttpException(422, 'Invalid field payload.');
            }
            $result = $this->process($payload, $_FILES['photos'] ?? null);
            http_response_code($result['status'] === 'conflict' ? 409 : 200);
            echo json_encode($result, JSON_UNESCAPED_SLASHES);
        } catch (HttpException $exception) {
            http_response_code($exception->status);
            echo json_encode(['status' => 'error', 'message' => $exception->getMessage()]);
        } catch (\Throwable $exception) {
            \App\Core\ErrorHandler::log($exception, 'module-damage-assessment');
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'The field record could not be synchronized.']);
        }
    }

    private function process(array $payload, ?array $photos): array
    {
        foreach (['assessment_uuid', 'device_uuid', 'idempotency_key', 'incident_id', 'record_version', 'client_created_at', 'client_updated_at'] as $key) {
            if (empty($payload[$key])) {
                throw new HttpException(422, 'The field payload is incomplete.');
            }
        }
        if (!preg_match('/^[a-f0-9-]{36}$/i', (string) $payload['assessment_uuid'])
            || !preg_match('/^[a-f0-9-]{36}$/i', (string) $payload['device_uuid'])
            || !preg_match('/^[a-f0-9]{64}$/i', (string) $payload['idempotency_key'])) {
            throw new HttpException(422, 'Field identifiers are invalid.');
        }

        $pdo = Database::connection();
        $organizationId = (int) (Auth::user()['organization_id'] ?? 0);
        if ($organizationId <= 0) throw new HttpException(409, 'Choose an agency workspace before synchronizing field records.');
        if((isset($payload['owner_user_id'])||isset($payload['owner_organization_id']))&&((int)($payload['owner_user_id']??0)!==(int)Auth::user()['id']||(int)($payload['owner_organization_id']??0)!==$organizationId))throw new HttpException(403,'This offline draft belongs to a different account or agency. Reopen its original workspace.');
        $stmt = $pdo->prepare(
            "SELECT * FROM field_devices
             WHERE device_uuid=? AND user_id=? AND organization_id=? AND status='active' AND revoked_at IS NULL
               AND offline_authorized_until>NOW()"
        );
        $stmt->execute([$payload['device_uuid'], Auth::user()['id'], $organizationId]);
        $device = $stmt->fetch();
        if (!$device) {
            throw new HttpException(403, 'This field device is not enrolled or its offline authorization expired. Reconnect and ask an administrator to renew it.');
        }

        $incidentId = (int) $payload['incident_id'];
        if (!AgencyScope::incidentCan($incidentId, 'manager')) {
            throw new HttpException(403, 'This device no longer has permission to submit to the selected incident.');
        }

        $stmt = $pdo->prepare('SELECT * FROM damage_assessments WHERE assessment_uuid=? FOR UPDATE');
        $pdo->beginTransaction();
        try {
            $stmt->execute([$payload['assessment_uuid']]);
            $existing = $stmt->fetch();
            // A client incident ID cannot authorize an assessment belonging to another incident.
            if ($existing && ((int) $existing['incident_id'] !== $incidentId
                || !AgencyScope::incidentCan((int) $existing['incident_id'], 'manager'))) {
                throw new HttpException(403, 'This device no longer has permission to update this assessment.');
            }
            $receiptQuery = $pdo->prepare('SELECT device_id,user_id,assessment_uuid,response_json FROM damage_sync_receipts WHERE idempotency_key=?');
            $receiptQuery->execute([$payload['idempotency_key']]);
            if ($receipt = $receiptQuery->fetch()) {
                if ((int) $receipt['device_id'] !== (int) $device['id'] || (int) $receipt['user_id'] !== (int) Auth::user()['id']
                    || $receipt['assessment_uuid'] !== $payload['assessment_uuid']) {
                    throw new HttpException(409, 'This synchronization key belongs to a different field submission.');
                }
                $pdo->commit();
                return json_decode($receipt['response_json'], true);
            }
            if ($existing && $existing['deleted_at'] !== null) {
                throw new HttpException(409, 'This assessment was deleted on the server. Restore it before synchronizing this field copy.');
            }
            if ($existing && (int) $existing['record_version'] !== (int) $payload['record_version']) {
                $pdo->prepare(
                    'INSERT INTO damage_assessment_conflicts(
                        assessment_id, device_id, server_version, client_version, client_payload, created_at
                     ) VALUES(?,?,?,?,?,NOW())'
                )->execute([
                    $existing['id'],
                    $device['id'],
                    $existing['record_version'],
                    $payload['record_version'],
                    json_encode($payload, JSON_UNESCAPED_SLASHES),
                ]);
                $result = [
                    'status' => 'conflict',
                    'message' => 'The server record changed while this device was offline. Both versions were preserved for review.',
                    'assessment_uuid' => $payload['assessment_uuid'],
                    'server_version' => (int) $existing['record_version'],
                ];
                $this->receipt($payload, $device, $result);
                $pdo->commit();
                return $result;
            }

            $values = $this->values($payload);
            $userId = (int) Auth::user()['id'];
            if ($existing) {
                $pdo->prepare(
                    "UPDATE damage_assessments SET status=?, assessment_type=?, severity=?, address=?,
                        location_description=?, latitude=?, longitude=?, gps_accuracy_meters=?, property_use=?,
                        occupancy_status=?, access_status=?, immediate_hazards=?, utility_conditions=?, affected_units=?,
                        affected_people=?, needs_referrals=?, field_notes=?, client_updated_at=?, device_id=?,
                        record_version=record_version+1, submitted_at=IF(?='submitted',NOW(),submitted_at),
                        updated_by=?, updated_at=NOW()
                     WHERE id=? AND deleted_at IS NULL"
                )->execute([
                    ...$values,
                    $payload['client_updated_at'],
                    $device['id'],
                    $values[0],
                    $userId,
                    $existing['id'],
                ]);
                $id = (int) $existing['id'];
                $version = (int) $existing['record_version'] + 1;
            } else {
                $pdo->prepare(
                    "INSERT INTO damage_assessments(
                        assessment_uuid, incident_id, organization_id, device_id, status, assessment_type, severity,
                        address, location_description, latitude, longitude, gps_accuracy_meters, property_use,
                        occupancy_status, access_status, immediate_hazards, utility_conditions, affected_units,
                        affected_people, needs_referrals, field_notes, client_created_at, client_updated_at,
                        record_version, submitted_at, created_by, updated_by, created_at, updated_at
                     ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,IF(?='submitted',NOW(),NULL),?,?,NOW(),NOW())"
                )->execute([
                    $payload['assessment_uuid'],
                    $incidentId,
                    $device['organization_id'],
                    $device['id'],
                    ...$values,
                    $payload['client_created_at'],
                    $payload['client_updated_at'],
                    $values[0],
                    $userId,
                    $userId,
                ]);
                $id = (int) $pdo->lastInsertId();
                $version = 1;
            }

            [$locationSource,$locationCapturedAt]=$this->locationMetadata($payload,$values[5],$values[6]);
            $pdo->prepare('UPDATE damage_assessments SET location_source=?,location_captured_at=? WHERE id=?')->execute([$locationSource,$locationCapturedAt,$id]);

            if ($photos) {
                $this->storePhotos($id, $photos, is_array($payload['photo_metadata'] ?? null) ? $payload['photo_metadata'] : []);
            }
            $result = [
                'status' => 'synced',
                'message' => 'Assessment synchronized.',
                'assessment_uuid' => $payload['assessment_uuid'],
                'server_id' => $id,
                'server_version' => $version,
            ];
            $this->receipt($payload, $device, $result);
            $pdo->prepare('UPDATE field_devices SET last_seen_at=NOW(), updated_at=NOW() WHERE id=?')->execute([$device['id']]);
            $pdo->commit();
            Audit::log('damage_assessment.field_synced', 'damage_assessment', $id, ['device_id' => $device['id'], 'version' => $version]);
            return $result;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }

    private function values(array $payload): array
    {
        $status = in_array($payload['status'] ?? 'draft', ['draft', 'submitted'], true) ? $payload['status'] : 'draft';
        $type = in_array($payload['assessment_type'] ?? 'structure', ['structure', 'infrastructure', 'roadway', 'utility', 'agriculture', 'debris', 'other'], true)
            ? $payload['assessment_type'] : 'other';
        $severity = in_array($payload['severity'] ?? 'undetermined', ['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'], true)
            ? $payload['severity'] : 'undetermined';
        $get = fn (string $key, int $max): ?string => mb_substr(trim((string) ($payload[$key] ?? '')), 0, $max) ?: null;
        $number = function (string $key, float $min, float $max, int $scale) use ($payload): ?string {
            $value = $payload[$key] ?? null;
            if ($value === null || $value === '') {
                return null;
            }
            if (!is_numeric($value) || (float) $value < $min || (float) $value > $max) {
                throw new HttpException(422, 'A field coordinate or count is invalid.');
            }
            return number_format((float) $value, $scale, '.', '');
        };
        $latitude = $number('latitude', -90, 90, 7);
        $longitude = $number('longitude', -180, 180, 7);
        if (($latitude === null) !== ($longitude === null)) {
            throw new HttpException(422, 'Both coordinates are required together.');
        }
        return [
            $status,
            $type,
            $severity,
            $get('address', 255),
            $get('location_description', 255),
            $latitude,
            $longitude,
            $number('gps_accuracy_meters', 0, 100000, 2),
            $get('property_use', 100),
            $get('occupancy_status', 60),
            $get('access_status', 60),
            $get('immediate_hazards', 5000),
            $get('utility_conditions', 5000),
            isset($payload['affected_units']) && $payload['affected_units'] !== '' ? max(0, min(1000000, (int) $payload['affected_units'])) : null,
            isset($payload['affected_people']) && $payload['affected_people'] !== '' ? max(0, min(1000000, (int) $payload['affected_people'])) : null,
            $get('needs_referrals', 5000),
            $get('field_notes', 20000),
        ];
    }

    private function receipt(array $payload, array $device, array $result): void
    {
        Database::connection()->prepare(
            'INSERT INTO damage_sync_receipts(
                idempotency_key, device_id, user_id, assessment_uuid, response_json, received_at
             ) VALUES(?,?,?,?,?,NOW())'
        )->execute([
            $payload['idempotency_key'],
            $device['id'],
            Auth::user()['id'],
            $payload['assessment_uuid'],
            json_encode($result, JSON_UNESCAPED_SLASHES),
        ]);
    }

    private function storePhotos(int $assessmentId, array $files, array $photoMetadata): void
    {
        foreach ((array) $files['name'] as $index => $name) {
            if (($files['error'][$index] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$index])) {
                throw new HttpException(422, 'An offline photo did not upload completely.');
            }
            $size = filesize($files['tmp_name'][$index]);
            if (!$size || $size > 10485760) {
                throw new HttpException(422, 'Each field photo must be 10 MB or smaller.');
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($files['tmp_name'][$index]);
            if (!in_array($mime, ['image/jpeg', 'image/png'], true) || @getimagesize($files['tmp_name'][$index]) === false) {
                throw new HttpException(422, 'A field photo is not a valid JPEG or PNG.');
            }
            $hash = hash_file('sha256', $files['tmp_name'][$index]);
            $duplicate = Database::connection()->prepare(
                'SELECT id FROM damage_assessment_photos WHERE assessment_id=? AND sha256=? AND deleted_at IS NULL ORDER BY id LIMIT 1'
            );
            $duplicate->execute([$assessmentId, $hash]);
            $duplicateOf = $duplicate->fetchColumn();
            $duplicateReason = $duplicateOf ? 'Retained automatically from an idempotent offline field synchronization; review required.' : null;
            $extension = $mime === 'image/png' ? 'png' : 'jpg';
            $stored = date('Y/m') . '/damage-' . bin2hex(random_bytes(24)) . '.' . $extension;
            $destination = ROOT_PATH . '/storage/uploads/' . $stored;
            if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0750, true)) {
                throw new \RuntimeException('Photo storage is unavailable.');
            }
            if (!move_uploaded_file($files['tmp_name'][$index], $destination)) {
                throw new \RuntimeException('Could not store a field photo.');
            }
            @chmod($destination, 0640);
            [$caption, $category, $capturedAt, $latitude, $longitude, $locationSource, $gpsAccuracy] = $this->fieldPhotoMetadata($photoMetadata[$index] ?? null);
            if($mime==='image/jpeg'&&($serverExif=$this->serverExifLocation($destination))){[$latitude,$longitude,$exifCaptured]=$serverExif;$locationSource='photo_exif';$gpsAccuracy=null;if($exifCaptured)$capturedAt=$exifCaptured;}
            Database::connection()->prepare(
                'INSERT INTO damage_assessment_photos(
                    assessment_id, photo_uuid, original_name, stored_name, mime_type, size_bytes, sha256,
                    caption, view_category, captured_at, latitude, longitude, location_source, gps_accuracy_meters,
                    duplicate_of_photo_id, duplicate_reason, uploaded_by, created_at
                 ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())'
            )->execute([
                $assessmentId,
                $this->uuid(),
                substr(basename((string) $name), 0, 255),
                $stored,
                $mime,
                $size,
                $hash,
                $caption,
                $category,
                $capturedAt,
                $latitude,
                $longitude,
                $locationSource,
                $gpsAccuracy,
                $duplicateOf ?: null,
                $duplicateReason,
                Auth::user()['id'],
            ]);
            if ($duplicateOf) {
                Audit::log('damage_assessment.duplicate_photo_retained', 'damage_assessment_photo', (int) Database::connection()->lastInsertId(), [
                    'assessment_id' => $assessmentId,
                    'duplicate_of_photo_id' => (int) $duplicateOf,
                    'source' => 'offline_sync',
                ]);
            }
        }
    }

    private function fieldPhotoMetadata(mixed $metadata): array
    {
        if (!is_array($metadata)) {
            return [null, null, null, null, null, 'unknown', null];
        }
        $caption = mb_substr(trim((string) ($metadata['caption'] ?? '')), 0, 500) ?: null;
        $category = trim((string) ($metadata['view_category'] ?? ''));
        $categories = ['overview', 'front', 'rear', 'side', 'interior', 'utility', 'roadway', 'debris', 'hazard', 'other'];
        $category = in_array($category, $categories, true) ? $category : null;
        $capturedAt = trim((string) ($metadata['captured_at'] ?? ''));
        $capturedAt = str_replace('T', ' ', $capturedAt);
        if ($capturedAt !== '') {
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $capturedAt);
            $capturedAt = $date && $date->format('Y-m-d H:i:s') === $capturedAt ? $capturedAt : null;
        } else {
            $capturedAt = null;
        }
        $number = static function (mixed $value, float $min, float $max, int $scale): ?string {
            $value = trim((string) $value);
            if ($value === '' || !is_numeric($value) || (float) $value < $min || (float) $value > $max) {
                return null;
            }
            return number_format((float) $value, $scale, '.', '');
        };
        $latitude = $number($metadata['latitude'] ?? null, -90, 90, 7);
        $longitude = $number($metadata['longitude'] ?? null, -180, 180, 7);
        if (($latitude === null) !== ($longitude === null)) {
            $latitude = null;
            $longitude = null;
        }
        $sources=['device_gps','photo_exif','manual','unknown'];
        $source=in_array($metadata['location_source']??'unknown',$sources,true)?$metadata['location_source']:'unknown';
        if($latitude===null)$source='unknown';
        $accuracy=$source==='photo_exif'?null:$number($metadata['gps_accuracy_meters']??null,0,100000,2);
        return [$caption, $category, $capturedAt, $latitude, $longitude, $source, $accuracy];
    }

    private function locationMetadata(array $payload,mixed $latitude,mixed $longitude):array
    {
        if($latitude===null||$longitude===null)return ['unknown',null];
        $sources=['device_gps','photo_exif','manual','unknown'];$source=in_array($payload['location_source']??'unknown',$sources,true)?$payload['location_source']:'unknown';
        $captured=trim((string)($payload['location_captured_at']??''));$captured=str_replace('T',' ',$captured);$date=$captured!==''?\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$captured):false;
        return [$source,$date&&$date->format('Y-m-d H:i:s')===$captured?$captured:null];
    }

    private function serverExifLocation(string $path):?array
    {
        if(!function_exists('exif_read_data'))return null;$exif=@exif_read_data($path,null,true,false);$gps=is_array($exif)?($exif['GPS']??[]):[];
        $coordinate=static function(mixed $parts):?float{if(!is_array($parts)||count($parts)<3)return null;$values=[];foreach(array_slice($parts,0,3) as $part){if(is_string($part)&&str_contains($part,'/')){[$n,$d]=array_map('floatval',explode('/',$part,2));if($d==0.0)return null;$values[]=$n/$d;}elseif(is_numeric($part))$values[]=(float)$part;else return null;}return $values[0]+$values[1]/60+$values[2]/3600;};
        $latitude=$coordinate($gps['GPSLatitude']??null);$longitude=$coordinate($gps['GPSLongitude']??null);if($latitude===null||$longitude===null)return null;if(strtoupper((string)($gps['GPSLatitudeRef']??''))==='S')$latitude=-$latitude;if(strtoupper((string)($gps['GPSLongitudeRef']??''))==='W')$longitude=-$longitude;
        $captured=(string)($exif['EXIF']['DateTimeOriginal']??$exif['IFD0']['DateTime']??'');$date=\DateTimeImmutable::createFromFormat('!Y:m:d H:i:s',$captured);return [number_format($latitude,7,'.',''),number_format($longitude,7,'.',''),$date?$date->format('Y-m-d H:i:s'):null];
    }

    public function devices(): void
    {
        $pdo = Database::connection();
        $organizationIds = Auth::isSystemAdmin() ? [] : AgencyScope::organizationIds(null, 'update');
        if (!Auth::isSystemAdmin() && !$organizationIds) {
            throw new HttpException(403, 'You are not authorized to manage field devices for an organization.');
        }
        $where = $organizationIds ? ' WHERE d.organization_id IN (' . implode(',', array_fill(0, count($organizationIds), '?')) . ')' : '';
        $stmt = $pdo->prepare(
            'SELECT d.*, u.name user_name, o.name organization_name
             FROM field_devices d JOIN users u ON u.id=d.user_id JOIN organizations o ON o.id=d.organization_id'
             . $where . ' ORDER BY d.created_at DESC'
        );
        $stmt->execute($organizationIds);
        $devices = $stmt->fetchAll();
        if ($organizationIds) {
            $marks = implode(',', array_fill(0, count($organizationIds), '?'));
            $stmt = $pdo->prepare("SELECT DISTINCT u.id,u.name,m.organization_id,o.name organization_name
                FROM users u JOIN user_organizations m ON m.user_id=u.id AND m.is_active=1
                JOIN organizations o ON o.id=m.organization_id AND o.is_active=1
                WHERE u.is_active=1 AND m.organization_id IN ($marks) ORDER BY u.name");
        } else {
            $stmt = $pdo->prepare('SELECT u.id,u.name,u.organization_id,o.name organization_name
                FROM users u JOIN organizations o ON o.id=u.organization_id AND o.is_active=1
                WHERE u.is_active=1 ORDER BY u.name');
        }
        $stmt->execute($organizationIds);
        $users = $stmt->fetchAll();
        $duration = $this->durationSettings();
        View::renderModule('damage-assessment', 'devices', compact('devices', 'users', 'duration'));
    }

    public function saveDevice(): void
    {
        Csrf::verify();
        $action = (string) Request::input('action', 'enroll');
        $pdo = Database::connection();

        if ($action === 'save_duration_settings') {
            if (!Auth::isSystemAdmin()) {
                throw new HttpException(403, 'Only a System Administrator can change the installation-wide device authorization policy.');
            }
            $defaultHours = (int) Request::input('default_hours');
            $maximumHours = (int) Request::input('max_hours');
            if ($defaultHours < 1 || $maximumHours < 1 || $maximumHours > self::DEVICE_HARD_MAX_HOURS || $defaultHours > $maximumHours) {
                throw new HttpException(422, 'Use a default duration between 1 hour and the maximum, with a maximum no greater than 720 hours.');
            }
            $userId = (int) Auth::user()['id'];
            Settings::set('damage_assessment.device_default_hours', (string) $defaultHours, $userId);
            Settings::set('damage_assessment.device_max_hours', (string) $maximumHours, $userId);
            Audit::log('field_device.duration_settings_updated', 'settings', null, ['default_hours' => $defaultHours, 'max_hours' => $maximumHours]);
            Session::flash('success', 'Field-device authorization duration settings saved.');
            Url::redirect('admin/field-devices');
        }

        if ($action === 'revoke') {
            $id = (int) Request::input('id');
            $reason = trim((string) Request::input('reason'));
            if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) {
                throw new HttpException(422, 'Enter a revocation reason between 5 and 500 characters.');
            }
            $this->requireDeviceAuthority($id);
            $stmt = $pdo->prepare(
                "UPDATE field_devices SET status='revoked', revoked_at=NOW(), revoked_by=?, revoked_reason=?, updated_at=NOW()
                 WHERE id=? AND status='active' AND revoked_at IS NULL"
            );
            $stmt->execute([Auth::user()['id'], $reason, $id]);
            if ($stmt->rowCount() === 0) {
                throw new HttpException(404, 'Active field device not found.');
            }
            Audit::log('field_device.revoked', 'field_device', $id, ['reason' => $reason]);
            Session::flash('success', 'Field device revoked.');
            Url::redirect('admin/field-devices');
        }

        if ($action === 'renew') {
            $id = (int) Request::input('id');
            $this->requireDeviceAuthority($id);
            $hours = (int) Request::input('hours');
            $duration = $this->durationSettings();
            if ($hours < 1 || $hours > $duration['max_hours']) {
                throw new HttpException(422, 'Renewal duration must be within the configured maximum.');
            }
            $stmt = $pdo->prepare(
                "UPDATE field_devices SET offline_authorized_until=DATE_ADD(NOW(), INTERVAL ? HOUR), updated_at=NOW()
                 WHERE id=? AND status='active' AND revoked_at IS NULL"
            );
            $stmt->execute([$hours, $id]);
            if ($stmt->rowCount() === 0) {
                throw new HttpException(404, 'Active field device not found.');
            }
            Audit::log('field_device.renewed', 'field_device', $id, ['hours' => $hours]);
            Session::flash('success', 'Field-device authorization renewed.');
            Url::redirect('admin/field-devices');
        }

        $userId = (int) Request::input('user_id');
        $label = trim((string) Request::input('label'));
        $description = trim((string) Request::input('description'));
        $duration = $this->durationSettings();
        $hours = (int) Request::input('hours', $duration['default_hours']);
        if (!$userId || $label === '' || mb_strlen($label) > 120 || mb_strlen($description) > 500) {
            throw new HttpException(422, 'Enter a valid user and device label.');
        }
        if ($hours < 1 || $hours > $duration['max_hours']) {
            throw new HttpException(422, 'Authorization duration must be within the configured maximum.');
        }
        if (Auth::isSystemAdmin()) {
            // Site-wide administration retains its existing primary-agency enrollment workflow.
            $stmt = $pdo->prepare('SELECT u.organization_id FROM users u JOIN organizations o ON o.id=u.organization_id AND o.is_active=1 WHERE u.id=? AND u.is_active=1');
            $stmt->execute([$userId]);$organizationId = (int) $stmt->fetchColumn();
        } else {
            $organizationId = (int) (Auth::user()['organization_id'] ?? 0);
            $stmt = $pdo->prepare('SELECT m.organization_id FROM user_organizations m JOIN users u ON u.id=m.user_id AND u.is_active=1 JOIN organizations o ON o.id=m.organization_id AND o.is_active=1 WHERE m.user_id=? AND m.organization_id=? AND m.is_active=1');
            $stmt->execute([$userId, $organizationId]);
            if (!$stmt->fetchColumn()) throw new HttpException(422, 'Choose an active member of your current agency.');
        }
        if (!$organizationId) throw new HttpException(422, 'The selected user requires an active agency.');
        if (!AgencyScope::ownsOrganization($organizationId, 'update')) throw new HttpException(403, 'You cannot enroll devices for the selected organization.');
        $uuid = $this->uuid();
        $pdo->prepare(
            "INSERT INTO field_devices(
                device_uuid, user_id, organization_id, label, description, status, offline_authorized_until, created_at, updated_at
             ) VALUES(?,?,?,?,?,'active',DATE_ADD(NOW(),INTERVAL ? HOUR),NOW(),NOW())"
        )->execute([$uuid, $userId, $organizationId, $label, $description ?: null, $hours]);
        $id = (int) $pdo->lastInsertId();
        Audit::log('field_device.enrolled', 'field_device', $id, ['hours' => $hours]);
        Session::flash('success', 'Field device enrolled. Open the field app while signed in on that device and select its label.');
        Url::redirect('admin/field-devices');
    }

    public function manifest(): void
    {
        header('Content-Type: application/manifest+json');
        echo json_encode([
            'name' => 'EMA Field Damage Assessment',
            'short_name' => 'Field Assessment',
            'icons' => [
                ['src'=>Url::to('public/assets/icons/ops-hub-192-v1.png'),'sizes'=>'192x192','type'=>'image/png','purpose'=>'any'],
                ['src'=>Url::to('public/assets/icons/ops-hub-512-v1.png'),'sizes'=>'512x512','type'=>'image/png','purpose'=>'any'],
                ['src'=>Url::to('public/assets/icons/ops-hub-maskable-512-v1.png'),'sizes'=>'512x512','type'=>'image/png','purpose'=>'maskable'],
            ],
            'start_url' => Url::to('field-assessment'),
            'scope' => Url::to('field-assessment'),
            'display' => 'standalone',
            'background_color' => '#f8f9fa',
            'theme_color' => '#0d6efd',
        ], JSON_UNESCAPED_SLASHES);
    }

    public function serviceWorker(): void
    {
        header('Content-Type: application/javascript');
        header('Service-Worker-Allowed: ' . ((string) Config::get('app.base_path', '') ?: '/') . '/');
        header('Cache-Control: no-store');
        $app=json_encode(Url::to('field-assessment'),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR);
        $cache=json_encode('opshub-field-v6-'.substr(hash('sha256',(string)Config::get('app.base_path','')),0,16));
        echo "const FIELD_APP=$app,FIELD_CACHE=$cache;\n";
        readfile(ROOT_PATH.'/public/assets/field-worker.js');
    }

    private function durationSettings(): array
    {
        $maximum = max(1, min(self::DEVICE_HARD_MAX_HOURS, (int) Settings::get('damage_assessment.device_max_hours', '168')));
        $default = max(1, min($maximum, (int) Settings::get('damage_assessment.device_default_hours', '24')));
        return ['default_hours' => $default, 'max_hours' => $maximum];
    }

    private function requireDeviceAuthority(int $deviceId): void
    {
        $stmt = Database::connection()->prepare('SELECT organization_id FROM field_devices WHERE id=?');
        $stmt->execute([$deviceId]);
        $organizationId = (int) $stmt->fetchColumn();
        if (!$organizationId || !AgencyScope::ownsOrganization($organizationId, 'update')) {
            throw new HttpException(404, 'Field device not found.');
        }
    }

    private function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 15) | 64);
        $bytes[8] = chr((ord($bytes[8]) & 63) | 128);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
