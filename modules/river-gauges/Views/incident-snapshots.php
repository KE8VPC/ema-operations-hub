<?php use App\Core\{ModuleRegistry,Url,View};if(isset(ModuleRegistry::available()['river-gauges'])&&\Modules\RiverGauges\Snapshots::ready()){$savedRiverSnapshots=\Modules\RiverGauges\Snapshots::choices(null,(int)$incident['id']);if($savedRiverSnapshots):?>
<section class="card card-body mt-3 mb-3"><h2 class="h4">Saved river gauge snapshots</h2><?php require __DIR__.'/snapshot-data.php';?></section>
<?php endif;}?>
