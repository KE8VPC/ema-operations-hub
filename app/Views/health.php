<?php
use App\Core\Auth;
use App\Core\Url;
use App\Core\View;

$serverChecks=['PHP version','PDO MySQL','OpenSSL','Sodium for 2FA','Fileinfo','Server EXIF verification','Document/photo application limit','MP4 application limit','Effective PHP request limit','Storage writable','Uploads writable'];
$checkColumns=[array_values(array_filter($checks,static fn($row)=>!in_array($row[0],$serverChecks,true))),array_values(array_filter($checks,static fn($row)=>in_array($row[0],$serverChecks,true)))];
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3 mb-4">
    <div><h1 class="h2">System health</h1><p class="text-secondary mb-0">Deployment, connectivity, security, module, and theme checks for this installation.</p></div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-primary" href="<?=Url::to('account/security')?>">My account security</a>
        <?php if (Auth::can('scheduler.manage')): ?><a class="btn btn-outline-primary" href="<?=Url::to('admin/scheduled-jobs')?>">Scheduled jobs</a><?php endif; ?>
        <?php if (Auth::isSystemAdmin()): ?><a class="btn btn-outline-primary" href="<?=Url::to('admin/updates')?>">System updates</a><?php endif; ?>
        <?php if (Auth::isSystemAdmin()): ?><a class="btn btn-outline-primary" href="<?=Url::to('admin/backups')?>">Data backups</a><?php endif; ?>
        <?php if (Auth::can('modules.manage')): ?><a class="btn btn-primary" href="<?=Url::to('admin/modules')?>">Manage modules</a><?php endif; ?>
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($checkColumns as $columnIndex => $column): ?>
    <div class="col-12 col-xl-6">
        <div class="card shadow-sm h-100">
            <div class="card-header fw-semibold"><?=$columnIndex === 0 ? 'Application and database' : 'Server and storage'?></div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0 system-health-table">
                    <thead><tr><th>Check</th><th>Value</th><th class="text-end">Status</th></tr></thead>
                    <tbody><?php foreach ($column as [$name, $value, $ok]): ?><tr><td><?=View::e($name)?></td><td><code><?=View::e($value)?></code></td><td class="text-end"><span class="badge text-bg-<?=$ok ? 'success' : 'danger'?>"><?=$ok ? 'Pass' : 'Check'?></span></td></tr><?php endforeach; ?></tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header fw-semibold">Module health</div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Extension</th><th>Version</th><th>State</th><th>Compatibility</th><th>Database</th><th>Health</th></tr></thead>
            <tbody>
            <?php foreach ($modules as $module): ?><tr><td><?=View::e($module['name'])?><br><code><?=View::e($module['id'])?></code></td><td><?=View::e($module['version'])?></td><td><?=$module['enabled'] ? 'Enabled' : 'Disabled'?></td><td><?=$module['compatible'] && $module['dependencies_ok'] ? 'Pass' : 'Check'?></td><td><?=$module['pending_count'] < 0 ? 'Error' : $module['pending_count'].' pending'?></td><td><?=View::e(ucfirst($module['health']['status']).' · '.$module['health']['message'])?><?php if ($module['enabled'] && $module['last_error']): ?><br><?=View::e($module['last_error'])?><?php endif; ?></td></tr><?php endforeach; ?>
            <?php if (!$modules): ?><tr><td colspan="6" class="text-secondary">No module manifests detected.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="alert alert-light border"><strong>Active theme:</strong> <?=View::e($theme['name'])?> · <?=View::e($theme['version'])?><?php if (!empty($theme['error'])): ?> · <?=View::e($theme['error'])?><?php endif; ?></div>
<p class="text-secondary small mt-3">Detailed diagnostics are limited to users with the <code>health.view</code> permission.</p>

<details class="card card-body mb-4"><summary>Time synchronization details</summary><dl class="mt-3 mb-0"><?php foreach($clockDetails as [$label,$value,$ok]):?><dt><?=View::e($label)?></dt><dd><?=View::e($value)?> - <?=$ok?'Pass':'Check'?></dd><?php endforeach;?></dl></details>

<?php if(Auth::isSystemAdmin()):?>
<details class="card card-body mb-4"><summary>Database storage details<?php if($databaseFootprint):?> - <?=number_format($databaseFootprint['total']/1048576,2)?> MiB<?php endif;?></summary>
<p class="small text-secondary mt-3">Read-only estimates for this installation. Data and indexes can include allocated space; row counts are estimates, especially for InnoDB. These figures do not prove that a table contains unnecessary data. A downloaded SQL backup can have a different size.</p>
<?php if($databaseFootprintUnavailable):?><p>Database storage details could not be read. Review the protected application log.</p>
<?php elseif($databaseFootprint):?>
<p><?=count($databaseFootprint['tables'])?> tables · Data: <?=number_format($databaseFootprint['data']/1048576,2)?> MiB · Indexes: <?=number_format($databaseFootprint['indexes']/1048576,2)?> MiB</p>
<div class="table-responsive"><table class="table table-sm align-middle"><thead><tr><th>Table</th><th>Estimated rows</th><th>Data (MiB)</th><th>Indexes (MiB)</th><th>Total (MiB)</th></tr></thead><tbody>
<?php foreach($databaseFootprint['tables'] as $row):?><tr><td><?=View::e($row['name'])?></td><td><?=$row['rows']===null?'Unavailable':number_format($row['rows'])?></td><td><?=number_format($row['data']/1048576,2)?></td><td><?=number_format($row['indexes']/1048576,2)?></td><td><?=number_format($row['total']/1048576,2)?></td></tr><?php endforeach;?>
</tbody></table></div><p class="small text-secondary mb-0">Largest tables appear first. No records are deleted or tables rebuilt by this check.</p>
<?php endif;?></details>
<?php endif;?>
