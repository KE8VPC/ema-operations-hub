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
$durationOptions = [4 => '4 hours', 8 => '8 hours', 12 => '12 hours', 24 => '24 hours', 48 => '2 days', 72 => '3 days', 168 => '7 days'];
$durationOptions = array_filter($durationOptions, static fn (string $label, int $hours): bool => $hours <= (int) $duration['max_hours'], ARRAY_FILTER_USE_BOTH);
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
                    <div class="col-md-4"><label class="form-label">Device name</label><input class="form-control" name="label" maxlength="120" placeholder="Device name" required></div>
                    <div class="col-md-3"><label class="form-label">Offline authorization</label><select class="form-select" name="hours" required><?php foreach ($durationOptions as $hours => $label): ?><option value="<?= $hours ?>" <?= (int) $duration['default_hours'] === $hours ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select><div class="form-text">How long this device may retain and submit disconnected field records before renewal. Maximum: 7 days.</div></div>
                    <div class="col-12"><label class="form-label">Description <span class="text-secondary">(optional)</span></label><textarea class="form-control" name="description" maxlength="500" rows="2" placeholder="Assignment, vehicle, or custodian information"></textarea></div>
                </div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-primary">Enroll device</button></div>
        </form>
    </div>
    <div class="col-xl-4">
        <?php if (\App\Core\Auth::isSystemAdmin()): ?><form class="card shadow-sm h-100" method="post" action="<?= Url::to('admin/field-devices') ?>">
            <div class="card-header fw-semibold">Authorization policy</div>
            <div class="card-body">
                <?= Csrf::field() ?><input type="hidden" name="action" value="save_duration_settings">
                <div class="row g-3">
                    <div class="col-sm-6 col-xl-12"><label class="form-label">Default duration</label><select class="form-select" name="default_hours"><?php foreach ($durationOptions as $hours => $label): ?><option value="<?= $hours ?>" <?= (int) $duration['default_hours'] === $hours ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
                    <div class="col-sm-6 col-xl-12"><label class="form-label">Maximum duration</label><select class="form-select" name="max_hours"><?php foreach ([24=>'24 hours',48=>'2 days',72=>'3 days',168=>'7 days'] as $hours=>$label): ?><option value="<?= $hours ?>" <?= (int) $duration['max_hours'] === $hours ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select><div class="form-text">The hard safety limit is 168 hours (7 days).</div></div>
                </div>
            </div>
            <div class="card-footer text-end"><button class="btn btn-outline-primary">Save policy</button></div>
        </form><?php else: ?><div class="card card-body shadow-sm h-100"><h2 class="h5">Authorization policy</h2><p class="mb-1">Default: <?= View::e($durationOptions[(int)$duration['default_hours']] ?? ((int)$duration['default_hours'].' hours')) ?></p><p class="mb-0">Maximum: <?= (int)$duration['max_hours'] ?> hours. Only a System Administrator can change this installation-wide policy.</p></div><?php endif; ?>
    </div>
</div>

<div class="d-lg-none">
    <?php foreach ($devices as $device): $deviceStatus = $statusLabel($device); ?>
        <article class="card shadow-sm mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between gap-3"><div><strong><?= View::e($device['label']) ?></strong><small class="d-block text-secondary"><?= View::e($device['user_name'] . ' · ' . $device['organization_name']) ?></small></div><span class="badge text-bg-<?= $deviceStatus === 'Active' ? 'success' : ($deviceStatus === 'Expired' ? 'warning' : 'secondary') ?> align-self-start"><?= $deviceStatus ?></span></div>
                <code class="small d-block text-break my-3"><?= View::e($device['device_uuid']) ?></code>
                <?php if ($device['description']): ?><p class="small mb-2"><?= View::e($device['description']) ?></p><?php endif; ?><dl class="row small mb-2"><dt class="col-5 text-secondary">Expires</dt><dd class="col-7"><?= View::e($device['offline_authorized_until']) ?></dd><dt class="col-5 text-secondary">Last seen</dt><dd class="col-7"><?= View::e($device['last_seen_at'] ?: 'Never') ?></dd><?php if($device['revoked_reason']):?><dt class="col-5 text-secondary">Revocation</dt><dd class="col-7"><?= View::e($device['revoked_reason']) ?></dd><?php endif;?></dl>
                <?php if ($isRenewable($device)): ?>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <form class="d-flex flex-grow-1 gap-2" method="post" action="<?= Url::to('admin/field-devices') ?>"><?= Csrf::field() ?><input type="hidden" name="action" value="renew"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><select class="form-select" name="hours" aria-label="Renewal duration"><?php foreach($durationOptions as $hours=>$label):?><option value="<?=$hours?>" <?=$hours===(int)$duration['default_hours']?'selected':''?>><?=$label?></option><?php endforeach;?></select><button class="btn btn-outline-primary">Renew</button></form>
                        <form method="post" action="<?= Url::to('admin/field-devices') ?>" onsubmit="return confirm('Revoke this field device? Unsynchronized local records will not be accepted afterward.');"><?= Csrf::field() ?><input type="hidden" name="action" value="revoke"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><input class="form-control mb-2" name="reason" minlength="5" maxlength="500" placeholder="Revocation reason" required><button class="btn btn-outline-danger w-100">Revoke</button></form>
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
                    <td><strong><?= View::e($device['label']) ?></strong><?php if($device['description']):?><small class="d-block text-secondary"><?=View::e($device['description'])?></small><?php endif;?><small class="d-block"><code><?= View::e($device['device_uuid']) ?></code></small></td>
                    <td><?= View::e($device['user_name'] . ' · ' . $device['organization_name']) ?></td>
                    <td><?= View::e($device['offline_authorized_until']) ?></td>
                    <td><?= View::e($device['last_seen_at'] ?: 'Never') ?></td>
                    <td><span class="badge text-bg-<?= $deviceStatus === 'Active' ? 'success' : ($deviceStatus === 'Expired' ? 'warning' : 'secondary') ?>"><?= $deviceStatus ?></span></td>
                    <td>
                        <?php if ($isRenewable($device)): ?><div class="d-flex gap-2">
                            <form class="d-flex gap-1" method="post" action="<?= Url::to('admin/field-devices') ?>"><?= Csrf::field() ?><input type="hidden" name="action" value="renew"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><select class="form-select form-select-sm" name="hours" aria-label="Renewal duration"><?php foreach($durationOptions as $hours=>$label):?><option value="<?=$hours?>" <?=$hours===(int)$duration['default_hours']?'selected':''?>><?=$label?></option><?php endforeach;?></select><button class="btn btn-sm btn-outline-primary">Renew</button></form>
                            <form class="d-flex gap-1" method="post" action="<?= Url::to('admin/field-devices') ?>" onsubmit="return confirm('Revoke this field device? Unsynchronized local records will not be accepted afterward.');"><?= Csrf::field() ?><input type="hidden" name="action" value="revoke"><input type="hidden" name="id" value="<?= (int) $device['id'] ?>"><input class="form-control form-control-sm" style="width:10rem" name="reason" minlength="5" maxlength="500" placeholder="Reason" required><button class="btn btn-sm btn-outline-danger">Revoke</button></form>
                        </div><?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$devices): ?><tr><td colspan="6" class="text-center text-secondary py-4">No devices enrolled.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
