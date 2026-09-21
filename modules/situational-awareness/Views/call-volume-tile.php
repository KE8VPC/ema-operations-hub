<?php
use App\Core\{View,Url};
$metrics=$tile['internal_data']??\Modules\SituationalAwareness\OperationalMetrics::callVolume(!empty($tile['organization_id'])?(int)$tile['organization_id']:null);$available=$metrics['state']==='available';
?>
<div class="saw-metrics" data-call-volume data-metrics-url="<?=View::e(Url::to('situational-awareness/call-volume?tile='.(int)$tile['id']))?>">
 <div class="saw-metrics-heading"><strong data-metric-scope><?=View::e($metrics['scope'])?></strong><span>Incident activity</span></div>
 <div class="saw-metrics-grid"><?php foreach(['open'=>'Open','closed'=>'Closed','today'=>'Today','month'=>'This month','year'=>'Year to date','monthly_average'=>'Monthly average'] as $key=>$label):?><div class="saw-metric"><strong data-metric="<?=$key?>"><?=$available?View::e((string)$metrics[$key]):'—'?></strong><span><?=$label?></span></div><?php endforeach;?></div>
 <p class="saw-weather-message" data-metric-message><?=View::e($available?'Authorized incidents only · Updated '.$metrics['updated']:ucfirst($metrics['state']).' · Metrics not available')?></p>
 <a class="saw-weather-link" data-metric-link href="<?=Url::to('incidents')?>" <?=$available?'':'hidden'?>>Open incident list</a>
</div>
