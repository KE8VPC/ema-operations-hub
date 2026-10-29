<?php use App\Core\{Url,View};$pageUrl=static fn(int $page):string=>Url::to('hazmat/epa?'.http_build_query(['q'=>$query,'page'=>$page])); ?>
<p><a href="<?=Url::to('hazmat')?>">HazMat tools</a></p>
<h1 class="h3">EPA List of Lists — local</h1>
<p class="text-secondary">Edition: <?=View::e($metadata['source']['edition'])?> · <?=number_format($metadata['count'])?> catalog entries</p>
<form method="get" action="<?=Url::to('hazmat/epa')?>" class="row g-2 mb-4" role="search">
 <div class="col-md-8"><label class="form-label" for="epa-query">Chemical name, CAS/category or CompTox identifier</label><input id="epa-query" class="form-control" name="q" value="<?=View::e($query)?>" minlength="2" maxlength="200"></div>
 <div class="col-md-4 align-self-end d-flex flex-wrap gap-2"><button class="btn btn-primary">Search EPA list</button><a class="btn btn-outline-secondary" href="<?=Url::to('hazmat/epa')?>">Show all</a></div>
</form>
<?php if($listing['total']):?>
<p>Showing <?=number_format(($listing['page']-1)*$listing['per_page']+1)?>–<?=number_format(min($listing['page']*$listing['per_page'],$listing['total']))?> of <?=number_format($listing['total'])?> <?= $query!==''?'matching entries':'entries'?>, alphabetically.</p>
<div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th scope="col">Chemical / category</th><th scope="col">CAS / category identifier</th></tr></thead><tbody>
<?php foreach($listing['rows'] as $record):?><tr><td style="overflow-wrap:anywhere"><a href="<?=View::e(Url::to('hazmat/regulatory?id='.$record['id']))?>"><?=View::e($record['fields']['name'])?></a></td><td class="text-nowrap"><?=View::e($record['fields']['identifier'])?></td></tr><?php endforeach;?>
</tbody></table></div>
<?php if($listing['pages']>1):?><nav class="d-flex flex-wrap gap-2 align-items-center my-3" aria-label="EPA list pages">
<?php if($listing['page']>1):?><a class="btn btn-outline-primary" href="<?=View::e($pageUrl($listing['page']-1))?>" rel="prev">Previous</a><?php endif;?>
<span>Page <?=(int)$listing['page']?> of <?=(int)$listing['pages']?></span>
<?php if($listing['page']<$listing['pages']):?><a class="btn btn-outline-primary" href="<?=View::e($pageUrl($listing['page']+1))?>" rel="next">Next</a><?php endif;?>
</nav><?php endif;?>
<?php else:?><p>No EPA entries match this search.</p><?php endif;?>
