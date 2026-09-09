<?php use App\Core\{Csrf,Url,View}; ?>
<h1>Manage local procedures</h1>
<p>Drafts and archived procedures are visible here only to authorized editors. Published procedures are visible to Procedures readers with active membership in the owning agency, and to system administrators.</p>
<a href="<?=Url::to('procedures')?>">Return to Procedures</a>
<form method="get" action="<?=Url::to('procedures/manage')?>" class="row g-2 my-3">
<div class="col-md-7"><label for="manage-search" class="form-label">Search title or text</label><input id="manage-search" class="form-control" name="q" maxlength="200" value="<?=View::e($query)?>"></div>
<div class="col-md-3"><label for="manage-filter" class="form-label">Status</label><select id="manage-filter" class="form-select" name="filter">
<?php foreach([''=>'All statuses','draft'=>'Draft','published'=>'Published','archived'=>'Archived'] as $value=>$label): ?><option value="<?=$value?>" <?=$filter===$value?'selected':''?>><?=$label?></option><?php endforeach; ?>
</select></div><div class="col-12"><button class="btn btn-primary">Search</button> <a href="<?=Url::to('procedures/manage')?>">Clear</a></div>
</form>
<p><?=(int)$listing['total']?> matching procedures · Page <?=(int)$listing['page']?> of <?=(int)$listing['pages']?> · 25 per page</p>
<?php if(!$procedures): ?><p>No matching procedures.</p><?php endif; ?>
<ul>
<?php foreach($procedures as $p): ?>
<li><a href="<?=View::e(Url::to('procedures/manage?'.http_build_query(['id'=>(int)$p['id'],'q'=>$query,'filter'=>$filter,'page'=>$listing['page']])))?>"><?=View::e($p['title'])?></a> · <?=View::e($p['organization_name'])?> · <?=View::e($p['status'])?></li>
<?php endforeach; ?>
</ul>
<nav aria-label="Procedure result pages" class="mb-3">
<?php foreach(['Previous'=>$listing['page']-1,'Next'=>$listing['page']+1] as $label=>$target): ?>
<?php if($target>=1 && $target<=$listing['pages']): ?><a class="btn btn-outline-secondary" href="<?=View::e(Url::to('procedures/manage?'.http_build_query(['q'=>$query,'filter'=>$filter,'page'=>$target])))?>"><?=$label?></a><?php endif; ?>
<?php endforeach; ?>
</nav>
<h2 class="h4"><?=$editing?'Edit procedure':'New procedure'?></h2>
<?php if($editing): ?><a href="<?=Url::to('procedures/manage')?>">Create another procedure</a><?php endif; ?>
<form method="post" action="<?=Url::to('procedures/manage/save')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=(int)($editing['id']??0)?>">
<input type="hidden" name="revision" value="<?=(int)($editing['revision']??0)?>">
<label for="procedure-org" class="form-label">Owning organization</label>
<select id="procedure-org" class="form-select mb-3" name="organization_id" required>
<option value="">Select organization</option>
<?php foreach($organizations as $org): ?>
<?php if($editing && (int)$org['id']!==(int)$editing['organization_id']) continue; ?>
<option value="<?=(int)$org['id']?>" <?=$editing?'selected':''?>><?=View::e($org['name'])?></option>
<?php endforeach; ?>
</select>
<label for="procedure-title" class="form-label">Title</label>
<input id="procedure-title" class="form-control mb-3" name="title" required maxlength="190" value="<?=View::e($editing['title']??'')?>">
<label for="procedure-body" class="form-label">Procedure text</label>
<textarea id="procedure-body" class="form-control mb-3" name="body" required maxlength="30000" rows="12"><?=View::e($editing['body']??'')?></textarea>
<p>Use plain text. Follow your agency's approval process before publishing.</p>
<label for="procedure-status" class="form-label">Status</label>
<select id="procedure-status" class="form-select mb-3" name="status">
<?php foreach(['draft'=>'Draft','published'=>'Published','archived'=>'Archived'] as $value=>$label): ?>
<option value="<?=$value?>" <?=($editing['status']??'draft')===$value?'selected':''?>><?=$label?></option>
<?php endforeach; ?>
</select>
<button class="btn btn-primary">Save procedure</button>
</form>

