<?php
use App\Core\Migrations;
use App\Core\SafeHtml;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;

$effectiveSeverity = $assessment['verified_severity'] ?: $assessment['severity'];
$title = trim((string) ($assessment['address'] ?: $assessment['location_description'])) ?: 'Assessment ' . substr($assessment['assessment_uuid'], 0, 8);
$label = static fn (?string $value): string => $value ? ucwords(str_replace('_', ' ', $value)) : '—';
$text = static fn (mixed $value): string => trim((string) $value) !== '' ? (string) $value : '—';
$footerCopyright = str_replace('{year}', date('Y'), (string) Settings::get('footer.copyright', '© {year}'));
?>
<div class="no-print d-flex justify-content-end gap-2 mb-3"><button class="btn btn-primary" type="button" onclick="window.print()">Print report</button></div>
<header class="report-header"><div class="d-flex align-items-start gap-3"><?php if($assessment['organization_logo_file']):?><img class="report-agency-logo" src="<?=Url::to('organization-logo?id='.$assessment['organization_id'])?>" alt="<?=View::e($assessment['organization_name'])?> logo"><?php endif;?><div>
    <div class="text-secondary"><?= View::e($assessment['organization_name']) ?></div><?php if($assessment['organization_report_header']):?><div class="small"><?=View::e($assessment['organization_report_header'])?></div><?php endif;?>
    <h1 class="h2 mb-1">Damage Assessment Report</h1>
    <div><strong><?=View::e(View::incidentLabel($assessment['incident_number'],$assessment['incident_name']))?></strong></div>
    <div class="mt-2 fs-5"><?= View::e($title) ?></div><div class="small text-secondary"><?=View::e(implode(' · ',array_filter([$assessment['organization_phone'],$assessment['organization_email'],$assessment['organization_website']])))?></div>
</div></div></header>

<?php if ($assessment['deleted_at'] !== null): ?><div class="alert alert-danger"><strong>Deleted record.</strong> Deleted <?= View::e($assessment['deleted_at']) ?>. Reason: <?= View::e($assessment['delete_reason']) ?></div><?php endif; ?>

<section class="mb-4">
    <h2 class="h5 border-bottom pb-1">Assessment summary</h2>
    <dl class="row mb-0">
        <dt class="col-4 col-md-2">UUID</dt><dd class="col-8 col-md-4"><code><?= View::e($assessment['assessment_uuid']) ?></code></dd>
        <dt class="col-4 col-md-2">Status</dt><dd class="col-8 col-md-4"><?= View::e($label($assessment['status'])) ?></dd>
        <dt class="col-4 col-md-2">Type</dt><dd class="col-8 col-md-4"><?= View::e($label($assessment['assessment_type'])) ?></dd>
        <dt class="col-4 col-md-2">Effective severity</dt><dd class="col-8 col-md-4"><strong><?= View::e($label($effectiveSeverity)) ?></strong></dd>
        <dt class="col-4 col-md-2">Initial severity</dt><dd class="col-8 col-md-4"><?= View::e($label($assessment['severity'])) ?></dd>
        <dt class="col-4 col-md-2">Verified severity</dt><dd class="col-8 col-md-4"><?= View::e($label($assessment['verified_severity'])) ?></dd>
        <dt class="col-4 col-md-2">Submitted</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['submitted_at'])) ?></dd>
        <dt class="col-4 col-md-2">Reviewed</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['reviewed_at'])) ?><?php if ($assessment['reviewed_by_name']): ?> · <?= View::e($assessment['reviewed_by_name']) ?><?php endif; ?></dd>
    </dl>
</section>

<section class="mb-4">
    <h2 class="h5 border-bottom pb-1">Location</h2>
    <dl class="row mb-0">
        <dt class="col-4 col-md-2">Address</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['address'])) ?></dd>
        <dt class="col-4 col-md-2">Description</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['location_description'])) ?></dd>
        <dt class="col-4 col-md-2">Coordinates</dt><dd class="col-8 col-md-4"><?= $assessment['latitude'] !== null ? View::e($assessment['latitude'] . ', ' . $assessment['longitude']) : '—' ?></dd>
        <dt class="col-4 col-md-2">GPS accuracy</dt><dd class="col-8 col-md-4"><?= $assessment['gps_accuracy_meters'] !== null ? View::e($assessment['gps_accuracy_meters']) . ' m' : '—' ?></dd>
        <dt class="col-4 col-md-2">Location source</dt><dd class="col-8 col-md-4"><?= View::e(ucwords(str_replace('_',' ',$assessment['location_source']??'unknown'))) ?></dd>
        <dt class="col-4 col-md-2">Location captured</dt><dd class="col-8 col-md-4"><?= View::e($assessment['location_captured_at']??'—') ?></dd>
        <dt class="col-4 col-md-2">Property/use</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['property_use'])) ?></dd>
        <dt class="col-4 col-md-2">Occupancy</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['occupancy_status'])) ?></dd>
        <dt class="col-4 col-md-2">Access</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['access_status'])) ?></dd>
        <dt class="col-4 col-md-2">Affected units / people</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['affected_units'])) ?> / <?= View::e($text($assessment['affected_people'])) ?></dd>
    </dl>
</section>

<section class="mb-4">
    <h2 class="h5 border-bottom pb-1">Conditions and needs</h2>
    <?php foreach (['immediate_hazards' => 'Immediate hazards', 'utility_conditions' => 'Utility conditions', 'needs_referrals' => 'Needs and referrals', 'field_notes' => 'Field notes'] as $key => $heading): ?>
        <div class="mb-3"><strong><?= $heading ?></strong><div><?= nl2br(View::e($text($assessment[$key]))) ?></div></div>
    <?php endforeach; ?>
</section>

<section class="mb-4">
    <h2 class="h5 border-bottom pb-1">Record provenance</h2>
    <dl class="row mb-0">
        <dt class="col-4 col-md-2">Created</dt><dd class="col-8 col-md-4"><?= View::e($assessment['created_at']) ?><?php if ($assessment['created_by_name']): ?> · <?= View::e($assessment['created_by_name']) ?><?php endif; ?></dd>
        <dt class="col-4 col-md-2">Updated</dt><dd class="col-8 col-md-4"><?= View::e($assessment['updated_at']) ?><?php if ($assessment['updated_by_name']): ?> · <?= View::e($assessment['updated_by_name']) ?><?php endif; ?></dd>
        <dt class="col-4 col-md-2">Record version</dt><dd class="col-8 col-md-4"><?= (int) $assessment['record_version'] ?></dd>
        <dt class="col-4 col-md-2">Field device</dt><dd class="col-8 col-md-4"><?= View::e($text($assessment['device_label'])) ?></dd>
    </dl>
</section>

<section class="mb-4">
    <h2 class="h5 border-bottom pb-1">Review history</h2>
    <?php if ($reviews): ?><table class="table table-sm"><thead><tr><th>Time</th><th>Decision</th><th>Verified severity</th><th>Reviewer</th><th>Notes</th></tr></thead><tbody><?php foreach ($reviews as $review): ?><tr><td><?= View::e($review['created_at']) ?></td><td><?= View::e($label($review['decision'])) ?></td><td><?= View::e($label($review['verified_severity'])) ?></td><td><?= View::e($review['reviewer_name'] ?: 'Former user') ?></td><td><?= nl2br(View::e($text($review['review_notes']))) ?></td></tr><?php endforeach; ?></tbody></table><?php else: ?><p class="text-secondary">No review decisions recorded.</p><?php endif; ?>
</section>

<section>
    <h2 class="h5 border-bottom pb-1">Protected photos (<?= count($photos) ?>)</h2>
    <?php if ($photos): ?><div class="row g-3"><?php foreach ($photos as $photo): ?><div class="col-6"><figure class="border rounded p-2 h-100"><img class="img-fluid d-block mx-auto" style="max-height:4.5in;object-fit:contain" src="<?= Url::to('damage-assessments/photo?id=' . $photo['id']) ?>" alt="<?= View::e($photo['caption'] ?: 'Assessment photo') ?>"><figcaption class="small mt-2"><strong><?= View::e($label($photo['view_category'])) ?></strong><?php if ($photo['caption']): ?> · <?= View::e($photo['caption']) ?><?php endif; ?><br><span class="text-secondary">Captured <?= View::e($text($photo['captured_at'])) ?><?php if ($photo['latitude'] !== null): ?> · <?= View::e($photo['latitude'] . ', ' . $photo['longitude']) ?> · <?= View::e(ucwords(str_replace('_',' ',$photo['location_source']??'unknown'))) ?><?= $photo['gps_accuracy_meters']!==null?' ±'.View::e($photo['gps_accuracy_meters']).' m':' · accuracy unknown' ?><?php endif; ?></span></figcaption></figure></div><?php endforeach; ?></div><?php else: ?><p class="text-secondary">No photos attached.</p><?php endif; ?>
</section>

<footer class="mt-5 pt-2 border-top small text-secondary"><?php if($assessment['organization_report_footer']):?><div><?=View::e($assessment['organization_report_footer'])?></div><?php endif;?><div>Generated <?= date('Y-m-d H:i:s T') ?> · Damage Assessment record version <?= (int) $assessment['record_version'] ?><?php if(Settings::get('footer.show_version','1')==='1'): ?> · Application revision <?= View::e(Migrations::APP_VERSION) ?><?php endif; ?></div><div><?= SafeHtml::footer($footerCopyright) ?><?php if(Settings::get('footer.organization')): ?> · <?= View::e(Settings::get('footer.organization')) ?><?php endif; ?><?php if(Settings::get('footer.credit')): ?> · <?= SafeHtml::footer((string)Settings::get('footer.credit')) ?><?php endif; ?></div></footer>
