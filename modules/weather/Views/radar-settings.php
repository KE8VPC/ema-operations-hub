<?php use App\Core\{Csrf,Url,View}; ?>
<h1>Radar settings</h1>
<p>Add provider embed URLs, radar image URLs, or website links. First source is the default. Leave unused rows blank. Do not include passwords or private tokens.</p>
<form method="post" action="<?=Url::to('agency-admin/weather/radar')?>">
<?=Csrf::field()?>
<?php for ($i=0;$i<10;$i++): $source=$sources[$i]??['label'=>'','url'=>'','mode'=>'iframe']; ?>
<fieldset class="border rounded p-3 mb-3"><legend class="float-none w-auto px-2 h6">Source <?=$i+1?></legend>
<div class="row g-2">
<div class="col-md-3"><label class="form-label w-100">Name<input class="form-control" name="sources[<?=$i?>][label]" maxlength="100" value="<?=View::e($source['label'])?>"></label></div>
<div class="col-md-6"><label class="form-label w-100">HTTPS URL<input class="form-control" type="url" name="sources[<?=$i?>][url]" maxlength="2048" value="<?=View::e($source['url'])?>"></label></div>
<div class="col-md-3"><label class="form-label w-100">Display<select class="form-select" name="sources[<?=$i?>][mode]">
<?php foreach (['iframe'=>'Embedded map','image'=>'Radar image','link'=>'Provider website only'] as $mode=>$label): ?><option value="<?=$mode?>" <?=$source['mode']===$mode?'selected':''?>><?=$label?></option><?php endforeach; ?>
</select></label></div></div></fieldset>
<?php endfor; ?>
<div class="d-flex flex-wrap gap-2"><button class="btn btn-primary">Save radar sources</button><a class="btn btn-outline-secondary" href="<?=Url::to('agency-admin/weather')?>">Weather settings</a><a class="btn btn-outline-primary" href="<?=Url::to('weather/radar')?>">View radar</a></div>
</form>
