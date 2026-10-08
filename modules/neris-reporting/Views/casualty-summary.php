<?php
use App\Core\{NerisCasualtyDetails,View,Url};$casualtySummary=NerisCasualtyDetails::saved($report);
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Casualty and rescue entries</h2><p>Confirm none or review a separate entry for each person. <?=count($casualtySummary['entries']??[])?> saved person entries.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/casualty?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open casualty and rescue entries</a></div></section>
