<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;

$groups = [
    ['type','Types',$types,'Incident type'],
    ['status','Statuses',$statuses,'Incident status'],
    ['priority','Priorities',$priorities,'Priority'],
    ['response','Response categories',$responses,'Response category'],
];
?>
<div class="mb-4"><h1 class="h2">Incident configuration</h1><p class="text-secondary">Add, edit, color-code, deactivate, or safely delete the types, statuses, and priorities available on incident records.</p></div>

<div class="row g-3">
<?php foreach ($groups as [$kind,$title,$items,$singular]): ?>
    <div class="col-12 col-lg-6 col-xxl-3">
        <div class="card shadow-sm h-100">
            <div class="card-header d-flex justify-content-between align-items-center"><strong><?=$title?></strong><span class="badge text-bg-light border text-dark"><?=count($items)?></span></div>
            <div class="list-group list-group-flush incident-config-list">
            <?php foreach ($items as $item): ?>
                <details class="list-group-item incident-config-item">
                    <summary class="d-flex justify-content-between align-items-center gap-2">
                        <span class="d-flex align-items-center gap-2"><span class="incident-color-swatch" style="background:<?=View::e($item['color'])?>"></span><strong><?=View::e($item['name'])?></strong><?php if ($kind === 'priority'): ?><small class="text-secondary">Level <?=(int)$item['level']?></small><?php endif; ?></span>
                        <span><span class="badge text-bg-<?=$item['is_active'] ? 'success' : 'secondary'?>"><?=$item['is_active'] ? 'Active' : 'Inactive'?></span><span class="ms-2 text-secondary" aria-hidden="true">Edit</span></span>
                    </summary>
                    <form method="post" action="<?=Url::to('admin/incident-config')?>" class="pt-3">
                        <?=Csrf::field()?>
                        <input type="hidden" name="kind" value="<?=$kind?>">
                        <input type="hidden" name="id" value="<?=(int)$item['id']?>">
                        <div class="mb-2"><label class="form-label small" for="<?=$kind?>-name-<?=(int)$item['id']?>">Name</label><input class="form-control form-control-sm" id="<?=$kind?>-name-<?=(int)$item['id']?>" name="name" maxlength="<?=$kind === 'type' ? 120 : 80?>" value="<?=View::e($item['name'])?>" required></div>
                        <div class="row g-2 align-items-end mb-2"><div class="col"><label class="form-label small" for="<?=$kind?>-color-<?=(int)$item['id']?>">Color</label><input class="form-control form-control-color" id="<?=$kind?>-color-<?=(int)$item['id']?>" type="color" name="color" value="<?=View::e($item['color'])?>" title="Choose color" required></div><?php if ($kind === 'priority'): ?><div class="col"><label class="form-label small" for="priority-level-<?=(int)$item['id']?>">Level</label><input class="form-control form-control-sm" id="priority-level-<?=(int)$item['id']?>" type="number" min="1" max="32767" name="level" value="<?=(int)$item['level']?>" required></div><?php endif; ?></div>
                        <?php if ($kind === 'status'): ?><div class="small text-secondary mb-2">Internal key: <code><?=View::e($item['slug'])?></code></div><div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="closed-<?=(int)$item['id']?>" name="is_closed" value="1" <?=$item['is_closed'] ? 'checked' : ''?>><label class="form-check-label" for="closed-<?=(int)$item['id']?>">Closed state</label></div><?php endif; ?>
                        <div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="active-<?=$kind?>-<?=(int)$item['id']?>" name="is_active" value="1" <?=$item['is_active'] ? 'checked' : ''?>><label class="form-check-label" for="active-<?=$kind?>-<?=(int)$item['id']?>">Available for incident forms</label></div>
                        <div class="d-flex flex-wrap justify-content-between gap-2"><button class="btn btn-primary btn-sm" name="action" value="update">Save changes</button><?php if(\App\Core\Auth::isSystemAdmin()):?><a class="btn btn-outline-danger btn-sm" href="<?=Url::to('admin/incident-config/delete?kind='.$kind.'&id='.(int)$item['id'])?>">Delete / replace</a><?php else:?><button class="btn btn-outline-danger btn-sm" name="action" value="delete" formnovalidate onclick="return confirm('Delete this <?=$singular?>? This is allowed only when no incidents use it.');">Delete</button><?php endif;?></div>
                    </form>
                </details>
            <?php endforeach; ?>
            <?php if (!$items): ?><div class="list-group-item text-secondary">No values configured.</div><?php endif; ?>
            </div>
            <div class="card-body border-top">
                <h2 class="h6">Add <?=$singular?></h2>
                <form method="post" action="<?=Url::to('admin/incident-config')?>">
                    <?=Csrf::field()?>
                    <input type="hidden" name="kind" value="<?=$kind?>">
                    <input type="hidden" name="action" value="create">
                    <input class="form-control form-control-sm mb-2" name="name" maxlength="<?=$kind === 'type' ? 120 : 80?>" placeholder="New <?=strtolower($singular)?> name" required>
                    <div class="row g-2 align-items-end mb-2"><div class="col"><label class="form-label small">Color</label><input class="form-control form-control-color" type="color" name="color" value="#0d6efd" required></div><?php if ($kind === 'priority'): ?><div class="col"><label class="form-label small">Level</label><input class="form-control form-control-sm" type="number" min="1" max="32767" name="level" placeholder="Next"></div><?php endif; ?></div>
                    <?php if ($kind === 'status'): ?><div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="new-status-closed" name="is_closed" value="1"><label class="form-check-label" for="new-status-closed">Closed state</label></div><?php endif; ?>
                    <button class="btn btn-outline-primary btn-sm">Add <?=$singular?></button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<div class="alert alert-info mt-4 mb-0"><strong>Delete / replace:</strong> Site Administrators can review linked records and select an active replacement before deleting an incorrect setting. Unused values can be deleted directly. Historical reporting snapshots are preserved.</div>
<?php if(isset(\App\Core\ModuleRegistry::available()['pager-audio'])&&\App\Core\Auth::can('pager_config.manage')):?>
<div class="card shadow-sm mt-4"><div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3"><div><h2 class="h5 mb-1">Pager MP3 intake rules</h2><p class="text-secondary mb-0">Configure filename-to-agency mappings, incident-generation behavior, correlation windows, and recurring pager tests.</p></div><a class="btn btn-outline-primary" href="<?=Url::to('admin/pager-rules')?>">Open Pager Rules</a></div></div>

<?php endif;?>
