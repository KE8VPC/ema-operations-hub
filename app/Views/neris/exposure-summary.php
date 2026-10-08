<?php
use App\Core\{NerisExposureDetails,View,Url};$exposureSummary=NerisExposureDetails::saved($report);
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Exposure entries</h2><p>Review additional affected locations, damage and displacement. <?=count($exposureSummary['entries']??[])?> saved exposures.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/exposure?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open exposure entries</a></div></section>
