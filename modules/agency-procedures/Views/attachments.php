<?php
use App\Core\{Url,View};
use Modules\AgencyProcedures\DocumentFiles;
$manageQuery=!empty($managing)?'&manage=1':'';
?>
<?php foreach($files as $attachment): ?>
<div class="list-group-item">
    <div class="fw-semibold" style="overflow-wrap:anywhere"><?=View::e($attachment['caption']?:$attachment['original_name'])?></div>
    <div class="small text-secondary mb-2" style="overflow-wrap:anywhere"><?=View::e($attachment['original_name'])?> · <?=number_format($attachment['size_bytes']/1048576,1)?> MB</div>
    <div class="d-flex flex-wrap gap-2">
        <?php if(DocumentFiles::canPreview($attachment)): ?><a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('procedures/preview?id='.(int)$attachment['id'].$manageQuery))?>" aria-label="<?=View::e('View '.$attachment['original_name'])?>">View</a><?php endif; ?>
        <a class="btn btn-sm btn-outline-secondary" href="<?=View::e(Url::to('procedures/download?id='.(int)$attachment['id'].$manageQuery))?>" aria-label="<?=View::e('Download '.$attachment['original_name'])?>">Download</a>
    </div>
</div>
<?php endforeach; ?>
<?php if(!$files): ?><div class="list-group-item text-secondary">No attachments.</div><?php endif; ?>
