<?php use App\Core\View; ?>
<style>@media print{pre{white-space:pre-wrap!important;overflow-wrap:anywhere!important;overflow:visible!important;font-size:9pt}h2,h3{break-after:avoid}}</style>
<h1>Help quick reference</h1>
<p>System guides · Printed from <?=View::e(\App\Core\Config::get('app.name','OPSHUB'))?> <?=View::e(\App\Core\Migrations::APP_VERSION)?></p>
<p>Follow your agency's approved procedures. Printed copies reflect the guides available to the reader at the time of printing.</p>
<?php if ($query !== ''): ?><p>Search: <?=View::e($query)?></p><?php endif; ?>
<?php if (!$guides): ?><p>No matching system guides are available.</p><?php endif; ?>
<?php foreach($sections as $sectionKey=>$sectionLabel):$sectionGuides=array_values(array_filter($guides,static fn(array $guide):bool=>($guide['section']??'operations')===$sectionKey));if(!$sectionGuides)continue; ?>
<h2><?=View::e($sectionLabel)?></h2>
<?php foreach ($sectionGuides as $guide): ?>
<section class="mb-4">
    <h3><?=View::e($guide['title'])?></h3>
    <ol>
    <?php foreach ($guide['steps'] as $step): ?>
        <li><?=View::e($step)?></li>
    <?php endforeach; ?>
    </ol>
    <?php View::renderModulePartial('help-center','guide-examples',compact('guide')); ?>
</section>
<?php endforeach; ?>

<?php endforeach; ?>
