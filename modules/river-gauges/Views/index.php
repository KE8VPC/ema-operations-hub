<?php require ROOT_PATH.'/modules/weather-alerts/Views/weather-navigation.php'; ?>
<?php use App\Core\{AgencyScope,Auth,Config,Csrf,Url,View}; ?>
<h1>River gauges</h1><p>USGS water levels and streamflow, alongside clearly identified manual observations. Times use <?=View::e(Config::get('app.timezone','America/New_York'))?>.</p>
<?php if(Auth::can('help-center.view')):?><p><a href="<?=Url::to('help?q='.rawurlencode('River gauges and manual water-level reports'))?>">Help with river gauges</a></p><?php endif;?>
<p>Gauge height uses the gauge's measurement reference; it is not necessarily water depth. Local alert levels can send subscribed emails and create agency incidents when enabled. These levels are not flood forecasts.</p>
<?php if(!$stations):?><p>No gauges available to your agency yet.</p><?php endif;?>
<div class="row g-3"><?php foreach($stations as $station):?><div class="col-12 col-lg-6"><section class="card card-body h-100"><h2 class="h4"><a href="<?=Url::to('river-gauges/view?station_id='.(int)$station['id'])?>"><?=View::e($station['name'])?></a></h2>
<?php if(Auth::isSystemAdmin()):?><p class="small text-secondary mb-2"><strong>Owning agency:</strong> <?=View::e($station['agency_name'])?></p><?php endif;?>
<?php $showAlertDetails=false;require ROOT_PATH.'/modules/river-gauges/Views/alert-status.php';?><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Measurement</th><th>Latest reading</th><th>Observed</th></tr></thead><tbody>
<?php foreach($readings[$station['id']] as $reading):?><tr><td><?=View::e(\Modules\RiverGauges\Measurements::label((string)$reading['parameter_code']))?></td><td><?=View::e($reading['value_text'].' '.$reading['unit'])?></td><td><?=View::e($reading['observed_at'])?></td></tr><?php endforeach;?>
<?php if(!$readings[$station['id']]):?><tr><td colspan="3">No readings recorded.</td></tr><?php endif;?></tbody></table></div>
</section></div><?php endforeach;?></div>
