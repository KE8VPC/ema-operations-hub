<?php
use App\Core\{Auth,Url};
if(!\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin()&&Auth::can('modules.manage')):
?>
<section class="card card-body mt-4" aria-labelledby="weather-site-settings-heading">
    <h2 class="h4" id="weather-site-settings-heading">Site-wide Weather services</h2>
    <p class="text-secondary">Manage shared data providers and service defaults. These settings are separate from each agency’s monitoring choices.</p>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="<?=Url::to('admin/weather')?>">Weather services and agency defaults</a>
        <a class="btn btn-outline-primary" href="<?=Url::to('admin/weather-alerts')?>">NWS alert service</a>
        <a class="btn btn-outline-primary" href="<?=Url::to('admin/river-gauges')?>">River gauge service</a>
        <a class="btn btn-outline-secondary" href="<?=Url::to('admin/scheduled-jobs')?>">Scheduled jobs</a>
    </div>
</section>
<?php endif;?>
