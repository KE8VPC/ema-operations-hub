<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
if (isset(\App\Core\ModuleRegistry::available()['help-center']) && Auth::can('help-center.view')) {
    echo '<div class="mb-2"><a class="btn btn-sm btn-outline-secondary" href="'.View::e(Url::to('help?q='.rawurlencode('Pager Audio and incident links'))).'">Help</a></div>';
}
$colors = ['linked'=>'success','created'=>'success','ignored'=>'secondary','duplicate'=>'secondary','missing'=>'dark','review'=>'warning','candidate'=>'warning','pending_match'=>'info','pending_create'=>'info','unmapped'=>'danger','malformed'=>'danger','error'=>'danger'];
$showRemoved=$showRemoved??false;$removalReady=$removalReady??false;
?>
<?php if($removalReady&&Auth::isSystemAdmin()):?><div class="d-flex gap-2 mb-3"><a class="btn btn-outline-primary" href="<?=Url::to('pager-audio')?>">Current entries</a><a class="btn btn-outline-secondary" href="<?=Url::to('pager-audio?removed=1')?>">Removed entries</a></div><?php endif;?>
<?php if($showRemoved):?><div class="alert alert-info">Removed entries are retained for audit history and duplicate detection. Restoring an entry does not restore its source MP3.</div><?php endif;?>
<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4"><div><h1 class="h2">Audio Intake</h1><p class="text-secondary mb-0">TwoToneDetect and compatible recorder files, agency mappings, and incident-linking status.</p></div></div>
<?php if ($source): ?>
<div class="card shadow-sm mb-4"><div class="card-body"><div class="d-flex flex-column flex-lg-row justify-content-between gap-3"><div><span class="text-secondary small text-uppercase">Recorder source</span><h2 class="h5 mb-1"><?=View::e($source['source_display_name'] ?: 'Pager audio recorder')?></h2><?php if($source['source_location']):?><div class="text-secondary"><?=View::e($source['source_location'])?></div><?php endif;?><?php if($source['source_coverage']):?><p class="mb-0 mt-2"><?=View::e($source['source_coverage'])?></p><?php endif;?></div><dl class="row small mb-0" style="min-width:min(100%,320px)"><dt class="col-5 text-secondary">Source ID</dt><dd class="col-7 font-monospace text-break"><?=View::e($source['source_identifier'])?></dd><dt class="col-5 text-secondary">Timezone</dt><dd class="col-7 mb-0"><?=View::e($source['source_timezone'])?></dd></dl></div></div></div>
<?php endif; ?>
<?php if (Auth::isSystemAdmin() && (Auth::can('pager_config.manage') || Auth::can('pager_audio.manage'))): ?>
<div class="card shadow-sm mb-4"><div class="card-header fw-semibold">Pager MP3 intake configuration</div><div class="card-body"><p class="text-secondary">Manage the complete Pager Audio intake process from here: filename-to-agency rules, incident actions, matching windows, recurring pager-test schedules, newly detected agencies, and folder-import settings.</p><div class="d-flex flex-wrap gap-2"><?php if (Auth::can('pager_config.manage')): ?><a class="btn btn-outline-primary" href="<?=Url::to('admin/pager-rules')?>">Agency rules and test schedules</a><?php endif; ?><?php if (Auth::can('pager_audio.manage')): ?><a class="btn btn-outline-primary" href="<?=Url::to('admin/pager-audio/agencies')?>">Pending agencies</a><a class="btn btn-outline-primary" href="<?=Url::to('admin/pager-audio')?>">Importer settings</a><form method="post" action="<?=Url::to('admin/pager-audio/run')?>" class="d-inline"><?=Csrf::field()?><button class="btn btn-primary">Run scanner now</button></form><?php endif; ?></div><div class="form-text mt-2">Manual scans use the same settings, upload-completion delay, duplicate checks, and lock as scheduled scans. The folder importer must be enabled for either method.</div></div></div>
<?php endif; ?>
<div class="alert alert-light border"><strong><?=View::e($total)?></strong> detected audio record(s). Files remain in the recorder folder and are streamed only through authenticated access.</div>

<div class="vstack gap-3">
<?php foreach ($records as $record): ?>
<article class="card shadow-sm pager-record-card">
    <div class="card-header bg-body d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
        <div><strong class="d-block fs-5"><?=View::e($record['rule_name'] ?: $record['agency_key'] ?: 'Unparsed')?></strong><?php if ($record['organization_name']): ?><span class="d-block text-secondary"><?=View::e($record['organization_name'])?></span><?php endif; ?><small class="d-block text-secondary mt-1">Operational page time: <?=View::e($record['paged_at'] ?: 'Unknown')?><?=!empty($record['source_paged_at'])?' · Recorder filename: '.View::e($record['source_paged_at']).(!empty($record['source_timezone'])?' '.$record['source_timezone']:''):''?> · Received: <?=View::e($record['detected_at'])?></small></div>
        <div class="text-md-end"><span class="badge text-bg-<?=View::e($colors[$record['status']] ?? 'secondary')?>"><?=View::e(str_replace('_', ' ', ucfirst($record['status'])))?></span><?php if ($record['decision_reason']): ?><small class="d-block text-secondary mt-1 pager-decision-reason"><?=View::e($record['decision_reason'])?></small><?php endif; ?></div>
    </div>
    <div class="card-body">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-lg-7"><label class="form-label small text-secondary">Recording</label><?php if($record['source_deleted_at']):?><div class="alert alert-secondary py-2 mb-2"><strong>Audio unavailable.</strong> <?=View::e($record['source_delete_reason']?:'The source MP3 is missing.')?></div><?php else:?><audio controls preload="none" class="pager-card-player"><source src="<?=Url::to('pager-audio/play?id='.$record['id'])?>" type="audio/mpeg"></audio><?php endif;?><details class="small text-secondary mt-2"><summary>File and source details</summary><code class="d-block text-break mt-1"><?=View::e($record['file_name'])?></code><span><?=View::e(number_format($record['file_size']/1024, 1))?> KB · Source: <?=View::e($record['source_identifier'] ?: ($source['source_identifier'] ?? 'Not recorded'))?></span></details></div>
            <div class="col-12 col-lg-5"><div class="pager-incident-box"><span class="small text-secondary d-block">Linked incident</span><?php if ($record['incident_id']): ?><a class="fw-semibold text-break" href="<?=Url::to('incidents/view?id='.$record['incident_id'])?>"><?=View::e($record['incident_number'])?></a><?php else: ?><span class="text-secondary"><?=!empty($record['link_hidden'])?'Incident details unavailable':'Not linked'?></span><?php endif; ?></div></div>
        </div>
    </div>
    <?php if($removalReady&&Auth::isSystemAdmin()&&Auth::can('pager_audio.manage')&&($showRemoved||($record['status']==='missing'&&!$record['incident_id']&&$record['source_deleted_at']))):?>
    <div class="card-footer"><details><summary class="btn btn-sm btn-outline-danger"><?=$showRemoved?'Restore entry':'Delete missing entry'?></summary>
    <form class="mt-3" method="post" action="<?=Url::to($showRemoved?'pager-audio/restore-entry':'pager-audio/remove-missing')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>">
    <p class="small text-break"><?=View::e($record['file_name'])?><br><?=$showRemoved?'Restore this entry to the normal list? The missing audio file will not be restored.':'Remove this missing recording from the normal list? No source file or incident will be deleted. You can restore the entry from Removed entries.'?></p>
    <label class="d-block mb-2"><input type="checkbox" name="confirm" value="1" required> I confirm this entry action.</label><button class="btn btn-sm btn-outline-danger"><?=$showRemoved?'Confirm restore':'Confirm delete entry'?></button></form></details></div>
    <?php endif;?>
    <?php if (!$showRemoved && Auth::can('pager_audio.manage') && empty($record['link_hidden']) && !in_array($record['status'], ['duplicate','missing'], true)): ?>
    <div class="card-footer bg-body-tertiary">
        <details class="pager-card-review"><summary class="btn btn-sm btn-outline-primary">Review actions</summary><?php if(Auth::isSystemAdmin()&&$record['status']==='malformed'&&empty($record['incident_id'])):?><form method="post" action="<?=Url::to('pager-audio/recover-filename')?>" class="mt-2 mb-3"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>"><button class="btn btn-sm btn-outline-primary">Decode filename again</button><p class="form-text">Repair this stored entry using current filename profiles. Keeps the MP3 and import record; does not send notifications or create an incident automatically.</p></form><?php endif;?><div class="pager-card-actions mt-3">
        <?php if ($record['incident_id']): ?>
            <?php if ($record['can_unlink']): ?><form method="post" action="<?=Url::to('pager-audio/unlink')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>"><label class="form-label small">Unlink this recording</label><div class="input-group input-group-sm pager-action-group"><input class="form-control" name="reason" minlength="5" maxlength="500" placeholder="Required reason" required><button class="btn btn-outline-danger">Unlink</button></div></form><?php else: ?><div class="small text-secondary">You need collaboration access to unlink this recording.</div><?php endif; ?>
        <?php else: ?>
            <div class="row g-3"><div class="col-12 col-xl-7"><form method="post" action="<?=Url::to('pager-audio/link')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>"><label class="form-label small">Link to an active incident</label><div class="input-group input-group-sm"><select class="form-select" name="incident_id" required><option value="">Select incident…</option><?php foreach ($incidents as $incident): ?><option value="<?=(int)$incident['id']?>"><?=View::e($incident['incident_number'].' · '.$incident['name'])?></option><?php endforeach; ?></select><button class="btn btn-outline-primary">Link</button></div></form></div><div class="col-12 col-xl-5"><form method="post" action="<?=Url::to('pager-audio/ignore')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>"><label class="form-label small">Ignore this recording</label><div class="input-group input-group-sm"><input class="form-control" name="reason" minlength="5" maxlength="500" placeholder="Required reason" required><button class="btn btn-outline-danger">Ignore</button></div></form></div><?php if ($record['pager_rule_id']): ?><div class="col-12"><form method="post" action="<?=Url::to('pager-audio/create')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$record['id']?>"><button class="btn btn-sm btn-outline-success">Create incident from rule defaults</button></form></div><?php endif; ?></div>
        <?php endif; ?>
        </div></details>
    </div>
    <?php endif; ?>
</article>
<?php endforeach; ?>
<?php if (!$records): ?><div class="card shadow-sm"><div class="card-body text-center text-secondary py-4"><?=$showRemoved?'No removed entries.':'No pager audio has been imported.'?></div></div><?php endif; ?>
</div>

<?php if ($lastPage > 1): ?><nav class="mt-3" aria-label="Pager audio pages"><ul class="pagination pagination-sm"><li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=Url::to('pager-audio?'.($showRemoved?'removed=1&':'').'page='.max(1,$page-1))?>">Previous</a></li><li class="page-item disabled"><span class="page-link">Page <?=View::e($page)?> of <?=View::e($lastPage)?></span></li><li class="page-item <?=$page>=$lastPage?'disabled':''?>"><a class="page-link" href="<?=Url::to('pager-audio?'.($showRemoved?'removed=1&':'').'page='.min($lastPage,$page+1))?>">Next</a></li></ul></nav><?php endif; ?>

