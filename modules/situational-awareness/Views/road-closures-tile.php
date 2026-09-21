<?php
use App\Core\{View,Url};
$metrics=$tile['internal_data']??\Modules\SituationalAwareness\OperationalMetrics::roadClosures(!empty($tile['organization_id'])?(int)$tile['organization_id']:null);$available=$metrics['state']==='available';
?>
<div class="saw-metrics" data-road-closures data-metrics-url="<?=View::e(Url::to('situational-awareness/road-closures?tile='.(int)$tile['id']))?>">
 <div class="saw-metrics-heading"><strong data-metric-scope><?=View::e($metrics['scope'])?></strong><span>Current roadway conditions</span></div>
 <div class="saw-metrics-grid">
  <?php foreach(['total'=>'Combined total','local'=>'Active local','published'=>'Published public','ohgo'=>'OHGO conditions'] as $key=>$label):?><div class="saw-metric"><strong data-metric="<?=$key?>"><?=$available?(int)$metrics[$key]:'—'?></strong><span><?=$label?></span></div><?php endforeach;?>
 </div>
 <p class="saw-weather-message" data-metric-message><?=View::e($available?'Local closures follow agency scope; OHGO conditions are global · Updated '.$metrics['updated']:ucfirst($metrics['state']).' · Closure totals not available')?></p>
 <a class="saw-weather-link" data-metric-link href="<?=Url::to('operational-map?workspace=public')?>" <?=$available&&$metrics['can_open']?'':'hidden'?>>Open roadway map</a>
</div>
