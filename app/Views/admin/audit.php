<?php use App\Core\Url;use App\Core\View;$windowStart=max(1,$page-2);$windowEnd=min($lastPage,$page+2);?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
 <div><h1 class="h2">Audit log</h1><?php if(isset(\App\Core\ModuleRegistry::enabled()['help-center'])&&\App\Core\Auth::can('help-center.view')):?><a class="btn btn-sm btn-outline-secondary ms-2" href="<?=\App\Core\Url::to('help?q='.rawurlencode('Roles, audit history, and public settings'))?>">Help</a><?php endif;?><p class="text-secondary mb-0">Authentication, installation, security, and administrative events.</p></div>
 <div class="text-secondary small" aria-live="polite">Showing <?=View::e($from)?>–<?=View::e($to)?> of <?=View::e($total)?> events</div>
</div>
<div class="card shadow-sm">
 <div class="table-responsive"><table class="table table-sm table-hover mb-0"><thead><tr><th>Time</th><th>Action</th><th>User</th><th>Agency</th><th>IP</th><th>Details</th></tr></thead><tbody>
 <?php foreach($logs as $log):?><tr><td class="text-nowrap"><?=View::e($log['created_at'])?></td><td><code><?=View::e($log['action'])?></code></td><td><?=View::e($log['user_name']?:'System')?></td><td><?=View::e($log['organization_name'])?></td><td><?=View::e($log['ip_address'])?></td><td><small><?=View::e($log['details'])?></small></td></tr><?php endforeach;?>
 <?php if(!$logs):?><tr><td colspan="6" class="text-center text-secondary py-4">No audit events have been recorded.</td></tr><?php endif;?>
 </tbody></table></div>
</div>
<?php if($lastPage>1):?>
<nav class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-3" aria-label="Audit log pages">
 <div class="text-secondary small">Page <?=View::e($page)?> of <?=View::e($lastPage)?> · <?=View::e($perPage)?> events per page</div>
 <ul class="pagination pagination-sm mb-0">
  <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=$page<=1?'#':Url::to('admin/audit?page=1')?>" aria-label="First page">First</a></li>
  <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=$page<=1?'#':Url::to('admin/audit?page='.($page-1))?>" aria-label="Previous page">Previous</a></li>
  <?php for($number=$windowStart;$number<=$windowEnd;$number++):?><li class="page-item <?=$number===$page?'active':''?>"><a class="page-link" href="<?=Url::to('admin/audit?page='.$number)?>" <?=$number===$page?'aria-current="page"':''?>><?=View::e($number)?></a></li><?php endfor;?>
  <li class="page-item <?=$page>=$lastPage?'disabled':''?>"><a class="page-link" href="<?=$page>=$lastPage?'#':Url::to('admin/audit?page='.($page+1))?>" aria-label="Next page">Next</a></li>
  <li class="page-item <?=$page>=$lastPage?'disabled':''?>"><a class="page-link" href="<?=$page>=$lastPage?'#':Url::to('admin/audit?page='.$lastPage)?>" aria-label="Last page">Last</a></li>
 </ul>
</nav>
<?php endif;?>
