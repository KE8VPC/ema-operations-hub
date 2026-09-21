<?php
use App\Core\{View,Url};
$metrics=$tile['internal_data']??\Modules\SituationalAwareness\OperationalMetrics::activeUsers(!empty($tile['organization_id'])?(int)$tile['organization_id']:null,(int)($tile['active_minutes']??15));$available=$metrics['state']==='available';
?>
<div class="saw-metrics" data-active-users data-metrics-url="<?=View::e(Url::to('situational-awareness/active-users?tile='.(int)$tile['id']))?>">
 <div class="saw-metrics-heading"><strong data-metric-scope><?=View::e($metrics['scope'])?></strong><span>Active within <span data-active-minutes><?=(int)$metrics['minutes']?></span> minutes</span></div>
 <div class="saw-active-total" data-active-count><?=$available?(int)$metrics['count']:'—'?></div><strong>Currently active users</strong>
 <ul class="saw-active-list" data-active-list><?php if($available&&$metrics['names_visible']):?><?php foreach($metrics['users'] as $user):?><li><?=View::e($user['name'])?></li><?php endforeach;?><?php endif;?></ul>
 <p class="saw-weather-message" data-metric-message><?=View::e($available?($metrics['names_visible']?'Up to five most recently active names shown.':'Count only · User names require authorized user administration.'):(ucfirst($metrics['state']).' · Active-user count not available'))?></p>
 <?php if($available&&$metrics['names_visible']):?><a class="saw-weather-link" data-metric-link href="<?=Url::to('admin/users')?>">Open user administration</a><?php endif;?>
</div>
