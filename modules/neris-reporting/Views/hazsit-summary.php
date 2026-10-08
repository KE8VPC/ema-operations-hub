<?php
use App\Core\{NerisHazsitDetails,View,Url};
if(NerisHazsitDetails::applicable($report)||NerisHazsitDetails::saved($report)):
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Hazardous-situation details</h2><p>Review evacuation count, incident outcome, and any known materials or releases.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/hazsit?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open hazardous-situation details</a></div></section>
<?php endif;?>
