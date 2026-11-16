<?php use App\Core\{Url,View};require ROOT_PATH.'/app/Views/partials/weather-navigation.php';?>
<h1>River gauge settings</h1>
<p>Choose a gauge to manage its alert levels. Gauges and monitoring settings remain scoped to their owning agency.</p>
<?php if(!$stations):?><div class="alert alert-info">No gauges are available to manage. Add a gauge through River gauge administration first.</div><?php else:?><div class="list-group"><?php foreach($stations as $station):?><a class="list-group-item list-group-item-action" href="<?=Url::to('agency-admin/weather/river-gauges/manage?station_id='.(int)$station['id'])?>"><strong><?=View::e($station['name'])?></strong><span class="d-block small text-secondary"><?=View::e($station['agency_name'])?> · <?=$station['usgs_id']?'USGS '.$station['usgs_id']:'Local gauge'?> · <?=View::e($station['reference_description'])?></span></a><?php endforeach;?></div><?php endif;?>
<div class="d-flex flex-wrap gap-3 mt-3">
    <a href="<?=Url::to('admin/river-gauges')?>">River gauge administration and provider settings</a>
    <?php if (\App\Core\Auth::isSystemAdmin()): ?><a href="<?=Url::to('admin/river-gauges/transfer')?>">Transfer river gauge settings</a><?php endif; ?>
</div>
