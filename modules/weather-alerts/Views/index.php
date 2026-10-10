<?php require __DIR__.'/weather-navigation.php'; ?>
<?php
use App\Core\Auth;
use App\Core\Url;
use App\Core\View;
if (isset(\App\Core\ModuleRegistry::available()['help-center']) && Auth::can('help-center.view')) {
    echo '<div class="mb-2"><a class="btn btn-sm btn-outline-secondary" href="'.View::e(Url::to('help?q='.rawurlencode('Weather alerts and freshness'))).'">Help</a></div>';
}
$severityColors = ['Extreme'=>'danger','Severe'=>'danger','Moderate'=>'warning','Minor'=>'info','Unknown'=>'secondary'];
$providerClass = $status['is_stale'] ? 'alert-warning' : ($status['last_status'] === 'success' ? 'alert-success' : ($status['last_status'] === 'not_run' ? 'alert-secondary' : 'alert-warning'));
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
 <div><h1 class="h2 mb-1">Weather &amp; Alerts</h1><p class="text-secondary mb-0">Internally monitored official National Weather Service alerts.</p></div>
 <div class="d-flex flex-wrap gap-2">
  <a class="btn <?=$show === 'active' ? 'btn-primary' : 'btn-outline-primary'?>" href="<?=Url::to('weather-alerts?show=active')?>">Active</a>
  <a class="btn <?=$show === 'history' ? 'btn-primary' : 'btn-outline-primary'?>" href="<?=Url::to('weather-alerts?show=history')?>">History</a>
  <?php if (Auth::can('weather_alerts.manage')): ?><a class="btn btn-outline-secondary" href="<?=Url::to('admin/weather-alerts')?>">Settings</a><?php endif; ?>
 </div>
</div>
<div class="alert <?=$providerClass?>">
 <strong>Provider status:</strong> <?=$status['is_stale'] ? 'Provider synchronization is delayed. Unexpired records retain their stated end times. ' : ''?><?=View::e($status['last_message'])?>
 <?php if ($status['last_checked_at']): ?><span class="small">Last checked <?=View::e($status['last_checked_at'])?>.</span><?php endif; ?>
</div>
<div class="row g-3">
 <?php foreach ($alerts as $alert):
  $severity = $alert['severity'] ?: 'Unknown';
  $color = $severityColors[$severity] ?? 'secondary';
  $headline = $alert['headline'] ?: $alert['area_description'];
  $expiration = $alert['expires_at'] ?: ($alert['ends_at'] ?: 'Not supplied');
 ?>
 <div class="col-12"><article class="card shadow-sm border-<?=$color?>"><div class="card-body">
  <div class="d-flex flex-column flex-lg-row justify-content-between gap-2"><div>
   <div class="d-flex flex-wrap gap-2 mb-2"><span class="badge text-bg-<?=$color?>"><?=View::e($severity)?> severity</span><span class="badge text-bg-<?=$alert['is_current'] ? 'success' : 'secondary'?>"><?=$alert['is_current'] ? 'Active' : 'Ended'?></span></div>
   <h2 class="h5 mb-1"><?=View::e($alert['event_name'])?></h2><div class="text-secondary"><?=View::e($headline)?></div>
  </div><div class="small text-lg-end text-secondary"><div>Effective <?=View::e($alert['effective_at'] ?: 'Not supplied')?></div><div>Expires <?=View::e($expiration)?></div></div></div>
  <details class="mt-3"><summary>Operational details</summary><div class="mt-3">
   <p><strong>Area:</strong> <?=View::e($alert['area_description'] ?: 'Not supplied')?></p><p><?=nl2br(View::e($alert['description']))?></p>
   <?php if ($alert['instruction']): ?><div class="alert alert-warning"><strong>Instructions</strong><br><?=nl2br(View::e($alert['instruction']))?></div><?php endif; ?>
   <a href="<?=View::e($alert['source_url'])?>" target="_blank" rel="noopener noreferrer">Open official NWS alert</a>
  </div></details>
  <div class="mt-3 pt-3 border-top"><?php if ($alert['acknowledged_at']): ?><span class="badge text-bg-success">Acknowledged <?=View::e($alert['acknowledged_at'])?></span><?php else: ?><form method="post" action="<?=Url::to('weather-alerts/acknowledge')?>"><?=\App\Core\Csrf::field()?><input type="hidden" name="id" value="<?=(int)$alert['id']?>"><button class="btn btn-sm btn-outline-success">Acknowledge</button><span class="small text-secondary ms-2">Records that you reviewed this alert; it does not change the alert.</span></form><?php endif; ?></div>
 </div></article></div>
 <?php endforeach; ?>
 <?php if (!$alerts): ?><div class="col-12"><div class="card shadow-sm"><div class="card-body py-5 text-center text-secondary">No <?=$show === 'active' ? 'active' : 'stored'?> alerts match this monitored area.</div></div></div><?php endif; ?>
</div>
