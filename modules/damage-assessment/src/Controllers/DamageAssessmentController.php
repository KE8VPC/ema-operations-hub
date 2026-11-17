<?php
declare(strict_types=1);

namespace Modules\DamageAssessment\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;

final class DamageAssessmentController
{
    public function __construct(){\App\Core\ModuleRegistry::requireActive('damage-assessment');}

    public function index(): void
    {
        $showDeleted = Request::input('deleted') === '1' && Auth::can('damage_assessment.restore');
        $selectedIncidentId = max(0,(int)Request::input('incident_id'));
        [$scope, $args] = AgencyScope::incidentSql('i');
        $deletedFilter = $showDeleted ? 'd.deleted_at IS NOT NULL' : 'd.deleted_at IS NULL';
        $sql = "SELECT d.*, i.incident_number, i.name incident_name, i.opened_at incident_opened_at, s.is_closed incident_is_closed, o.name organization_name,
                    du.name deleted_by_name,
                    (SELECT COUNT(*) FROM damage_assessment_photos p WHERE p.assessment_id=d.id AND p.deleted_at IS NULL) photo_count
                FROM damage_assessments d
                JOIN incidents i ON i.id=d.incident_id
                JOIN incident_statuses s ON s.id=i.status_id
                JOIN organizations o ON o.id=d.organization_id
                LEFT JOIN users du ON du.id=d.deleted_by
                WHERE i.voided_at IS NULL AND $deletedFilter AND $scope
                ORDER BY d.updated_at DESC LIMIT 500";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($args);
        $assessments = array_values(array_filter(
            $stmt->fetchAll(),
            fn (array $assessment): bool => AgencyScope::incidentCan((int) $assessment['incident_id'], 'view')
        ));
        $incidentOptions = [];
        foreach ($assessments as $assessment) {
            $label=View::incidentLabel((string)$assessment['incident_number'],(string)$assessment['incident_name'],(string)$assessment['incident_opened_at']);
            $incidentOptions[(int)$assessment['incident_id']]=$label.((bool)$assessment['incident_is_closed']?' · Closed':' · Active');
        }
        asort($incidentOptions, SORT_NATURAL | SORT_FLAG_CASE);
        if($selectedIncidentId&&!isset($incidentOptions[$selectedIncidentId]))$selectedIncidentId=0;
        if($selectedIncidentId)$assessments=array_values(array_filter($assessments,static fn(array $assessment):bool=>(int)$assessment['incident_id']===$selectedIncidentId));
        View::renderModule('damage-assessment', 'index', compact('assessments', 'showDeleted', 'incidentOptions', 'selectedIncidentId'));
    }

    public function report(): void
    {
        Auth::requirePermission('damage_assessment.view');
        Auth::requirePermission('damage_assessment.print');
        $id = (int) Request::input('id');
        $pdo = Database::connection();
        $stmt = $pdo->prepare(
            'SELECT d.*, i.incident_number, i.name incident_name, o.name organization_name,
                    o.logo_file organization_logo_file, o.report_header_text organization_report_header,
                    o.report_footer_text organization_report_footer, o.non_emergency_phone organization_phone,
                    o.contact_email organization_email, o.website organization_website, o.physical_address organization_address,
                    creator.name created_by_name, updater.name updated_by_name, reviewer.name reviewed_by_name,
                    device.label device_label
             FROM damage_assessments d
             JOIN incidents i ON i.id=d.incident_id
             JOIN organizations o ON o.id=d.organization_id
             LEFT JOIN users creator ON creator.id=d.created_by
             LEFT JOIN users updater ON updater.id=d.updated_by
             LEFT JOIN users reviewer ON reviewer.id=d.reviewed_by
             LEFT JOIN field_devices device ON device.id=d.device_id
             WHERE d.id=?'
        );
        $stmt->execute([$id]);
        $assessment = $stmt->fetch();
        if (!$assessment || !AgencyScope::incidentCan((int) $assessment['incident_id'], 'view')
            || ($assessment['deleted_at'] !== null && !Auth::can('damage_assessment.restore'))) {
            throw new HttpException(404, 'Assessment not found.');
        }
        $stmt = $pdo->prepare('SELECT * FROM damage_assessment_photos WHERE assessment_id=? AND deleted_at IS NULL ORDER BY created_at, id');
        $stmt->execute([$id]);
        $photos = $stmt->fetchAll();
        $stmt = $pdo->prepare(
            'SELECT r.*, u.name reviewer_name FROM damage_assessment_reviews r
             LEFT JOIN users u ON u.id=r.reviewed_by
             WHERE r.assessment_id=? ORDER BY r.created_at, r.id'
        );
        $stmt->execute([$id]);
        $reviews = $stmt->fetchAll();
        View::renderModule('damage-assessment', 'report', compact('assessment', 'photos', 'reviews'), 'print');
    }

    public function export(): void
    {
        $incidentId = (int) Request::input('incident_id');
        if (!$incidentId || !AgencyScope::incidentCan($incidentId, 'view')) {
            throw new HttpException(404, 'Incident not found.');
        }
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT incident_number, name FROM incidents WHERE id=? AND voided_at IS NULL');
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        if (!$incident) {
            throw new HttpException(404, 'Incident not found.');
        }
        $includeDeleted = Request::input('include_deleted') === '1' && Auth::can('damage_assessment.restore');
        $deletedFilter = $includeDeleted ? '1=1' : 'd.deleted_at IS NULL';
        $stmt = $pdo->prepare(
            "SELECT d.*, o.name organization_name, reviewer.name reviewed_by_name,
                    (SELECT COUNT(*) FROM damage_assessment_photos p WHERE p.assessment_id=d.id AND p.deleted_at IS NULL) photo_count
             FROM damage_assessments d
             JOIN organizations o ON o.id=d.organization_id
             LEFT JOIN users reviewer ON reviewer.id=d.reviewed_by
             WHERE d.incident_id=? AND $deletedFilter
             ORDER BY d.created_at, d.id"
        );
        $stmt->execute([$incidentId]);
        $rows = $stmt->fetchAll();
        $safeIncident = trim((string) preg_replace('/[^A-Za-z0-9_-]+/', '-', (string) $incident['incident_number']), '-');
        $output = fopen('php://temp', 'w+b');
        if ($output === false) {
            throw new \RuntimeException('CSV output is unavailable.');
        }
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, [
            'assessment_uuid', 'incident_number', 'incident_name', 'organization', 'status', 'assessment_type',
            'initial_severity', 'verified_severity', 'effective_severity', 'address', 'location_description',
            'latitude', 'longitude', 'gps_accuracy_meters', 'property_use', 'occupancy_status', 'access_status',
            'immediate_hazards', 'utility_conditions', 'affected_units', 'affected_people', 'needs_referrals',
            'field_notes', 'photo_count', 'submitted_at', 'reviewed_at', 'reviewed_by', 'review_notes',
            'record_version', 'created_at', 'updated_at', 'deleted_at', 'delete_reason',
        ], ',', '"', '');
        foreach ($rows as $row) {
            $values = [
                $row['assessment_uuid'], $incident['incident_number'], $incident['name'], $row['organization_name'],
                $row['status'], $row['assessment_type'], $row['severity'], $row['verified_severity'],
                $row['verified_severity'] ?: $row['severity'], $row['address'], $row['location_description'],
                $row['latitude'], $row['longitude'], $row['gps_accuracy_meters'], $row['property_use'],
                $row['occupancy_status'], $row['access_status'], $row['immediate_hazards'], $row['utility_conditions'],
                $row['affected_units'], $row['affected_people'], $row['needs_referrals'], $row['field_notes'],
                $row['photo_count'], $row['submitted_at'], $row['reviewed_at'], $row['reviewed_by_name'],
                $row['review_notes'], $row['record_version'], $row['created_at'], $row['updated_at'],
                $row['deleted_at'], $row['delete_reason'],
            ];
            fputcsv($output, array_map(fn (mixed $value): string => $this->csvCell($value), $values), ',', '"', '');
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);
        if ($csv === false || $csv === '') {
            throw new \RuntimeException('CSV generation returned no content.');
        }
        Audit::log('damage_assessment.exported', 'incident', $incidentId, ['records' => count($rows), 'include_deleted' => $includeDeleted, 'bytes' => strlen($csv)]);
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="damage-assessments-' . ($safeIncident ?: $incidentId) . '-' . date('Ymd-His') . '.csv"');
        header('Content-Length: ' . strlen($csv));
        header('X-Content-Type-Options: nosniff');
        header('X-EMA-Record-Count: ' . count($rows));
        header('Cache-Control: no-store, private');
        echo $csv;
        exit;
    }

    public function form(): void
    {
        $id = (int) Request::input('id');
        $incidentId = (int) Request::input('incident_id');
        $assessment = null;
        $photos = [];
        $reviews = [];
        $pdo = Database::connection();

        if ($id) {
            $stmt = $pdo->prepare(
                'SELECT d.*, i.incident_number, i.name incident_name,
                        du.name deleted_by_name, ru.name restored_by_name
                 FROM damage_assessments d
                 JOIN incidents i ON i.id=d.incident_id
                 LEFT JOIN users du ON du.id=d.deleted_by
                 LEFT JOIN users ru ON ru.id=d.restored_by
                 WHERE d.id=?'
            );
            $stmt->execute([$id]);
            $assessment = $stmt->fetch();
            if (!$assessment || !AgencyScope::incidentCan((int) $assessment['incident_id'], 'view')) {
                throw new HttpException(404, 'Assessment not found.');
            }
            if ($assessment['deleted_at'] !== null && !Auth::can('damage_assessment.restore')) {
                throw new HttpException(404, 'Assessment not found.');
            }
            $incidentId = (int) $assessment['incident_id'];
            $showDeletedPhotos = Auth::can('damage_assessment.photos.restore') && Request::input('deleted_photos') === '1';
            $photoFilter = $showDeletedPhotos ? 'deleted_at IS NOT NULL' : 'deleted_at IS NULL';
            $stmt = $pdo->prepare("SELECT * FROM damage_assessment_photos WHERE assessment_id=? AND $photoFilter ORDER BY created_at");
            $stmt->execute([$id]);
            $photos = $stmt->fetchAll();
            $stmt = $pdo->prepare(
                'SELECT r.*, u.name reviewer_name
                 FROM damage_assessment_reviews r
                 LEFT JOIN users u ON u.id=r.reviewed_by
                 WHERE r.assessment_id=? ORDER BY r.created_at DESC, r.id DESC'
            );
            $stmt->execute([$id]);
            $reviews = $stmt->fetchAll();
        }

        if (!$incidentId || !AgencyScope::incidentCan($incidentId, $id ? 'view' : 'manager')) {
            throw new HttpException(404, 'Incident not found.');
        }
        $stmt = $pdo->prepare(
            'SELECT i.id, i.incident_number, i.name, i.organization_id, o.name organization_name
             FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.id=?'
        );
        $stmt->execute([$incidentId]);
        $incident = $stmt->fetch();
        $deleted = $assessment !== null && $assessment['deleted_at'] !== null;
        $showDeletedPhotos = $showDeletedPhotos ?? false;
        View::renderModule('damage-assessment', 'form', compact('assessment', 'incident', 'photos', 'reviews', 'deleted', 'showDeletedPhotos'));
    }

    public function save(): void
    {
        Csrf::verify();
        $id = (int) Request::input('id');
        $incidentId = (int) Request::input('incident_id');
        if (!AgencyScope::incidentCan($incidentId, 'manager')) {
            throw new HttpException(403, 'Manager access to the incident is required.');
        }
        $data = $this->data();
        $pdo = Database::connection();
        $user = (int) Auth::user()['id'];
        $pdo->beginTransaction();
        try {
            if ($id) {
                $stmt = $pdo->prepare('SELECT record_version, status, deleted_at FROM damage_assessments WHERE id=? AND incident_id=? FOR UPDATE');
                $stmt->execute([$id, $incidentId]);
                $existing = $stmt->fetch();
                if (!$existing) {
                    throw new HttpException(404, 'Assessment not found.');
                }
                if ($existing['deleted_at'] !== null) {
                    throw new HttpException(409, 'Restore this assessment before editing it.');
                }
                $this->requireCurrentVersion($existing);
                if (!in_array((string) $existing['status'], ['draft', 'submitted'], true)) {
                    $data[0] = (string) $existing['status'];
                }
                $stmt = $pdo->prepare(
                    "UPDATE damage_assessments SET status=?, assessment_type=?, severity=?, address=?,
                        location_description=?, latitude=?, longitude=?, gps_accuracy_meters=?, property_use=?,
                        occupancy_status=?, access_status=?, immediate_hazards=?, utility_conditions=?, affected_units=?,
                        affected_people=?, needs_referrals=?, field_notes=?, record_version=record_version+1,
                        submitted_at=IF(?='submitted',COALESCE(submitted_at,NOW()),submitted_at), updated_by=?, updated_at=NOW()
                     WHERE id=? AND deleted_at IS NULL"
                );
                $stmt->execute([...$data, $data[0], $user, $id]);
            } else {
                $uuid = $this->uuid();
                $organizationId = (int) Auth::user()['organization_id'];
                if (!AgencyScope::ownsOrganization($organizationId, 'create')) {
                    $stmt = $pdo->prepare('SELECT organization_id FROM incidents WHERE id=?');
                    $stmt->execute([$incidentId]);
                    $organizationId = (int) $stmt->fetchColumn();
                }
                $stmt = $pdo->prepare(
                    "INSERT INTO damage_assessments(
                        assessment_uuid, incident_id, organization_id, status, assessment_type, severity, address,
                        location_description, latitude, longitude, gps_accuracy_meters, property_use, occupancy_status,
                        access_status, immediate_hazards, utility_conditions, affected_units, affected_people,
                        needs_referrals, field_notes, record_version, submitted_at, created_by, updated_by, created_at, updated_at
                     ) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,IF(?='submitted',NOW(),NULL),?,?,NOW(),NOW())"
                );
                $stmt->execute([$uuid, $incidentId, $organizationId, ...$data, $data[0], $user, $user]);
                $id = (int) $pdo->lastInsertId();
            }

            $locationSource=($data[5]===null||$data[6]===null)?'unknown':(string)Request::input('location_source','manual');
            if(!in_array($locationSource,['device_gps','photo_exif','manual','unknown'],true))$locationSource='unknown';
            $locationCaptured=trim((string)Request::input('location_captured_at'));$locationCaptured=str_replace('T',' ',$locationCaptured);$locationDate=$locationCaptured!==''?\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s',$locationCaptured):false;
            $locationCaptured=$locationDate&&$locationDate->format('Y-m-d H:i:s')===$locationCaptured?$locationCaptured:null;
            $pdo->prepare('UPDATE damage_assessments SET location_source=?,location_captured_at=? WHERE id=?')->execute([$locationSource,$locationCaptured,$id]);

            if (!empty($_FILES['photos']['name'][0])) {
                $this->photos($id, $_FILES['photos']);
            }
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('damage_assessment.saved', 'damage_assessment', $id, ['incident_id' => $incidentId, 'status' => $data[0]]);
        Session::flash('success', 'Damage assessment saved.');
        Url::redirect('damage-assessments/form?id=' . $id);
    }

    public function review(): void
    {
        Csrf::verify();
        $id = (int) Request::input('id');
        $status = (string) Request::input('status');
        if (!in_array($status, ['reviewed', 'verified', 'needs_correction'], true)) {
            throw new HttpException(422, 'Select a valid review decision.');
        }
        $notes = trim((string) Request::input('review_notes'));
        if (mb_strlen($notes) > 1000) {
            throw new HttpException(422, 'Review notes are too long.');
        }
        if ($status === 'needs_correction' && mb_strlen($notes) < 5) {
            throw new HttpException(422, 'Correction requests require explanatory review notes.');
        }
        $pdo = Database::connection();
        $userId = (int) Auth::user()['id'];
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('SELECT incident_id, deleted_at, severity, record_version FROM damage_assessments WHERE id=? FOR UPDATE');
            $stmt->execute([$id]);
            $assessment = $stmt->fetch();
            if (!$assessment || $assessment['deleted_at'] !== null || !AgencyScope::incidentCan((int) $assessment['incident_id'], 'manager')) {
                throw new HttpException(404, 'Assessment not found.');
            }
            $this->requireCurrentVersion($assessment);
            $severityValues = ['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'];
            $verifiedSeverity = null;
            if ($status === 'verified') {
                $verifiedSeverity = (string) Request::input('verified_severity', $assessment['severity']);
                if (!in_array($verifiedSeverity, $severityValues, true)) {
                    throw new HttpException(422, 'Select a valid verified severity.');
                }
            }
            $pdo->prepare(
                'UPDATE damage_assessments SET status=?, verified_severity=?, reviewed_at=NOW(), reviewed_by=?,
                    review_notes=?, record_version=record_version+1, updated_by=?, updated_at=NOW()
                 WHERE id=? AND deleted_at IS NULL'
            )->execute([$status, $verifiedSeverity, $userId, $notes ?: null, $userId, $id]);
            $pdo->prepare(
                'INSERT INTO damage_assessment_reviews(
                    assessment_id, decision, verified_severity, review_notes, reviewed_by, created_at
                 ) VALUES(?,?,?,?,?,NOW())'
            )->execute([$id, $status, $verifiedSeverity, $notes ?: null, $userId]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('damage_assessment.reviewed', 'damage_assessment', $id, ['status' => $status, 'verified_severity' => $verifiedSeverity]);
        Session::flash('success', 'Assessment review saved.');
        Url::redirect('damage-assessments/form?id=' . $id);
    }

    public function updatePhotos(): void
    {
        Csrf::verify();
        $assessmentId = (int) Request::input('assessment_id');
        $stmt = Database::connection()->prepare('SELECT incident_id, deleted_at FROM damage_assessments WHERE id=?');
        $stmt->execute([$assessmentId]);
        $assessment = $stmt->fetch();
        if (!$assessment || $assessment['deleted_at'] !== null || !AgencyScope::incidentCan((int) $assessment['incident_id'], 'manager')) {
            throw new HttpException(404, 'Assessment not found.');
        }
        $submitted = $_POST['photo'] ?? [];
        if (!is_array($submitted)) {
            throw new HttpException(422, 'Photo metadata is invalid.');
        }
        $categories = ['overview', 'front', 'rear', 'side', 'interior', 'utility', 'roadway', 'debris', 'hazard', 'other'];
        $pdo = Database::connection();
        $userId = (int) Auth::user()['id'];
        $updated = 0;
        $pdo->beginTransaction();
        try {
            $update = $pdo->prepare(
                'UPDATE damage_assessment_photos SET caption=?, view_category=?, captured_at=?, latitude=?, longitude=?,
                    metadata_updated_at=NOW(), metadata_updated_by=? WHERE id=? AND assessment_id=?'
            );
            foreach ($submitted as $photoId => $metadata) {
                if (!ctype_digit((string) $photoId) || !is_array($metadata)) {
                    continue;
                }
                $caption = trim((string) ($metadata['caption'] ?? ''));
                if (mb_strlen($caption) > 500) {
                    throw new HttpException(422, 'Photo captions must be 500 characters or fewer.');
                }
                $category = trim((string) ($metadata['view_category'] ?? ''));
                if ($category !== '' && !in_array($category, $categories, true)) {
                    throw new HttpException(422, 'Select a valid photo category.');
                }
                $capturedAt = $this->photoDateTime($metadata['captured_at'] ?? null);
                $latitude = $this->number($metadata['latitude'] ?? null, -90, 90, 7);
                $longitude = $this->number($metadata['longitude'] ?? null, -180, 180, 7);
                if (($latitude === null) !== ($longitude === null)) {
                    throw new HttpException(422, 'Photo latitude and longitude must be entered together.');
                }
                $update->execute([$caption ?: null, $category ?: null, $capturedAt, $latitude, $longitude, $userId, (int) $photoId, $assessmentId]);
                $updated += $update->rowCount();
            }
            $pdo->prepare(
                'UPDATE damage_assessments SET record_version=record_version+1, updated_by=?, updated_at=NOW()
                 WHERE id=? AND deleted_at IS NULL'
            )->execute([$userId, $assessmentId]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('damage_assessment.photo_metadata_updated', 'damage_assessment', $assessmentId, ['photo_count' => $updated]);
        Session::flash('success', 'Photo details saved.');
        Url::redirect('damage-assessments/form?id=' . $assessmentId);
    }

    public function deletePhoto(): void
    {
        Csrf::verify();
        $photoId = (int) Request::input('photo_id');
        $reasons = $_POST['delete_reason'] ?? [];
        $reason = trim((string) (is_array($reasons) ? ($reasons[$photoId] ?? '') : $reasons));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) {
            throw new HttpException(422, 'Enter a photo deletion reason between 5 and 500 characters.');
        }
        $photo = $this->lifecyclePhoto($photoId);
        if ($photo['assessment_deleted_at'] !== null) {
            throw new HttpException(409, 'Restore the assessment before changing its photos.');
        }
        if ($photo['deleted_at'] !== null) {
            Session::flash('success', 'That photo is already deleted.');
            Url::redirect('damage-assessments/form?id=' . $photo['assessment_id'] . '&deleted_photos=1');
        }
        $userId = (int) Auth::user()['id'];
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE damage_assessment_photos SET deleted_at=NOW(), deleted_by=?, delete_reason=?, restored_at=NULL, restored_by=NULL
                 WHERE id=? AND deleted_at IS NULL'
            )->execute([$userId, $reason, $photoId]);
            $pdo->prepare(
                'UPDATE damage_assessments SET record_version=record_version+1, updated_by=?, updated_at=NOW() WHERE id=?'
            )->execute([$userId, $photo['assessment_id']]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('damage_assessment.photo_deleted', 'damage_assessment_photo', $photoId, [
            'assessment_id' => (int) $photo['assessment_id'],
            'reason' => $reason,
        ]);
        Session::flash('success', 'Photo deleted recoverably. The protected file and audit history were retained.');
        Url::redirect('damage-assessments/form?id=' . $photo['assessment_id']);
    }

    public function restorePhoto(): void
    {
        Csrf::verify();
        $photoId = (int) Request::input('photo_id');
        $reason = trim((string) Request::input('restore_reason'));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) {
            throw new HttpException(422, 'Enter a photo restoration reason between 5 and 500 characters.');
        }
        $photo = $this->lifecyclePhoto($photoId);
        if ($photo['assessment_deleted_at'] !== null) {
            throw new HttpException(409, 'Restore the assessment before restoring its photos.');
        }
        if ($photo['deleted_at'] === null) {
            Session::flash('success', 'That photo is already active.');
            Url::redirect('damage-assessments/form?id=' . $photo['assessment_id']);
        }
        $userId = (int) Auth::user()['id'];
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $pdo->prepare(
                'UPDATE damage_assessment_photos SET deleted_at=NULL, deleted_by=NULL, delete_reason=NULL, restored_at=NOW(), restored_by=?
                 WHERE id=? AND deleted_at IS NOT NULL'
            )->execute([$userId, $photoId]);
            $pdo->prepare(
                'UPDATE damage_assessments SET record_version=record_version+1, updated_by=?, updated_at=NOW() WHERE id=?'
            )->execute([$userId, $photo['assessment_id']]);
            $pdo->commit();
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
        Audit::log('damage_assessment.photo_restored', 'damage_assessment_photo', $photoId, [
            'assessment_id' => (int) $photo['assessment_id'],
            'reason' => $reason,
        ]);
        Session::flash('success', 'Photo restored.');
        Url::redirect('damage-assessments/form?id=' . $photo['assessment_id']);
    }

    public function delete(): void
    {
        Csrf::verify();
        $id = (int) Request::input('id');
        $reason = trim((string) Request::input('delete_reason'));
        if (mb_strlen($reason) < 5 || mb_strlen($reason) > 500) {
            throw new HttpException(422, 'Enter a deletion reason between 5 and 500 characters.');
        }
        $assessment = $this->lifecycleAssessment($id);
        if ($assessment['deleted_at'] !== null) {
            Session::flash('success', 'That assessment is already deleted.');
            Url::redirect('damage-assessments?deleted=1');
        }
        $userId = (int) Auth::user()['id'];
        Database::connection()->prepare(
            'UPDATE damage_assessments SET deleted_at=NOW(), deleted_by=?, delete_reason=?,
                restored_at=NULL, restored_by=NULL, record_version=record_version+1, updated_by=?, updated_at=NOW()
             WHERE id=? AND deleted_at IS NULL'
        )->execute([$userId, $reason, $userId, $id]);
        Audit::log('damage_assessment.deleted', 'damage_assessment', $id, ['reason' => $reason]);
        Session::flash('success', 'Damage assessment deleted. It can be restored by an authorized user.');
        Url::redirect('damage-assessments');
    }

    public function restore(): void
    {
        Csrf::verify();
        $id = (int) Request::input('id');
        $assessment = $this->lifecycleAssessment($id);
        if ($assessment['deleted_at'] === null) {
            Session::flash('success', 'That assessment is already active.');
            Url::redirect('damage-assessments/form?id=' . $id);
        }
        $userId = (int) Auth::user()['id'];
        Database::connection()->prepare(
            'UPDATE damage_assessments SET deleted_at=NULL, deleted_by=NULL, delete_reason=NULL,
                restored_at=NOW(), restored_by=?, record_version=record_version+1, updated_by=?, updated_at=NOW()
             WHERE id=? AND deleted_at IS NOT NULL'
        )->execute([$userId, $userId, $id]);
        Audit::log('damage_assessment.restored', 'damage_assessment', $id);
        Session::flash('success', 'Damage assessment restored.');
        Url::redirect('damage-assessments/form?id=' . $id);
    }

    public function photo(): void
    {
        $id = (int) Request::input('id');
        $stmt = Database::connection()->prepare(
            'SELECT p.*, d.incident_id, d.deleted_at assessment_deleted_at
             FROM damage_assessment_photos p JOIN damage_assessments d ON d.id=p.assessment_id WHERE p.id=?'
        );
        $stmt->execute([$id]);
        $photo = $stmt->fetch();
        if (!$photo || !AgencyScope::incidentCan((int) $photo['incident_id'], 'view')
            || ($photo['assessment_deleted_at'] !== null && !Auth::can('damage_assessment.restore'))
            || ($photo['deleted_at'] !== null && !Auth::can('damage_assessment.photos.restore'))) {
            throw new HttpException(404, 'Photo not found.');
        }
        $path = ROOT_PATH . '/storage/uploads/' . $photo['stored_name'];
        if (!is_file($path)) {
            throw new HttpException(404, 'Photo file not found.');
        }
        header('Content-Type: ' . $photo['mime_type']);
        header('Content-Length: ' . $photo['size_bytes']);
        header('Content-Disposition: inline; filename="assessment-photo-' . $photo['id'] . '.' . ($photo['mime_type'] === 'image/png' ? 'png' : 'jpg') . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
    }

    private function lifecycleAssessment(int $id): array
    {
        $stmt = Database::connection()->prepare('SELECT id, incident_id, deleted_at FROM damage_assessments WHERE id=?');
        $stmt->execute([$id]);
        $assessment = $stmt->fetch();
        if (!$assessment || !AgencyScope::incidentCan((int) $assessment['incident_id'], 'manager')) {
            throw new HttpException(404, 'Assessment not found.');
        }
        return $assessment;
    }

    private function lifecyclePhoto(int $id): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT p.id, p.assessment_id, p.deleted_at, d.incident_id, d.deleted_at assessment_deleted_at
             FROM damage_assessment_photos p JOIN damage_assessments d ON d.id=p.assessment_id WHERE p.id=?'
        );
        $stmt->execute([$id]);
        $photo = $stmt->fetch();
        if (!$photo || !AgencyScope::incidentCan((int) $photo['incident_id'], 'manager')) {
            throw new HttpException(404, 'Photo not found.');
        }
        return $photo;
    }

    private function requireCurrentVersion(array $assessment): void
    {
        $version = filter_var(Request::input('record_version'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if ($version === false || $version !== (int) $assessment['record_version']) {
            throw new HttpException(409, 'This assessment changed or the form is out of date. Reopen it and review the latest information before saving.');
        }
    }

    private function data(): array
    {
        $status = (string) Request::input('status', 'draft');
        $type = (string) Request::input('assessment_type', 'structure');
        $severity = (string) Request::input('severity', 'undetermined');
        if (!in_array($status, ['draft', 'submitted'], true)
            || !in_array($type, ['structure', 'infrastructure', 'roadway', 'utility', 'agriculture', 'debris', 'other'], true)
            || !in_array($severity, ['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'], true)) {
            throw new HttpException(422, 'Select valid assessment values.');
        }
        $text = [];
        foreach ([
            'address' => 255,
            'location_description' => 255,
            'property_use' => 100,
            'occupancy_status' => 60,
            'access_status' => 60,
            'immediate_hazards' => 5000,
            'utility_conditions' => 5000,
            'needs_referrals' => 5000,
            'field_notes' => 20000,
        ] as $key => $max) {
            $value = trim((string) Request::input($key));
            if (mb_strlen($value) > $max) {
                throw new HttpException(422, 'An assessment field exceeds its limit.');
            }
            $text[$key] = $value ?: null;
        }
        $latitude = $this->number(Request::input('latitude'), -90, 90, 7);
        $longitude = $this->number(Request::input('longitude'), -180, 180, 7);
        if (($latitude === null) !== ($longitude === null)) {
            throw new HttpException(422, 'Enter both coordinates or leave both blank.');
        }
        return [
            $status,
            $type,
            $severity,
            $text['address'],
            $text['location_description'],
            $latitude,
            $longitude,
            $this->number(Request::input('gps_accuracy_meters'), 0, 100000, 2),
            $text['property_use'],
            $text['occupancy_status'],
            $text['access_status'],
            $text['immediate_hazards'],
            $text['utility_conditions'],
            $this->integer(Request::input('affected_units')),
            $this->integer(Request::input('affected_people')),
            $text['needs_referrals'],
            $text['field_notes'],
        ];
    }

    private function photos(int $assessmentId, array $files): void
    {
        foreach ($files['name'] as $index => $name) {
            if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if (($files['error'][$index] ?? 1) !== UPLOAD_ERR_OK || !is_uploaded_file($files['tmp_name'][$index])) {
                throw new HttpException(422, 'A photo did not upload completely.');
            }
            $size = filesize($files['tmp_name'][$index]);
            if (!$size || $size > 10485760) {
                throw new HttpException(422, 'Each photo must be 10 MB or smaller.');
            }
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($files['tmp_name'][$index]);
            if (!in_array($mime, ['image/jpeg', 'image/png'], true) || @getimagesize($files['tmp_name'][$index]) === false) {
                throw new HttpException(422, 'Only valid JPEG and PNG photos are accepted.');
            }
            $hash = hash_file('sha256', $files['tmp_name'][$index]);
            $duplicate = Database::connection()->prepare(
                'SELECT id FROM damage_assessment_photos WHERE assessment_id=? AND sha256=? AND deleted_at IS NULL ORDER BY id LIMIT 1'
            );
            $duplicate->execute([$assessmentId, $hash]);
            $duplicateOf = $duplicate->fetchColumn();
            $retainDuplicate = Request::input('retain_duplicate_photo') === '1';
            $duplicateReason = trim((string) Request::input('duplicate_reason'));
            if ($duplicateOf && (!$retainDuplicate || mb_strlen($duplicateReason) < 5 || mb_strlen($duplicateReason) > 500)) {
                throw new HttpException(422, 'An identical photo is already attached to this assessment. Select retain duplicate and enter a reason between 5 and 500 characters if both copies are operationally necessary.');
            }
            $extension = $mime === 'image/png' ? 'png' : 'jpg';
            $stored = date('Y/m') . '/damage-' . bin2hex(random_bytes(24)) . '.' . $extension;
            $destination = ROOT_PATH . '/storage/uploads/' . $stored;
            if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0750, true)) {
                throw new \RuntimeException('Photo storage is unavailable.');
            }
            if (!move_uploaded_file($files['tmp_name'][$index], $destination)) {
                throw new \RuntimeException('Could not store the photo.');
            }
            @chmod($destination, 0640);
            $original = substr(trim(basename((string) $name)), 0, 255);
            Database::connection()->prepare(
                'INSERT INTO damage_assessment_photos(
                    assessment_id, photo_uuid, original_name, stored_name, mime_type, size_bytes, sha256,
                    duplicate_of_photo_id, duplicate_reason, uploaded_by, created_at
                 ) VALUES(?,?,?,?,?,?,?,?,?,?,NOW())'
            )->execute([
                $assessmentId,
                $this->uuid(),
                $original ?: 'field-photo.' . $extension,
                $stored,
                $mime,
                $size,
                $hash,
                $duplicateOf ?: null,
                $duplicateOf ? $duplicateReason : null,
                Auth::user()['id'],
            ]);
            if ($duplicateOf) {
                Audit::log('damage_assessment.duplicate_photo_retained', 'damage_assessment_photo', (int) Database::connection()->lastInsertId(), [
                    'assessment_id' => $assessmentId,
                    'duplicate_of_photo_id' => (int) $duplicateOf,
                    'reason' => $duplicateReason,
                ]);
            }
        }
    }

    private function csvCell(mixed $value): string
    {
        return \App\Core\Csv::cell($value, true);
    }

    private function photoDateTime(mixed $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $value);
        if (!$date || $date->format('Y-m-d\TH:i') !== $value) {
            throw new HttpException(422, 'Enter a valid photo capture date and time.');
        }
        return $date->format('Y-m-d H:i:00');
    }

    private function number(mixed $value, float $min, float $max, int $scale): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (!is_numeric($value) || (float) $value < $min || (float) $value > $max) {
            throw new HttpException(422, 'Enter valid numeric field values.');
        }
        return number_format((float) $value, $scale, '.', '');
    }

    private function integer(mixed $value): ?int
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (!ctype_digit($value) || (int) $value > 1000000) {
            throw new HttpException(422, 'Enter valid affected counts.');
        }
        return (int) $value;
    }

    private function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 15) | 64);
        $bytes[8] = chr((ord($bytes[8]) & 63) | 128);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
