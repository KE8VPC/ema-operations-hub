<?php use App\Core\{Url,View}; ?>
<div class="weather-radar">
<h1 class="h3 mb-2">Weather radar</h1>
<details class="mb-2"><summary>Weather pages</summary><?php require ROOT_PATH.'/app/Views/partials/weather-navigation.php'; ?></details>
<?php if (!$sources): ?>
<p class="alert alert-info">No radar sources configured. An administrator can add them in Weather settings.</p>
<?php else: $source = $sources[$radarSelection]; ?>
<link rel="stylesheet" href="<?=View::e(Url::to('public/assets/weather-radar.css?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/weather-radar.css'),0,12)))?>">
<section data-radar-viewer class="weather-radar-viewer border rounded" aria-label="<?=View::e($source['label'])?> radar viewer">
 <form method="get" action="<?=View::e(Url::to('weather/radar'))?>" class="weather-radar-toolbar">
  <input type="hidden" name="expanded" value="0" data-radar-expanded>
  <div class="weather-radar-source"><label for="radar-source" class="visually-hidden">Radar source</label>
   <select class="form-select" name="source" id="radar-source"><?php foreach ($sources as $index=>$item): ?><option value="<?=$index?>" <?=$radarSelection===$index?'selected':''?>><?=View::e($item['label'])?></option><?php endforeach; ?></select>
  </div>
  <button class="btn btn-primary">View radar</button>
  <button class="btn btn-outline-primary" type="button" data-radar-expand aria-pressed="false" hidden>Expand radar</button>
  <button class="btn btn-outline-primary" type="button" data-radar-fullscreen hidden>Full screen</button>
  <a class="btn btn-outline-primary" href="<?=View::e($source['url'])?>" target="_blank" rel="noopener noreferrer">Open provider</a>
 </form>
 <div class="weather-radar-display">
 <?php if ($source['mode']==='iframe'): ?>
 <iframe title="<?=View::e($source['label'])?> radar" src="<?=View::e($source['url'])?>" sandbox="allow-scripts allow-same-origin allow-forms allow-popups" allowfullscreen referrerpolicy="no-referrer"></iframe>
 <?php elseif ($source['mode']==='image'): ?>
 <img src="<?=View::e($source['url'])?>" alt="<?=View::e($source['label'])?> radar" referrerpolicy="no-referrer">
 <?php else: ?>
 <p class="p-3 mb-0">This source opens on the provider’s website. Use Open provider.</p>
 <?php endif; ?>
 </div>
 <p class="weather-radar-caption small text-secondary mb-0"><?=View::e($source['label'])?> · Online provider view. If blank or blocked, use Open provider. Check the provider’s observation time.</p>
 <p class="visually-hidden" role="status" data-radar-status></p>
</section>
<script src="<?=View::e(Url::to('public/assets/weather-radar.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/weather-radar.js'),0,12)))?>" defer></script>
<?php endif; ?>
</div>
