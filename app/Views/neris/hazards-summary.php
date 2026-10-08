<?php
use App\Core\{View,Url};
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Additional hazard facts</h2><p>Review battery/stored-energy equipment, power generation, CSST gas tubing and medical oxygen.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/hazards?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open additional hazard facts</a></div></section>
