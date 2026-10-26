<?php use App\Core\{HubSearch,Url,View}; $agencyNames=array_column($agencies,'name','id'); ?>
<h1 class="h3">Search OPSHUB</h1>
<p>Search this agency’s records and enabled reference catalogs using your existing permissions.</p>
<form method="get" action="<?=Url::to('search')?>" class="row g-3 mb-4" role="search">
 <div class="col-md-5"><label class="form-label" for="hub-query">Search text</label><input id="hub-query" name="q" value="<?=View::e($query)?>" class="form-control" minlength="2" maxlength="200" required></div>
 <div class="col-md-3"><label class="form-label" for="hub-type">Records</label><select id="hub-type" name="type" class="form-select"><option value="">All supported records</option><?php foreach(HubSearch::types() as $key=>$label):?><option value="<?=$key?>" <?=$type===$key?'selected':''?>><?=View::e($label)?></option><?php endforeach;?></select></div>

 <div class="col-md-2 align-self-end"><button class="btn btn-primary">Search</button></div>
</form>
<p class="small text-secondary">Matches incident names/numbers, document titles/body/summary/tags/codes (including policies and plans), EOC names, and enabled chemical reference indexes. Uploaded file contents, private notes and unsupported modules are not indexed. Up to 50 matches per category; narrow your search for more specific results.</p>
<?php if(mb_strlen($query)<2):?><p>Enter at least two characters.</p><?php else:?>
<?php foreach($groups as $key=>$rows):?><section class="mb-4"><h2 class="h5"><?=View::e(HubSearch::TYPES[$key])?></h2>
<?php if(!$rows):?><p>No accessible matches.</p><?php else:?><ul class="list-group"><?php foreach(array_slice($rows,0,50) as $row):?><li class="list-group-item"><a href="<?=View::e(Url::to($row['url']))?>"><?=View::e($row['title'])?></a><?php if(!empty($row['detail'])):?> <span class="text-secondary"><?=View::e($row['detail'])?></span><?php endif;?><?php if(isset($row['organization_id'])):?> <small>· <?=View::e($agencyNames[$row['organization_id']]??'Authorized agency')?></small><?php else:?> <small>· Global reference</small><?php endif;?></li><?php endforeach;?></ul><?php if(count($rows)>50):?><p>More matches are available. Refine your search text.</p><?php endif;?><?php endif;?></section><?php endforeach;?>
<?php if(!$groups):?><p>No searchable categories are available with your current permissions, modules and filters.</p><?php endif;?><?php endif;?>
