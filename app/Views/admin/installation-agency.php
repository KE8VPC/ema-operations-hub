<?php use App\Core\{Csrf,Url,View};?>
<h1>Resolve the installation agency</h1>
<p>This legacy database has no unambiguous configured agency. OPSHUB now supports one operational agency per installation. Select the agency this installation will serve. This does not merge, reassign or delete any other records.</p>
<?php if(!$agencies):?><p class="alert alert-warning">No active agency is available. Review the legacy database with your administrator before continuing. No records have been changed.</p><?php else:?>
<form method="post" action="<?=Url::to('admin/installation-agency')?>" class="card card-body">
<?=Csrf::field()?>
<label class="form-label">Installation agency<select class="form-select" name="organization_id" required><option value="">Select explicitly</option><?php foreach($agencies as $agency):?><option value="<?=(int)$agency['id']?>"><?=View::e($agency['name'])?></option><?php endforeach;?></select></label>
<label class="form-label">Current administrator password<input class="form-control" name="current_password" type="password" autocomplete="current-password" required></label>
<button class="btn btn-primary align-self-start">Use this agency for this installation</button>
</form><?php endif;?>
