<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;

$assessmentData = $assessment ?? [];
$editing = (bool) $assessment;
$deleted = (bool) ($deleted ?? false);
$canEditAssessment = !$deleted && Auth::can('damage_assessment.create') && \App\Core\AgencyScope::incidentCan((int) $incident['id'], 'manager');
$reviews = $reviews ?? [];
$photoCategories = ['' => 'Uncategorized', 'overview' => 'Overview', 'front' => 'Front', 'rear' => 'Rear', 'side' => 'Side', 'interior' => 'Interior', 'utility' => 'Utility', 'roadway' => 'Roadway', 'debris' => 'Debris', 'hazard' => 'Hazard', 'other' => 'Other'];
$assessmentName = $editing
    ? (trim((string) ($assessmentData['address'] ?: $assessmentData['location_description'])) ?: 'Assessment ' . substr($assessmentData['assessment_uuid'], 0, 8))
    : 'New damage assessment';
?>
<div class="d-flex flex-column flex-sm-row justify-content-between gap-3 mb-4">
    <div>
        <div class="text-secondary"><?=View::e(View::incidentLabel($incident['incident_number'],$incident['name']))?></div>
        <h1 class="h2 mb-0"><?= View::e($assessmentName) ?></h1>
        <?php if ($editing): ?><small class="text-secondary">Damage assessment · <code><?= View::e(substr($assessmentData['assessment_uuid'], 0, 8)) ?></code></small><?php endif; ?>
    </div>
    <div class="d-flex flex-wrap gap-2 align-self-start">
        <?php if(isset(\App\Core\ModuleRegistry::available()['help-center']) && Auth::can('help-center.view')): ?><a class="btn btn-outline-secondary" href="<?= Url::to('help?q='.rawurlencode('Field assessments and offline work')) ?>">Help</a><?php endif; ?>
        <?php if ($editing && Auth::can('damage_assessment.print')): ?><a class="btn btn-outline-primary" target="_blank" rel="noopener" href="<?= Url::to('damage-assessments/report?id=' . $assessmentData['id']) ?>">Printable report</a><?php endif; ?>
        <a class="btn btn-outline-secondary" href="<?= Url::to($deleted ? 'damage-assessments?deleted=1' : 'damage-assessments') ?>">Back</a>
    </div>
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

<?php if ($editing && $assessmentData['latitude'] !== null && $assessmentData['longitude'] !== null): $coordinateText = $assessmentData['latitude'] . ', ' . $assessmentData['longitude']; ?>
    <div class="card card-body shadow-sm mb-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
            <div><div class="small text-secondary">Recorded coordinates · source <?= View::e(ucwords(str_replace('_',' ',$assessmentData['location_source']??'unknown'))) ?><?= $assessmentData['gps_accuracy_meters'] !== null ? ' · accuracy ' . View::e($assessmentData['gps_accuracy_meters']) . ' m' : ' · accuracy unknown' ?><?= !empty($assessmentData['location_captured_at']) ? ' · captured ' . View::e($assessmentData['location_captured_at']) : '' ?></div><code id="assessment-coordinates"><?= View::e($coordinateText) ?></code></div>
            <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="geo:<?= View::e($assessmentData['latitude'] . ',' . $assessmentData['longitude']) ?>">Open in map app</a><button id="copy-assessment-coordinates" class="btn btn-sm btn-outline-secondary" type="button">Copy coordinates</button></div>
        </div>
    </div>
<?php endif; ?>

<?php if (!$canEditAssessment): ?>
    <section class="card shadow-sm mb-4" aria-label="Assessment details">
        <div class="card-body">
            <h2 class="h5">Assessment details</h2>
            <p class="text-secondary">Read-only assessment details.</p>
            <dl class="row g-3 mb-0">
                <?php foreach (['status'=>'Status','assessment_type'=>'Assessment type','severity'=>'Initial severity','verified_severity'=>'Verified severity','address'=>'Address','location_description'=>'Location description','latitude'=>'Latitude','longitude'=>'Longitude','gps_accuracy_meters'=>'GPS accuracy, meters','property_use'=>'Property/use','occupancy_status'=>'Occupancy status','access_status'=>'Access status','immediate_hazards'=>'Immediate hazards','utility_conditions'=>'Utility conditions','affected_units'=>'Affected units','affected_people'=>'Affected people','needs_referrals'=>'Needs and referrals','field_notes'=>'Field notes','review_notes'=>'Review notes'] as $key=>$label):
                    $displayValue = (string) ($assessmentData[$key] ?? '');
                    if (in_array($key, ['status','assessment_type','severity','verified_severity'], true)) $displayValue = ucwords(str_replace('_', ' ', $displayValue));
                ?>
                    <div class="<?= in_array($key, ['field_notes','review_notes','immediate_hazards','utility_conditions','needs_referrals'], true) ? 'col-12' : 'col-md-4' ?>">
                        <dt class="small text-secondary"><?= View::e($label) ?></dt>
                        <dd class="mb-0 text-break" style="white-space:pre-wrap"><?= View::e($displayValue === '' ? '—' : $displayValue) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </div>
    </section>
<?php else: ?>
<form class="card shadow-sm mb-4" method="post" enctype="multipart/form-data" action="<?= Url::to('damage-assessments/save') ?>">
    <div class="card-body">
        <?= Csrf::field() ?>
        <?php if ($editing): ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>"><input type="hidden" name="record_version" value="<?= (int) $assessmentData['record_version'] ?>"><?php endif; ?>
        <input type="hidden" name="incident_id" value="<?= (int) $incident['id'] ?>">
        <input type="hidden" name="location_source" value="<?= View::e($assessmentData['location_source']??'manual') ?>"><input type="hidden" name="location_captured_at" value="<?= View::e($assessmentData['location_captured_at']??'') ?>">
        <fieldset <?= $deleted ? 'disabled' : '' ?>>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label">Status</label><?php if($editing && !in_array($assessmentData['status'],['draft','submitted'],true)): ?><input type="hidden" name="status" value="draft"><div class="form-control bg-body-secondary"><?=View::e(ucwords(str_replace('_',' ',$assessmentData['status'])))?></div><div class="form-text">Use the Review decision section to change a reviewed workflow status.</div><?php else:?><select class="form-select" name="status"><?php foreach (['draft' => 'Draft', 'submitted' => 'Submit for review'] as $value => $label): ?><option value="<?= $value ?>" <?= ($assessmentData['status'] ?? 'draft') === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select><?php endif;?></div>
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
                <div class="col-12"><label class="form-label">Add protected photos</label><input class="form-control" type="file" name="photos[]" accept="image/jpeg,image/png" capture="environment" multiple><div class="form-text">JPEG/PNG, 10 MB each. Photos inherit incident access and are served through permission checks. Identical files are detected within this assessment.</div></div>
                <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" value="1" id="retain-duplicate-photo" name="retain_duplicate_photo"><label class="form-check-label" for="retain-duplicate-photo">Retain an identical duplicate when operationally necessary</label></div></div>
                <div class="col-12"><label class="form-label" for="duplicate-reason">Duplicate-retention reason</label><input class="form-control" id="duplicate-reason" name="duplicate_reason" minlength="5" maxlength="500" placeholder="Required only when retaining an identical duplicate"><div class="form-text">Duplicate evidence is never silently discarded. Explain why both copies must remain.</div></div>
            </div>
        </fieldset>
    </div>
    <?php if (!$deleted && Auth::can('damage_assessment.create')): ?><div class="card-footer text-end"><button class="btn btn-primary w-100 w-sm-auto">Save assessment</button></div><?php endif; ?>
</form>
<?php endif; ?>

<?php if ($editing && Auth::can('damage_assessment.photos.restore')): ?>
    <div class="d-flex justify-content-end mb-2"><a class="btn btn-sm btn-outline-secondary" href="<?= Url::to('damage-assessments/form?id=' . (int) $assessmentData['id'] . ($showDeletedPhotos ? '' : '&deleted_photos=1')) ?>"><?= $showDeletedPhotos ? 'View active photos' : 'View deleted photos' ?></a></div>
<?php endif; ?>

<?php if ($photos): $canEditPhotoMetadata = !$deleted && !$showDeletedPhotos && Auth::can('damage_assessment.review'); ?>
    <?php if ($canEditPhotoMetadata): ?><form method="post" action="<?= Url::to('damage-assessments/photos/update') ?>"><?= Csrf::field() ?><input type="hidden" name="assessment_id" value="<?= (int) $assessmentData['id'] ?>"><?php endif; ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Protected photos</h2></div>
        <div class="row g-3 p-3">
            <?php foreach ($photos as $photo): $capturedValue = $photo['captured_at'] ? date('Y-m-d\TH:i', strtotime($photo['captured_at'])) : ''; ?>
                <div class="col-12 col-xl-6">
                    <div class="card h-100">
                        <a href="<?= Url::to('damage-assessments/photo?id=' . $photo['id']) ?>" target="_blank" rel="noopener"><img class="card-img-top" style="max-height:20rem;object-fit:contain;background:#f8f9fa" loading="lazy" src="<?= Url::to('damage-assessments/photo?id=' . $photo['id']) ?>" alt="<?= View::e($photo['caption'] ?: 'Assessment photo') ?>"></a>
                        <div class="card-body">
                            <div class="d-flex justify-content-between gap-2 mb-3"><code><?= View::e(substr($photo['photo_uuid'], 0, 8)) ?></code><small class="text-secondary"><?= number_format(((int) $photo['size_bytes']) / 1048576, 1) ?> MB</small></div>
                            <?php if ($canEditPhotoMetadata): ?>
                                <div class="row g-2">
                                    <div class="col-sm-4"><label class="form-label">Category</label><select class="form-select" name="photo[<?= (int) $photo['id'] ?>][view_category]"><?php foreach ($photoCategories as $value => $label): ?><option value="<?= $value ?>" <?= ($photo['view_category'] ?? '') === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
                                    <div class="col-sm-8"><label class="form-label">Caption</label><input class="form-control" name="photo[<?= (int) $photo['id'] ?>][caption]" maxlength="500" value="<?= View::e($photo['caption'] ?? '') ?>"></div>
                                    <div class="col-sm-4"><label class="form-label">Captured</label><input class="form-control" type="datetime-local" name="photo[<?= (int) $photo['id'] ?>][captured_at]" value="<?= View::e($capturedValue) ?>"></div>
                                    <div class="col-sm-4"><label class="form-label">Latitude</label><input class="form-control" type="number" step="any" min="-90" max="90" name="photo[<?= (int) $photo['id'] ?>][latitude]" value="<?= View::e($photo['latitude'] ?? '') ?>"></div>
                                    <div class="col-sm-4"><label class="form-label">Longitude</label><input class="form-control" type="number" step="any" min="-180" max="180" name="photo[<?= (int) $photo['id'] ?>][longitude]" value="<?= View::e($photo['longitude'] ?? '') ?>"></div>
                                </div>
                                <?php if (Auth::can('damage_assessment.photos.delete')): ?>
                                    <div class="border-top mt-3 pt-3">
                                        <label class="form-label" for="photo-delete-reason-<?= (int) $photo['id'] ?>">Deletion reason</label>
                                        <div class="input-group"><input id="photo-delete-reason-<?= (int) $photo['id'] ?>" class="form-control" name="delete_reason[<?= (int) $photo['id'] ?>]" minlength="5" maxlength="500" placeholder="Why this individual photo should be removed"><button class="btn btn-outline-danger" name="photo_id" value="<?= (int) $photo['id'] ?>" formaction="<?= Url::to('damage-assessments/photos/delete') ?>" formmethod="post" onclick="return confirm('Delete this individual photo recoverably?');">Delete photo</button></div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <dl class="row small mb-0"><dt class="col-4 text-secondary">Category</dt><dd class="col-8"><?= View::e($photoCategories[$photo['view_category'] ?? ''] ?? ucfirst((string) $photo['view_category'])) ?></dd><dt class="col-4 text-secondary">Caption</dt><dd class="col-8"><?= View::e($photo['caption'] ?: '—') ?></dd><dt class="col-4 text-secondary">Captured</dt><dd class="col-8"><?= View::e($photo['captured_at'] ?: '—') ?></dd><dt class="col-4 text-secondary">Coordinates</dt><dd class="col-8"><?= $photo['latitude'] !== null ? View::e($photo['latitude'] . ', ' . $photo['longitude']) : '—' ?></dd><dt class="col-4 text-secondary">Location source</dt><dd class="col-8"><?= View::e(ucwords(str_replace('_',' ',$photo['location_source']??'unknown'))) ?><?= $photo['gps_accuracy_meters']!==null?' · ±'.View::e($photo['gps_accuracy_meters']).' m':' · accuracy unknown' ?></dd></dl>
                                <?php if ($showDeletedPhotos): ?>
                                    <div class="alert alert-danger py-2 mt-3 mb-0"><strong>Deleted <?= View::e($photo['deleted_at']) ?></strong><span class="d-block"><?= View::e($photo['delete_reason']) ?></span></div>
                                    <form class="mt-2" method="post" action="<?= Url::to('damage-assessments/photos/restore') ?>"><?= Csrf::field() ?><input type="hidden" name="photo_id" value="<?= (int) $photo['id'] ?>"><label class="form-label" for="photo-restore-reason-<?= (int) $photo['id'] ?>">Restoration reason</label><div class="input-group"><input id="photo-restore-reason-<?= (int) $photo['id'] ?>" class="form-control" name="restore_reason" minlength="5" maxlength="500" required><button class="btn btn-success">Restore</button></div></form>
                                <?php elseif ($photo['duplicate_of_photo_id']): ?>
                                    <div class="alert alert-warning py-2 mt-3 mb-0"><strong>Retained duplicate of photo #<?= (int) $photo['duplicate_of_photo_id'] ?></strong><span class="d-block"><?= View::e($photo['duplicate_reason']) ?></span></div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($canEditPhotoMetadata): ?><div class="card-footer text-end"><button class="btn btn-outline-primary">Save photo details</button></div><?php endif; ?>
    </div>
    <?php if ($canEditPhotoMetadata): ?></form><?php endif; ?>
<?php endif; ?>

<?php if ($editing && !$deleted && Auth::can('damage_assessment.review')): ?>
    <form class="card shadow-sm mb-4" method="post" action="<?= Url::to('damage-assessments/review') ?>">
        <div class="card-body">
            <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $assessmentData['id'] ?>"><input type="hidden" name="record_version" value="<?= (int) $assessmentData['record_version'] ?>">
            <h2 class="h5">Review decision</h2>
            <p class="small text-secondary">Initial severity: <strong><?= View::e(ucfirst($assessmentData['severity'])) ?></strong><?php if ($assessmentData['verified_severity']): ?> · Current verified severity: <strong><?= View::e(ucfirst($assessmentData['verified_severity'])) ?></strong><?php endif; ?></p>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="review-status">Decision</label><select id="review-status" class="form-select" name="status"><?php foreach (['reviewed' => 'Reviewed', 'verified' => 'Verified', 'needs_correction' => 'Needs correction'] as $value => $label): ?><option value="<?= $value ?>" <?= $assessmentData['status'] === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
                <div class="col-md-4"><label class="form-label" for="verified-severity">Verified severity</label><select id="verified-severity" class="form-select" name="verified_severity"><?php foreach (['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'] as $value): ?><option value="<?= $value ?>" <?= ($assessmentData['verified_severity'] ?: $assessmentData['severity']) === $value ? 'selected' : '' ?>><?= ucfirst($value) ?></option><?php endforeach; ?></select><div class="form-text">Applied only when the decision is Verified.</div></div>
                <div class="col-md-4 d-flex align-items-end"><button class="btn btn-outline-primary w-100">Save review</button></div>
                <div class="col-12"><label class="form-label" for="review-notes">Review notes</label><textarea id="review-notes" class="form-control" name="review_notes" maxlength="1000" rows="3" placeholder="Decision context or required corrections"><?= View::e($assessmentData['review_notes'] ?? '') ?></textarea></div>
            </div>
        </div>
    </form>
    <script>(()=>{const status=document.getElementById('review-status'),severity=document.getElementById('verified-severity'),notes=document.getElementById('review-notes');const update=()=>{severity.disabled=status.value!=='verified';notes.required=status.value==='needs_correction';notes.minLength=status.value==='needs_correction'?5:0};status.addEventListener('change',update);update()})();</script>
<?php endif; ?>

<?php if ($editing && $reviews): ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h2 class="h5 mb-0">Review history</h2></div>
        <div class="list-group list-group-flush">
            <?php foreach ($reviews as $review): ?>
                <div class="list-group-item py-3">
                    <div class="d-flex flex-column flex-sm-row justify-content-between gap-1"><strong><?= View::e(ucwords(str_replace('_', ' ', $review['decision']))) ?><?php if ($review['verified_severity']): ?> · <?= View::e(ucfirst($review['verified_severity'])) ?><?php endif; ?></strong><small class="text-secondary"><?= View::e($review['created_at']) ?></small></div>
                    <small class="text-secondary d-block"><?= View::e($review['reviewer_name'] ?: 'Former user') ?></small>
                    <?php if ($review['review_notes']): ?><p class="mb-0 mt-2"><?= nl2br(View::e($review['review_notes'])) ?></p><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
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

<?php if (isset($coordinateText)): ?>
<script>(()=>{const button=document.getElementById('copy-assessment-coordinates');button?.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(<?= json_encode($coordinateText) ?>);button.textContent='Copied'}catch(error){window.prompt('Copy coordinates',<?= json_encode($coordinateText) ?>)}})})();</script>
<?php endif; ?>
<script>(()=>{const form=document.querySelector('form[action$="damage-assessments/save"]');if(!form)return;['latitude','longitude'].forEach(name=>form.elements[name]?.addEventListener('input',()=>{form.elements.location_source.value='manual';const d=new Date(),p=n=>String(n).padStart(2,'0');form.elements.location_captured_at.value=`${d.getFullYear()}-${p(d.getMonth()+1)}-${p(d.getDate())} ${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`}))})();</script>
