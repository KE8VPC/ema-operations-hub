<?php use App\Core\{Csrf,Url,View};?>
<h1>Wind and conditions settings</h1><?php require __DIR__.'/choice.php';if(!$org)return;?>
<p><a href="<?=Url::to('weather/wind?organization_id='.$org)?>">View wind readings</a></p>
<form class="card card-body mb-3" method="post" action="<?=Url::to('agency-admin/weather/wind-monitoring/save')?>" data-wind-location data-zip-url="<?=View::e(Url::to('agency-admin/weather/wind-monitoring/zip'))?>">
<?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=$org?>">
<h2 class="h5">Monitoring location</h2>
<p>Find a location by ZIP code, use your device location, or enter coordinates. Save it before discovering nearby NWS stations.</p>
<div class="d-flex flex-wrap align-items-end gap-2 mb-2">
    <div><label class="form-label" for="wind-zip">U.S. ZIP code</label><input id="wind-zip" class="form-control" type="text" inputmode="numeric" maxlength="5" autocomplete="postal-code" data-wind-zip style="max-width:12rem"></div>
    <button type="button" class="btn btn-outline-primary" data-wind-zip-request>Find ZIP</button>
    <button type="button" class="btn btn-outline-primary" data-wind-gps-request>Use my location</button>
</div>
<p class="form-text">ZIP lookup is online and uses an approximate area location from <a href="https://docs.zippopotam.us/" target="_blank" rel="noopener noreferrer">Zippopotam.us / GeoNames</a>. Device location is requested only when clicked.</p>
<p class="form-text" role="status" aria-live="polite" aria-atomic="true" data-wind-location-status>Review a result before using it. Your saved location and station selections are unchanged until you save.</p>
<div class="alert alert-info" data-wind-location-preview hidden>
    <p data-wind-location-result></p>
    <div data-wind-place-choice hidden><label class="form-label" for="wind-place">Place in this ZIP code</label><select id="wind-place" class="form-select mb-2" data-wind-place></select></div>
    <div class="d-flex flex-wrap gap-2"><button type="button" class="btn btn-primary" data-wind-location-apply>Use this location</button><button type="button" class="btn btn-outline-secondary" data-wind-location-cancel>Keep entered coordinates</button></div>
</div>
<div class="row g-2">
<?php foreach(['latitude'=>'Latitude','longitude'=>'Longitude'] as $key=>$label):?><label class="col-sm-4" for="wind-<?=$key?>"><?=$label?><input id="wind-<?=$key?>" type="number" min="<?=$key==='latitude'?-90:-180?>" max="<?=$key==='latitude'?90:180?>" step="any" class="form-control" name="<?=$key?>" value="<?=View::e($config[$key]??'')?>" required></label><?php endforeach;?>
<label class="col-sm-4">Stale after (minutes)<input type="number" min="30" max="1440" class="form-control" name="stale_minutes" value="<?=(int)($config['stale_minutes']??90)?>"></label>
</div>
<label class="mt-3"><input type="checkbox" name="checks_enabled" value="1" <?=!empty($config['checks_enabled'])?'checked':''?>> Enable automatic observation checks</label>
<?php if(\App\Core\SingleAgencyMode::enabled()&&\App\Core\Auth::isSystemAdmin()):$monitoringJob='wind_observation_poll';require ROOT_PATH.'/modules/weather/Views/monitoring-job.php';else:?><p class="form-text">The Site Administrator must also enable NWS wind observation checks in Scheduled jobs. One run checks up to two shared stations, starting with those checked longest ago. Larger station lists take several runs.</p><?php endif;?>
<button class="btn btn-primary align-self-start">Save location and settings</button>
</form>
<script src="<?=View::e(Url::to('public/assets/wind-location.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/wind-location.js'),0,12)))?>" defer></script>
<form method="post" action="<?=Url::to('agency-admin/weather/wind-monitoring/discover')?>" class="mb-3"><?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=$org?>"><button class="btn btn-outline-primary">Discover stations near saved location</button></form>
<?php $available=[];foreach($stations as $s)$available[$s['station_id']]=['id'=>$s['station_id'],'name'=>$s['name'],'latitude'=>$s['latitude'],'longitude'=>$s['longitude']];foreach($discovery??[] as $s)$available[$s['id']]=$s;?>
<?php if($available):?><form method="post" action="<?=Url::to('agency-admin/weather/wind-monitoring/stations')?>" class="card card-body"><?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=$org?>"><h2 class="h5">Stations to monitor</h2><p>Saved stations remain selected when discovering another location. Uncheck one to stop monitoring it; saved observations are retained.</p><div class="row g-2"><?php foreach($available as $s):?><label class="col-md-6"><input type="checkbox" name="station_ids[]" value="<?=View::e($s['id'])?>" <?=in_array($s['id'],array_column($stations,'station_id'),true)?'checked':''?>> <?=View::e($s['name'].' ('.$s['id'].')')?> <small><?=View::e($s['latitude'].', '.$s['longitude'])?></small></label><?php endforeach;?></div><button class="btn btn-primary mt-3 align-self-start">Save station selections</button></form><?php endif;?>

<?php if(\App\Core\SingleAgencyMode::enabled()&&\App\Core\Auth::isSystemAdmin()):?>
<form method="post" action="<?=Url::to('agency-admin/weather')?>" class="card card-body mt-3"><?=Csrf::field()?><input type="hidden" name="organization_id" value="<?=$org?>"><input type="hidden" name="section" value="wind-conditions"><label><input type="checkbox" name="enabled" value="1" checked> Enable Wind and conditions</label><p class="form-text">Turning this off hides Wind and pauses its automatic checks. Saved readings are retained.</p><button class="btn btn-outline-primary align-self-start">Save section availability</button></form>
<?php endif;?>
