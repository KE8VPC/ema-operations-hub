<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
$editing = (bool) $incident;
?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-4"><h1 class="h2 mb-0"><?=$editing ? 'Edit incident' : 'Create incident'?></h1><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&Auth::can('help-center.view')):?><a class="btn btn-outline-secondary align-self-start" href="<?=Url::to('help?q='.rawurlencode('Incident workflow'))?>">Help</a><?php endif;?></div>
<form method="post" action="<?=Url::to($editing ? 'incidents/edit' : 'incidents/create')?>" class="card shadow-sm"><div class="card-body"><?=Csrf::field()?><?php if ($editing): ?><input type="hidden" name="id" value="<?=$incident['id']?>"><?php endif; ?><div class="row g-3">
    <div class="col-md-8"><label class="form-label">Incident name</label><input class="form-control" name="name" maxlength="190" value="<?=View::e($incident['name'] ?? '')?>" required></div>
    <div class="col-md-4">
        <label class="form-label">Owning organization</label>
        <?php if ($editing) { ?>
            <input type="hidden" name="organization_id" value="<?=(int)$incident['organization_id']?>">
            <div class="form-control-plaintext"><?=View::e($incident['organization_name'])?></div>
            <?php if (Auth::isSystemAdmin() && !\App\Core\SingleAgencyMode::enabled()) { ?>
                <a href="<?=Url::to('admin/incidents/reassign?id='.(int)$incident['id'])?>">Correct owning agency</a>
            <?php } elseif (Auth::isSystemAdmin()) { ?>
                <small class="text-secondary">This single-agency installation has one incident-owning agency.</small>
            <?php } else { ?>
                <small class="text-secondary">Ask the Site Administrator to correct the owning agency.</small>
            <?php } ?>
        <?php } elseif (\App\Core\SingleAgencyMode::enabled()) { ?>
            <div class="form-control-plaintext"><?=View::e($organizations[0]['name'] ?? 'Agency not configured')?></div>
            <input type="hidden" name="organization_id" value="<?=(int)($organizations[0]['id'] ?? 0)?>">
        <?php } else { ?>
            <?php $installationAgencyField='organization_id';require ROOT_PATH.'/app/Views/shared/installation-agency.php';?>
        <?php } ?>
    </div>
    <div class="col-md-4"><label class="form-label">Type</label><select class="form-select" name="type_id" required><?php foreach ($types as $value): ?><option value="<?=$value['id']?>" <?=($incident['type_id'] ?? 0) == $value['id'] ? 'selected' : ''?>><?=View::e($value['name'])?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status_id" required><?php foreach ($statuses as $value): ?><option value="<?=$value['id']?>" <?=($incident['status_id'] ?? 0) == $value['id'] ? 'selected' : ''?>><?=View::e($value['name'])?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Priority</label><select class="form-select" name="priority_id" required><?php foreach ($priorities as $value): ?><option value="<?=$value['id']?>" <?=($incident['priority_id'] ?? 0) == $value['id'] ? 'selected' : ''?>><?=View::e($value['name'])?></option><?php endforeach; ?></select></div>
    <div class="col-md-4"><label class="form-label">Classification</label><select class="form-select" name="record_classification"><?php foreach (['Operational','Exercise','Training','Test'] as $classification): ?><option <?=($incident['record_classification'] ?? 'Operational') === $classification ? 'selected' : ''?>><?=$classification?></option><?php endforeach; ?></select></div>
    <div class="col-12"><label class="form-label">Description / initial report</label><textarea class="form-control" name="description" rows="4"><?=View::e($incident['description'] ?? '')?></textarea></div>
    <div class="col-md-8"><label class="form-label">Address</label><input class="form-control" name="address" maxlength="255" value="<?=View::e($incident['address'] ?? '')?>"></div>
    <div class="col-md-4"><label class="form-label">Incident commander</label><input class="form-control" name="incident_commander" maxlength="150" value="<?=View::e($incident['incident_commander'] ?? '')?>"></div>
    <div class="col-12"><label class="form-label">Location description</label><input class="form-control" name="location_description" maxlength="255" value="<?=View::e($incident['location_description'] ?? '')?>"></div>
    <div class="col-md-3"><label class="form-label" for="incident-latitude">Latitude</label><input id="incident-latitude" class="form-control" type="number" min="-90" max="90" step="any" name="latitude" value="<?=View::e($incident['latitude'] ?? '')?>"></div>
    <div class="col-md-3"><label class="form-label" for="incident-longitude">Longitude</label><input id="incident-longitude" class="form-control" type="number" min="-180" max="180" step="any" name="longitude" value="<?=View::e($incident['longitude'] ?? '')?>"></div>
    <?php if(!$editing):?><div class="col-12" data-incident-geolocation>
        <button type="button" class="btn btn-outline-primary" data-location-request>Use my location</button>
        <p class="form-text mb-2" data-location-status role="status" aria-live="polite" aria-atomic="true">Location is requested only when clicked. Your device location may differ from the incident location. Coordinates are sent only when you save the incident.</p>
        <div class="alert alert-info" data-location-preview hidden><p class="mb-2" data-location-result></p><div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-primary" data-location-apply>Use these coordinates</button><button type="button" class="btn btn-outline-secondary" data-location-cancel>Keep entered coordinates</button></div></div>
    </div><?php endif;?>
    <div class="col-md-3"><label class="form-label">Reported</label><input class="form-control" type="datetime-local" name="reported_at" value="<?=!empty($incident['reported_at']) ? date('Y-m-d\TH:i', strtotime($incident['reported_at'])) : ''?>"></div>
    <div class="col-md-3"><label class="form-label">Opened</label><input class="form-control" type="datetime-local" name="opened_at" value="<?=!empty($incident['opened_at']) ? date('Y-m-d\TH:i', strtotime($incident['opened_at'])) : date('Y-m-d\TH:i')?>"></div>
    <?php if (Auth::can('incidents.view_restricted') || Auth::isSystemAdmin()): ?><div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_restricted" value="1" id="restricted" <?=($incident['is_restricted'] ?? 0) ? 'checked' : ''?>><label class="form-check-label" for="restricted">Restricted incident</label></div></div><?php endif; ?>
</div></div><div class="card-footer d-flex justify-content-between"><a class="btn btn-outline-secondary" href="<?=Url::to('incidents')?>">Cancel</a><button class="btn btn-primary">Save incident</button></div></form>

<?php if(!$editing):?><script src="<?=View::e(Url::to('public/assets/incident-location.js?v=1'))?>" defer></script><?php endif;?>
