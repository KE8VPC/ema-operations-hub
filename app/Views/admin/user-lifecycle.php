<?php use App\Core\{Auth,Csrf,Url,View}; ?>
<h1 class="h2">User deletion and restoration</h1>
<p>Recoverable deletion disables login, memberships and sessions while preserving authorship and historical records. Restoration leaves the account inactive. Previously downloaded offline data cannot be remotely erased.</p>
<a class="btn btn-outline-secondary mb-3" href="<?=Url::to('admin/users')?>">Back to users</a>
<div class="row g-3">
<?php foreach($users as $u): ?>
<div class="col-12 col-lg-6"><section class="card h-100"><div class="card-body">
<h2 class="h5"><?=View::e($u['name'])?></h2><p class="text-break"><?=View::e($u['email'])?></p>
<a class="btn btn-sm btn-outline-secondary mb-2" href="<?=Url::to('admin/users/lifecycle/history?id='.(int)$u['id'])?>">Deletion and restoration history</a>
<p><?= $u['deleted_at'] ? 'Deleted · '.View::e($u['deleted_at']) : ($u['is_active']?'Active':'Inactive') ?></p>
<?php if($u['deleted_at']): ?><p><?=View::e($u['reason'])?></p><?php endif; ?>
<?php if((int)$u['id']!==(int)Auth::user()['id']): ?>
<form method="post" action="<?=Url::to('admin/users/lifecycle')?>" onsubmit="return confirm('Confirm this account lifecycle change? Restoration will not enable login.');">
<?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$u['id']?>"><input type="hidden" name="action" value="<?=$u['deleted_at']?'restore':'delete'?>">
<label class="form-label" for="reason-<?=(int)$u['id']?>">Reason</label><input class="form-control mb-2" id="reason-<?=(int)$u['id']?>" name="reason" minlength="5" maxlength="500" required>
<button class="btn btn-outline-<?=$u['deleted_at']?'secondary':'danger'?>"><?=$u['deleted_at']?'Restore as inactive':'Delete recoverably'?></button>
</form>
<?php else: ?><p class="text-secondary">Your signed-in account is protected.</p><?php endif; ?>
</div></section></div>
<?php endforeach; ?>
</div>
