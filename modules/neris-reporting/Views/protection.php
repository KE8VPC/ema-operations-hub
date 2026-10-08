<?php
use App\Core\{Auth,Csrf,View,Url,NerisAgencyReports,NerisProtectionDetails};
$canEdit=(bool)$agency['can_edit']&&Auth::can('neris_reports.edit');
?>
<div class="d-flex flex-wrap justify-content-between gap-3 mb-4"><div><h1 class="h2">Alarms and installed suppression</h1><p><?=View::e($incident['name'].' / '.$agency['name'])?></p></div><a class="btn btn-outline-secondary" href="<?=View::e(Url::to(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id'])))?>">Back to agency response</a></div>
<p><a href="<?=View::e(Url::to('help?section=integration&q=Alarm+and+suppression+details'))?>">Help with alarm and suppression details</a></p>
<p>Record the systems installed at the fire location. Leave unknown facts blank. These are building protection systems; unit tools and tasks are recorded separately.</p>
<?php if(!NerisProtectionDetails::applicable($report)):?><p class="alert alert-info">No structure-fire reporting type is selected for this agency. You can prepare a draft; it will remain inactive until a structure-fire type is selected.</p><?php endif;?>
<form method="post" action="<?=Url::to('incidents/neris/protection')?>"><?=Csrf::field()?><input type="hidden" name="incident_id" value="<?=$incident['id']?>"><input type="hidden" name="organization_id" value="<?=$agency['id']?>"><input type="hidden" name="protection_details_present" value="1"><input type="hidden" name="protection_version" value="<?=hash('sha256',(string)($report['protection_details_json']??''))?>">
<fieldset <?=$canEdit?'':'disabled'?>>
<?php foreach(NerisProtectionDetails::reference()['roots'] as $key=>$schema):?><section class="card mb-4"><div class="card-body"><h2 class="h5"><?=View::e(NerisProtectionDetails::label($key))?></h2><?php if($key==='cooking_fire_suppression'):?><p class="form-text">Applies to the confined cooking-appliance fire reporting type.</p><?php endif;NerisProtectionDetails::render(['$ref'=>'#/components/schemas/'.$schema],'protection['.$key.']',$protectionDetails['details'][$key]??null,'Presence');?></div></section><?php endforeach;?>
<label class="form-label" for="protection-notes">Source / review notes</label><textarea class="form-control mb-3" id="protection-notes" name="protection_notes" maxlength="1000" rows="3"><?=View::e($protectionDetails['notes']??'')?></textarea><label class="d-flex gap-2 mb-3"><input type="checkbox" name="protection_reviewed" value="1" <?=!empty($protectionDetails['reviewed'])?'checked':''?>>I reviewed these protection-system details for <?=View::e($agency['name'])?>.</label>
<?php if($canEdit):?><button class="btn btn-primary mb-4">Save alarm and suppression details</button><?php endif;?></fieldset></form>
<script src="<?=View::e(Url::to('public/assets/neris-protection.js?v=1'))?>" defer></script>
