<?php use App\Core\{Csrf,Url,View};?>
<section class="card shadow-sm mt-4"><div class="card-header fw-semibold">Agency reporting identifiers</div><div class="card-body">
<div class="d-flex flex-wrap align-items-end gap-3">
<?php if(!empty($nerisModuleEnabled)):?>
<form class="d-flex flex-wrap align-items-end gap-2" method="post" action="<?=View::e(Url::to('agency-admin'))?>"><?=Csrf::field()?><input type="hidden" name="action" value="save-reporting-identity">
<div><label class="form-label mb-1" for="reporting-state">FDID state</label><input id="reporting-state" class="form-control" style="width:5rem" name="fire_department_state" maxlength="2" pattern="[A-Za-z]{2}" value="<?=View::e($organization['fire_department_state']??'')?>" placeholder="OH"></div>
<div><label class="form-label mb-1" for="reporting-fdid">FDID</label><input id="reporting-fdid" class="form-control" style="width:8rem" name="fire_department_id" inputmode="numeric" maxlength="5" pattern="[0-9]{5}" value="<?=View::e($organization['fire_department_id']??'')?>"></div>
<div><label class="form-label mb-1" for="reporting-neris">NERIS Entity ID</label><input id="reporting-neris" class="form-control" style="width:12rem;max-width:100%" name="neris_entity_id" maxlength="10" pattern="[A-Za-z0-9]{10}" value="<?=View::e($nerisIdentity['external_entity_id']??'')?>"></div>
<button class="btn btn-primary">Save FDID / NERIS</button></form>
<?php endif;?>
<?php if(!empty($epcrModuleEnabled)):?>
<form class="d-flex flex-wrap align-items-end gap-2" method="post" action="<?=View::e(Url::to('agency-admin'))?>"><?=Csrf::field()?><input type="hidden" name="action" value="save-epcr-identity">
<div><label class="form-label mb-1" for="reporting-epcr">ePCR agency / service ID</label><input id="reporting-epcr" class="form-control" style="width:16rem;max-width:100%" name="epcr_agency_id" maxlength="100" value="<?=View::e($epcrAgencyId??'')?>"></div><button class="btn btn-primary">Save ePCR</button></form>
<?php endif;?>
</div>
<details class="small text-secondary mt-3"><summary>About these identifiers</summary><p class="mt-2 mb-2">Use identifiers assigned to <?=View::e($organization['name'])?>. Leave unused fields blank. FDID is five digits, including leading zeros; NERIS Entity ID is ten letters or numbers. They identify different systems.</p><p class="mb-2">Changing the NERIS Entity ID resets local enrollment and reporting enablement. Saving the same ID preserves its status. A Site Administrator confirms enrollment separately.</p><p class="mb-0">The ePCR ID is an optional local agency reference assigned by your provider or reporting authority, not an API key or patient report number. Saving these identifiers does not transmit data.</p></details>
</div></section>
