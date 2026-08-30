<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;

$types = ['County EMA', 'Fire Department', 'EMS', 'Law Enforcement', 'Public Health', 'Public Works', 'Municipality', 'Hospital', 'School', 'Utility', 'Nonprofit', 'Volunteer Organization', 'State Agency', 'Federal Agency', 'Private Partner', 'Other'];
?>
<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4">
    <div><h1 class="h2">Pager Identity Mappings</h1><p class="text-secondary mb-0">Review unresolved filename identities and retain approved, mapped, ignored, test, and rejected decisions as history.</p></div>
    <a class="btn btn-outline-primary align-self-start" href="<?= Url::to('pager-audio') ?>">Pager Audio queue</a>
</div>
<ul class="nav nav-tabs mb-4"><?php foreach(['pending'=>'Pending','approved'=>'Approved / mapped','closed'=>'Other dispositions','all'=>'All'] as $value=>$label):?><li class="nav-item"><a class="nav-link <?=$filter===$value?'active':''?>" href="<?=Url::to('admin/pager-audio/agencies?filter='.$value)?>"><?=View::e($label)?> <span class="badge text-bg-<?=$value==='pending'&&$counts[$value]?'warning':'secondary'?>"><?=(int)$counts[$value]?></span></a></li><?php endforeach;?></ul>
<div class="alert alert-warning"><strong>Review before approval.</strong> A key may represent a new organization, an alias, an alert group, a pager-test identifier, or a recorder mistake. Approval creates a review-only filename rule; automatic incident creation remains off until its defaults are deliberately configured.</div>
<?php foreach ($candidates as $candidate): ?>
<section class="card shadow-sm mb-4">
    <div class="card-header d-flex flex-column flex-md-row justify-content-between gap-2"><div><strong><code><?= View::e($candidate['filename_key']) ?></code></strong> · <?= View::e($candidate['suggested_name']) ?></div><span class="badge text-bg-<?= $candidate['status'] === 'pending' ? 'warning' : 'secondary' ?> align-self-start"><?= View::e(str_replace('_', ' ', ucfirst($candidate['status']))) ?></span></div>
    <div class="card-body">
        <div class="row g-3 mb-3"><div class="col-md-3"><small class="text-secondary d-block">First detected</small><?= View::e($candidate['first_detected_at']) ?></div><div class="col-md-3"><small class="text-secondary d-block">Last detected</small><?= View::e($candidate['last_detected_at']) ?></div><div class="col-md-2"><small class="text-secondary d-block">Recordings</small><?= (int) $candidate['detection_count'] ?></div><div class="col-md-4"><small class="text-secondary d-block">Decision</small><?= View::e($candidate['review_notes'] ?: 'Awaiting review') ?></div></div>
        <?php if ($candidate['status'] === 'pending'): ?>
        <div class="row g-4">
            <div class="col-lg-7"><form method="post" action="<?= Url::to('admin/pager-audio/agencies/approve') ?>" class="border rounded p-3 h-100">
                <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $candidate['id'] ?>"><h3 class="h6">Approve or map identity</h3>
                <div class="form-check mb-2"><input class="form-check-input" type="radio" name="mode" value="new" id="new-<?= (int) $candidate['id'] ?>" checked><label class="form-check-label" for="new-<?= (int) $candidate['id'] ?>">Create a new organization</label></div>
                <div class="row g-2 mb-3"><div class="col-md-7"><input class="form-control" name="organization_name" maxlength="190" value="<?= View::e($candidate['suggested_name']) ?>" aria-label="Official organization name"></div><div class="col-md-5"><select class="form-select" name="organization_type" aria-label="Organization type"><?php foreach ($types as $type): ?><option><?= View::e($type) ?></option><?php endforeach; ?></select></div></div>
                <div class="form-check mb-2"><input class="form-check-input" type="radio" name="mode" value="existing" id="existing-<?= (int) $candidate['id'] ?>"><label class="form-check-label" for="existing-<?= (int) $candidate['id'] ?>">Map to an existing organization</label></div>
                <select class="form-select mb-3" name="organization_id"><option value="">Choose existing organization…</option><?php foreach ($organizations as $organization): ?><option value="<?= (int) $organization['id'] ?>"><?= View::e($organization['name'] . ' · ' . $organization['type']) ?></option><?php endforeach; ?></select>
                <input class="form-control mb-3" name="review_notes" maxlength="500" placeholder="Review notes"><button class="btn btn-primary">Approve and create review rule</button>
            </form></div>
            <div class="col-lg-5"><form method="post" action="<?= Url::to('admin/pager-audio/agencies/ignore') ?>" class="border rounded p-3 h-100">
                <?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $candidate['id'] ?>"><h3 class="h6">Other disposition</h3>
                <select class="form-select mb-3" name="disposition" required><option value="ignored">Ignore this identifier</option><option value="test_identifier">Pager-test identifier</option><option value="alert_group">Alert group; keep for later configuration</option><option value="rejected">Reject recorder identifier</option></select>
                <textarea class="form-control mb-3" name="reason" minlength="5" maxlength="500" placeholder="Required reason" required></textarea><button class="btn btn-outline-danger">Save disposition</button>
            </form></div>
        </div>
        <?php else: ?>
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
            <p class="mb-0"><strong>Mapped organization:</strong> <?= View::e($candidate['approved_organization_name'] ?: 'None') ?><?php if ($candidate['approved_rule_name']): ?> · <strong>Rule:</strong> <?= View::e($candidate['approved_rule_name']) ?><?php endif; ?></p>
            <?php if (in_array($candidate['status'], ['approved', 'mapped'], true) && $candidate['approved_rule_id']): ?><form method="post" action="<?= Url::to('admin/pager-audio/agencies/reprocess') ?>"><?= Csrf::field() ?><input type="hidden" name="id" value="<?= (int) $candidate['id'] ?>"><button class="btn btn-outline-primary" <?= (int) $candidate['unresolved_count'] === 0 ? 'disabled' : '' ?>>Reprocess <?= (int) $candidate['unresolved_count'] ?> unresolved recording<?= (int) $candidate['unresolved_count'] === 1 ? '' : 's' ?></button></form><?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?php endforeach; ?>
<?php if (!$candidates): ?><div class="alert alert-light border text-center"><?=$filter==='pending'?'No Pager identities are awaiting review.':'No Pager identity mappings match this filter.'?></div><?php endif; ?>
