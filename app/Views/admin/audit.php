<?php use App\Core\Url;use App\Core\View;$querySuffix=$grouped?'':'&view=individual';$windowStart=max(1,$page-2);$windowEnd=min($lastPage,$page+2);?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
 <div><h1 class="h2">Audit log</h1><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&\App\Core\Auth::can('help-center.view')):?><a class="btn btn-sm btn-outline-secondary ms-2" href="<?=\App\Core\Url::to('help?q='.rawurlencode('Roles, audit history, and public settings'))?>">Help</a><?php endif;?><p class="text-secondary mb-0">Authentication, installation, security, and administrative events.</p></div>
 <div class="text-secondary small" aria-live="polite">Showing <?=View::e($from)?>–<?=View::e($to)?> of <?=View::e($total)?> events</div>
</div>
<div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-sm <?= $grouped?'btn-primary':'btn-outline-primary'?>" href="<?=Url::to('admin/audit?page='.$page)?>">Group related activity</a><a class="btn btn-sm <?= !$grouped?'btn-primary':'btn-outline-primary'?>" href="<?=Url::to('admin/audit?page='.$page.'&view=individual')?>">Show individual events</a></div><p class="small text-secondary">Related successful sign-in and two-factor setup events are grouped within five minutes for the same user, agency, IP and browser. Grouping applies to this page; original records remain unchanged.</p>
<div class="card shadow-sm">
 <div class="table-responsive"><table class="table table-sm table-hover mb-0"><thead><tr><th>Time</th><th>Action</th><th>User</th><th>Agency</th><th>IP</th><th>Details</th></tr></thead><tbody>
 <?php foreach($rows as $row):$log=$row['events'][0];$oldest=$row['events'][count($row['events'])-1];?><tr><td class="text-nowrap"><?=View::e($oldest['created_at'])?><?php if(count($row['events'])>1):?><br><small>to <?=View::e($log['created_at'])?></small><?php endif;?></td><td><?=View::e($row['label'])?><?php if(count($row['events'])>1):?><span class="badge text-bg-secondary ms-1"><?=count($row['events'])?> events</span><?php endif;?></td><td><?=View::e($log['user_name']?:'System')?></td><td><?=View::e($log['organization_name'])?></td><td><?=View::e($log['ip_address'])?></td><td><details><summary>Event details</summary><?php foreach(array_reverse($row['events']) as $event):?><div class="border-top mt-2 pt-2"><small><?=View::e($event['created_at'])?></small><br><code><?=View::e($event['action'])?></code><?php if($details=\App\Core\AuditPresentation::details($event['details'])):?><div class="small text-break"><?=View::e($details)?></div><?php endif;?></div><?php endforeach;?></details></td></tr><?php endforeach;?>
 <?php if(!$logs):?><tr><td colspan="6" class="text-center text-secondary py-4">No audit events have been recorded.</td></tr><?php endif;?>
 </tbody></table></div>
</div>
<?php if($lastPage>1):?>
<nav class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mt-3" aria-label="Audit log pages">
 <div class="text-secondary small">Page <?=View::e($page)?> of <?=View::e($lastPage)?> · <?=View::e($perPage)?> events per page</div>
 <ul class="pagination pagination-sm mb-0">
  <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=$page<=1?'#':Url::to('admin/audit?page=1'.$querySuffix)?>" aria-label="First page">First</a></li>
  <li class="page-item <?=$page<=1?'disabled':''?>"><a class="page-link" href="<?=$page<=1?'#':Url::to('admin/audit?page='.($page-1).$querySuffix)?>" aria-label="Previous page">Previous</a></li>
  <?php for($number=$windowStart;$number<=$windowEnd;$number++):?><li class="page-item <?=$number===$page?'active':''?>"><a class="page-link" href="<?=Url::to('admin/audit?page='.$number.$querySuffix)?>" <?=$number===$page?'aria-current="page"':''?>><?=View::e($number)?></a></li><?php endfor;?>
  <li class="page-item <?=$page>=$lastPage?'disabled':''?>"><a class="page-link" href="<?=$page>=$lastPage?'#':Url::to('admin/audit?page='.($page+1).$querySuffix)?>" aria-label="Next page">Next</a></li>
  <li class="page-item <?=$page>=$lastPage?'disabled':''?>"><a class="page-link" href="<?=$page>=$lastPage?'#':Url::to('admin/audit?page='.$lastPage.$querySuffix)?>" aria-label="Last page">Last</a></li>
 </ul>
</nav>
<?php endif;?>
