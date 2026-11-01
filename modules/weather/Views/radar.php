<?php use App\Core\{Url,View}; ?>
<h1>Weather radar</h1>
<?php require ROOT_PATH.'/app/Views/partials/weather-navigation.php'; ?>
<?php if (!$sources): ?>
<p class="alert alert-info">No radar sources configured. An administrator can add them in Weather settings.</p>
<?php else: $source = $sources[$radarSelection]; ?>
<form method="get" action="<?=Url::to('weather/radar')?>" class="d-flex flex-wrap align-items-end gap-2 mb-3">
    <div class="flex-grow-1"><label for="radar-source" class="form-label">Radar source</label>
    <select class="form-select" name="source" id="radar-source">
        <?php foreach ($sources as $index=>$item): ?><option value="<?=$index?>" <?=$radarSelection===$index?'selected':''?>><?=View::e($item['label'])?></option><?php endforeach; ?>
    </select></div>
    <button class="btn btn-primary">View radar</button>
    <a class="btn btn-outline-primary" href="<?=View::e($source['url'])?>" target="_blank" rel="noopener noreferrer">Open provider</a>
</form>
<section aria-label="<?=View::e($source['label'])?>" class="border rounded overflow-hidden">
<?php if ($source['mode']==='iframe'): ?>
<iframe title="<?=View::e($source['label'])?> radar" src="<?=View::e($source['url'])?>" style="display:block;width:100%;height:70vh;min-height:360px;border:0" sandbox="allow-scripts allow-same-origin allow-forms allow-popups" allowfullscreen referrerpolicy="no-referrer"></iframe>
<?php elseif ($source['mode']==='image'): ?>
<img src="<?=View::e($source['url'])?>" alt="<?=View::e($source['label'])?> radar" style="display:block;max-width:100%;max-height:75vh;margin:auto" referrerpolicy="no-referrer">
<?php else: ?>
<p class="p-3 mb-0">This source opens on the provider’s website. Use “Open provider” above.</p>
<?php endif; ?>
</section>
<p class="small text-secondary mt-2"><?=View::e($source['label'])?> · Online provider view. If the panel is blank or blocked, use “Open provider.” Check the provider’s observation time.</p>
<?php endif; ?>
