<?php use App\Core\View; ?>
<h1>Help quick reference</h1>
<p>System guides · Printed from EMA Operations Hub <?=View::e(\App\Core\Migrations::APP_VERSION)?></p>
<p>Follow your agency's approved procedures. Printed copies reflect the guides available to the reader at the time of printing.</p>
<?php if ($query !== ''): ?><p>Search: <?=View::e($query)?></p><?php endif; ?>
<?php if (!$guides): ?><p>No matching system guides are available.</p><?php endif; ?>
<?php foreach ($guides as $guide): ?>
<section class="mb-4">
    <h2><?=View::e($guide['title'])?></h2>
    <ol>
    <?php foreach ($guide['steps'] as $step): ?>
        <li><?=View::e($step)?></li>
    <?php endforeach; ?>
    </ol>
</section>
<?php endforeach; ?>
