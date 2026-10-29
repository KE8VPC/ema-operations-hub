<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
?>
<div class="d-flex justify-content-between mb-4">
    <div><div class="text-secondary"><?=View::e($activation['activation_number'])?> · <?=View::e($activation['organization_name'])?></div><h1 class="h2"><?=View::e($activation['name'])?></h1><span class="badge text-bg-danger"><?=View::e($activation['status'])?></span> <?=View::e($activation['activation_level'])?></div><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&Auth::can('help-center.view')):?><a class="btn btn-outline-secondary align-self-start" href="<?=Url::to('help?q='.rawurlencode('EOC operational-period handoffs'))?>">Help</a><?php endif;?>
    <div class="d-flex flex-wrap gap-2 align-self-start"><?php if(\App\Core\Auth::can('eoc.print')): ?><a class="btn btn-outline-primary" href="<?=Url::to('eoc/report?id='.$activation['id'])?>" target="_blank" rel="noopener">Printable activation</a><?php endif; ?><?php if(Auth::can('sitreps.view')):?><a class="btn btn-outline-primary" href="<?=Url::to('sitreps')?>">Situation reports</a><?php endif;?><?php if (Auth::can('eoc.manage')): ?><a class="btn btn-primary" href="<?=Url::to('eoc/edit?id='.$activation['id'])?>">Edit activation</a><?php endif; ?></div>
</div>
<?php if(Auth::isSystemAdmin()):?><div class="mb-3"><a class="btn btn-sm btn-outline-danger" href="<?=Url::to('admin/eoc-recovery/delete?id='.(int)$activation['id'])?>">Administrative delete</a></div><?php endif;?>
<div class="row g-3">
    <?php if($formalStatus):?><div class="col-12"><div class="card shadow-sm border-start border-4" style="border-left-color:<?=View::e($formalStatus['level_color'])?>!important"><div class="card-body d-flex flex-column flex-lg-row justify-content-between gap-2"><div><div class="text-uppercase small text-secondary fw-semibold">Authorized operational status</div><strong><?=View::e($formalStatus['display_code'].' · '.$formalStatus['level_title'])?></strong><div><?=View::e($formalStatus['level_description'])?></div></div><div class="small text-secondary text-lg-end">Effective <?=View::e(View::dateTime($formalStatus['effective_at']))?><br>Public mode: <?=View::e(ucfirst($formalStatus['public_mode']))?></div></div></div></div><?php endif;?>
    <div class="col-lg-8">
        <div class="card shadow-sm mb-3"><div class="card-body"><h2 class="h5">Operating picture</h2><?php foreach (['objectives'=>'Objectives','priorities'=>'Priorities','situation_summary'=>'Situation summary','unmet_needs'=>'Unmet needs','planned_actions'=>'Planned actions'] as $key=>$label): ?><h3 class="h6 mt-3"><?=$label?></h3><p><?=nl2br(View::e($activation[$key]))?></p><?php endforeach; ?></div></div>
        <div class="card shadow-sm"><div class="card-header fw-semibold">Operational periods</div><div class="card-body">
            <?php foreach ($periods as $p): ?><div class="border rounded p-3 mb-2"><strong>Period <?=$p['period_number']?></strong> · <?=View::e($p['start_at'])?> to <?=View::e($p['end_at'])?><p class="mb-0 mt-2"><?=nl2br(View::e($p['objectives']))?></p></div><?php endforeach; ?>
            <?php if (Auth::can('eoc.manage')): ?><hr><form method="post" action="<?=Url::to('eoc/period')?>"><?=Csrf::field()?><input type="hidden" name="activation_id" value="<?=$activation['id']?>"><div class="row g-2"><div class="col-md-6"><label class="form-label">Start</label><input class="form-control" type="datetime-local" name="start_at" required></div><div class="col-md-6"><label class="form-label">End</label><input class="form-control" type="datetime-local" name="end_at" required></div><div class="col-12"><textarea class="form-control" name="objectives" placeholder="Objectives"></textarea></div><div class="col-md-6"><textarea class="form-control" name="situation_summary" placeholder="Situation summary"></textarea></div><div class="col-md-6"><textarea class="form-control" name="weather_summary" placeholder="Weather summary"></textarea></div><div class="col-md-6"><textarea class="form-control" name="safety_message" placeholder="Safety message"></textarea></div><div class="col-md-6"><textarea class="form-control" name="shift_notes" placeholder="Shift-change notes"></textarea></div><div class="col"><button class="btn btn-outline-primary">Add operational period</button></div></div></form><?php endif; ?>
        </div></div>
    </div>
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-header fw-semibold">Related incidents</div><div class="card-body"><ul><?php foreach ($incidents as $i): ?><li><a href="<?=Url::to('incidents/view?id='.$i['id'])?>"><?=View::e(View::incidentLabel($i['incident_number'],$i['name']))?></a></li><?php endforeach; ?></ul><?php if (Auth::can('eoc.manage')): ?><form method="post" action="<?=Url::to('eoc/link-incident')?>"><?=Csrf::field()?><input type="hidden" name="activation_id" value="<?=$activation['id']?>"><select class="form-select mb-2" name="incident_id"><?php foreach ($available as $i): ?><option value="<?=$i['id']?>"><?=View::e(View::incidentLabel($i['incident_number'],$i['name']))?></option><?php endforeach; ?></select><button class="btn btn-outline-primary btn-sm">Link incident</button></form><?php endif; ?></div></div></div>
</div>
<?php require __DIR__.'/operational-objectives.php';?>
<?php require __DIR__.'/essential-information.php';?>
<?php require __DIR__.'/resource-status.php';?>
<?php require __DIR__.'/activity-log.php';?>
<?php require __DIR__.'/staffing.php';?>
<?php require __DIR__.'/handoffs.php';?>

<?php $weatherTargetType='eoc';$weatherTargetId=(int)$activation['id'];$weatherCanAttach=\App\Core\Auth::can('eoc.manage');require ROOT_PATH.'/app/Views/partials/weather-evidence.php';require ROOT_PATH.'/app/Views/partials/utility-evidence.php';?>

<?php $hazmatTargetType='eoc';$hazmatTargetId=(int)$activation['id'];require ROOT_PATH.'/app/Views/partials/hazmat-evidence.php';?>
