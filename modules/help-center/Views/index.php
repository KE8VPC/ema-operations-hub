<?php
use App\Core\Url;
use App\Core\View;
?>
<h1>Help &amp; How-To</h1>
<?php if (\App\Core\Auth::can('help-center.print')): ?>
<a class="btn btn-outline-primary mb-3" target="_blank" rel="noopener" href="<?=View::e(Url::to('help/report?q='.rawurlencode($query)))?>">Printable matching guides</a>
<?php endif; ?>
<p class="text-secondary">Running EMA Operations Hub <?=View::e(\App\Core\Migrations::APP_VERSION)?>. These system guides describe available workflows; follow your agency's approved procedures when using operational records.</p>
<form method="get" action="<?=Url::to('help')?>" class="mb-4">
    <label for="help-search" class="form-label">Search available guides</label>
    <div class="input-group">
        <input id="help-search" name="q" class="form-control" maxlength="200" value="<?=View::e($query)?>">
        <button class="btn btn-primary">Search</button>
        <a class="btn btn-outline-secondary" href="<?=Url::to('help')?>">Clear</a>
    </div>
</form>
<p><?=count($guides)?> guides available</p>
<?php if (!$guides): ?><p class="alert alert-info">No matching guides are available with your current permissions.</p><?php endif; ?>
<div class="row g-3">
<?php foreach ($guides as $guide): ?>
    <div class="col-12 col-lg-6">
        <article class="card h-100">
            <div class="card-body">
                <h2 class="h5"><?=View::e($guide['title'])?></h2>
                <span class="badge text-bg-secondary mb-2">System guide</span>
                <ol>
                <?php foreach ($guide['steps'] as $step): ?>
                    <li class="mb-2"><?=View::e($step)?></li>
                <?php endforeach; ?>
                </ol>
            </div>
        </article>
    </div>
<?php endforeach; ?>
</div>
