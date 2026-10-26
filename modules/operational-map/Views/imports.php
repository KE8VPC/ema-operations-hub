<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
?>
<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
    <div><h1 class="h2">Import operational map data</h1><p class="text-secondary mb-0">Stage KML, KMZ, or GeoJSON, review every parsed feature, then approve the layer.</p></div>
    <div class="d-flex gap-2 align-self-start"><?php if(isset(\App\Core\ModuleRegistry::available()['help-center']) && \App\Core\Auth::can('help-center.view')):?><a class="btn btn-outline-secondary" href="<?=Url::to('help?q='.rawurlencode('Reviewing KML map imports'))?>">Help</a><?php endif;?><a class="btn btn-outline-secondary" href="<?=Url::to('operational-map')?>">Back to map</a></div>
</div>
<div class="alert alert-info"><strong>Safe staged workflow:</strong> the source file is parsed but not retained. KMZ must contain one KML document (or a single <code>doc.kml</code>). External icons and network links are not downloaded. Points, lines, polygons, and MultiGeometry are supported, up to 2,000 features and 20,000 coordinates. Shapefile sets and DBZ are not currently accepted.</div>
<?php if(!$organizations):?>
    <div class="alert alert-warning">Your account does not currently manage an organization that can own an imported layer.</div>
<?php else:?>
<div class="card shadow-sm mb-4"><div class="card-header fw-semibold">Stage map file for review</div><div class="card-body">
    <form method="post" action="<?=Url::to('operational-map/imports/stage')?>" enctype="multipart/form-data" class="row g-3">
        <?=Csrf::field()?>
        <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
        <div class="col-lg-6"><label class="form-label" for="map-file">KML, KMZ, or GeoJSON file</label><input class="form-control" id="map-file" type="file" name="map_file" accept=".kml,.kmz,.geojson,.json,application/vnd.google-earth.kml+xml,application/vnd.google-earth.kmz,application/geo+json,application/json" required><div class="form-text">Maximum 5 MB. KMZ files must contain one KML document. The original file is not stored after parsing. Shapefile and DBZ uploads are not yet supported.</div></div>
        <div class="col-lg-6"><label class="form-label" for="map-organization">Owning organization</label><?php if(\App\Core\SingleAgencyMode::enabled()&&$organizations):$onlyOrganization=$organizations[0];?><div id="map-organization" class="form-control-plaintext"><?=View::e($onlyOrganization['name'])?></div><input type="hidden" name="organization_id" value="<?=(int)$onlyOrganization['id']?>"><?php else:?><?php $installationAgencyField='organization_id';require ROOT_PATH.'/app/Views/shared/installation-agency.php';?><?php endif;?></div>
        <div class="col-lg-4"><label class="form-label" for="map-destination">Import as</label><select class="form-select" id="map-destination" name="destination_type"><option value="feature_layer">Operational feature layer</option><option value="facilities">Organization facilities</option></select><div class="form-text">Facilities accept Point placemarks only and can be assigned to agencies during review.</div></div>
        <div class="col-lg-4"><label class="form-label" for="map-incident">Incident (optional)</label><select class="form-select" id="map-incident" name="incident_id"><option value="">Organization reference layer</option><?php foreach($incidents as $incident):?><option value="<?=(int)$incident['id']?>"><?=View::e(View::incidentLabel($incident['incident_number'],$incident['name']))?></option><?php endforeach;?></select><div class="form-text">Incident layers are visible only to authorized incident participants.</div></div>
        <div class="col-md-6 col-lg-2"><label class="form-label" for="map-category">Default category</label><select class="form-select" id="map-category" name="category"><?php foreach($categories as $slug=>$category):?><option value="<?=View::e($slug)?>"<?=$slug==='other'?' selected':''?>><?=View::e($category['label'])?></option><?php endforeach;?></select></div>
        <div class="col-md-6 col-lg-2"><label class="form-label" for="map-visibility">Visibility</label><select class="form-select" id="map-visibility" name="visibility"><?php foreach($visibilities as $slug=>$label):?><option value="<?=View::e($slug)?>"<?=$slug==='organization'?' selected':''?>><?=View::e($label)?></option><?php endforeach;?></select></div>
        <div class="col-12"><button class="btn btn-primary" type="submit">Stage and review KML</button></div>
    </form>
</div></div>
<?php endif;?>

<div class="card shadow-sm"><div class="card-header fw-semibold">Recent imports</div><div class="table-responsive"><table class="table align-middle mb-0"><thead><tr><th>Source</th><th>Scope</th><th>Parsed</th><th>Status</th><th>Created</th><th></th></tr></thead><tbody>
<?php foreach($imports as $import):?><tr><td><strong><?=View::e($import['document_name'] ?: $import['source_name'])?></strong><small class="d-block text-secondary"><?=View::e($import['source_name'])?> · <?=View::e($import['destination_type']==='facilities'?'Facilities':'Feature layer')?></small></td><td><?=View::e($import['organization_name'])?><?php if($import['incident_number']):?><small class="d-block text-secondary"><?=View::e($import['incident_number'])?></small><?php endif;?></td><td><?=(int)$import['feature_count']?> valid<?php if((int)$import['error_count']):?><small class="d-block text-danger"><?=(int)$import['error_count']?> error(s)</small><?php endif;?></td><td><span class="badge text-bg-<?=$import['status']==='imported'?'success':'warning'?>"><?=View::e(ucfirst($import['status']))?></span></td><td><?=View::e($import['created_at'])?></td><td><?php if($import['status']==='staged'):?><a class="btn btn-sm btn-outline-primary" href="<?=Url::to('operational-map/imports/review?id='.(int)$import['id'])?>">Review</a><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$imports):?><tr><td colspan="6" class="text-secondary">No map imports have been staged for these organizations.</td></tr><?php endif;?>
</tbody></table></div></div>
<script>
(()=>{const destination=document.getElementById('map-destination'),incident=document.getElementById('map-incident'),visibility=document.getElementById('map-visibility'),category=document.getElementById('map-category');const sync=()=>{const facilities=destination.value==='facilities';incident.disabled=facilities;if(facilities){incident.value='';category.value='facility';category.disabled=true}else category.disabled=false;if(incident.value){visibility.value='incident';visibility.querySelectorAll('option').forEach(option=>option.disabled=option.value!=='incident')}else{visibility.querySelectorAll('option').forEach(option=>option.disabled=facilities&&option.value==='incident');if(visibility.value==='incident')visibility.value='organization'}};destination?.addEventListener('change',sync);incident?.addEventListener('change',sync);sync()})();
</script>
