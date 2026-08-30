<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;

$assessmentData = $assessment ?? [];
$editing = (bool) $assessment;
$deleted = (bool) ($deleted ?? false);
$assessmentName = $editing
    ? (trim((string) ($assessmentData['address'] ?: $assessmentData['location_description'])) ?: 'Assessment ' . substr($assessmentData['assessment_uuid'], 0, 8))
    : 'New damage assessment';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between gap-3 mb-4">
    <div>
        <div class="text-secondary"><?= View::e($incident['incident_number'] . ' · ' . $incident['name']) ?></div>
        <h1 class="h2 mb-0"><?= View::e($assessmentName) ?></h1>
        <?php if ($editing): ?><small class="text-secondary">Damage assessment · <code><?= View::e(substr($assessmentData['assessment_uuid'], 0, 8)) ?></code></small><?php endif; ?>
    </div>
    <a class="btn btn-outline-secondary align-self-start" href="<?= Url::to($deleted ? 'damage-assessments?deleted=1' : 'damage-assessments') ?>">Back</a>
</div>

<?php if ($deleted): ?>
    <div class="alert alert-danger">
        <strong>This assessment was deleted <?= View::e($assessmentData['deleted_at']) ?>.</strong>
        <?php if ($assessmentData['deleted_by_name']): ?>Deleted by <?= View::e($assessmentData['deleted_by_name']) ?>.<?php endif; ?>
        <span class="d-block mt-1">Reason: <?= View::e($assessmentData['delete_reason']) ?></span>
        <span class="d-block mt-1">The record and protected photos remain available for authorized review and restoration.</span>
    </div>
<?php elseif ($editing && $assessmentData['restored_at']): ?>
    <div class="alert alert-info">Restored <?= View::e($assessmentData['restored_at']) ?><?php if ($assessmentData['restored_by_name']): ?> by <?= View::e($assessmentData['restored_by_name']) ?><?php endif; ?>.</div>
<?php endif; ?>

<form class="card shadow-sm mb-4" method="post" enctype="multipart/form-data" action="<?= Url::to('damage-assessments/save') ?>">
    <div class="card-body">
        <?= Csrf::field() ?>
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>"><?php endif; ?>
        <input type="hidden" name="incident_id" value="<?= (int) $incident['id'] ?>">
        <fieldset <?= $deleted ? 'disabled' : '' ?>>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach (['draft' => 'Draft', 'submitted' => 'Submit for review'] as $value => $label): ?><option value="<?= $value ?>" <?= ($assessmentData['status'] ?? 'draft') === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label">Assessment type</label><select class="form-select" name="assessment_type"><?php foreach (['structure', 'infrastructure', 'roadway', 'utility', 'agriculture', 'debris', 'other'] as $value): ?><option value="<?= $value ?>" <?= ($assessmentData['assessment_type'] ?? 'structure') === $value ? 'selected' : '' ?>><?= ucfirst($value) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label">Initial severity</label><select class="form-select" name="severity"><?php foreach (['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'] as $value): ?><option value="<?= $value ?>" <?= ($assessmentData['severity'] ?? 'undetermined') === $value ? 'selected' : '' ?>><?= ucfirst($value) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-8"><label class="form-label">Address</label><input class="form-control" name="address" maxlength="255" value="<?= View::e($assessmentData['address'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Location description</label><input class="form-control" name="location_description" maxlength="255" value="<?= View::e($assessmentData['location_description'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Latitude</label><input class="form-control" type="number" step=".0000001" name="latitude" value="<?= View::e($assessmentData['latitude'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">Longitude</label><input class="form-control" type="number" step=".0000001" name="longitude" value="<?= View::e($assessmentData['longitude'] ?? '') ?>"></div>
                <div class="col-md-4"><label class="form-label">GPS accuracy, meters</label><input class="form-control" type="number" step=".01" min="0" name="gps_accuracy_meters" value="<?= View::e($assessmentData['gps_accuracy_meters'] ?? '') ?>"></div>
                <?php foreach (['property_use' => 'Property/use', 'occupancy_status' => 'Occupancy status', 'access_status' => 'Access status'] as $key => $label): ?>
                    <div class="col-md-4"><label class="form-label"><?= $label ?></label><input class="form-control" name="<?= $key ?>" value="<?= View::e($assessmentData[$key] ?? '') ?>"></div>
                <?php endforeach; ?>
                <div class="col-md-6"><label class="form-label">Immediate hazards</label><textarea class="form-control" name="immediate_hazards" rows="3"><?= View::e($assessmentData['immediate_hazards'] ?? '') ?></textarea></div>
                <div class="col-md-6"><label class="form-label">Utility conditions</label><textarea class="form-control" name="utility_conditions" rows="3"><?= View::e($assessmentData['utility_conditions'] ?? '') ?></textarea></div>
                <div class="col-md-3"><label class="form-label">Affected units</label><input class="form-control" type="number" min="0" name="affected_units" value="<?= View::e($assessmentData['affected_units'] ?? '') ?>"></div>
                <div class="col-md-3"><label class="form-label">Affected people</label><input class="form-control" type="number" min="0" name="affected_people" value="<?= View::e($assessmentData['affected_people'] ?? '') ?>"></div>
                <div class="col-md-6"><label class="form-label">Needs and referrals</label><textarea class="form-control" name="needs_referrals" rows="2"><?= View::e($assessmentData['needs_referrals'] ?? '') ?></textarea></div>
                <div class="col-12"><label class="form-label">Field notes</label><textarea class="form-control" name="field_notes" rows="5"><?= View::e($assessmentData['field_notes'] ?? '') ?></textarea></div>
                <div class="col-12"><label class="form-label">Add protected photos</label><input class="form-control" type="file" name="photos[]" accept="image/jpeg,image/png" capture="environment" multiple><div class="form-text">JPEG/PNG, 10 MB each. Photos inherit incident access and are served through permission checks.</div></div>
            </div>
        </fieldset>
    </div>
    <?php if (!$deleted && Auth::can('damage_assessment.create')): ?><div class="card-footer text-end"><button class="btn btn-primary w-100 w-sm-auto">Save assessment</button></div><?php endif; ?>
</form>

<?php if ($photos): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Protected photos</div>
        <div class="row g-3 p-3"><?php foreach ($photos as $photo): ?><div class="col-6 col-lg-3"><a href="<?= Url::to('damage-assessments/photo?id=' . $photo['id']) ?>" target="_blank" rel="noopener"><img class="img-fluid rounded border" loading="lazy" src="<?= Url::to('damage-assessments/photo?id=' . $photo['id']) ?>" alt="Assessment photo"></a></div><?php endforeach; ?></div>
    </div>
<?php endif; ?>

<?php if ($editing && !$deleted && Auth::can('damage_assessment.review')): ?>
    <form class="card shadow-sm mb-4" method="post" action="<?= Url::to('damage-assessments/review') ?>">
        <div class="card-body">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>">
            <h2 class="h5">Review decision</h2>
            <div class="row g-2"><div class="col-md-4"><select class="form-select" name="status"><option value="reviewed">Reviewed</option><option value="verified">Verified</option><option value="needs_correction">Needs correction</option></select></div><div class="col-md-6"><input class="form-control" name="review_notes" maxlength="1000" placeholder="Review notes"></div><div class="col-md-2"><button class="btn btn-outline-primary w-100">Save review</button></div></div>
        </div>
    </form>
<?php endif; ?>

<?php if ($editing && !$deleted && Auth::can('damage_assessment.delete')): ?>
    <form class="card border-danger shadow-sm mb-4" method="post" action="<?= Url::to('damage-assessments/delete') ?>" onsubmit="return confirm('Delete this assessment? It will be hidden from active operations but can be restored.');">
        <div class="card-body">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>">
            <h2 class="h5 text-danger">Recoverable deletion</h2>
            <p class="text-secondary">The record and photos will be retained. Enter an operational reason for the audit trail.</p>
            <div class="row g-2"><div class="col-md-10"><label class="visually-hidden" for="delete-reason">Deletion reason</label><input id="delete-reason" class="form-control" name="delete_reason" minlength="5" maxlength="500" placeholder="Reason for deletion" required></div><div class="col-md-2"><button class="btn btn-outline-danger w-100">Delete</button></div></div>
        </div>
    </form>
<?php endif; ?>

<?php if ($editing && $deleted && Auth::can('damage_assessment.restore')): ?>
    <form method="post" action="<?= Url::to('damage-assessments/restore') ?>">
        <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>">
        <button class="btn btn-success w-100 w-sm-auto">Restore assessment</button>
    </form>
<?php endif; ?>
