<?php
use App\Core\{View,Url};
$summary=\Modules\SituationalAwareness\IncidentSummary::current($tile['tile_type']);
?>
<div class="saw-weather" data-incident-summary data-summary-url="<?=View::e(Url::to('situational-awareness/incident-summary?period='.$tile['tile_type']))?>">
 <div style="display:flex;flex-wrap:wrap;gap:1.5rem">
  <div><div class="saw-weather-count" data-incident-active><?=$summary['active']===null?'—':(int)$summary['active']?></div><strong>Active incidents</strong><div>All opening dates</div></div>
  <div><div class="saw-weather-count" data-incident-total><?=$summary['total']===null?'—':(int)$summary['total']?></div><strong>Total · <?=View::e($summary['period'])?></strong></div>
 </div>
 <p class="saw-weather-message" data-incident-message><?=View::e($summary['state']==='available'?'Authorized incidents only · Updated '.$summary['updated']:ucfirst($summary['state']).' · Counts not available')?></p>
 <a class="saw-weather-link" data-incident-link href="<?=Url::to('incidents')?>" <?=$summary['state']==='available'?'':'hidden'?>>Open incident list</a>
</div>
