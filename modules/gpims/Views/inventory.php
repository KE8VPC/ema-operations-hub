<?php use App\Core\{Auth, Url, View}; ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h2 mb-1">GPIMS inventory</h1>
        <div class="text-secondary small">
            <?= $lastSynced ? 'Last completed refresh ' . View::e($lastSynced) : 'Inventory has not synced yet.' ?>
        </div>
    </div>
    <?php if (Auth::can('gpims.manage')): ?>
        <a class="btn btn-outline-primary" href="<?=View::e(Url::to('admin/gpims'))?>">GPIMS settings</a>
    <?php endif; ?>
</div>
<?php if ($attention): ?>
    <p class="alert alert-warning">The GPIMS connection needs attention. Inventory shown here is from the last completed refresh.</p>
<?php endif; ?>
<?php if ($lastSynced): ?>
    <form method="get" action="<?=View::e(Url::to('gpims'))?>" class="row g-2 mb-3">
        <div class="col-sm-6">
            <label class="visually-hidden" for="gpims-search">Search inventory</label>
            <input id="gpims-search" name="q" type="search" class="form-control" maxlength="100" placeholder="Search inventory" value="<?=View::e($query)?>">
        </div>
        <div class="col-auto"><button class="btn btn-primary" type="submit">Search</button></div>
    </form>
    <?php if (!$items): ?>
        <p><?=$query !== '' ? 'No items match this search.' : 'The last refresh returned no inventory items.'?></p>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th scope="col">Item</th><th scope="col">Quantity</th><th scope="col">Status</th><th scope="col">Location</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <th scope="row" class="text-break">
                            <?=View::e($item['name'])?>
                            <?php if ($item['type'] || $item['category']): ?>
                            <div class="fw-normal small text-secondary"><?=View::e(implode(' · ', array_filter([$item['type'], $item['category']])))?></div>
                            <?php endif; ?>
                        </th>
                        <td class="text-break"><?=View::e($item['qty'] === null ? 'Unavailable' : trim($item['qty'] . ' ' . ($item['unit'] ?? '')))?></td>
                        <td class="text-break"><?=View::e($item['status'] ?? 'Unavailable')?></td>
                        <td class="text-break"><?=View::e($item['location'] ?? 'Unavailable')?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="d-flex flex-wrap align-items-center gap-2" aria-label="Inventory pages">
                <span>Page <?=$page?> of <?=$pages?> · <?=$total?> items</span>
                <?php foreach (['Previous'=>$page - 1, 'Next'=>$page + 1] as $label=>$target): ?>
                    <?php if ($target >= 1 && $target <= $pages): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('gpims') . '?' . http_build_query(['q'=>$query, 'page'=>$target]))?>"><?=$label?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
