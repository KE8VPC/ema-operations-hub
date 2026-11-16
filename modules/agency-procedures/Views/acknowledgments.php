<?php
use App\Core\{Url, View};
$id = (int)$document['id'];
$reportUrl = 'admin/document-library/acknowledgments?id=' . $id;
?>
<div class="d-flex flex-wrap align-items-start justify-content-between gap-3 mb-3">
    <div class="text-break">
        <h1 class="h2 mb-1">Document acknowledgments</h1>
        <p class="mb-0"><?=View::e($document['title'])?> · Revision <?=(int)$document['revision']?></p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('procedures/view?id='.$id))?>">Read revision</a>
        <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('admin/document-library?id='.$id))?>">Manage document</a>
    </div>
</div>
<div class="d-flex flex-wrap gap-2 mb-2">
    <span class="badge text-bg-success"><?=$report['acknowledged']?> acknowledged</span>
    <span class="badge text-bg-secondary"><?=$report['pending']?> pending</span>
</div>
<p class="text-secondary small">Pending readers are active agency users who currently have permission to read and acknowledge this revision.</p>
<?php if (!$report['rows']): ?>
    <p>No acknowledgments or eligible readers for this revision.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead><tr><th scope="col">Reader</th><th scope="col">Status</th><th scope="col">Acknowledged at</th></tr></thead>
            <tbody>
            <?php foreach ($report['rows'] as $reader): ?>
                <tr>
                    <th scope="row" class="text-break"><?=View::e($reader['name'])?></th>
                    <td><?=$reader['acknowledged_at'] ? 'Acknowledged' : 'Pending'?></td>
                    <td><?=$reader['acknowledged_at'] ? View::e(View::dateTime($reader['acknowledged_at'])) : '—'?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if ($report['pages'] > 1): ?>
        <nav class="d-flex flex-wrap align-items-center gap-2" aria-label="Acknowledgment pages">
            <span>Page <?=$report['page']?> of <?=$report['pages']?></span>
            <?php foreach (['Previous'=>$report['page']-1, 'Next'=>$report['page']+1] as $label=>$page): ?>
                <?php if ($page >= 1 && $page <= $report['pages']): ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to($reportUrl.'&page='.$page))?>"><?=$label?></a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
