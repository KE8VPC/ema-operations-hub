<?php require ROOT_PATH.'/modules/weather-alerts/Views/weather-navigation.php'; ?>
<?php use App\Core\{AgencyScope,Auth,Config,Csrf,Url,View}; ?>
<h1>River gauge administration</h1><p>USGS water levels and streamflow, alongside clearly identified manual observations. Times use <?=View::e(Config::get('app.timezone','America/New_York'))?>.</p>
<?php if(Auth::can('help-center.view')):?><p><a href="<?=Url::to('help?q='.rawurlencode('River gauges and manual water-level reports'))?>">Help with river gauges</a></p><?php endif;?>
<p>Gauge height uses the gauge's measurement reference; it is not necessarily water depth. Local monitoring thresholds and any enabled notification or incident actions are configured below. Provider readings do not declare an emergency.</p>
<p><a href="<?=Url::to('river-gauges')?>">Back to river gauges</a></p>
<?php if(Auth::isSystemAdmin()&&Auth::can('river_gauges.configure')): ?>
<?php if(($configuredAgency??0)>0): ?>
<section class="card card-body mb-3">
    <h2 class="h4">ToltHawk reference</h2>
    <form method="post" action="<?=View::e(Url::to('river-gauges/settings'))?>">
        <?=Csrf::field()?>
        <input type="hidden" name="source" value="tolthawk">
        <label class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="enabled" value="1" <?=$showToltHawk?'checked':''?>>
            <span class="form-check-label">Show Auglaize County Camera 1 in River gauges</span>
        </label>
        <p class="form-text">Displays an archival reading and camera image from April 30, 2024.</p>
        <button class="btn btn-outline-primary">Save ToltHawk display</button>
    </form>
</section>
<?php endif; ?>
<details class="card card-body mb-3"><summary>USGS connection and automatic checks</summary><form method="post" action="<?=Url::to('river-gauges/settings')?>" class="mt-3"><?=Csrf::field()?>
<label class="form-label" for="usgs-key">USGS API key</label><input class="form-control" id="usgs-key" type="password" name="api_key" autocomplete="new-password"><p class="form-text"><?=$hasKey?'A protected key is saved. Leave blank to keep it.':'No key saved. Anonymous access is available at lower limits.'?> <a href="https://api.waterdata.usgs.gov/signup/" target="_blank" rel="noopener">Get a USGS key</a></p>
<label class="d-block mb-2"><input type="checkbox" name="clear_key" value="1"> Remove saved key</label>
<label class="d-block mb-2"><input type="checkbox" name="enabled" value="1" <?=!empty($job['is_enabled'])?'checked':''?>> Check gauges automatically every 10 minutes</label>
<label class="d-block mb-2"><input type="checkbox" name="pseudo" value="1" <?=!empty($job['allow_pseudo_cron'])?'checked':''?>> Allow visitor-triggered checks</label><p class="form-text">One run checks up to five gauges, starting with those checked longest ago. Larger lists take several runs. Hosting cron or visitor triggering is required.</p><button class="btn btn-primary">Save USGS settings</button></form>
<form method="post" action="<?=Url::to('river-gauges/run')?>" class="mt-3"><?=Csrf::field()?><button class="btn btn-outline-primary" <?=empty($job['is_enabled'])?'disabled':''?>>Check next gauges now</button></form><p class="mt-2 mb-1"><strong>Last polling run:</strong> <?=View::e($job['last_completed_at']??'Not run yet')?></p><p><?=View::e($job['last_result']??'No polling results yet.')?></p><p class="form-text">This result belongs to the scheduled job. Individual gauge checks have their own results and do not replace it. Use Check next gauges now to run the job again.</p></details>
<?php endif; ?>
<?php if(Auth::can('river_gauges.manage')): ?>
<section class="card card-body mb-3"><h2 class="h4">Discover a USGS station</h2><p>Enter a station number to see its measurements before adding it. This does not save a gauge or import readings.</p><form method="post" action="<?=Url::to('admin/river-gauges/discover')?>" class="row g-2 align-items-end"><?=Csrf::field()?><div class="col-12 col-md-8"><label for="discover-station" class="form-label">USGS station number</label><input id="discover-station" class="form-control" name="usgs_id" required maxlength="24" value="<?=View::e($discovery['id']??'')?>"></div><div class="col-12 col-md-auto"><button class="btn btn-outline-primary">Discover station</button></div></form>
<?php if($discovery):?><h3 class="h5 mt-3"><?=View::e($discovery['station']['properties']['monitoring_location_name']??$discovery['id'])?></h3><p>Continuous water measurements marked Supported are used automatically. Daily summaries and other measurements are listed for reference. Last available dates can be older than today.</p><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Measurement</th><th>Collection</th><th>OPSHUB support</th><th>Latest available</th></tr></thead><tbody><?php foreach($discovery['measurements'] as $measurement):?><tr><td><?=View::e($measurement['name'])?><small class="d-block"><?=View::e($measurement['code'].' | '.$measurement['unit'])?></small></td><td><?=View::e($measurement['period'])?></td><td><?=$measurement['supported']?'Supported':'Not imported'?></td><td><?=View::e($measurement['value']===''?'No latest reading returned':$measurement['value'].' '.$measurement['unit'])?><small class="d-block"><?=View::e($measurement['time'])?></small></td></tr><?php endforeach;?><?php if(!$discovery['measurements']):?><tr><td colspan="4">USGS lists no time series or latest continuous readings for this station.</td></tr><?php endif;?></tbody></table></div><?php endif;?></section>

<details class="card card-body mb-3"><summary>Add a gauge</summary><form method="post" action="<?=Url::to('river-gauges/add')?>" class="row g-3 mt-1"><?=Csrf::field()?>
<div class="col-12 col-md-6"><?php if(\App\Core\SingleAgencyMode::enabled()&&count($organizations)===1):$org=$organizations[0];?><label class="form-label">Agency</label><div class="form-control-plaintext"><?=View::e($org['name'])?></div><input type="hidden" name="organization_id" value="<?=(int)$org['id']?>"><?php else:?><label for="gauge-agency" class="form-label">Agency</label><?php $installationAgencyField='organization_id';require ROOT_PATH.'/app/Views/shared/installation-agency.php';?><?php endif;?></div>
<div class="col-12 col-md-6"><label for="gauge-usgs" class="form-label">USGS station number (optional)</label><input id="gauge-usgs" class="form-control" name="usgs_id" maxlength="24" value="<?=View::e($discovery['id']??'')?>"><p class="form-text">Enter a USGS station number for imported readings only. Leave blank to create a local gauge for manual readings. USGS names and available measurements are discovered automatically.</p></div>
<div class="col-12"><label for="gauge-name" class="form-label">Local gauge name</label><input id="gauge-name" class="form-control" name="name" maxlength="190"></div>
<div class="col-12"><label for="gauge-reference" class="form-label">Measurement reference / location</label><input id="gauge-reference" class="form-control" name="reference" maxlength="500" required placeholder="Example: staff gauge at the bridge; feet above its marked zero"><p class="form-text">Use a consistent reference so repeat observations can be compared.</p></div><div class="col-12"><button class="btn btn-primary">Add gauge</button></div></form></details>
<?php endif; ?>

<?php if(\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin()):?>
<form method="post" action="<?=Url::to('agency-admin/weather')?>" class="card card-body mt-3"><?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=(int)\App\Core\SingleAgencyMode::organizationId()?>"><input type="hidden" name="section" value="river-gauges"><label><input type="checkbox" name="enabled" value="1" checked> Enable River gauges</label><p class="form-text">Turning this off hides River gauges and pauses its automatic checks. Saved gauges and readings are retained.</p><button class="btn btn-outline-primary align-self-start">Save section availability</button></form>
<?php endif;?>
