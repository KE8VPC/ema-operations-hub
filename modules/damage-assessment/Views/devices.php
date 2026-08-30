<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;

$isRenewable = static fn (array $device): bool => $device['status'] === 'active' && !$device['revoked_at'];
$statusLabel = static function (array $device): string {
    if ($device['revoked_at'] || $device['status'] === 'revoked') {
        return 'Revoked';
    }
    return $device['offline_authorized_until'] <= date('Y-m-d H:i:s') ? 'Expired' : 'Active';
};
?>
<div class="mb-4">
    <h1 class="h2">Offline field devices</h1>
    <p class="text-secondary">Enroll agency-controlled devices for a bounded offline authorization period. Revocation takes effect on the next connection; authorization expiry limits disconnected use.</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-8">
        <form class="card shadow-sm h-100" method="post" action="<?= Url::to('admin/field-devices') ?>">
            <div class="card-header fw-semibold">Enroll a device</div>
            <div class="card-body">
                <?= Csrf::field() ?><input type="hidden" name="action" value="enroll">
                <div class="row g-3">
                    <div class="col-md-5"><label class="form-label">Active user</label><select class="form-select" name="user_id" required><option value="">Select active user</option><?php foreach ($users as $user): ?><option value="<?= (int) $user['id'] ?>"><?= View::e($user['name'] . ' · ' . $user['organization_name']) ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-4"><label class="form-label">Device label</label><input class="form-control" name="label" maxlength="120" placeholder="Agency tablet 1" required></div>
                    <div class="col-md-3"><label class="form-label">Authorization hours</label><input class="form-control" type="number" name="hours" min="1" max="<?= (int) $duration['max_hours'] ?>" value="<?= (int) $duration['default_hours'] ?>" required></div>
                </div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Enroll device</button></div>
        </form>
    </div>
    <div class="col-xl-4">
        <form class="card shadow-sm h-100" method="post" action="<?= Url::to('admin/field-devices') ?>">
            <div class="card-header fw-semibold">Authorization policy</div>
            <div class="card-body">
                <?= Csrf::field() ?><input type="hidden" name="action" value="save_duration_settings">
                <div class="row g-3">
                    <div class="col-sm-6 col-xl-12"><label class="form-label">Default hours</label><input class="form-control" type="number" name="default_hours" min="1" max="720" value="<?= (int) $duration['default_hours'] ?>" required></div>
                    <div class="col-sm-6 col-xl-12"><label class="form-label">Maximum hours</label><input class="form-control" type="number" name="max_hours" min="1" max="720" value="<?= (int) $duration['max_hours'] ?>" required><div class="form-text">Maximum policy limit: 720 hours (30 days).</div></div>
                </div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-outline-primary">Save policy</button></div>
        </form>
    </div>
</div>

<div class="d-lg-none">
    <?php foreach ($devices as $device): $deviceStatus = $statusLabel($device); ?>
        <article class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-3"><div><strong><?= View::e($device['label']) ?></strong><small class="d-block text-secondary"><?= View::e($device['user_name'] . ' · ' . $device['organization_name']) ?></small></div><span class="badge text-bg-<?= $deviceStatus === 'Active' ? 'success' : ($deviceStatus === 'Expired' ? 'warning' : 'secondary') ?> align-self-start"><?= $deviceStatus ?></span></div>
                <code class="small d-block text-break my-3"><?= View::e($device['device_uuid']) ?></code>
                <dl class="row small mb-2"><dt class="col-5 text-secondary">Expires</dt><dd class="col-7"><?= View::e($device['offline_authorized_until']) ?></dd><dt class="col-5 text-secondary">Last seen</dt><dd class="col-7"><?= View::e($device['last_seen_at'] ?: 'Never') ?></dd></dl>
                <?php if ($isRenewable($device)): ?>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <form class="d-flex flex-grow-1 gap-2" method="post" action="<?= Url::to('admin/field-devices') ?>"><?= Csrf::field() ?><input type="hidden" name="action" value="renew"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><input class="form-control" type="number" name="hours" min="1" max="<?= (int) $duration['max_hours'] ?>" value="<?= (int) $duration['default_hours'] ?>" aria-label="Renewal hours" required><button class="btn btn-outline-primary">Renew</button></form>
                        <form method="post" action="<?= Url::to('admin/field-devices') ?>" onsubmit="return confirm('Revoke this field device? Unsynchronized local records will not be accepted afterward.');"><?= Csrf::field() ?><input type="hidden" name="action" value="revoke"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><button class="btn btn-outline-danger w-100">Revoke</button></form>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
    <?php if (!$devices): ?><div class="card card-body text-center text-secondary">No devices enrolled.</div><?php endif; ?>
</div>

<div class="card shadow-sm d-none d-lg-block">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Device</th><th>User / organization</th><th>Authorization expires</th><th>Last seen</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($devices as $device): $deviceStatus = $statusLabel($device); ?>
                <tr>
                    <td><strong><?= View::e($device['label']) ?></strong><small class="d-block"><code><?= View::e($device['device_uuid']) ?></code></small></td>
                    <td><?= View::e($device['user_name'] . ' · ' . $device['organization_name']) ?></td>
                    <td><?= View::e($device['offline_authorized_until']) ?></td>
                    <td><?= View::e($device['last_seen_at'] ?: 'Never') ?></td>
                    <td><span class="badge text-bg-<?= $deviceStatus === 'Active' ? 'success' : ($deviceStatus === 'Expired' ? 'warning' : 'secondary') ?>"><?= $deviceStatus ?></span></td>
                    <td>
                        <?php if ($isRenewable($device)): ?><div class="d-flex gap-2">
                            <form class="d-flex gap-1" method="post" action="<?= Url::to('admin/field-devices') ?>"><?= Csrf::field() ?><input type="hidden" name="action" value="renew"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><input class="form-control form-control-sm" style="width:5.5rem" type="number" name="hours" min="1" max="<?= (int) $duration['max_hours'] ?>" value="<?= (int) $duration['default_hours'] ?>" aria-label="Renewal hours" required><button class="btn btn-sm btn-outline-primary">Renew</button></form>
                            <form method="post" action="<?= Url::to('admin/field-devices') ?>" onsubmit="return confirm('Revoke this field device? Unsynchronized local records will not be accepted afterward.');"><?= Csrf::field() ?><input type="hidden" name="action" value="revoke"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><button class="btn btn-sm btn-outline-danger">Revoke</button></form>
                        </div><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$devices): ?><tr><td colspan="6" class="text-center text-secondary py-4">No devices enrolled.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
