<?php
use App\Core\Auth;
use App\Core\Url;
use App\Core\View;
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h1 class="h2 mb-1">Operations Hub</h1><p class="text-secondary mb-0">Current operational picture</p></div>
    <div class="d-flex gap-2"><?php if(isset(\App\Core\ModuleRegistry::enabled()['help-center'])&&Auth::can('help-center.view')):?><a class="btn btn-outline-secondary" href="<?=Url::to('help?q='.rawurlencode('Home dashboard and latest activity'))?>">Help</a><?php endif;?><?php if(Auth::can('incidents.create')):?><a class="btn btn-danger" href="<?=Url::to('incidents/create')?>">Create incident</a><?php endif;?></div>
</div>
<?php if($updateRequired&&!Auth::isSystemAdmin()):?><div class="alert alert-warning"><strong>Database update required.</strong> A System Administrator must apply the pending migration before operational modules become available.</div><?php endif;?>
<div class="row g-3 mb-4">
    <?php foreach($metrics as $label=>$value):?>
    <div class="col-sm-6 col-xl-3"><?php if(isset($metricLinks[$label])):?><a class="card h-100 shadow-sm text-decoration-none text-reset" href="<?=Url::to($metricLinks[$label])?>" aria-label="<?=View::e($label)?>: <?=View::e($value)?>. Open details"><div class="card-body"><div class="text-secondary small text-uppercase"><?=View::e($label)?></div><div class="display-6 fw-semibold"><?=View::e($value)?></div><div class="small text-primary mt-2">Open details</div></div></a><?php else:?><div class="card h-100 shadow-sm"><div class="card-body"><div class="text-secondary small text-uppercase"><?=View::e($label)?></div><div class="display-6 fw-semibold"><?=View::e($value)?></div></div></div><?php endif;?></div>
    <?php endforeach;?>
</div>
<?php if(!$updateRequired):?>
<div class="row g-3">
    <div class="col-lg-8"><div class="card shadow-sm"><div class="card-header fw-semibold">Latest activity</div><div class="list-group list-group-flush">
        <?php foreach($recent as $a):?><a class="list-group-item list-group-item-action" href="<?=Url::to('incidents/view?id='.$a['incident_id'])?>"><div class="d-flex justify-content-between"><strong><?=View::e(View::incidentLabel($a['incident_number'],$a['incident_name']))?></strong><small><?=View::e(View::dateTime($a['created_at']))?></small></div><div><?=View::e($a['content'])?></div><small class="text-secondary"><?=View::e($a['activity_type'])?> · <?=View::e($a['author_name'])?></small></a><?php endforeach;?>
        <?php if(!$recent):?><div class="list-group-item text-secondary">No incident activity yet.</div><?php endif;?>
    </div></div></div>
    <div class="col-lg-4">
        <?php if(isset(\App\Core\ModuleRegistry::enabled()['eoc-coordination'])):?><div class="card shadow-sm mb-3"><div class="card-header fw-semibold">EOC status</div><div class="card-body">
            <?php if($formalStatus):?><div class="d-flex align-items-start gap-2 mb-2"><span class="badge" style="background:<?=View::e($formalStatus['level_color'])?>"><?=View::e($formalStatus['display_code'])?></span><div><h2 class="h5 mb-1"><?=View::e($formalStatus['level_title'])?></h2><p class="text-secondary small mb-0"><?=View::e($formalStatus['profile_name'])?> · Effective <?=View::e(View::dateTime($formalStatus['effective_at']))?></p></div></div><?php endif;?>
            <?php if($activeEoc):?><h3 class="<?= $formalStatus?'h6 mt-3':'h5' ?>"><?=View::e($activeEoc['name'])?></h3><?php if(!$formalStatus):?><span class="badge text-bg-danger"><?=View::e($activeEoc['activation_level'])?></span><?php endif;?><p class="mt-2 mb-0"><?=View::e($activeEoc['location'])?></p><a href="<?=Url::to('eoc/view?id='.$activeEoc['id'])?>">Open activation</a><?php elseif(!$formalStatus):?><p class="text-secondary mb-0">No active EOC activation or authorized status.</p><?php endif;?>
        </div></div>
        <?php endif;?><?php if(!empty($weatherFeed['present'])):$weatherState=(string)($weatherFeed['state']??'unavailable');$severityColors=['Extreme'=>'danger','Severe'=>'danger','Moderate'=>'warning','Minor'=>'info','Unknown'=>'secondary'];$weatherBorder=match($weatherState){'active'=>'border-danger','normal'=>'border-success','stale'=>'border-warning',default=>'border-secondary'};?><div class="card shadow-sm mb-3 <?=$weatherBorder?>"><div class="card-header d-flex justify-content-between align-items-center gap-2"><span class="fw-semibold">Weather alerts</span><?php if($weatherState==='active'):?><span class="badge text-bg-<?=View::e($severityColors[$weatherFeed['highest_severity']]??'secondary')?>"><?=View::e($weatherFeed['count'])?> active · <?=View::e($weatherFeed['highest_severity'])?></span><?php elseif($weatherState==='normal'):?><span class="badge text-bg-success">No active alerts</span><?php elseif($weatherState==='stale'):?><span class="badge text-bg-warning">Stale</span><?php else:?><span class="badge text-bg-secondary"><?=View::e(ucfirst($weatherState))?></span><?php endif;?></div><div class="card-body"><p class="small mb-2"><?=View::e($weatherFeed['message'])?></p><?php if(!empty($weatherFeed['can_open'])):?><a href="<?=Url::to('weather-alerts')?>">Open Weather &amp; Alerts</a><?php endif;?></div></div><?php endif;?>
        <div class="card shadow-sm"><div class="card-header fw-semibold">Needs attention</div><div class="list-group list-group-flush"><?php foreach($attention as $notice):?><a class="list-group-item list-group-item-action" href="<?=Url::to($notice['url'])?>"><div class="d-flex gap-2 align-items-start"><span class="badge text-bg-<?=View::e($notice['level'])?> mt-1">Review</span><div><strong class="d-block"><?=View::e($notice['label'])?></strong><small class="text-secondary"><?=View::e($notice['detail'])?></small></div></div></a><?php endforeach;?><?php if(!$attention):?><div class="list-group-item text-secondary">No dashboard review notices for this account.</div><?php endif;?></div></div>
    </div>
</div>
<?php endif;?>
