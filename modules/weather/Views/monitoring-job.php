<?php
use App\Core\{Auth,Database,SingleAgencyMode,View};
if(SingleAgencyMode::enabled()&&Auth::isSystemAdmin()):
    $q=Database::connection()->prepare('SELECT is_enabled,allow_pseudo_cron FROM scheduled_jobs WHERE job_key=?');
    $q->execute([$monitoringJob]);$monitoringJobState=$q->fetch()?:[];
?>
<div class="border rounded p-3 my-3">
    <p class="small mb-2">Saving automatic checks also enables or disables this scheduled task. Hosting cron runs enabled jobs; visitor triggering is an optional fallback.</p>
    <label class="form-check"><input class="form-check-input" type="checkbox" name="allow_pseudo_cron" value="1" <?=!empty($monitoringJobState['allow_pseudo_cron'])?'checked':''?>><span class="form-check-label">Allow visitor-triggered checks</span></label>
    <p class="small text-secondary mb-0 mt-2">Current task: <?=!empty($monitoringJobState['is_enabled'])?'Enabled':'Disabled'?>. No check runs merely by opening this page.</p>
</div>
<?php endif;?>
