<?php use App\Core\Csrf; use App\Core\Url; use App\Core\View; if (!$recordings) return; ?>
<div class="card shadow-sm mt-3">
    <div class="card-header d-flex justify-content-between align-items-center"><strong>Pager Audio</strong><span class="badge text-bg-primary"><?=count($recordings)?> linked</span></div>
    <div class="list-group list-group-flush">
        <?php foreach ($recordings as $recording): ?><div class="list-group-item">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-1"><div><strong><?=View::e($recording['rule_name'] ?: $recording['agency_key'] ?: 'Pager recording')?></strong><?php if ($recording['organization_name']): ?> · <?=View::e($recording['organization_name'])?><?php endif; ?></div><small class="text-secondary">Operational page time: <?=View::e($recording['paged_at'] ?: $recording['detected_at'])?><?php if(!empty($recording['source_paged_at'])):?> · Recorder filename: <?=View::e($recording['source_paged_at'])?><?=!empty($recording['source_timezone'])?' '.View::e($recording['source_timezone']):''?><?php endif;?></small></div>
            <div class="small text-secondary mb-2"><code><?=View::e($recording['file_name'])?></code> · <?=View::e(ucfirst(str_replace('_', ' ', $recording['status'])))?><?php if ($recording['decision_reason']): ?> · <?=View::e($recording['decision_reason'])?><?php endif; ?></div>
            <audio controls preload="none" class="w-100"><source src="<?=Url::to('pager-audio/play?id='.$recording['id'])?>" type="audio/mpeg">Your browser does not support MP3 playback.</audio>
            <?php if ($canUnlink): ?><details class="mt-2"><summary class="btn btn-sm btn-outline-danger">Unlink from incident</summary><form method="post" action="<?=Url::to('pager-audio/unlink')?>" class="mt-2"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$recording['id']?>"><input type="hidden" name="return_to" value="incident"><div class="input-group input-group-sm"><input class="form-control" name="reason" minlength="5" maxlength="500" placeholder="Reason for unlinking" required><button class="btn btn-outline-danger">Confirm unlink</button></div><div class="form-text">The MP3 will return to the review queue. The incident and its participating agencies will not be deleted.</div></form></details><?php endif; ?>
        </div><?php endforeach; ?>
    </div>
</div>
