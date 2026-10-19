<?php
use App\Core\Auth;use App\Core\Csrf;use App\Core\Url;use App\Core\View;
$d=$selected??null;
$singleAgencyMode=\App\Core\SingleAgencyMode::enabled();
$singleAgencyId=$singleAgencyMode?\App\Core\SingleAgencyMode::organizationId():0;
$singleAgencyName=$organizations[0]['name']??'Agency not configured';
?>
<div class="situational-admin">
<?php if($d&&Auth::isSystemAdmin()):?><a class="btn btn-outline-danger mb-3" href="<?=Url::to('admin/situational-awareness/dashboard/delete?id='.(int)$d['id'])?>">Review dashboard deletion</a><?php endif;?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
<div>
<h1 class="h2 mb-1">Situation Dashboard Settings</h1><?php if(isset(\App\Core\ModuleRegistry::available()['help-center'])&&\App\Core\Auth::can('help-center.view')):?><a class="btn btn-sm btn-outline-secondary ms-2" href="<?=\App\Core\Url::to('help?q='.rawurlencode('Situational dashboards'))?>">Help</a><?php endif;?>
<p class="text-secondary mb-0">Audited dashboard profiles, layouts, and HTTPS sources. Changes do not alter the standalone dashboard.</p>
</div>
<a class="btn btn-outline-secondary align-self-start" href="<?=Url::to('situational-awareness')?>">View dashboard</a>
</div>
<div class="alert alert-warning">
<strong>External-source boundary:</strong> save only approved public HTTPS sources. Providers may block embedding, collect viewer connection data, change content, or impose terms and rate limits. Credentials and private tokens must never be placed in a source URL.</div>
<details class="card shadow-sm mb-4">
<summary class="card-header fw-semibold">Source reliability and approved domains</summary>
<form class="card-body row g-3" method="post" action="<?=Url::to('admin/situational-awareness/reliability')?>">
<?=Csrf::field()?>
<div class="col-lg-8">
<label class="form-label">Approved source domains</label>
<textarea class="form-control font-monospace" name="allowed_domains" rows="4" placeholder="radar.weather.gov&#10;*.weather.gov">
<?=View::e($allowedDomains)?>
</textarea>
<div class="form-text">One public hostname per line. Use <code>*.example.gov</code> to permit its subdomains. When blank, any public HTTPS hostname is allowed; local, private, reserved, and direct-IP destinations remain blocked.</div>
</div>
<div class="col-lg-4">
<label class="form-label">Stale after</label>
<div class="input-group">
<input class="form-control" type="number" name="stale_minutes" min="5" max="10080" required value="<?=$staleMinutes?>">
<span class="input-group-text">minutes</span>
</div>
<div class="form-text">Controls the warning shown when a previously successful source has not passed a recent test.</div>
</div>
<div class="col-12 text-end">
<button class="btn btn-primary">Save reliability settings</button>
</div>
</form>
</details>
<div class="row g-3 mb-4">
<div class="col-lg-4">
<div class="card shadow-sm">
<div class="card-header d-flex justify-content-between align-items-center gap-2">
<span class="fw-semibold">Profiles</span>
<a class="btn btn-sm btn-primary" href="<?=Url::to('admin/situational-awareness?new=1')?>">New dashboard</a>
</div>
<div class="list-group list-group-flush">
<?php foreach($dashboards as $item):?>
<a class="list-group-item list-group-item-action <?=$d&&(int)$d['id']===(int)$item['id']?'active':''?>" href="<?=Url::to('admin/situational-awareness?dashboard='.$item['id'])?>">
<strong>
<?=View::e($item['name'])?>
</strong>
<br>
<small>
<?=View::e($item['slug'])?> · <?=$item['is_enabled']?'Active':'Inactive'?>
<?=$item['is_default']?' · Default':''?>
</small>
</a>
<?php endforeach;?>
<?php if(!$dashboards):?>
<div class="list-group-item text-secondary">No profiles created.</div>
<?php endif;?>
</div>
<div class="card-footer small text-secondary">Each profile keeps its own tiles and sources. Selecting Default controls which active profile opens when no profile is specified.</div>
</div>
</div>
<div class="col-lg-8">
<form class="card shadow-sm" method="post" action="<?=Url::to('admin/situational-awareness/dashboard')?>">
<?=Csrf::field()?>
<?php if($d):?>
<input type="hidden" name="id" value="<?=$d['id']?>">
<?php endif;?>
<div class="card-header fw-semibold">
<?=$d?'Edit profile':'Create first profile'?>
</div>
<div class="card-body row g-3">
<div class="col-md-7">
<label class="form-label">Name</label>
<input class="form-control" name="name" maxlength="190" required value="<?=View::e($d['name']??'')?>">
</div>
<div class="col-md-5">
<label class="form-label">Slug</label>
<input class="form-control" name="slug" pattern="[a-z0-9][a-z0-9-]{1,119}" required value="<?=View::e($d['slug']??'operations')?>">
<div class="form-text">Lowercase letters, numbers, and hyphens.</div>
</div>
<div class="col-12">
<label class="form-label">Description</label>
<textarea class="form-control" name="description" maxlength="1000" rows="2">
<?=View::e($d['description']??'')?>
</textarea>
</div>
<div class="col-sm-4">
<label class="form-label">Columns</label>
<input class="form-control" type="number" name="grid_columns" min="1" max="6" required value="<?=$d['grid_columns']??3?>">
</div>
<div class="col-sm-4">
<label class="form-label">Rows</label>
<input class="form-control" type="number" name="grid_rows" min="1" max="8" required value="<?=$d['grid_rows']??3?>">
</div>
<div class="col-sm-4 d-flex align-items-end">
<div class="form-check mb-2">
<input class="form-check-input" type="checkbox" name="is_default" value="1" id="dashboard-default" <?=!empty($d['is_default'])?'checked':''?>>
<label class="form-check-label" for="dashboard-default">Default dashboard</label>
</div>
</div>
<div class="col-md-6">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="show_stale_notices" value="1" id="dashboard-show-stale" <?=!$d||!array_key_exists('show_stale_notices',$d)||!empty($d['show_stale_notices'])?'checked':''?>>
<label class="form-check-label" for="dashboard-show-stale">Show stale-source notices</label>
<div class="form-text">Hiding them affects this dashboard only. Health status and timestamps remain recorded in administration.</div>
</div>
</div>
<div class="col-md-6">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="auto_refresh_enabled" value="1" id="dashboard-auto-refresh" <?=!$d||!array_key_exists('auto_refresh_enabled',$d)||!empty($d['auto_refresh_enabled'])?'checked':''?>>
<label class="form-check-label" for="dashboard-auto-refresh">Automatically refresh tile content</label>
<div class="form-text">Turn this off for live iframe/video streams. Rotation and background source checks are separate.</div>
</div>
</div>
</div>
<div class="card-body pt-0">
<div class="form-check">
<input class="form-check-input" type="checkbox" name="fill_screen" value="1" id="dashboard-fill-screen" <?=\App\Core\Settings::get('situational_awareness.dashboard.'.(int)($d['id']??0).'.fill_screen','0')==='1'?'checked':''?>>
<label class="form-check-label" for="dashboard-fill-screen">Fill screen with a single tile</label>
<div class="form-text">When this dashboard has one enabled tile, it fills the available screen height on desktop, mobile and the wallboard. Several tiles keep the regular grid.</div>
</div>
</div>
<div class="card-footer d-flex justify-content-between">
<button class="btn btn-primary">Save profile</button>
<?php if($d):?>
<button class="btn btn-outline-<?=$d['is_enabled']?'danger':'success'?>" type="submit" form="dashboard-status">
<?=$d['is_enabled']?'Deactivate':'Reactivate'?>
</button>
<?php endif;?>
</div>
</form>
<?php if($d):?>
<form id="dashboard-status" method="post" action="<?=Url::to('admin/situational-awareness/dashboard/status')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$d['id']?>">
<input type="hidden" name="enabled" value="<?=$d['is_enabled']?'0':'1'?>">
</form>
<?php endif;?>
</div>
</div>
<?php if($d&&Auth::can('situational_awareness.layouts.manage')):?>
<div class="card shadow-sm mb-4">
<div class="card-header fw-semibold">Add tile</div>
<form class="card-body row g-3" method="post" action="<?=Url::to('admin/situational-awareness/tile')?>" data-tile-form>
<?=Csrf::field()?>
<input type="hidden" name="dashboard_id" value="<?=$d['id']?>">
<div class="col-md-4">
<label class="form-label">Title</label>
<input class="form-control" name="title" maxlength="190" required>
</div>
<div class="col-md-4">
<label class="form-label">Tile type</label>
<select class="form-select" name="tile_type">
<option value="external">External sources</option>
<option value="rss_feed">RSS feed</option>
<?php if(isset(\App\Core\ModuleRegistry::enabled()['utility-outages'])&&\App\Core\Auth::can('utility_outages.view')):?><option value="utility_outages">Utility power outages</option><?php endif;?>
<?php if(isset(\App\Core\ModuleRegistry::enabled()['wind-conditions'])&&\App\Core\Auth::can('wind.view')):?><option value="wind_conditions">Wind and conditions</option><?php endif;?>
<option value="river_graph">River gauge graph</option>
<option value="river_gauges">River gauge monitoring</option>
<option value="weather_alerts">Internal Weather &amp; Alerts</option>
<option value="call_volume">Operational Metrics · Call volume</option>
<option value="road_closures">Operational Metrics · Road closures</option>
<option value="agency_activity">Operational Metrics · Most active agencies</option>
<option value="active_users">Operational Metrics · Active users</option>
<?php foreach(\Modules\SituationalAwareness\IncidentSummary::TYPES as $key=>$label):?>
<option value="<?=$key?>">Incident Summary · <?=View::e($label)?>
</option>
<?php endforeach;?>
</select>
</div>
<?php unset($gaugeTile);require __DIR__.'/gauge-selector.php';?>
<div class="col-md-4" data-tile-setting="organization" hidden>
<label class="form-label">Organization scope</label>
<?php if($singleAgencyMode):?><p class="form-control-plaintext mb-0"><?=View::e($singleAgencyName)?></p><input type="hidden" name="organization_id" value="<?=$singleAgencyId?>"><?php else:?>
<select class="form-select" name="organization_id">
<option value="">Viewer's authorized agencies</option>
<?php foreach($organizations as $organization):?>
<option value="<?=$organization['id']?>">
<?=View::e($organization['name'])?>
</option>
<?php endforeach;?>
</select>
<?php endif;?>
</div>
<div class="col-md-4" data-tile-setting="ranking" hidden>
<label class="form-label">Ranking period</label>
<select class="form-select" name="metric_period">
<?php foreach(\Modules\SituationalAwareness\OperationalMetrics::RANKING_PERIODS as $key=>$label):?>
<option value="<?=$key?>" <?=$key==='month'?'selected':''?>>
<?=View::e($label)?>
</option>
<?php endforeach;?>
</select>
</div>
<div class="col-md-4" data-tile-setting="ranking" hidden>
<label class="form-label">Ranking size</label>
<select class="form-select" name="ranking_limit">
<option value="1">Top 1</option>
<option value="3" selected>Top 3</option>
<option value="5">Top 5</option>
</select>
</div>
<div class="col-md-4" data-tile-setting="active-users" hidden>
<label class="form-label">Active-user window</label>
<select class="form-select" name="active_minutes">
<option value="5">5 minutes</option>
<option value="10">10 minutes</option>
<option value="15" selected>15 minutes</option>
<option value="30">30 minutes</option>
</select>
</div>
<div class="col-md-4">
<label class="form-label">Position</label>
<input class="form-control" type="number" name="position_number" min="1" max="999" value="<?=count($tiles)+1?>" required>
</div>
<?php if(!$singleAgencyMode):?><div class="col-12" data-tile-setting="organization-help" hidden><div class="form-text">Leaving organization blank follows each viewer's authorized agency scope. Viewers outside a selected agency receive no protected agency data.</div></div><?php endif;?>
<div class="col-12"><details class="border rounded p-3"><summary class="fw-semibold">Display options</summary><div class="row g-3 mt-1"><div class="col-sm-6 col-lg-4"><label class="form-label">Refresh seconds</label><input class="form-control" type="number" name="refresh_seconds" min="15" max="86400" value="300" required></div><div class="col-sm-6 col-lg-4" data-tile-setting="external-display"><label class="form-label">Rotation seconds</label><input class="form-control" type="number" name="rotation_seconds" min="5" max="86400" value="30" required></div><div class="col-sm-6 col-lg-4" data-tile-setting="external-display"><label class="form-label">Media fit</label><select class="form-select" name="fit_mode"><option value="cover">Cover</option><option value="contain">Contain</option><option value="fill">Fill</option></select></div></div></details></div>
<div class="col-12 text-end">
<button class="btn btn-primary">Add tile</button>
</div>
</form>
</div>
<?php endif;?>
<?php if($d&&Auth::isSystemAdmin()&&!$singleAgencyMode):?><form class="card shadow-sm mb-4" method="post" action="<?=Url::to('admin/situational-awareness/dashboard/shares')?>"><?=Csrf::field()?><input type="hidden" name="dashboard_id" value="<?=(int)$d['id']?>"><div class="card-header fw-semibold">Share dashboard with agencies</div><div class="card-body"><p class="small text-secondary">Selected agencies can open this dashboard. They cannot edit its site-managed layout or sources.</p><div class="row g-2"><?php foreach($organizations as $organization):?><div class="col-sm-6 col-lg-4"><label class="form-check"><input class="form-check-input" type="checkbox" name="organization_ids[]" value="<?=(int)$organization['id']?>" <?=in_array((int)$organization['id'],$shares??[],true)?'checked':''?>> <span class="form-check-label"><?=View::e($organization['name'])?></span></label></div><?php endforeach;?></div></div><div class="card-footer"><button class="btn btn-outline-primary">Save agency sharing</button></div></form><?php endif;?><?php foreach($tiles as $tile):?>
<div class="card shadow-sm mb-3">
<div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
<strong>
<?=View::e($tile['title'])?>
</strong>
<div class="d-flex align-items-center gap-2">
<span class="badge text-bg-<?=$tile['is_enabled']?'success':'secondary'?>">
<?=$tile['is_enabled']?'Active':'Inactive'?>
</span>
<?php if(Auth::can('situational_awareness.layouts.manage')):?>
<form method="post" action="<?=Url::to('admin/situational-awareness/tile/delete')?>" onsubmit="return confirm('Permanently delete this tile and its <?=count($tile['sources'])?> attached source configuration(s)? Underlying incidents, weather alerts, and operational records will not be deleted.');">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$tile['id']?>">
<input type="hidden" name="expected_title" value="<?=View::e($tile['title'])?>">
<button class="btn btn-sm btn-outline-danger">Delete tile</button>
</form>
<?php endif;?>
</div>
</div>
<div class="card-body">
<?php if(Auth::can('situational_awareness.layouts.manage')):?>
<form class="row g-3 mb-3 border rounded p-3" method="post" action="<?=Url::to('admin/situational-awareness/tile')?>" data-tile-form>
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$tile['id']?>">
<input type="hidden" name="dashboard_id" value="<?=$d['id']?>">
<div class="col-md-5"><label class="form-label">Title</label>
<input class="form-control" name="title" maxlength="190" required value="<?=View::e($tile['title'])?>" aria-label="Tile title">
</div>
<div class="col-md-4"><label class="form-label">Tile type</label>
<select class="form-select" name="tile_type" aria-label="Tile type">
<option value="external" <?=($tile['tile_type']??'external')==='external'?'selected':''?>>External sources</option>
<option value="rss_feed" <?=($tile['tile_type']??'')==='rss_feed'?'selected':''?>>RSS feed</option>
<?php if(isset(\App\Core\ModuleRegistry::enabled()['utility-outages'])&&\App\Core\Auth::can('utility_outages.view')):?><option value="utility_outages" <?=($tile['tile_type']??'')==='utility_outages'?'selected':''?>>Utility power outages</option><?php endif;?>
<?php if(isset(\App\Core\ModuleRegistry::enabled()['wind-conditions'])&&\App\Core\Auth::can('wind.view')):?><option value="wind_conditions" <?=($tile['tile_type']??'')==='wind_conditions'?'selected':''?>>Wind and conditions</option><?php endif;?>
<option value="river_graph" <?=($tile['tile_type']??'')==='river_graph'?'selected':''?>>River gauge graph</option>
<option value="river_gauges" <?=($tile['tile_type']??'')==='river_gauges'?'selected':''?>>River gauge monitoring</option>
<option value="weather_alerts" <?=($tile['tile_type']??'external')==='weather_alerts'?'selected':''?>>Weather &amp; Alerts</option>
<option value="call_volume" <?=($tile['tile_type']??'')==='call_volume'?'selected':''?>>Operational Metrics · Call volume</option>
<option value="road_closures" <?=($tile['tile_type']??'')==='road_closures'?'selected':''?>>Operational Metrics · Road closures</option>
<option value="agency_activity" <?=($tile['tile_type']??'')==='agency_activity'?'selected':''?>>Operational Metrics · Most active agencies</option>
<option value="active_users" <?=($tile['tile_type']??'')==='active_users'?'selected':''?>>Operational Metrics · Active users</option>
<?php foreach(\Modules\SituationalAwareness\IncidentSummary::TYPES as $key=>$label):?>
<option value="<?=$key?>" <?=($tile['tile_type']??'')===$key?'selected':''?>>Incident Summary · <?=View::e($label)?>
</option>
<?php endforeach;?>
</select>
</div>
<?php $gaugeTile=$tile;require __DIR__.'/gauge-selector.php';?>
<div class="col-md-3" data-tile-setting="organization" hidden><label class="form-label">Organization scope</label>
<?php if($singleAgencyMode):?><p class="form-control-plaintext mb-0"><?=View::e($singleAgencyName)?></p><input type="hidden" name="organization_id" value="<?=$singleAgencyId?>"><?php else:?>
<select class="form-select" name="organization_id" aria-label="Organization scope">
<option value="">Viewer's authorized agencies</option>
<?php foreach($organizations as $organization):?>
<option value="<?=$organization['id']?>" <?=(int)($tile['organization_id']??0)===(int)$organization['id']?'selected':''?>>
<?=View::e($organization['name'])?>
</option>
<?php endforeach;?>
</select>
<?php endif;?>
</div>
<div class="col-md-3" data-tile-setting="ranking" hidden><label class="form-label">Ranking period</label>
<select class="form-select" name="metric_period" aria-label="Ranking period">
<?php foreach(\Modules\SituationalAwareness\OperationalMetrics::RANKING_PERIODS as $key=>$label):?>
<option value="<?=$key?>" <?=($tile['metric_period']??'month')===$key?'selected':''?>>
<?=View::e($label)?>
</option>
<?php endforeach;?>
</select>
</div>
<div class="col-md-2" data-tile-setting="ranking" hidden><label class="form-label">Ranking size</label>
<select class="form-select" name="ranking_limit" aria-label="Ranking size">
<?php foreach([1,3,5] as $limit):?>
<option value="<?=$limit?>" <?=(int)($tile['ranking_limit']??3)===$limit?'selected':''?>>Top <?=$limit?>
</option>
<?php endforeach;?>
</select>
</div>
<div class="col-md-3" data-tile-setting="active-users" hidden><label class="form-label">Active-user window</label>
<select class="form-select" name="active_minutes" aria-label="Active-user window">
<?php foreach([5,10,15,30] as $minutes):?>
<option value="<?=$minutes?>" <?=(int)($tile['active_minutes']??15)===$minutes?'selected':''?>>
<?=$minutes?>m</option>
<?php endforeach;?>
</select>
</div>
<div class="col-md-2"><label class="form-label">Position</label>
<input class="form-control" type="number" name="position_number" min="1" max="999" value="<?=$tile['position_number']?>" aria-label="Position">
</div>
<?php if(!$singleAgencyMode):?><div class="col-12" data-tile-setting="organization-help" hidden><div class="form-text">Leaving organization blank follows each viewer's authorized agency scope.</div></div><?php endif;?>
<div class="col-12"><details class="border rounded p-3"><summary class="fw-semibold">Display options</summary><div class="row g-3 mt-1"><div class="col-sm-6 col-lg-4"><label class="form-label">Refresh seconds</label><input class="form-control" type="number" name="refresh_seconds" min="15" max="86400" value="<?=$tile['refresh_seconds']?>"></div><div class="col-sm-6 col-lg-4" data-tile-setting="external-display"><label class="form-label">Rotation seconds</label><input class="form-control" type="number" name="rotation_seconds" min="5" max="86400" value="<?=$tile['rotation_seconds']?>"></div><div class="col-sm-6 col-lg-4" data-tile-setting="external-display"><label class="form-label">Media fit</label><select class="form-select" name="fit_mode"><?php foreach(['cover','contain','fill'] as $fit):?><option <?=$tile['fit_mode']===$fit?'selected':''?>><?=$fit?></option><?php endforeach;?></select></div></div></details></div>
<div class="col-12 text-end"><button class="btn btn-outline-primary">Save tile</button></div>
</form>
<form class="mb-3" method="post" action="<?=Url::to('admin/situational-awareness/tile/status')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$tile['id']?>">
<input type="hidden" name="enabled" value="<?=$tile['is_enabled']?'0':'1'?>">
<button class="btn btn-sm btn-outline-<?=$tile['is_enabled']?'danger':'success'?>">
<?=$tile['is_enabled']?'Deactivate tile':'Reactivate tile'?>
</button>
</form>
<?php endif;?>
<?php if(($tile['tile_type']??'external')==='river_gauges'):?><div class="alert alert-info">Shows latest readings and alert levels for the selected gauges. Agency scope and viewer permissions still apply. Requires River Gauges and river gauge view permission.</div>
<?php elseif(($tile['tile_type']??'external')==='weather_alerts'):?>
<div class="alert alert-info mb-0">
<strong>Internal Weather &amp; Alerts tile.</strong> It reads permission-filtered data from the active Weather and Alerts module. Any external sources already attached to this tile are retained but not displayed while this type is selected.</div>
<?php elseif(($tile['tile_type']??'external')==='call_volume'):?>
<div class="alert alert-info mb-0">
<strong>Operational Metrics · Call volume.</strong> Shows open, closed, today, current-month, year-to-date, and monthly-average incident counts. Organization and restricted-incident access are enforced for each viewer before totals are calculated.</div>
<?php elseif(($tile['tile_type']??'external')==='road_closures'):?>
<div class="alert alert-info mb-0">
<strong>Operational Metrics · Road closures.</strong> Separates authorized active local closures, currently published public notices, and active unconverted OHGO traffic conditions. OHGO conditions are global and identified separately.</div>
<?php elseif(($tile['tile_type']??'external')==='agency_activity'):?>
<div class="alert alert-warning mb-0">
<strong>Operational Metrics · Most active agencies.</strong> Named cross-agency rankings are restricted to System Administrators. Configure Top 1, 3, or 5 and select the reporting period above.</div>
<?php elseif(($tile['tile_type']??'external')==='active_users'):?>
<div class="alert alert-info mb-0">
<strong>Operational Metrics · Active users.</strong> Counts distinct users with a non-revoked session active inside the configured window. Agency members receive counts only; names are limited to System Administrators or administrators authorized to manage the selected agency.</div>
<?php elseif(isset(\Modules\SituationalAwareness\IncidentSummary::TYPES[$tile['tile_type']??''])):?>
<p>Incident Summary uses authorized, non-deleted incidents. Active counts include all opening dates; totals use the selected calendar period and incident opening time. No external URL is required. Refresh seconds controls automatic updates; rotation and fit do not apply.</p>
<?php else:?>
<?php if(($tile['tile_type']??'external')==='rss_feed'):?><div class="alert alert-info"><strong>RSS feed tile.</strong> Add one approved HTTPS RSS or Atom source below. The server retrieves and sanitizes up to five recent items; article links open in a new tab.</div><?php endif;?>
<h3 class="h6"><?=($tile['tile_type']??'external')==='rss_feed'?'Feed source':'Sources'?></h3>
<?php foreach($tile['sources'] as $source):?>
<?php $check=$source['check_status']??'not_checked';$badge=['available'=>'success','blocked'=>'warning','unavailable'=>'danger','incompatible'=>'warning','not_checked'=>'secondary'][$check]??'secondary';?>
<form class="row g-2 border rounded p-2 mb-2" method="post" action="<?=Url::to('admin/situational-awareness/source')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$source['id']?>">
<input type="hidden" name="tile_id" value="<?=$tile['id']?>">
<div class="col-md-2">
<select class="form-select" name="source_type">
<?php foreach((($tile['tile_type']??'external')==='rss_feed'?['rss']:['image','video','iframe','link']) as $type):?>
<option <?=$source['source_type']===$type?'selected':''?>>
<?=$type?>
</option>
<?php endforeach;?>
</select>
</div>
<div class="col-md-2">
<input class="form-control" name="label" maxlength="190" value="<?=View::e($source['label'])?>" placeholder="Label">
</div>
<div class="col-md-4">
<input class="form-control" type="url" name="source_url" required value="<?=View::e($source['source_url'])?>" aria-label="HTTPS source URL">
</div>
<div class="col-md-2">
<input class="form-control" name="attribution" maxlength="500" value="<?=View::e($source['attribution'])?>" placeholder="Attribution">
</div>
<div class="col-md-1">
<input class="form-control" type="number" name="sort_order" min="1" max="999" value="<?=$source['sort_order']?>" aria-label="Order">
</div>
<div class="col-md-1">
<button class="btn btn-outline-primary w-100" <?=Auth::can('situational_awareness.sources.manage')?'':'disabled'?>>Save</button>
</div>
</form>
<div class="d-flex flex-wrap align-items-center gap-2 mb-2">
<span class="badge text-bg-<?=$badge?>">
<?=View::e(ucwords(str_replace('_',' ',$check)))?>
</span>
<?php if(Auth::can('situational_awareness.sources.manage')):?>
<form method="post" action="<?=Url::to('admin/situational-awareness/source/test')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$source['id']?>">
<button class="btn btn-sm btn-outline-primary">Test source</button>
</form>
<form method="post" action="<?=Url::to('admin/situational-awareness/source/status')?>">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$source['id']?>">
<input type="hidden" name="enabled" value="<?=$source['is_enabled']?'0':'1'?>">
<button class="btn btn-sm btn-outline-<?=$source['is_enabled']?'danger':'success'?>">
<?=$source['is_enabled']?'Deactivate':'Reactivate'?> source</button>
</form>
<form method="post" action="<?=Url::to('admin/situational-awareness/source/delete')?>" onsubmit="return confirm('Permanently delete this dashboard source? This cannot be undone. The tile and dashboard will be retained.');">
<?=Csrf::field()?>
<input type="hidden" name="id" value="<?=$source['id']?>">
<button class="btn btn-sm btn-danger">Delete source</button>
</form>
<?php endif;?>
<small class="text-secondary">
<?=View::e($source['source_host'])?>
<?php if(!empty($source['last_checked_at'])):?> · Checked <?=View::e($source['last_checked_at'])?>
<?php endif;?>
<?php if(!empty($source['last_http_status'])):?> · HTTP <?=(int)$source['last_http_status']?>
<?php endif;?>
<?php if(!empty($source['last_content_type'])):?> · <?=View::e($source['last_content_type'])?>
<?php endif;?>
<?php if(!empty($source['check_message'])):?> · <?=View::e($source['check_message'])?>
<?php endif;?>
</small>
</div>
<?php endforeach;?>
<?php if(Auth::can('situational_awareness.sources.manage')):?>
<form class="row g-2 bg-body-tertiary rounded p-2 mt-3" method="post" action="<?=Url::to('admin/situational-awareness/source')?>">
<?=Csrf::field()?>
<input type="hidden" name="tile_id" value="<?=$tile['id']?>">
<div class="col-md-2">
<select class="form-select" name="source_type">
<?php if(($tile['tile_type']??'external')==='rss_feed'):?><option value="rss">RSS or Atom feed</option><?php else:?><option value="image">Image</option><option value="video">Video</option><option value="iframe">Embedded page</option><option value="link">External link</option><?php endif;?>
</select>
</div>
<div class="col-md-2">
<input class="form-control" name="label" maxlength="190" placeholder="Label">
</div>
<div class="col-md-4">
<input class="form-control" type="url" name="source_url" required placeholder="https://official-source.example/path">
</div>
<div class="col-md-2">
<input class="form-control" name="attribution" maxlength="500" placeholder="Attribution">
</div>
<div class="col-md-1">
<input class="form-control" type="number" name="sort_order" min="1" max="999" value="<?=count($tile['sources'])+1?>">
</div>
<div class="col-md-1">
<button class="btn btn-primary w-100">Add</button>
</div>
</form>
<?php endif;?>
<?php endif;?>
</div>
</div>
<?php endforeach;?>
</div>
<script>
(()=>{
 const organizationTypes=new Set(['wind_conditions','utility_outages','call_volume','road_closures','active_users','river_gauges','river_graph']);
 document.querySelectorAll('[data-tile-form]').forEach(form=>{
  const type=form.querySelector('[name="tile_type"]');
  if(!type)return;
  const update=()=>{
   const value=type.value;
   form.querySelectorAll('[data-tile-setting="organization"],[data-tile-setting="organization-help"]').forEach(element=>element.hidden=!organizationTypes.has(value));
   form.querySelectorAll('[data-tile-setting="ranking"]').forEach(element=>element.hidden=value!=='agency_activity');
   form.querySelectorAll('[data-tile-setting="active-users"]').forEach(element=>element.hidden=value!=='active_users');
   form.querySelectorAll('[data-tile-setting="external-display"]').forEach(element=>element.hidden=value!=='external');
  };
  type.addEventListener('change',update);update();
 });
})();
</script>

<?php require __DIR__.'/gauge-selector-script.php';?>
