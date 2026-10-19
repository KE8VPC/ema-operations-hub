<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
$dt=static fn($value):string=>$value?date('Y-m-d\TH:i',strtotime((string)$value)):'';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
 <div><h1 class="h2">Formal EOC status</h1><p class="text-secondary mb-0">Internal operating posture and explicitly controlled public publication.</p></div>
 <?php if(count($organizations)>1):?><form method="get" action="<?=Url::to('admin/eoc-status')?>"><select class="form-select" name="organization_id" onchange="this.form.submit()"><?php foreach($organizations as $organization):?><option value="<?=$organization['id']?>" <?=$organizationId===(int)$organization['id']?'selected':''?>><?=View::e($organization['name'])?></option><?php endforeach;?></select></form><?php elseif($organizations):?><span class="badge text-bg-light border"><?=View::e($organizations[0]['name'])?></span><?php endif;?>
</div>
<div class="alert alert-warning"><strong>Authorization boundary:</strong> Weather, incidents, Pager Audio, assessments, and external feeds cannot declare or publish an EOC status. They may support a later recommendation workflow only.</div>
<?php if($organizationId):?>
<form class="card shadow-sm mb-4" method="post" action="<?=Url::to('admin/eoc-status')?>">
 <?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=$organizationId?>">
 <div class="card-header fw-semibold">Current authorized state</div><div class="card-body"><div class="row g-3">
  <div class="col-lg-6"><label class="form-label">Terminology profile</label><select class="form-select" name="profile_id" id="status-profile" required><?php foreach($profiles as $profile):?><option value="<?=$profile['id']?>" <?=($state['profile_id']??0)==$profile['id']?'selected':''?>><?=View::e($profile['name'])?><?=$profile['is_system']?' · protected':''?></option><?php endforeach;?></select></div>
  <div class="col-lg-6"><label class="form-label">Internal level</label><select class="form-select" name="level_id" id="status-level" required><?php foreach($levels as $profileId=>$items):foreach($items as $level):?><option value="<?=$level['id']?>" data-profile="<?=$profileId?>" <?=($state['level_id']??0)==$level['id']?'selected':''?>><?=View::e($level['display_code'].' · '.$level['title'])?> · severity <?=$level['canonical_severity']?></option><?php endforeach;endforeach;?></select></div>
  <div class="col-md-6"><label class="form-label">Related EOC activation</label><select class="form-select" name="activation_id"><option value="">No activation link</option><?php foreach($activations as $activation):?><option value="<?=$activation['id']?>" <?=($state['activation_id']??0)==$activation['id']?'selected':''?>><?=View::e($activation['activation_number'].' · '.$activation['name'])?></option><?php endforeach;?></select></div>
  <div class="col-md-3"><label class="form-label">Effective time</label><input class="form-control" type="datetime-local" name="effective_at" required value="<?=View::e($dt($state['effective_at']??date('Y-m-d H:i:s')))?>"></div>
  <div class="col-md-3"><label class="form-label">Review or expiration</label><input class="form-control" type="datetime-local" name="review_at" value="<?=View::e($dt($state['review_at']??''))?>"><div class="form-text">Leave blank only when local policy permits.</div></div>
  <div class="col-md-4"><label class="form-label">Public publication mode</label><select class="form-select" name="public_mode"><option value="hidden" <?=($state['public_mode']??'hidden')==='hidden'?'selected':''?>>Hidden</option><option value="manual" <?=($state['public_mode']??'')==='manual'?'selected':''?>>Manual public status</option><option value="synchronized" <?=($state['public_mode']??'')==='synchronized'?'selected':''?>>Synchronized from mapped internal level</option></select></div>
  <div class="col-md-5"><label class="form-label">Manual public label</label><input class="form-control" name="public_label" maxlength="150" value="<?=View::e($state['public_label']??'')?>"></div>
  <div class="col-md-3"><label class="form-label">Manual public color</label><input class="form-control form-control-color" type="color" name="public_color" value="<?=View::e($state['public_color']??'#6c757d')?>"></div>
  <div class="col-12"><label class="form-label">Manual public summary</label><textarea class="form-control" name="public_summary" maxlength="2000" rows="3"><?=View::e($state['public_summary']??'')?></textarea></div>
  <div class="col-md-6"><label class="form-label">Authorizing official</label><input class="form-control" name="authorizing_official" maxlength="190" value="<?=View::e($state['authorizing_official']??'')?>"></div>
  <div class="col-md-6"><label class="form-label">Change reason</label><input class="form-control" name="change_reason" minlength="5" maxlength="500" required placeholder="Why this status is being set or reaffirmed"></div>
 </div></div><div class="card-footer text-end"><button class="btn btn-primary">Save authorized status</button></div>
</form>
<?php if($state):?><div class="card shadow-sm mb-4"><div class="card-header fw-semibold">Current internal display</div><div class="card-body"><span class="badge" style="background:<?=View::e($state['level_color'])?>"><?=View::e($state['display_code'])?></span> <strong><?=View::e($state['level_title'])?></strong><p class="mt-2 mb-1"><?=View::e($state['level_description'])?></p><div class="small text-secondary">Canonical severity <?=$state['canonical_severity']?> · <?=View::e($state['profile_name'])?> · updated <?=View::e(View::dateTime($state['updated_at']))?> by <?=View::e($state['updated_by_name'])?></div></div></div><?php endif;?>
<div class="card shadow-sm mb-4"><div class="card-header fw-semibold">Recent status history</div><div class="list-group list-group-flush"><?php foreach($history as $item):?><div class="list-group-item"><strong><?=View::e(View::dateTime($item['created_at']))?> · <?=View::e($item['changed_by_name'])?></strong><div><?=View::e($item['change_reason'])?></div></div><?php endforeach;?><?php if(!$history):?><div class="list-group-item text-secondary">No formal status changes recorded.</div><?php endif;?></div></div>
<?php endif;?>
<?php if(Auth::isSystemAdmin()):?><div class="card shadow-sm"><div class="card-header fw-semibold">Local terminology profile</div><div class="card-body"><p class="text-secondary">Standard levels are protected. Local levels and their public crosswalks are editable.</p><div class="accordion" id="local-levels">
<?php foreach($profiles as $profile):if($profile['is_system'])continue;foreach($levels[$profile['id']] as $level):?>
<div class="accordion-item"><h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#level-<?=$level['id']?>"><?=View::e($level['display_code'].' · '.$level['title'])?></button></h2><div id="level-<?=$level['id']?>" class="accordion-collapse collapse"><div class="accordion-body">
<form method="post" action="<?=Url::to('admin/eoc-status/level')?>"><?=Csrf::field()?><input type="hidden" name="level_id" value="<?=$level['id']?>"><div class="row g-3">
 <div class="col-md-2"><label class="form-label">Display code</label><input class="form-control" name="display_code" maxlength="30" value="<?=View::e($level['display_code'])?>" required></div>
 <div class="col-md-7"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="150" value="<?=View::e($level['title'])?>" required></div>
 <div class="col-md-3"><label class="form-label">Canonical severity</label><input class="form-control" type="number" min="0" max="100" name="canonical_severity" value="<?=$level['canonical_severity']?>" required></div>
 <div class="col-12"><label class="form-label">Description</label><textarea class="form-control" name="description" maxlength="1000" required><?=View::e($level['description'])?></textarea></div>
 <div class="col-12"><label class="form-label">Activities</label><textarea class="form-control" name="activities" maxlength="3000" required><?=View::e($level['activities'])?></textarea></div>
 <div class="col-md-3"><label class="form-label">Internal color</label><input class="form-control form-control-color" type="color" name="color" value="<?=View::e($level['color'])?>"></div>
 <div class="col-md-3"><label class="form-label">Public color</label><input class="form-control form-control-color" type="color" name="public_color" value="<?=View::e($level['public_color'])?>"></div>
 <div class="col-md-6"><label class="form-label">Public label</label><input class="form-control" name="public_label" maxlength="150" value="<?=View::e($level['public_label'])?>"></div>
 <div class="col-12"><label class="form-label">Public summary</label><textarea class="form-control" name="public_summary" maxlength="1000"><?=View::e($level['public_summary'])?></textarea></div>
 <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="public_enabled" value="1" id="public-<?=$level['id']?>" <?=$level['public_enabled']?'checked':''?>><label class="form-check-label" for="public-<?=$level['id']?>">Allow synchronized public mapping for this level</label></div></div>
 <div class="col-12 text-end"><button class="btn btn-outline-primary">Save local level</button></div>
</div></form></div></div></div>
<?php endforeach;endforeach;?></div></div></div><?php endif;?>
<script>(()=>{const profile=document.getElementById('status-profile'),level=document.getElementById('status-level');if(!profile||!level)return;function filter(){let first=null,selectedVisible=false;[...level.options].forEach(option=>{option.hidden=option.dataset.profile!==profile.value;if(!option.hidden&&!first)first=option;if(!option.hidden&&option.selected)selectedVisible=true});if(!selectedVisible&&first)first.selected=true}profile.addEventListener('change',filter);filter()})();</script>
