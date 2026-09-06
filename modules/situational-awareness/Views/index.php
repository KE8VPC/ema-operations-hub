<?php
use App\Core\Auth;
use App\Core\Url;
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h2 mb-1">Situational Awareness Dashboard</h1>
        <p class="text-secondary mb-0">A permission-aware common display for approved operational information sources.</p>
    </div>
    <?php if(Auth::can('situational_awareness.wallboard')): ?>
        <a class="btn btn-primary align-self-start" href="<?=Url::to('situational-awareness/wallboard'.($dashboard?'?dashboard='.rawurlencode($dashboard['slug']):''))?>" target="_blank" rel="noopener">Open wallboard</a>
    <?php endif; ?>
</div>

<?php if($formalStatus):?><div class="alert d-flex flex-column flex-md-row align-items-md-center gap-2" style="border-left:5px solid <?=\App\Core\View::e($formalStatus['level_color'])?>"><strong>Authorized EOC status:</strong><span><?=\App\Core\View::e($formalStatus['display_code'].' · '.$formalStatus['level_title'])?></span><span class="text-secondary ms-md-auto">Effective <?=\App\Core\View::e(\App\Core\View::dateTime($formalStatus['effective_at']))?></span></div><?php endif;?>

<?php if(Auth::can('situational_awareness.manage')):?><div class="mb-3"><a class="btn btn-outline-secondary" href="<?=Url::to('admin/situational-awareness'.($dashboard?'?dashboard='.$dashboard['id']:''))?>">Dashboard settings</a></div><?php endif;?>
<?php if(!$dashboard):?><div class="alert alert-info"><strong>No active dashboard profile.</strong> An authorized administrator can create the first profile without affecting the standalone dashboard.</div><?php else:?><div class="mb-3"><h2 class="h4 mb-1"><?=\App\Core\View::e($dashboard['name'])?></h2><?php if($dashboard['description']):?><p class="text-secondary"><?=\App\Core\View::e($dashboard['description'])?></p><?php endif;?></div><?php \App\Core\View::renderModulePartial('situational-awareness','grid',['dashboard'=>$dashboard,'wallboard'=>false]);?><?php endif;?>
