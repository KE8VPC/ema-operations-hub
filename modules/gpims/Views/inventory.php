<?php use App\Core\{Auth, Url, View}; ?>
<?php $canWrite = Auth::can('gpims.write'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h2 mb-1">GPIMS inventory</h1>
        <div class="text-secondary small">
            <?= $lastSynced ? 'Last completed refresh ' . View::e($lastSynced) : 'Inventory has not synced yet.' ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($canWrite): ?>
            <a class="btn btn-outline-primary" href="<?=View::e(Url::to('gpims/activity'))?>">GPIMS activity</a>
        <?php endif; ?>
        <?php if (Auth::can('gpims.manage')): ?>
            <a class="btn btn-outline-primary" href="<?=View::e(Url::to('admin/gpims'))?>">GPIMS settings</a>
        <?php endif; ?>
    </div>
</div>
<?php if ($attention): ?>
    <p class="alert alert-warning">The GPIMS connection needs attention. Inventory shown here is from the last completed refresh.</p>
<?php endif; ?>
<?php if ($lastSynced): ?>
    <form method="get" action="<?=View::e(Url::to('gpims'))?>" class="row g-2 align-items-end mb-3">
        <div class="col-12 col-md-5 col-xl-4">
            <label class="form-label" for="gpims-search">Search inventory</label>
            <input id="gpims-search" name="q" type="search" class="form-control" maxlength="100" value="<?=View::e($query)?>">
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="gpims-type">Item type</label>
            <select id="gpims-type" name="type" class="form-select">
                <option value="">All types</option>
                <?php foreach ($types as $value=>$label): ?>
                    <option value="<?=View::e((string)$value)?>" <?=((string)$value === $type) ? 'selected' : ''?>><?=View::e($label)?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-3 col-xl-2">
            <label class="form-label" for="gpims-status">Status</label>
            <select id="gpims-status" name="status" class="form-select">
                <option value="">All statuses</option>
                <?php foreach ($statuses as $value=>$label): ?>
                    <option value="<?=View::e((string)$value)?>" <?=((string)$value === $status) ? 'selected' : ''?>><?=View::e($label)?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-auto d-flex gap-2">
            <button class="btn btn-primary" type="submit">Filter</button>
            <?php if ($filters): ?><a class="btn btn-outline-secondary" href="<?=View::e(Url::to('gpims'))?>">Clear</a><?php endif; ?>
        </div>
    </form>
    <?php if (!$items): ?>
        <p><?=$filters ? 'No items match these filters.' : 'The last refresh returned no inventory items.'?></p>
    <?php else: ?>
        <p class="text-secondary small mb-2"><?=$total?> <?=$total === 1 ? 'item' : 'items'?></p>
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead><tr><th scope="col">Item</th><th scope="col">Quantity</th><th scope="col">Status</th><th scope="col">Location</th></tr></thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <th scope="row" class="text-break">
                            <?php if ($canWrite): ?>
                                <a href="<?=View::e(Url::to('gpims/item?id=' . (int)$item['id']))?>"><?=View::e($item['name'])?></a>
                            <?php else: ?>
                                <?=View::e($item['name'])?>
                            <?php endif; ?>
                            <?php if ($item['type'] || $item['category']): ?>
                            <div class="fw-normal small text-secondary"><?=View::e(implode(' · ', array_filter([$types[$item['type']] ?? '', $item['category']])))?></div>
                            <?php endif; ?>
                        </th>
                        <td class="text-break"><?=View::e($item['qty'] === null ? 'Unavailable' : trim($item['qty'] . ' ' . ($item['unit'] ?? '')))?></td>
                        <td class="text-break"><?=View::e($statuses[$item['status']] ?? 'Unavailable')?></td>
                        <td class="text-break"><?=View::e($item['location'] ?? 'Unavailable')?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($pages > 1): ?>
            <nav class="d-flex flex-wrap align-items-center gap-2" aria-label="Inventory pages">
                <span>Page <?=$page?> of <?=$pages?></span>
                <?php foreach (['Previous'=>$page - 1, 'Next'=>$page + 1] as $label=>$target): ?>
                    <?php if ($target >= 1 && $target <= $pages): ?>
                        <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('gpims') . '?' . http_build_query($filters + ['page'=>$target]))?>"><?=$label?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
<?php endif; ?>
