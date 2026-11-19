<?php use App\Core\{Csrf, Url, View}; use Modules\Gpims\Movement; ?>
<link rel="stylesheet" href="<?=View::e(Url::to('public/assets/gpims-activity.css'))?>?v=1">
<a class="d-inline-block mb-3" href="<?=View::e(Url::to('gpims'))?>">GPIMS inventory</a>
<h1 class="h2 mb-3">GPIMS activity</h1>
<form method="get" action="<?=View::e(Url::to('gpims/activity'))?>" class="row g-3 align-items-end mb-3">
    <div class="col-md-5">
        <label class="form-label" for="gpims-activity-operation">Action</label>
        <select class="form-select" id="gpims-activity-operation" name="operation">
            <option value="">All actions</option>
            <?php foreach (Movement::LABELS as $value=>$label): ?>
                <option value="<?=View::e($value)?>" <?=$operation === $value ? 'selected' : ''?>><?=View::e($label)?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-5">
        <label class="form-label" for="gpims-activity-state">Result</label>
        <select class="form-select" id="gpims-activity-state" name="state">
            <option value="">All results</option>
            <?php foreach (['confirmed'=>'Confirmed', 'pending'=>'Unconfirmed / retry expired', 'rejected'=>'Rejected'] as $value=>$label): ?>
                <option value="<?=View::e($value)?>" <?=$state === $value ? 'selected' : ''?>><?=View::e($label)?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-primary" type="submit">Filter</button></div>
</form>
<p><?=$total?> matching actions</p>
<?php if (!$history): ?>
    <p><?=$filters ? 'No inventory actions match these filters.' : 'No inventory actions have been recorded in OPSHUB.'?></p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle gpims-activity-table">
            <thead><tr><th scope="col">Item</th><th scope="col">Action</th><th scope="col">Result</th><th scope="col">Date</th><th scope="col">Follow-up</th></tr></thead>
            <tbody>
            <?php foreach ($history as $entry): ?>
                <tr>
                    <th scope="row" class="text-break"><a href="<?=View::e(Url::to('gpims/item?id=' . (int)$entry['item_id']))?>"><?=View::e($entry['item_name'])?></a></th>
                    <td><?=View::e(Movement::LABELS[$entry['operation']] ?? 'Inventory action')?></td>
                    <td>
                        <?php if ($entry['state'] === 'confirmed'): ?>Confirmed · GPIMS #<?=(int)$entry['transaction_id']?>
                        <?php elseif ($entry['state'] === 'rejected'): ?><?=View::e($entry['result_message'] ?? 'Rejected by GPIMS.')?>
                        <?php else: ?><?=$entry['retry_open'] ? 'Outcome unconfirmed' : 'Retry expired. Check the item in GPIMS.'?>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap"><?=View::e($entry['created_at'])?></td>
                    <td>
                        <?php if ((int)$entry['operator_id'] === $operatorId && $entry['state'] === 'pending' && $entry['retry_open']): ?>
                            <form method="post" action="<?=View::e(Url::to('gpims/action'))?>">
                                <?=Csrf::field()?>
                                <input type="hidden" name="key" value="<?=View::e($entry['action_key'])?>">
                                <button type="submit" name="retry" value="1" class="btn btn-sm btn-outline-primary">Retry same action</button>
                            </form>
                        <?php elseif ((int)$entry['operator_id'] === $operatorId && Movement::canReviewUndo($entry)): ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('gpims/undo?original=' . $entry['action_key']))?>">Review undo</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($pages > 1): ?>
        <nav class="d-flex flex-wrap align-items-center gap-2" aria-label="GPIMS activity pages">
            <span>Page <?=$page?> of <?=$pages?></span>
            <?php foreach (['Previous'=>$page - 1, 'Next'=>$page + 1] as $label=>$target): ?>
                <?php if ($target >= 1 && $target <= $pages): ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('gpims/activity') . '?' . http_build_query($filters + ['page'=>$target]))?>"><?=$label?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
