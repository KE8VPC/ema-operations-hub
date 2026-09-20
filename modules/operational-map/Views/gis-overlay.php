<?php
use App\Core\{Url,View};
use Modules\OperationalMap\GisCatalog;
?>
<section class="card card-body py-2 mb-3" aria-label="County reference overlay">
 <div class="row g-2 align-items-end">
  <div class="col-md-5"><label for="gis-overlay-select" class="form-label small">County GIS reference overlay</label><select id="gis-overlay-select" class="form-select form-select-sm" disabled><option value="">Off</option><?php foreach(GisCatalog::LAYERS as $key=>$layer):?><option value="<?=View::e($key)?>"><?=View::e($layer['name'])?></option><?php endforeach;?></select></div>
  <div class="col-md-7"><button id="gis-overlay-refresh" type="button" class="btn btn-sm btn-outline-secondary" disabled>Reload approved snapshot</button> <button id="gis-overlay-fit" type="button" class="btn btn-sm btn-outline-secondary" disabled>Zoom to overlay</button></div>
 </div>
 <p id="gis-overlay-status" class="small mb-0 mt-2" role="status" aria-live="polite">Overlay off. Approved county reference data only; not live incident information. Attribution: Auglaize County GIS.</p>
</section>
<script src="<?=View::e(Url::to('public/assets/gis-overlay.js?v=1.13.1'))?>"></script>
<script>window.emaGisOverlayEndpoint=<?=json_encode(Url::to('operational-map/gis/data'),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;</script>
