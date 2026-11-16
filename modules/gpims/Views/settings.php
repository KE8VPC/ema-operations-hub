<?php use App\Core\{Csrf, Url, View}; ?>
<h1 class="h2 mb-3">GPIMS inventory settings</h1>
<form method="post" action="<?=View::e(Url::to('admin/gpims'))?>" class="card mb-3">
    <div class="card-body">
        <?=Csrf::field()?>
        <label for="gpims-url" class="form-label">GPIMS API URL</label>
        <input id="gpims-url" name="base_url" type="url" class="form-control mb-3" required maxlength="255"
               placeholder="https://inventory.example.org/gpims/api/v1/" value="<?=View::e($connection['base_url'] ?? '')?>">
        <label for="gpims-token" class="form-label">GPIMS API token</label>
        <input id="gpims-token" name="token" type="password" autocomplete="new-password" class="form-control" maxlength="512" aria-describedby="gpims-token-help">
        <div id="gpims-token-help" class="form-text mb-3">Use read access for inventory sync. Inventory actions also require write access, and checkout requires the GPIMS people scope. Leave blank to keep the saved token for the current URL.</div>
        <div class="form-check mb-3">
            <input id="gpims-automatic" type="checkbox" name="automatic_sync" value="1" class="form-check-input" <?=!empty($connection['automatic_sync']) ? 'checked' : ''?>>
            <label for="gpims-automatic" class="form-check-label">Sync every 10 minutes using scheduled tasks</label>
        </div>
        <div class="form-check mb-3">
            <input id="gpims-visitor" type="checkbox" name="allow_pseudo_cron" value="1" class="form-check-input" <?=!empty($connection['allow_pseudo_cron']) ? 'checked' : ''?>>
            <label for="gpims-visitor" class="form-check-label">Allow visitor-triggered inventory sync</label>
            <div class="form-text">For sites without hosting cron. Requires automatic GPIMS sync and visitor triggering in Scheduled Jobs.</div>
        </div>
        <button class="btn btn-primary" type="submit">Save connection</button>
    </div>
</form>
<?php if (!empty($connection['base_url'])): ?>
<section class="card mb-3">
    <div class="card-body">
        <h2 class="h5">API access</h2>
        <?php if (!empty($accessCheck)): ?>
            <dl class="row mb-2">
                <dt class="col-sm-6">Read inventory</dt><dd class="col-sm-6"><?=$accessCheck['read'] ? 'Allowed' : 'Unavailable'?></dd>
                <dt class="col-sm-6">Record inventory actions</dt><dd class="col-sm-6"><?=$accessCheck['write'] ? 'Allowed' : 'Unavailable'?></dd>
                <dt class="col-sm-6">Look up people for checkout</dt><dd class="col-sm-6"><?=$accessCheck['checkout'] ? 'Allowed' : 'Unavailable'?></dd>
            </dl>
            <?php if (!$accessCheck['ready']): ?>
                <p class="alert alert-warning">Review the connection and refresh inventory before recording actions.</p>
            <?php endif; ?>
        <?php endif; ?>
        <form method="post" action="<?=View::e(Url::to('admin/gpims/check-access'))?>">
            <?=Csrf::field()?>
            <button type="submit" class="btn btn-outline-primary">Verify API access</button>
        </form>
    </div>
</section>
<section class="card">
    <div class="card-body">
        <h2 class="h5">Inventory sync</h2>
        <p>Last completed refresh <?=View::e($connection['last_synced_at'] ?? 'Never')?></p>
        <?php if (!empty($connection['last_error'])): ?>
            <p class="alert alert-warning"><?=View::e($connection['last_error'])?></p>
        <?php endif; ?>
        <form method="post" action="<?=View::e(Url::to('admin/gpims/sync'))?>">
            <?=Csrf::field()?>
            <?php if (!empty($connection['confirmation'])): ?>
                <dl class="small text-break">
                    <dt>GPIMS installation</dt><dd><?=View::e($connection['candidate'][0])?></dd>
                    <dt>Integration</dt><dd><?=View::e($connection['candidate'][1])?></dd>
                    <dt>Restore generation</dt><dd><?=View::e($connection['candidate'][2])?></dd>
                </dl>
                <label class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="confirm_identity" value="<?=View::e($connection['confirmation'])?>">
                    Confirm this GPIMS identity and rebuild the inventory cache
                </label>
            <?php endif; ?>
            <button type="submit" class="btn btn-outline-primary">Refresh inventory</button>
        </form>
    </div>
</section>
<?php endif; ?>
