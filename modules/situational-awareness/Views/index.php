<?php
use App\Core\Auth;
use App\Core\Url;
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Situational Awareness Dashboard</h1><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&\App\Core\Auth::can('help-center.view')):?><a class="btn btn-sm btn-outline-secondary ms-2" href="<?=\App\Core\Url::to('help?q='.rawurlencode('Situational dashboards'))?>">Help</a><?php endif;?>
        <p class="text-secondary mb-0">A permission-aware common display for approved operational information sources.</p>
    </div>
    <?php if(Auth::can('situational_awareness.wallboard')): ?>
        <a class="btn btn-primary align-self-start" href="<?=Url::to('situational-awareness/wallboard'.($dashboard?'?dashboard='.rawurlencode($dashboard['slug']):''))?>" target="_blank" rel="noopener">Open wallboard</a>
    <?php endif; ?>
</div>

<?php if(count($dashboards)>1):?><form class="card card-body shadow-sm mb-3" method="get" action="<?=Url::to('situational-awareness')?>"><div class="row g-2 align-items-end"><div class="col-md-8"><label class="form-label" for="situational-dashboard-profile">Dashboard profile</label><select class="form-select" id="situational-dashboard-profile" name="dashboard"><?php foreach($dashboards as $profile):?><option value="<?=\App\Core\View::e($profile['slug'])?>" <?=($dashboard&&$dashboard['slug']===$profile['slug'])?'selected':''?>><?=\App\Core\View::e($profile['name'])?><?=$profile['is_default']?' · Default':''?></option><?php endforeach;?></select></div><div class="col-md-4"><button class="btn btn-outline-primary w-100">Open selected dashboard</button></div></div></form><?php endif;?>

<?php if($formalStatus):?><div class="alert d-flex flex-column flex-md-row align-items-md-center gap-2" style="border-left:5px solid <?=\App\Core\View::e($formalStatus['level_color'])?>"><strong>Authorized EOC status:</strong><span><?=\App\Core\View::e($formalStatus['display_code'].' · '.$formalStatus['level_title'])?></span><span class="text-secondary ms-md-auto">Effective <?=\App\Core\View::e(\App\Core\View::dateTime($formalStatus['effective_at']))?></span></div><?php endif;?>

<?php if(Auth::isSystemAdmin()&&Auth::can('situational_awareness.manage')):?><div class="mb-3"><a class="btn btn-outline-secondary" href="<?=Url::to('admin/situational-awareness'.($dashboard?'?dashboard='.$dashboard['id']:''))?>">Dashboard settings</a></div><?php endif;?>
<?php if(!$dashboard):?><div class="alert alert-info"><strong>No active dashboard profile.</strong> An authorized administrator can create the first profile without affecting the standalone dashboard.</div><?php else:?><div class="mb-3"><h2 class="h4 mb-1"><?=\App\Core\View::e($dashboard['name'])?></h2><?php if($dashboard['description']):?><p class="text-secondary"><?=\App\Core\View::e($dashboard['description'])?></p><?php endif;?></div><?php \App\Core\View::renderModulePartial('situational-awareness','grid',['dashboard'=>$dashboard,'wallboard'=>false]);?><?php endif;?>
