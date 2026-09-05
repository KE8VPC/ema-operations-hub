<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
$editing = (bool) $narrative;
$submitted = $editing && $narrative['status'] !== 'draft';
$reportingAgencyName = 'Assigned agency';
if ($editing) foreach ($narrativeOrganizations as $organization) if ((int) $organization['id'] === (int) $narrative['organization_id']) $reportingAgencyName = $organization['name'];
?>
<div class="mb-4"><div class="text-secondary"><?=View::e(View::incidentLabel($incident['incident_number'],$incident['name'],$incident['opened_at']??null))?></div><h1 class="h2"><?=$editing ? 'Edit' : 'Add'?> unit narrative</h1></div>
<form class="card shadow-sm" method="post" action="<?=Url::to('incidents/narrative/save')?>"><div class="card-body"><?=Csrf::field()?><input type="hidden" name="incident_id" value="<?=$incident['id']?>"><?php if ($editing): ?><input type="hidden" name="id" value="<?=$narrative['id']?>"><?php endif; ?><div class="row g-3">
    <?php if (!$editing): ?><div class="col-md-4"><label class="form-label">Reporting agency</label><select class="form-select" id="narrative-organization" name="organization_id" required><?php foreach ($narrativeOrganizations as $organization): ?><option value="<?=$organization['id']?>" data-unit-identifier="<?=View::e($organization['unit_identifier']??'')?>" <?=(int)$organization['id']===(int)(Auth::user()['organization_id']??0)?'selected':''?>><?=View::e($organization['name'])?></option><?php endforeach; ?></select><div class="form-text">The narrative remains attributed to this agency.</div></div><?php else: ?><div class="col-md-4"><label class="form-label">Reporting agency</label><input class="form-control" value="<?=View::e($reportingAgencyName)?>" disabled></div><?php endif; ?>
    <div class="col-md-4"><label class="form-label">Unit / member ID / apparatus</label><input class="form-control" id="narrative-unit-name" name="unit_name" maxlength="150" value="<?=View::e($narrative['unit_name'] ?? $defaultUnitIdentifier ?? '')?>"><div class="form-text">Defaults to your identifier for the selected agency; you can replace it with the responding unit or apparatus.</div></div>
    <div class="col-md-4"><label class="form-label">Save as</label><select class="form-select" name="status"><option value="draft" <?=($narrative['status'] ?? 'draft') === 'draft' ? 'selected' : ''?>>Draft</option><option value="submitted" <?=($narrative['status'] ?? '') === 'submitted' ? 'selected' : ''?>>Submitted official narrative</option></select></div>
    <div class="col-md-4"><label class="form-label">Response time</label><input class="form-control" type="datetime-local" name="response_at" value="<?=!empty($narrative['response_at']) ? date('Y-m-d\TH:i', strtotime($narrative['response_at'])) : ''?>"></div>
    <div class="col-md-4"><label class="form-label">Arrival time</label><input class="form-control" type="datetime-local" name="arrival_at" value="<?=!empty($narrative['arrival_at']) ? date('Y-m-d\TH:i', strtotime($narrative['arrival_at'])) : ''?>"></div>
    <div class="col-md-4"><label class="form-label">Clear time</label><input class="form-control" type="datetime-local" name="clear_at" value="<?=!empty($narrative['clear_at']) ? date('Y-m-d\TH:i', strtotime($narrative['clear_at'])) : ''?>"></div>
    <div class="col-12"><label class="form-label">Narrative</label><textarea class="form-control" name="narrative_text" rows="12" maxlength="100000" required><?=View::e($narrative['narrative_text'] ?? '')?></textarea></div>
    <?php if ($submitted): ?><div class="col-12"><label class="form-label">Amendment reason</label><input class="form-control" name="change_reason" minlength="5" maxlength="500" required><div class="form-text">The previous narrative is preserved as an immutable revision.</div></div><?php endif; ?>
    <div class="col-12"><label><input type="checkbox" name="is_restricted" value="1" <?=($narrative['is_restricted'] ?? 0) ? 'checked' : ''?>> Restricted narrative</label></div>
</div></div><div class="card-footer d-flex justify-content-between"><a class="btn btn-outline-secondary" href="<?=Url::to('incidents/view?id='.$incident['id'])?>">Cancel</a><button class="btn btn-primary">Save narrative</button></div></form>
<?php if (!$editing): ?><script>
(() => {
    const organization = document.getElementById('narrative-organization');
    const unit = document.getElementById('narrative-unit-name');
    if (!organization || !unit) return;
    let automaticValue = unit.value;
    organization.addEventListener('change', () => {
        const nextValue = organization.selectedOptions[0]?.dataset.unitIdentifier || '';
        if (unit.value === '' || unit.value === automaticValue) unit.value = nextValue;
        automaticValue = unit.value === nextValue ? nextValue : '';
    });
    unit.addEventListener('input', () => { if (unit.value !== automaticValue) automaticValue = ''; });
})();
</script><?php endif; ?>
