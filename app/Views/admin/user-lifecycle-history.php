<?php use App\Core\{Url,View}; $pageUrl=static fn(int $number):string=>Url::to('admin/users/lifecycle/history?'.http_build_query(['id'=>(int)$user['id'],'page'=>$number])); ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3"><div><h1 class="h2">Deletion and restoration history</h1><p class="text-secondary"><?=View::e($user['name'])?> · <?=$total?> event(s)</p></div><a class="btn btn-outline-secondary" href="<?=Url::to('admin/users/lifecycle')?>">Back to user lifecycle</a></div>
<p>Read-only history of recoverable deletion and restoration. Other account changes remain in the audit log. Restoring an account does not activate it.</p>
<div class="list-group mb-3">
<?php foreach($events as $event): ?>
<article class="list-group-item"><div class="d-flex flex-wrap justify-content-between gap-2"><h2 class="h5"><?=View::e(['delete'=>'Deleted recoverably','restore'=>'Restored as inactive'][$event['action']]??'Account lifecycle event')?></h2><span><?=View::e(View::dateTime($event['created_at']))?></span></div><p class="text-secondary">By <?=View::e($event['actor_name']??'Former administrator')?></p><p class="mb-0 text-break" style="white-space:pre-wrap"><?=View::e($event['reason'])?></p></article>
<?php endforeach; ?>
<?php if(!$events): ?><div class="list-group-item text-secondary">No deletion or restoration events have been recorded for this account.</div><?php endif; ?>
</div>
<nav class="d-flex flex-wrap justify-content-between align-items-center gap-2" aria-label="Lifecycle history pages">
<?php if($page>1): ?><a class="btn btn-outline-secondary" href="<?=View::e($pageUrl($page-1))?>">Previous</a><?php else: ?><span class="btn btn-outline-secondary disabled" aria-disabled="true">Previous</span><?php endif; ?>
<span>Page <?=$page?> of <?=$lastPage?> · 25 events per page</span>
<?php if($page<$lastPage): ?><a class="btn btn-outline-secondary" href="<?=View::e($pageUrl($page+1))?>">Next</a><?php else: ?><span class="btn btn-outline-secondary disabled" aria-disabled="true">Next</span><?php endif; ?>
</nav>
