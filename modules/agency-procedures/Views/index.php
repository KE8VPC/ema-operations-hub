<?php use App\Core\{Auth,Url,View}; ?>
<h1>Procedures</h1>
<?php if(Auth::can('procedures.manage')): ?><a class="btn btn-outline-secondary mb-3" href="<?=Url::to('procedures/manage')?>">Manage procedures</a><?php endif; ?>
<?php if(Auth::can('procedures.print')): ?><a class="btn btn-outline-primary mb-3" target="_blank" rel="noopener" href="<?=View::e(Url::to('procedures/report?q='.rawurlencode($query)))?>">Printable matching procedures</a><?php endif; ?>
<form method="get" action="<?=Url::to('procedures')?>" class="mb-3">
<label for="procedure-search">Search published procedures</label>
<input id="procedure-search" class="form-control" name="q" maxlength="200" value="<?=View::e($query)?>">
<button class="btn btn-primary mt-2">Search</button>
<a href="<?=Url::to('procedures')?>">Clear</a>
</form>
<?php View::renderModulePartial('agency-procedures','local',compact('procedures')); ?>

