<?php
use App\Core\Url;
use App\Core\View;
$data=$tile['internal_data']??['state'=>'unavailable','message'=>'Weather alert information is unavailable.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>false];
$state=in_array($data['state'],['active','normal','stale','unavailable','restricted'],true)?$data['state']:'unavailable';
$color=$state==='active'?(in_array($data['highest_severity'],['Extreme','Severe'],true)?'danger':'warning'):($state==='normal'?'success':($state==='restricted'?'secondary':'warning'));
?>
<div class="saw-weather saw-weather-<?=$color?>">
 <div class="saw-weather-heading"><span class="saw-weather-count"><?=(int)$data['count']?></span><div><span class="saw-status-pill" data-status="<?=View::e($state)?>"><?=View::e($state)?></span><strong><?=View::e($data['highest_severity'])?> severity</strong></div></div>
 <p class="saw-weather-message"><?=View::e($data['message'])?></p>
 <?php if($data['alerts']):?><div class="saw-weather-list">
  <?php foreach($data['alerts'] as $alert):?><div class="saw-weather-alert"><strong><?=View::e($alert['event_name'])?></strong><span><?=View::e($alert['headline']?:$alert['area_description'])?></span></div><?php endforeach;?>
 </div><?php endif;?>
 <?php if($data['can_open']):?><a class="saw-weather-link saw-tile-detail-link" href="<?=Url::to('weather-alerts')?>">Open Weather &amp; Alerts</a><?php endif;?>
</div>
