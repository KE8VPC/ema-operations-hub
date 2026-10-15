<?php
use App\Core\{Csrf,Url,View,Request};
$endpoint=Url::to('admin/operational-map/gis/review-data?id='.(int)$run['id']);
$action=Url::to('admin/operational-map/gis');
?>
<h1 class="h3">Preview map and edit labels</h1>
<p><strong><?=View::e($run['display_name'])?></strong> · <?=View::e($run['state'])?> snapshot <?=(int)$run['id']?></p>
<a class="btn btn-outline-secondary mb-3" href="<?=View::e($action)?>">Back to GIS imports</a>
<p>Click an area or line to highlight the exact feature, then choose its name. The preview changes as you type. Save before selecting another feature.</p>
<?php if($run['state']==='approved'):?><div class="alert alert-info">Saved corrections appear on the active map after it is reloaded. Geometry and original source fields are preserved.</div><?php endif;?>
<link rel="stylesheet" href="<?=\App\Core\Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.css')?>">
<div id="gis-review" data-endpoint="<?=View::e($endpoint)?>" data-object="<?=(int)Request::input('object_id')?>" data-name="<?=View::e($run['display_name'])?>" class="row g-3">
 <div class="col-lg-8"><div id="gis-review-map" style="height:60vh;min-height:350px;border:1px solid #aaa" aria-label="GIS label preview map"></div><p id="gis-review-status" class="small mt-2" role="status">Loading map…</p><button class="btn btn-outline-secondary btn-sm" type="button" id="gis-review-fit">Show whole layer</button> <label class="small"><input type="checkbox" id="gis-review-show-names" checked> Preview names on map</label><p class="small text-secondary">Names on this review map help identify features. On the operational map, these values appear in the feature popup when clicked.</p></div>
 <div class="col-lg-4">
 <form method="get" class="d-flex gap-2 mb-3" id="gis-review-find"><label class="visually-hidden" for="gis-review-record">Source record number</label><input type="number" id="gis-review-record" class="form-control" min="1" placeholder="Source record number"><button class="btn btn-outline-primary">Find</button></form>
 <form method="post" action="<?=View::e($action)?>" id="gis-review-fields" class="card card-body mb-3">
 <?=Csrf::field()?><input type="hidden" name="action" value="save-labels"><input type="hidden" name="id" value="<?=(int)$run['source_id']?>"><input type="hidden" name="run_id" value="<?=(int)$run['id']?>"><input type="hidden" name="confirm" value="1"><input type="hidden" name="return_review" value="1"><input type="hidden" name="object_id" id="gis-review-field-object">
 <h2 class="h5">Names from imported fields</h2><p class="small">These choices apply to this source's map labels, including its active snapshot. Local names entered below take priority.</p>
 <?php foreach(['primary'=>'Main name','secondary'=>'Additional detail'] as $key=>$label):?><label class="form-label" for="gis-review-<?=$key?>"><?=$label?></label><select id="gis-review-<?=$key?>" class="form-select mb-2" name="<?=$key?>_label_field"><option value="">None — use source record number</option><?php foreach($fields as $field):?><option value="<?=View::e($field)?>" <?=($run[$key.'_label_field']??null)===$field?'selected':''?>><?=View::e($field)?></option><?php endforeach;?></select><?php endforeach;?>
 <button class="btn btn-outline-primary mt-2">Save field choices for this source</button></form>
 <form method="post" action="<?=View::e($action)?>" id="gis-review-manual" class="card card-body">
 <?=Csrf::field()?><input type="hidden" name="action" value="save-label-override"><input type="hidden" name="id" value="<?=(int)$run['source_id']?>"><input type="hidden" name="run_id" value="<?=(int)$run['id']?>"><input type="hidden" name="confirm" value="1"><input type="hidden" name="return_review" value="1"><input type="hidden" name="object_id" id="gis-review-object">
 <h2 class="h5" id="gis-review-selection">Select a feature on the map</h2><fieldset disabled id="gis-review-editor"><label class="form-label" for="gis-review-manual-primary">Local main name</label><input id="gis-review-manual-primary" name="manual_primary_label" class="form-control mb-2" maxlength="190" placeholder="Example: Township name"><label class="form-label" for="gis-review-manual-secondary">Local additional detail</label><input id="gis-review-manual-secondary" name="manual_secondary_label" class="form-control mb-2" maxlength="190"><p class="small">Leave both blank and save to remove the local correction and return to imported labels.</p><button class="btn btn-primary">Save this feature's names</button></fieldset>
 <h3 class="h6 mt-3">Popup preview</h3><div id="gis-review-card" class="border rounded p-2" aria-live="polite">Select a feature first.</div>
 <details class="mt-3"><summary>Original imported fields</summary><dl id="gis-review-properties" class="small mt-2" style="overflow-wrap:anywhere"></dl></details>
 </form></div>
</div>
<script src="<?=\App\Core\Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.js')?>"></script>
<script src="<?=View::e(Url::to('public/assets/gis-review.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/gis-review.js'),0,12)))?>" defer></script>
