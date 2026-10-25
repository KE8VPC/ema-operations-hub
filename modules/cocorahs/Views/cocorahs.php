<?php
use App\Core\{Auth,Csrf,Url,View};
require ROOT_PATH.'/app/Views/partials/weather-navigation.php';
$latest=[];foreach(($latestObservations??$observations) as $row){if(!isset($latest[$row['station_number']]))$latest[$row['station_number']]=$row;}
$reading=static function(array $p,string $key):string{$v=$p[$key]??'NA';return in_array(strtoupper($v),['','NA'],true)?'Not reported':(in_array(strtoupper($v),['T','TRACE'],true)?'Trace':$v);};
?>
<h1 class="h2">CoCoRaHS observations <span class="badge text-bg-secondary fs-6">Preview</span></h1>
<p>Saved volunteer precipitation observations, separate from official weather alerts.</p>
<p class="small text-secondary">Observation times use the site timezone. Provider entry times remain GMT. Values are shown exactly as supplied; the export does not declare measurement units. Missing readings are not zero. Daily checks revisit ten days for late reports and corrections.</p>


<?php if(!$latest):?><div class="alert alert-info">No saved observations for the selected stations yet. Choose counties and stations under Agency Weather settings in the administration menu. Shared checks import selected stations.</div><?php endif;?>
<div class="row g-3 mb-4"><?php foreach($latest as $row):$p=json_decode($row['payload_json'],true,32,JSON_THROW_ON_ERROR);?>
<div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body"><h2 class="h5"><a class="stretched-link" href="<?=Url::to('weather/cocorahs/station?station='.rawurlencode($row['station_number']))?>"><?=View::e($row['station_name'])?></a></h2><p class="small text-secondary"><?=View::e($row['station_number'])?></p><div class="fs-2 fw-semibold"><?=View::e($reading($p,'TotalPrecipAmt'))?></div><p>Latest precipitation (provider value)</p><p class="small mb-0">Observed <?=View::e($row['observed_at'])?> <?=View::e(date_default_timezone_get())?><br>New snow: <?=View::e($reading($p,'NewSnowDepth'))?><br>Snow on ground: <?=View::e($reading($p,'TotalSnowDepth'))?></p></div></div></div>
<?php endforeach;?></div>
<details class="mb-4"><summary>Saved observation history (latest 500 reports)</summary><div class="table-responsive mt-3"><table class="table table-striped"><thead><tr><th>Station</th><th>Observed (site time)</th><th>Precipitation</th><th>New snow</th><th>Snow on ground</th><th>Entered (GMT)</th></tr></thead><tbody><?php foreach($observations as $row):$p=json_decode($row['payload_json'],true,32,JSON_THROW_ON_ERROR);?><tr><td><?=View::e($row['station_number'])?></td><td><?=View::e($row['observed_at'])?></td><td><?=View::e($reading($p,'TotalPrecipAmt'))?></td><td><?=View::e($reading($p,'NewSnowDepth'))?></td><td><?=View::e($reading($p,'TotalSnowDepth'))?></td><td><?=View::e($p['EntryDateTime']??'Not reported')?></td></tr><?php endforeach;?></tbody></table></div></details>
<h2 class="h5">Recent import checks</h2><div class="table-responsive"><table class="table"><thead><tr><th>Started</th><th>Status</th><th>Result</th></tr></thead><tbody><?php foreach($runs as $run):?><tr><td><?=View::e($run['started_at'])?></td><td><?=View::e($run['status'])?></td><td><?=View::e($run['result_summary'])?></td></tr><?php endforeach;?></tbody></table></div>
<p class="small">Source: <a href="https://data.cocorahs.org/" target="_blank" rel="noopener">CoCoRaHS public data exports</a>. No provider login, report submission, notifications or automatic incident creation is enabled by this preview.</p>
