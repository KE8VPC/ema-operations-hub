<?php
use App\Core\{View,Url};
$ranking=$tile['internal_data']??\Modules\SituationalAwareness\OperationalMetrics::agencyActivity((string)($tile['metric_period']??'month'),(int)($tile['ranking_limit']??3));$available=$ranking['state']==='available';
?>
<div class="saw-metrics" data-agency-activity data-metrics-url="<?=View::e(Url::to('situational-awareness/agency-activity?tile='.(int)$tile['id']))?>">
 <div class="saw-metrics-heading"><strong>Top <?=in_array((int)$ranking['limit'],[1,3,5],true)?(int)$ranking['limit']:3?> agencies</strong><span data-ranking-period><?=View::e($ranking['period'])?></span></div>
 <ol class="saw-ranking" data-ranking-list><?php if($available):?><?php foreach($ranking['agencies'] as $agency):?><li><span><?=View::e($agency['name'])?></span><strong><?=number_format($agency['count'])?></strong></li><?php endforeach;?><?php endif;?></ol>
 <p class="saw-weather-message" data-metric-message><?=View::e($available?($ranking['agencies']?'Ranked by incident count · Updated '.$ranking['updated']:'No incidents in this period.'):(ucfirst($ranking['state']).' · Ranking not available'))?></p>
 <a class="saw-weather-link saw-tile-detail-link" data-metric-link href="<?=Url::to('incidents')?>" <?=$available?'':'hidden'?>>Open incident list</a>
</div>
