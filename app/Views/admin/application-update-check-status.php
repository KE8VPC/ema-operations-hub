<?php use App\Core\{Url,View}; ?>
<section class="card card-body mb-3" aria-labelledby="update-check-status-heading">
 <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
  <h2 class="h5" id="update-check-status-heading">Scheduled release checks</h2>
  <a href="<?=View::e(Url::to('admin/scheduled-jobs'))?>">Scheduled jobs</a>
 </div>
 <?php if(empty($checkStatusAvailable)): ?>
 <p class="text-secondary mb-0">Scheduled check status is unavailable. Review the update-page error and Scheduled jobs before relying on automatic checks.</p>
 <?php elseif(empty($checkStatus)): ?>
 <p class="text-secondary mb-0">No scheduled release checker is registered. Review database updates before enabling automatic checks.</p>
 <?php else: ?>
 <p class="mb-2"><strong><?=$automatic?'Enabled':'Disabled'?></strong><?php if((int)$checkStatus['consecutive_failures']>0): ?> · <span class="text-danger">Latest scheduled check failed (<?=(int)$checkStatus['consecutive_failures']?> consecutive failure<?=(int)$checkStatus['consecutive_failures']===1?'':'s'?>).</span><?php endif; ?></p>
 <dl class="row mb-0">
  <div class="col-12 col-md-4"><dt>Last completed</dt><dd><?=empty($checkStatus['last_completed_at'])?'Never':View::e(View::dateTime($checkStatus['last_completed_at']))?></dd></div>
  <div class="col-12 col-md-4"><dt>Last successful</dt><dd><?=empty($checkStatus['last_success_at'])?'Never':View::e(View::dateTime($checkStatus['last_success_at']))?></dd></div>
  <div class="col-12 col-md-4"><dt>Next due</dt><dd><?=$automatic?(empty($checkStatus['next_run_at'])?'Due when the scheduler runs':View::e(View::dateTime($checkStatus['next_run_at']))):'Not scheduled'?></dd></div>
 </dl>
 <?php if(!empty($checkStatus['last_result'])): ?><p class="small text-secondary text-break mb-2"><?=View::e($checkStatus['last_result'])?></p><?php endif; ?>
 <p class="small text-secondary mb-0">These times describe the scheduled checker, not the manual Check for updates button. A due time does not start a job: your hosting scheduler or allowed visitor triggering must run the dispatcher.</p>
 <?php endif; ?>
</section>
