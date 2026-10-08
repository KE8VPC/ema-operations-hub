<?php
use App\Core\{View,Url};
?>
<section class="card mb-4"><div class="card-body"><h2 class="h5">Primary location use</h2><p>Review the site's primary/secondary use, vacancy details and whether it was used as intended.</p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('incidents/neris/location-use?incident_id='.$incident['id'].'&organization_id='.$agency['id']))?>">Open primary location use</a></div></section>
