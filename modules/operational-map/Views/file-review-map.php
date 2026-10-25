<?php
use App\Core\{Url,View};
use Modules\OperationalMap\{MapData,ImportLabelReview};
$previewFeatures=[];$previewBytes=0;$previewSkipped=0;
foreach($validRows as $candidate){
    if(count($previewFeatures)>=500){$previewSkipped++;continue;}
    try{
        $geometry=json_decode((string)$candidate['geometry_json'],true,64,JSON_THROW_ON_ERROR);
        MapData::validateGeometry($geometry);
        $feature=['type'=>'Feature','id'=>(int)$candidate['id'],'geometry'=>$geometry,'properties'=>['row'=>(int)$candidate['source_row_number'],'source_name'=>(string)$candidate['name'],'source_values'=>ImportLabelReview::properties($candidate)]];
        $encoded=json_encode($feature,JSON_THROW_ON_ERROR|JSON_INVALID_UTF8_SUBSTITUTE);
        if($previewBytes+strlen($encoded)>6*1024*1024){$previewSkipped++;continue;}
        $previewBytes+=strlen($encoded);$previewFeatures[]=$feature;
    }catch(\Throwable){$previewSkipped++;}
}
$previewJson=json_encode(['type'=>'FeatureCollection','features'=>$previewFeatures],JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE|JSON_THROW_ON_ERROR);
?>
<link rel="stylesheet" href="<?=\App\Core\Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.css')?>">
<section class="card shadow-sm mb-3" id="file-review" data-editable="<?=!empty($facilityImport)?'0':'1'?>"><div class="card-header fw-semibold">Preview locations and labels on the map</div><div class="card-body"><p>Click a feature to highlight its location and check its name. Manual names update this preview immediately and remain in the review form until you approve the selected rows. Original imported data is retained.</p><div class="row g-3"><div class="col-lg-8"><div id="file-review-map" style="height:55vh;min-height:300px;max-height:600px;border:1px solid #adb5bd" aria-label="Staged file feature preview map"></div><div class="d-flex flex-wrap align-items-center gap-3 mt-2"><button class="btn btn-outline-secondary btn-sm" id="file-review-fit" type="button">Show all preview features</button><label class="small"><input type="checkbox" id="file-review-names" checked> Show names</label></div><p class="small mt-2 mb-0" id="file-review-status" role="status">Loading <?=count($previewFeatures)?> preview features.<?php if($previewSkipped):?> <?=$previewSkipped?> rows are omitted from this bounded map preview; review their table entries separately.<?php endif;?></p></div><div class="col-lg-4"><label class="form-label" for="file-review-select">Find a feature</label><select class="form-select mb-3" id="file-review-select"><option value="">Select or click a feature</option><?php foreach($previewFeatures as $feature):?><option value="<?=$feature['id']?>">Row <?=$feature['properties']['row']?> · <?=View::e(mb_substr($feature['properties']['source_name'],0,100))?></option><?php endforeach;?></select><div id="file-review-card" class="border rounded p-2 mb-3 text-break" aria-live="polite">Select a feature to see its map card.</div><fieldset id="file-review-editor" disabled><label class="form-label" for="file-review-main">Manual main name</label><input class="form-control mb-2" id="file-review-main" maxlength="190"><label class="form-label" for="file-review-detail">Manual additional detail</label><input class="form-control mb-2" id="file-review-detail" maxlength="190"><p class="small text-secondary">These controls update the selected row's existing manual fields. Clear a manual value to use the chosen imported field again.</p></fieldset><button class="btn btn-outline-primary mb-3" type="button" id="file-review-row" disabled>Go to this row and add missing data</button><details><summary>Selected feature's original fields</summary><dl class="small text-break mt-2" id="file-review-fields"></dl></details><p class="small text-secondary mt-3">Unchecked features remain visible in gray for review and will be skipped at approval. The map is a preview, not a separate save action.</p></div></div></div></section>
<script type="application/json" id="file-review-data"><?=$previewJson?></script>
<script src="<?=\App\Core\Url::to('public/assets/vendor/maplibre-6.4.1/maplibre-gl.js')?>"></script>
<script src="<?=View::e(Url::to('public/assets/file-review-map.js?v=2'))?>" defer></script>
