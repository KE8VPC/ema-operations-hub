<?php use App\Core\Csrf;use App\Core\Url;use App\Core\View; ?>
<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-4"><div><h1 class="h2">Scheduled jobs</h1><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&\App\Core\Auth::can('help-center.view')):?><a class="btn btn-sm btn-outline-secondary ms-2" href="<?=\App\Core\Url::to('help?q='.rawurlencode('System updates and modules'))?>">Help</a><?php endif;?><p class="text-secondary mb-0">Optional visitor-triggered scheduling for installations without access to real cron.</p></div><a class="btn btn-outline-secondary align-self-start" href="<?=Url::to('health')?>">System health</a></div>
<div class="alert alert-info"><strong>Pseudo-cron is a fallback.</strong> It runs only when the site receives a page request, so jobs may be late on low-traffic installations. Real cron remains preferred when available.</div>
<div class="card shadow-sm mb-4"><div class="card-header fw-semibold">One real cron entry for all enabled jobs</div><div class="card-body"><p class="mb-2">Run this dispatcher once per minute with the same PHP CLI version as the website:</p><div class="border rounded bg-body-tertiary p-2 text-break"><code>php <?=View::e(ROOT_PATH.'/tools/run-scheduled-jobs.php')?></code></div><p class="small text-secondary mt-2 mb-0">The dispatcher runs only jobs that are enabled and due, using each job's own interval and lock. It does not install application updates or apply database migrations. When real cron is active, visitor triggering may remain off.</p></div></div>
<form method="post" action="<?=Url::to('admin/scheduled-jobs')?>" class="card shadow-sm mb-4"><div class="card-header fw-semibold">Pseudo-cron settings</div><div class="card-body"><?=Csrf::field()?><div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" id="pseudo_cron_enabled" name="pseudo_cron_enabled" value="1" <?=$enabled?'checked':''?>><label class="form-check-label" for="pseudo_cron_enabled">Enable visitor-triggered background jobs</label></div><div class="row g-3"><div class="col-md-4"><label class="form-label">Minimum scheduler check interval</label><div class="input-group"><input class="form-control" type="number" min="30" max="600" name="check_interval_seconds" value="<?=View::e($checkInterval)?>"><span class="input-group-text">seconds</span></div></div><div class="col-md-5"><label class="form-label">Current administrator password</label><input class="form-control" type="password" name="current_password" autocomplete="current-password" required></div></div></div><div class="card-footer text-end"><button class="btn btn-primary">Save scheduler settings</button></div></form>
<div class="card shadow-sm mb-4">
    <div class="card-header fw-semibold">Registered jobs</div>
    <div class="card-body border-bottom small text-secondary">
        Enabled permits a manual run. Automatic execution additionally requires hosting-provider cron, or enabled global pseudo-cron with visitor triggering allowed for that job. Enable Pager Audio, weather, and traffic jobs in their respective settings pages. The GIS importer can be controlled here.
    </div>
    <div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Job</th><th>Interval</th><th>Last completed</th><th>Next due</th><th>Result</th><th>Actions</th></tr></thead>
        <tbody><?php foreach($jobs as $job):
            $pauseReason=\App\Core\Scheduler::pauseReason($job['job_key']);
            $jobEnabled=(bool)$job['is_enabled']&&$pauseReason===null;
            $settingsPath=match($job['job_key']){
                'river_gauge_poll'=>'river-gauges',
                'pager_audio_scan','pager_audio_reconcile','pager_audio_purge'=>'admin/pager-audio',
                'weather_alert_poll'=>'admin/weather-alerts',
                'cocorahs_daily_poll'=>'weather/cocorahs',
                'gis_snapshot_step'=>'admin/operational-map/gis',
                'email_queue_delivery'=>'admin/email',
                'core_weekly_backup'=>'admin/backups',
                default=>null,
            };
            $directSettings=$job['job_key']==='gis_snapshot_step';
        ?><tr>
            <td><strong><?=View::e($job['display_name'])?></strong>
                <span class="badge text-bg-<?=$jobEnabled?'success':'secondary'?>"><?=$jobEnabled?'Enabled':'Disabled'?></span>
                <br><code><?=View::e($job['job_key'])?></code><?php if($pauseReason):?><div class="small text-secondary"><?=View::e($pauseReason)?></div><?php endif;?>
                <div class="small text-secondary">Visitor triggering: <?=$job['allow_pseudo_cron']?'Allowed':'Off'?></div>
            </td>
            <td><?=View::e(round($job['interval_seconds']/60,1))?> min</td>
            <td><?=View::e($job['last_completed_at']?:'Never')?></td>
            <td><?=View::e($jobEnabled?($job['next_run_at']?:'Due now'):'Not scheduled (disabled)')?></td>
            <td><?php if($pauseReason):?><span class="badge text-bg-secondary">Paused - module disabled or unavailable</span><div class="small text-secondary mt-1">No scheduled checks will run until the module is enabled and available.</div><?php if($job['last_result']):?><details class="small mt-2"><summary>Previous run result</summary><div><?=View::e($job['last_result'])?></div></details><?php endif;?><?php else:?><?=View::e($job['last_result']?:'No runs recorded')?><?php endif;?></td>
            <td>
                <form method="post" action="<?=Url::to('admin/scheduled-jobs/run')?>">
                    <?=Csrf::field()?><input type="hidden" name="job_key" value="<?=View::e($job['job_key'])?>">
                    <button class="btn btn-sm btn-outline-primary" <?=$jobEnabled?'':'disabled aria-disabled="true"'?>>Run now</button>
                </form>
                <?php if($directSettings&&$pauseReason===null): ?>
                    <form method="post" action="<?=Url::to('admin/scheduled-jobs/job')?>" class="border rounded p-2 mt-2" onsubmit="return confirm('Save GIS scheduled-job settings?');">
                        <?=Csrf::field()?><input type="hidden" name="job_key" value="gis_snapshot_step">
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="gis_job_enabled" name="is_enabled" value="1" <?=$jobEnabled?'checked':''?>><label class="form-check-label small" for="gis_job_enabled">Enable job</label></div>
                        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" id="gis_job_pseudo" name="allow_pseudo_cron" value="1" <?=$job['allow_pseudo_cron']?'checked':''?>><label class="form-check-label small" for="gis_job_pseudo">Allow visitor triggering</label></div>
                        <button class="btn btn-sm btn-outline-secondary mt-1">Save job</button>
                    </form>
                <?php endif; ?>
                <?php if($settingsPath&&$pauseReason===null): ?><a class="d-inline-block small mt-1" href="<?=View::e(Url::to($settingsPath))?>"><?=$directSettings?'GIS sources and schedules':'Job settings'?></a><?php endif; ?>
            </td>
        </tr><?php endforeach; ?>
        <?php if(!$jobs): ?><tr><td colspan="6" class="text-secondary">No jobs registered.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<div class="card shadow-sm"><div class="card-header fw-semibold">Recent executions</div><div class="table-responsive"><table class="table table-sm align-middle mb-0"><thead><tr><th>Started</th><th>Job</th><th>Trigger</th><th>Status</th><th>Runtime</th><th>Result</th></tr></thead><tbody><?php foreach($runs as $run):?><tr><td><?=View::e($run['started_at'])?></td><td><code><?=View::e($run['job_key'])?></code></td><td><?=View::e(str_replace('_',' ',$run['trigger_source']))?><?php if($run['started_by_name']):?> · <?=View::e($run['started_by_name'])?><?php endif;?></td><td><?=View::e($run['status'])?></td><td><?=$run['runtime_ms']!==null?View::e(number_format($run['runtime_ms']/1000,2)).' s':'—'?></td><td><?=View::e($run['result_summary']?:'Running')?></td></tr><?php endforeach;?><?php if(!$runs):?><tr><td colspan="6" class="text-center text-secondary py-3">No scheduled jobs have run yet.</td></tr><?php endif;?></tbody></table></div></div>
