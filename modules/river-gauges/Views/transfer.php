<?php use App\Core\{Csrf, Url, View}; ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <h1 class="h2">Transfer river gauge settings</h1>
    <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('agency-admin/weather/river-gauges/configuration'))?>">River gauge settings</a>
</div>
<p>Transfer gauge locations, measurement references and alert thresholds between OPSHUB installations. Reading history, saved snapshots, notification recipients and automatic incident actions stay on the source site.</p>
<div class="row g-3">
    <div class="col-md-6">
        <form class="card card-body h-100" method="post" action="<?=View::e(Url::to('admin/river-gauges/transfer/download'))?>">
            <?=Csrf::field()?>
            <h2 class="h5">Export settings</h2>
            <p>Download the gauges for this installation’s agency.</p>
            <div><button class="btn btn-outline-primary" type="submit">Download gauge settings</button></div>
        </form>
    </div>
    <div class="col-md-6">
        <form class="card card-body h-100" method="post" enctype="multipart/form-data" action="<?=View::e(Url::to('admin/river-gauges/transfer/import'))?>">
            <?=Csrf::field()?>
            <h2 class="h5">Import settings</h2>
            <p>Import adds missing gauges. Matching gauges and their thresholds are kept as they are.</p>
            <label for="gauge-settings-file" class="form-label">Gauge settings file</label>
            <input type="file" class="form-control mb-3" id="gauge-settings-file" name="gauge_settings" accept=".json,application/json" required>
            <div><button class="btn btn-primary" type="submit">Import missing gauges</button></div>
        </form>
    </div>
</div>
