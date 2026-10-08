<?php
use App\Core\NerisProtectionDetails;
if(NerisProtectionDetails::applicable($report)||NerisProtectionDetails::saved($report)):
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Alarms and installed suppression</h2><p>Review smoke alarms, building and other alarms, sprinklers and cooking-fire protection.</p><a class="btn btn-outline-primary" href="<?=\App\Core\View::e(\App\Core\Url::to('incidents/neris/protection?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open alarm and suppression details</a></div></section>
<?php endif;?>
