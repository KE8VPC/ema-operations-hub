<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\ModuleRegistry;
use App\Core\Url;
use App\Core\View;

$mapEnabled = (bool) (ModuleRegistry::get('operational-map')['enabled'] ?? false);
$documentsEnabled = (bool) (ModuleRegistry::get('agency-procedures')['enabled'] ?? false);
$cadEnabled = (bool) (ModuleRegistry::get('active911-cad')['enabled'] ?? false);
$situationalEnabled = (bool) (ModuleRegistry::get('situational-awareness')['enabled'] ?? false);
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Agency administration</h1>
        <p class="text-secondary mb-0">Manage <?= View::e($organization['name']) ?> without site-wide or cross-agency access.</p>
    </div>
    <div class="d-flex gap-2 align-self-start"><?php if(isset(ModuleRegistry::enabled()['help-center'])&&Auth::can('help-center.view')):?><a class="btn btn-outline-secondary" href="<?=Url::to('help?q='.rawurlencode('Agency Administration'))?>">Help</a><?php endif;?><span class="badge text-bg-primary align-self-center">Agency scoped</span></div>
</div>

<div class="card card-body mb-4"><div class="d-flex flex-column flex-sm-row justify-content-between gap-3"><div><h2 class="h5">Themes and branding</h2><p class="text-secondary mb-0">Choose your agency style, navigation layout and logo, or follow the site defaults.</p></div><a class="btn btn-outline-primary align-self-start" href="<?=Url::to('agency-admin/appearance')?>">Choose appearance</a></div></div>
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
        <h2 class="h5">Agency maps</h2>
        <p class="text-secondary small mb-3"><?= number_format($counts['maps']) ?> owned workspace<?= $counts['maps'] === 1 ? '' : 's' ?>.</p>
        <?php if (Auth::can('mapping.view') && $mapEnabled): ?>
            <a class="btn btn-outline-primary" href="<?= Url::to('operational-map/workspaces') ?>">Manage agency maps</a>
        <?php else: ?><span class="text-secondary">Operational Mapping is unavailable.</span><?php endif; ?>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
        <h2 class="h5">Document Library</h2>
        <p class="text-secondary small mb-3"><?= number_format($counts['documents']) ?> organization document<?= $counts['documents'] === 1 ? '' : 's' ?>.</p>
        <?php if (Auth::can('procedures.manage') && $documentsEnabled): ?>
            <a class="btn btn-outline-primary" href="<?= Url::to('procedures/manage') ?>">Manage documents</a>
        <?php elseif (Auth::can('procedures.view') && $documentsEnabled): ?>
            <a class="btn btn-outline-primary" href="<?= Url::to('procedures') ?>">Open library</a>
        <?php else: ?><span class="text-secondary">Document Library is unavailable.</span><?php endif; ?>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
        <h2 class="h5">Active911 call intake</h2>
        <p class="text-secondary small mb-3"><?= number_format($counts['connections']) ?> agency connection<?= $counts['connections'] === 1 ? '' : 's' ?>.</p>
        <?php if ($cadEnabled): ?>
            <a class="btn btn-outline-primary" href="<?= Url::to('agency-admin/active911') ?>">Set up call intake</a>
        <?php else: ?><span class="text-secondary">Active911 call intake is unavailable.</span><?php endif; ?>
    </div></div></div>
    <div class="col-md-4"><div class="card h-100 shadow-sm"><div class="card-body">
        <h2 class="h5">Situational dashboards</h2>
        <p class="text-secondary small mb-3">Create dashboards owned by this agency and open dashboards shared by the Site Administrator.</p>
        <?php if ($situationalEnabled && Auth::can('situational_awareness.view')): ?><a class="btn btn-outline-primary" href="<?= Url::to('agency-admin/dashboards') ?>">Manage dashboards</a><?php else: ?><span class="text-secondary">Situational Awareness is unavailable.</span><?php endif; ?>
    </div></div></div>
</div>

<form class="card shadow-sm" method="post" action="<?= Url::to('agency-admin') ?>">
    <div class="card-header fw-semibold">Agency details</div>
    <div class="card-body row g-3">
        <?= Csrf::field() ?>
        <div class="col-md-4"><label class="form-label">Agency</label><input class="form-control" value="<?= View::e($organization['name']) ?>" disabled><div class="form-text">Agency identity and status are maintained by a System Administrator.</div></div>
        <div class="col-md-4"><label class="form-label">Abbreviation</label><input class="form-control" name="abbreviation" maxlength="40" value="<?= View::e($organization['abbreviation'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Contact name</label><input class="form-control" name="contact_name" maxlength="150" value="<?= View::e($organization['contact_name'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Non-emergency phone</label><input class="form-control" name="non_emergency_phone" maxlength="50" value="<?= View::e($organization['non_emergency_phone'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Dispatch phone</label><input class="form-control" name="dispatch_phone" maxlength="50" value="<?= View::e($organization['dispatch_phone'] ?? '') ?>"></div>
        <div class="col-md-4"><label class="form-label">Contact email</label><input class="form-control" name="contact_email" type="email" maxlength="190" value="<?= View::e($organization['contact_email'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Website</label><input class="form-control" name="website" type="url" maxlength="255" value="<?= View::e($organization['website'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">County</label><input class="form-control" name="county" maxlength="100" value="<?= View::e($organization['county'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">State</label><input class="form-control" name="state" maxlength="40" value="<?= View::e($organization['state'] ?? '') ?>"></div>
        <div class="col-md-6"><label class="form-label">Mailing address</label><textarea class="form-control" name="mailing_address" rows="2" maxlength="500"><?= View::e($organization['mailing_address'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Physical address</label><textarea class="form-control" name="physical_address" rows="2" maxlength="500"><?= View::e($organization['physical_address'] ?? '') ?></textarea></div>
        <?php if($cadEnabled): ?><div class="col-12"><div class="border rounded p-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="allow_shared_dispatch_incident_creation" value="1" id="shared-dispatch-create" <?=!empty($organization['allow_shared_dispatch_incident_creation'])?'checked':''?>><label class="form-check-label" for="shared-dispatch-create">Allow a shared dispatch connection to create incidents for this agency</label></div><div class="form-text">Off by default. Shared calls can still be reviewed, but another agency’s Active911 connection cannot create an incident owned by this agency unless this is enabled.</div></div></div><?php endif; ?>
    </div>
    <div class="card-footer"><button class="btn btn-primary">Save agency details</button></div>
</form>

<?php if(!empty($nerisModuleEnabled)):require ROOT_PATH.'/app/Views/admin/agency-reporting-identity.php';endif;?>

<?php if(!empty($nerisModuleEnabled)):require ROOT_PATH.'/app/Views/admin/agency-neris-suggestions.php';endif;?>
