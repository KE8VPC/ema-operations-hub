<?php
use App\Core\Auth;
use App\Core\Url;
use App\Core\View;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h2 mb-1">EOC dashboard</h1><p class="text-secondary mb-0">Current operational picture</p></div>
    <div><?php if(Auth::can('incidents.create')):?><a class="btn btn-danger" href="<?=Url::to('incidents/create')?>">Create incident</a><?php endif;?></div>
</div>
<?php if($updateRequired&&!Auth::isSystemAdmin()):?><div class="alert alert-warning"><strong>Database update required.</strong> A System Administrator must apply the pending migration before operational modules become available.</div><?php endif;?>
<div class="row g-3 mb-4">
    <?php foreach($metrics as $label=>$value):?>
    <div class="col-sm-6 col-xl-3"><div class="card h-100 shadow-sm"><div class="card-body"><div class="text-secondary small text-uppercase"><?=View::e($label)?></div><div class="display-6 fw-semibold"><?=View::e($value)?></div></div></div></div>
    <?php endforeach;?>
</div>
<?php if(!$updateRequired):?>
<div class="row g-3">
    <div class="col-lg-8"><div class="card shadow-sm"><div class="card-header fw-semibold">Latest activity</div><div class="list-group list-group-flush">
        <?php foreach($recent as $a):?><a class="list-group-item list-group-item-action" href="<?=Url::to('incidents/view?id='.$a['incident_id'])?>"><div class="d-flex justify-content-between"><strong><?=View::e(View::incidentLabel($a['incident_number'],$a['incident_name']))?></strong><small><?=View::e(View::dateTime($a['created_at']))?></small></div><div><?=View::e($a['content'])?></div><small class="text-secondary"><?=View::e($a['activity_type'])?> · <?=View::e($a['author_name'])?></small></a><?php endforeach;?>
        <?php if(!$recent):?><div class="list-group-item text-secondary">No incident activity yet.</div><?php endif;?>
    </div></div></div>
    <div class="col-lg-4">
        <div class="card shadow-sm mb-3"><div class="card-header fw-semibold">EOC status</div><div class="card-body">
            <?php if($formalStatus):?><div class="d-flex align-items-start gap-2 mb-2"><span class="badge" style="background:<?=View::e($formalStatus['level_color'])?>"><?=View::e($formalStatus['display_code'])?></span><div><h2 class="h5 mb-1"><?=View::e($formalStatus['level_title'])?></h2><p class="text-secondary small mb-0"><?=View::e($formalStatus['profile_name'])?> · Effective <?=View::e(View::dateTime($formalStatus['effective_at']))?></p></div></div><?php endif;?>
            <?php if($activeEoc):?><h3 class="<?= $formalStatus?'h6 mt-3':'h5' ?>"><?=View::e($activeEoc['name'])?></h3><?php if(!$formalStatus):?><span class="badge text-bg-danger"><?=View::e($activeEoc['activation_level'])?></span><?php endif;?><p class="mt-2 mb-0"><?=View::e($activeEoc['location'])?></p><a href="<?=Url::to('eoc/view?id='.$activeEoc['id'])?>">Open activation</a><?php elseif(!$formalStatus):?><p class="text-secondary mb-0">No active EOC activation or authorized status.</p><?php endif;?>
        </div></div>
        <div class="card shadow-sm"><div class="card-body"><h2 class="h5">Operational workspace</h2><p class="text-secondary mb-0">Use the navigation to open the tools available to your account. Map, weather, reporting, and field modules depend on your permissions and the modules enabled for this installation. Check each source's status and update time before relying on its information.</p></div></div>
    </div>
</div>
<?php endif;?>
