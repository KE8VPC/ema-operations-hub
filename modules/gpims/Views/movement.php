<?php use App\Core\{Csrf, Url, View}; use Modules\Gpims\Movement; ?>
<a class="d-inline-block mb-3" href="<?=View::e(Url::to(isset($original) ? 'gpims/activity' : 'gpims'))?>"><?=isset($original) ? 'GPIMS activity' : 'GPIMS inventory'?></a>
<h1 class="h2 text-break"><?=View::e($item['name'])?></h1>
<?php if ($item['type'] !== ''): ?>
    <p class="text-secondary">Current GPIMS stock <?=View::e(is_scalar($item['qty'] ?? null) ? trim((string)$item['qty'] . ' ' . ($item['unit'] ?? '')) : 'unavailable')?> · <?=View::e(ucfirst(str_replace('_', ' ', (string)($item['status'] ?? 'unknown'))))?></p>
<?php endif; ?>
<?php if ($actions): ?>
    <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Inventory actions">
        <?php foreach ($actions as $action=>$label): ?>
            <a class="btn <?=$operation === $action ? 'btn-primary' : 'btn-outline-primary'?>"
                href="<?=View::e(Url::to('gpims/item?' . http_build_query(['id'=>$itemId, 'action'=>$action])))?>"
                <?=$operation === $action ? 'aria-current="page"' : ''?>><?=View::e($label)?></a>
        <?php endforeach; ?>
    </nav>
<?php elseif ($operation === ''): ?>
    <p>No inventory actions are available for this item and GPIMS token. Checkout requires the GPIMS people scope.</p>
<?php endif; ?>
<?php if ($key !== null): ?>
    <?php
    $type = $item['type'];
    $quantityName = $operation === 'adjust' ? 'counted_qty' : 'qty';
    $needsQuantity = in_array($operation, ['adjust', 'use', 'restock'], true)
        || ($type === 'returnable' && in_array($operation, ['checkout', 'return'], true));
    $choiceName = $operation === 'checkout' ? 'person_id' : ($type === 'returnable' && $operation === 'return' ? 'issue_id' : null);
    ?>
    <?php if ($choiceName !== null && !$choices): ?>
        <p class="alert alert-info"><?=$choiceName === 'person_id' ? 'GPIMS has no active people to select.' : 'GPIMS has no open checkouts for this item.'?></p>
    <?php else: ?>
        <form method="post" action="<?=View::e(Url::to('gpims/action'))?>" class="card">
            <div class="card-body">
                <?=Csrf::field()?>
                <input type="hidden" name="key" value="<?=View::e($key)?>">
                <h2 class="h5 mb-3"><?=View::e(Movement::LABELS[$operation])?></h2>
                <?php if ($operation === 'undo'): ?>
                    <p>Request an undo of transaction #<?=(int)$original['transaction_id']?>. GPIMS checks whether the transaction is still eligible.</p>
                <?php else: ?>
                    <div class="row g-3 mb-3">
                        <?php if ($choiceName !== null): ?>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="gpims-choice"><?=$choiceName === 'person_id' ? 'GPIMS person' : 'Open checkout'?></label>
                                <select id="gpims-choice" name="<?=$choiceName?>" class="form-select" required>
                                    <option value="">Select…</option>
                                    <?php foreach ($choices as $value=>$label): ?>
                                        <option value="<?=(int)$value?>"><?=View::e($label)?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <?php if ($needsQuantity): ?>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="gpims-qty"><?=$operation === 'adjust' ? 'Counted quantity' : 'Quantity'?></label>
                                <input id="gpims-qty" name="<?=$quantityName?>" class="form-control" type="number" inputmode="decimal"
                                       min="<?=$operation === 'adjust' ? '0' : '0.01'?>" step="0.01" max="9999999999" required>
                            </div>
                        <?php endif; ?>
                        <?php if ($operation === 'restock' || ($operation === 'checkout' && $type === 'asset')): ?>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="gpims-date"><?=$operation === 'restock' ? 'Lot expiry' : 'Due date'?> (optional)</label>
                                <input id="gpims-date" name="<?=$operation === 'restock' ? 'lot_expiry' : 'due'?>" class="form-control" type="date">
                            </div>
                        <?php endif; ?>
                        <?php if ($operation === 'return'): ?>
                            <div class="col-12 col-md-6">
                                <label class="form-label" for="gpims-outcome">Return outcome</label>
                                <select id="gpims-outcome" name="outcome" class="form-select" required>
                                    <option value="">Select…</option>
                                    <?php foreach (Movement::outcomes($type) as $value=>$label): ?>
                                        <option value="<?=View::e($value)?>"><?=View::e($label)?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label" for="gpims-ref">Incident reference (optional)</label>
                            <input id="gpims-ref" name="ref" class="form-control" maxlength="60">
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="gpims-note">Note for GPIMS (optional)</label>
                            <textarea id="gpims-note" name="note" class="form-control" rows="2" maxlength="250"></textarea>
                        </div>
                    </div>
                <?php endif; ?>
                <button type="submit" class="btn btn-primary"><?=$operation === 'undo' ? 'Request undo' : 'Save to GPIMS'?></button>
            </div>
        </form>
    <?php endif; ?>
<?php endif; ?>
