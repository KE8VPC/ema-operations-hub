<?php
use App\Core\Auth;
use App\Core\Url;
use App\Core\View;

$showDeleted = (bool) ($showDeleted ?? false);
$incidentOptions = $incidentOptions ?? [];
$statusClass = static fn (string $status): string => $status === 'verified' ? 'success' : ($status === 'needs_correction' ? 'danger' : 'secondary');
$assessmentName = static fn (array $assessment): string => trim((string) ($assessment['address'] ?: $assessment['location_description'])) ?: 'Assessment ' . substr($assessment['assessment_uuid'], 0, 8);
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2"><?= $showDeleted ? 'Deleted damage assessments' : 'Damage assessments' ?></h1>
        <p class="text-secondary mb-0">Organization-owned field observations, protected photos, review, and verification.</p>
    </div>
    <div class="d-flex flex-wrap gap-2 align-self-start">
        <?php if (Auth::can('damage_assessment.restore')): ?>
            <a class="btn btn-outline-secondary" href="<?= Url::to($showDeleted ? 'damage-assessments' : 'damage-assessments?deleted=1') ?>">
                <?= $showDeleted ? 'View active' : 'View deleted' ?>
            </a>
        <?php endif; ?>
        <?php if (Auth::can('damage_assessment.create') && !$showDeleted): ?>
            <a class="btn btn-primary" href="<?= Url::to('field-assessment') ?>">Open field app</a>
        <?php endif; ?>
    </div>
</div>

<?php if (Auth::can('damage_assessment.export') && $incidentOptions): ?>
    <form class="card card-body shadow-sm mb-4" method="get" action="<?= Url::to('damage-assessments/export') ?>">
        <div class="row g-2 align-items-end">
            <div class="col-md"><label class="form-label" for="export-incident">Incident CSV export</label><select id="export-incident" class="form-select" name="incident_id" required><?php foreach ($incidentOptions as $incidentId => $incidentLabel): ?><option value="<?= (int) $incidentId ?>"><?= View::e($incidentLabel) ?></option><?php endforeach; ?></select></div>
            <?php if ($showDeleted): ?><input type="hidden" name="include_deleted" value="1"><?php endif; ?>
            <div class="col-md-auto"><button class="btn btn-outline-primary w-100">Download <?= $showDeleted ? 'complete' : 'active' ?> CSV</button></div>
        </div>
        <div class="form-text">Exports only incidents and assessments you are authorized to view. Spreadsheet-formula prefixes are neutralized.</div>
    </form>
<?php endif; ?>

<div class="d-lg-none">
    <?php foreach ($assessments as $assessment): ?>
        <article class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <a class="fw-semibold" href="<?= Url::to('damage-assessments/form?id=' . $assessment['id']) ?>">
                            <?= View::e($assessmentName($assessment)) ?>
                        </a>
                        <small class="d-block text-secondary"><?= View::e($assessment['incident_number'] . ' · ' . $assessment['incident_name']) ?></small>
                    </div>
                    <?php if ($showDeleted): ?>
                        <span class="badge text-bg-danger">Deleted</span>
                    <?php else: ?>
                        <span class="badge text-bg-<?= $statusClass($assessment['status']) ?>"><?= View::e(ucwords(str_replace('_', ' ', $assessment['status']))) ?></span>
                    <?php endif; ?>
                </div>
                <dl class="row small mb-0 mt-3">
                    <dt class="col-5 text-secondary">Organization</dt><dd class="col-7"><?= View::e($assessment['organization_name']) ?></dd>
                    <dt class="col-5 text-secondary">Type / severity</dt><dd class="col-7"><?= View::e(ucfirst($assessment['assessment_type']) . ' · ' . ucfirst($assessment['verified_severity'] ?: $assessment['severity'])) ?></dd>
                    <dt class="col-5 text-secondary">Photos</dt><dd class="col-7"><?= (int) $assessment['photo_count'] ?></dd>
                    <dt class="col-5 text-secondary">Coordinates</dt><dd class="col-7"><?= $assessment['latitude'] !== null ? View::e($assessment['latitude'] . ', ' . $assessment['longitude']) : '—' ?></dd>
                    <dt class="col-5 text-secondary"><?= $showDeleted ? 'Deleted' : 'Updated' ?></dt><dd class="col-7"><?= View::e($showDeleted ? $assessment['deleted_at'] : $assessment['updated_at']) ?></dd>
                </dl>
                <?php if ($showDeleted): ?>
                    <div class="border-top pt-2 mt-2 small">
                        <span class="text-secondary">Reason:</span> <?= View::e($assessment['delete_reason']) ?>
                        <?php if ($assessment['deleted_by_name']): ?><span class="d-block text-secondary">By <?= View::e($assessment['deleted_by_name']) ?></span><?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$assessments): ?><div class="card card-body text-center text-secondary">No <?= $showDeleted ? 'deleted' : 'active' ?> damage assessments are visible.</div><?php endif; ?>
</div>

<div class="card shadow-sm d-none d-lg-block">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Assessment / location</th><th>Incident</th><th>Organization</th><th>Type</th><th>Severity</th><th>Photos</th><th>Status</th><th><?= $showDeleted ? 'Deleted' : 'Updated' ?></th></tr></thead>
            <tbody>
            <?php foreach ($assessments as $assessment): ?>
                <tr>
                    <td>
                        <a class="fw-semibold" href="<?= Url::to('damage-assessments/form?id=' . $assessment['id']) ?>"><?= View::e($assessmentName($assessment)) ?></a>
                        <small class="d-block text-secondary"><code><?= View::e(substr($assessment['assessment_uuid'], 0, 8)) ?></code></small>
                        <?php if ($assessment['latitude'] !== null): ?><small class="d-block text-secondary"><?= View::e($assessment['latitude'] . ', ' . $assessment['longitude']) ?></small><?php endif; ?>
                        <?php if ($showDeleted): ?><small class="d-block text-danger"><?= View::e($assessment['delete_reason']) ?></small><?php endif; ?>
                    </td>
                    <td><?= View::e($assessment['incident_number'] . ' · ' . $assessment['incident_name']) ?></td>
                    <td><?= View::e($assessment['organization_name']) ?></td>
                    <td><?= View::e(ucfirst($assessment['assessment_type'])) ?></td>
                    <td><?= View::e(ucfirst($assessment['verified_severity'] ?: $assessment['severity'])) ?></td>
                    <td><?= (int) $assessment['photo_count'] ?></td>
                    <td><span class="badge text-bg-<?= $showDeleted ? 'danger' : $statusClass($assessment['status']) ?>"><?= $showDeleted ? 'Deleted' : View::e(ucwords(str_replace('_', ' ', $assessment['status']))) ?></span></td>
                    <td><?= View::e($showDeleted ? $assessment['deleted_at'] : $assessment['updated_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$assessments): ?><tr><td colspan="8" class="text-center text-secondary py-4">No <?= $showDeleted ? 'deleted' : 'active' ?> damage assessments are visible.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
