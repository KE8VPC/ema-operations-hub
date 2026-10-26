<?php use App\Core\{Csrf,ModuleRegistry,Url,View};?>
<h1>Participating agencies</h1>
<p>Manually record agencies that assist with incidents. These records do not create local agencies, accounts, memberships or access grants.</p>
<?php if(!$ready):?><p class="alert alert-info">Apply the single-agency participation database update before adding records.</p><?php return;endif;?>
<?php if(isset(ModuleRegistry::available()['agency-sharing'])):?><p><a href="<?=Url::to('admin/agency-links')?>">Optional OPSHUB installation links</a></p><?php endif;?>
<div class="row g-3">
<?php foreach(array_merge([['id'=>0,'name'=>'','abbreviation'=>'','notes'=>'','is_active'=>1]],$agencies) as $agency):?>
<div class="col-lg-6"><section class="card card-body h-100">
<h2 class="h5"><?=empty($agency['id'])?'Add participating agency':View::e($agency['name'])?></h2>
<form method="post" action="<?=Url::to('admin/participating-agencies')?>">
<?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$agency['id']?>">
<label class="form-label w-100">Agency name<input class="form-control" name="name" maxlength="190" required value="<?=View::e($agency['name'])?>"></label>
<label class="form-label w-100">Abbreviation<input class="form-control" name="abbreviation" maxlength="40" value="<?=View::e($agency['abbreviation']??'')?>"></label>
<label class="form-label w-100">Notes<textarea class="form-control" name="notes" maxlength="4000" rows="3"><?=View::e($agency['notes']??'')?></textarea></label>
<label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="is_active" value="1" <?=!empty($agency['is_active'])?'checked':''?>><span class="form-check-label">Available for new participation records</span></label>
<p class="form-text">Saved incident participation retains its recorded agency name. Inactive directory records and prior evidence are retained.</p>
<button class="btn btn-primary">Save agency</button>
</form></section></div>
<?php endforeach;?>
</div>
