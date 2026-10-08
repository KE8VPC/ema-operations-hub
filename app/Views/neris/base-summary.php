<?php
use App\Core\{View,Url,NerisBaseDetails};
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Incident-base facts</h2><p>Review the agency incident number, people present, animals rescued, displacement and final outcome.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/base?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open incident-base facts</a></div></section>
