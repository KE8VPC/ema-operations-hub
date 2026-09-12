<?php use App\Core\{Url,View}; $pageUrl=static fn(int $number):string=>Url::to('admin/users?'.http_build_query(['q'=>$query,'status'=>$status,'role'=>$roleFilter,'page'=>$number])); ?>
<nav class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3" aria-label="User directory pages">
<?php if($page>1): ?><a class="btn btn-outline-secondary" href="<?=View::e($pageUrl($page-1))?>">Previous</a><?php else: ?><span class="btn btn-outline-secondary disabled" aria-disabled="true">Previous</span><?php endif; ?>
<span>Page <?=$page?> of <?=$lastPage?></span>
<?php if($page<$lastPage): ?><a class="btn btn-outline-secondary" href="<?=View::e($pageUrl($page+1))?>">Next</a><?php else: ?><span class="btn btn-outline-secondary disabled" aria-disabled="true">Next</span><?php endif; ?>
</nav>
