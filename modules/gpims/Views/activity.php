<?php use App\Core\{Csrf, Url, View}; use Modules\Gpims\Movement; ?>
<a class="d-inline-block mb-3" href="<?=View::e(Url::to('gpims'))?>">GPIMS inventory</a>
<h1 class="h2 mb-3">GPIMS activity</h1>
<?php if (!$history): ?>
    <p>No inventory actions have been recorded in OPSHUB.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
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
                        <?php elseif ((int)$entry['operator_id'] === $operatorId && $entry['state'] === 'confirmed' && $entry['undo_open'] && $entry['operation'] !== 'undo'): ?>
                            <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('gpims/undo?original=' . $entry['action_key']))?>">Review undo</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
