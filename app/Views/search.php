<?php
use App\Core\{HubSearch,Url,View};
$page = $page ?? 1;
$pageUrl = static fn(string $key,int $number):string => Url::to('search?'.http_build_query(['q'=>$query,'type'=>$key,'page'=>$number], '', '&', PHP_QUERY_RFC3986));
?>
<h1 class="h3">Search OPSHUB</h1>
<p>Search this agency’s records and enabled reference catalogs using your existing permissions.</p>
<form method="get" action="<?=Url::to('search')?>" class="row g-3 mb-4" role="search">
 <div class="col-md-5"><label class="form-label" for="hub-query">Search text</label><input id="hub-query" name="q" value="<?=View::e($query)?>" class="form-control" minlength="2" maxlength="200" required></div>
 <div class="col-md-3"><label class="form-label" for="hub-type">Records</label><select id="hub-type" name="type" class="form-select"><option value="">All supported records</option><?php foreach(HubSearch::types() as $key=>$label):?><option value="<?=$key?>" <?=$type===$key?'selected':''?>><?=View::e($label)?></option><?php endforeach;?></select></div>
 <div class="col-md-2 align-self-end"><button class="btn btn-primary">Search</button></div>
</form>
<p class="small text-secondary">Matches incident names/numbers, document titles/body/summary/tags/codes, EOC names and enabled chemical reference indexes. Uploaded file contents, private notes and unsupported modules are not indexed.</p>
<?php if(mb_strlen($query)<2):?><p>Enter at least two characters.</p><?php else:?>
<?php foreach($groups as $key=>$rows):?>
<section class="mb-4" aria-labelledby="search-<?=$key?>">
 <h2 class="h5" id="search-<?=$key?>"><?=View::e(HubSearch::TYPES[$key])?></h2>
 <?php if(!$rows):?><p>No accessible matches<?=$page>1?' on this page':''?>.</p>
 <?php else:?>
 <ul class="list-group">
 <?php foreach(array_slice($rows,0,HubSearch::PAGE_SIZE) as $row):?>
  <li class="list-group-item text-break"><a href="<?=View::e(Url::to($row['url']))?>"><?=View::e($row['title'])?></a><?php if(!empty($row['detail'])):?> <span class="text-secondary"><?=View::e($row['detail'])?></span><?php endif;?><?php if(!isset($row['organization_id'])):?> <small>· Global reference</small><?php endif;?></li>
 <?php endforeach;?>
 </ul>
 <?php endif;?>
 <?php $hasMore=count($rows)>HubSearch::PAGE_SIZE; if($page>1||$hasMore):?>
 <nav class="d-flex flex-wrap gap-2 align-items-center mt-2" aria-label="<?=View::e(HubSearch::TYPES[$key])?> search pages">
  <?php if($page>1):?><a class="btn btn-outline-primary" rel="prev" href="<?=View::e($pageUrl($key,$page-1))?>">Previous</a><?php endif;?>
  <span class="small text-secondary">Page <?=$page?></span>
  <?php if($hasMore&&$page<HubSearch::MAX_PAGE):?><a class="btn btn-outline-primary" rel="next" href="<?=View::e($pageUrl($key,$page+1))?>">Next</a><?php endif;?>
 </nav>
 <?php if($hasMore&&$page===HubSearch::MAX_PAGE):?><p>Narrow your search to see further matches.</p><?php endif;?>
 <?php endif;?>
</section>
<?php endforeach;?>
<?php if(!$groups):?><p>No searchable categories are available with your current permissions, modules and filters.</p><?php endif;?>
<?php endif;?>
