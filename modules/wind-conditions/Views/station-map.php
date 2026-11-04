<?php use App\Core\{Auth,ModuleRegistry,Url,View}; ?>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
 <h1 class="h3 mb-0">Station map and downwind arrows</h1>
 <div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-secondary" href="<?=View::e(Url::to('weather/wind'))?>">Wind readings</a><?php if(isset(ModuleRegistry::available()['operational-map'])&&Auth::can('mapping.view')):?><a class="btn btn-outline-secondary" href="<?=View::e(Url::to('operational-map'))?>">Maps</a><?php endif;?></div>
</div>
<?php if(!$windMarkers):?>
<p class="alert alert-info">No monitored wind stations with usable coordinates are available.</p>
<?php if(Auth::can('wind.manage')):?><a href="<?=View::e(Url::to('agency-admin/weather/wind-monitoring'))?>">Configure wind stations</a><?php endif;?>
<?php else:?>
<p class="small text-secondary mb-2">Blue arrows: current downwind direction. Gray dashed arrows: last reported direction from an older reading or failed check. Dots: direction withheld; open a marker for details. Saved station observations only; no plume or hazard boundaries.</p>
<link rel="stylesheet" href="<?=View::e(Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.css'))?>">
<div id="wind-station-map" style="height:72vh;height:72dvh;min-height:360px" role="region" aria-label="Monitored wind stations and downwind arrows"></div>
<script type="application/json" id="wind-map-data"><?=json_encode($windMarkers,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR)?></script>
<script src="<?=View::e(Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.js'))?>"></script>
<script src="<?=View::e(Url::to('public/assets/wind-conditions.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/wind-conditions.js'),0,12)))?>" defer></script>
<?php endif;?>
