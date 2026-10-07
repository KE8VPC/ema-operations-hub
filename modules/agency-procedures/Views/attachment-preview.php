<?php
use App\Core\{Url,View};
$query='id='.(int)$attachment['id'].($managing?'&manage=1':'');
$fileUrl=Url::to('procedures/file?'.$query);
$backUrl=Url::to(($managing?'procedures/manage':'procedures/view').'?id='.(int)$document['id']);
$isPdf=$attachment['mime_type']==='application/pdf';
?>
<div class="d-flex flex-column flex-md-row justify-content-between gap-3 mb-3">
    <div style="min-width:0"><div class="text-secondary" style="overflow-wrap:anywhere"><?=View::e($document['title'])?></div><h1 class="h3" style="overflow-wrap:anywhere"><?=View::e($attachment['caption']?:$attachment['original_name'])?></h1><div class="small text-secondary" style="overflow-wrap:anywhere"><?=View::e($attachment['original_name'])?> · <?=number_format($attachment['size_bytes']/1048576,1)?> MB</div></div>
    <div class="d-flex flex-wrap align-self-start gap-2"><a class="btn btn-outline-secondary" href="<?=View::e($backUrl)?>">Back to document</a><a class="btn btn-primary" href="<?=View::e(Url::to('procedures/download?'.$query))?>">Download</a></div>
</div>
<?php if($managing): ?><div class="alert alert-info">You are viewing an attachment from the document management area. Readers receive attachments available to the approved revision.</div><?php endif; ?>
<?php if($isPdf): ?>
<p class="small text-secondary">If the PDF does not display on your device, <a href="<?=View::e($fileUrl)?>" target="_blank" rel="noopener">open the PDF in a new tab</a> or use Download.</p>
<div class="card shadow-sm overflow-hidden"><iframe src="<?=View::e($fileUrl)?>" title="<?=View::e('PDF preview: '.$attachment['original_name'])?>" style="display:block;width:100%;height:75vh;min-height:360px;border:0"></iframe></div>
<?php else: ?>
<div class="card shadow-sm"><div class="card-body text-center"><img src="<?=View::e($fileUrl)?>" alt="<?=View::e($attachment['caption']?:$attachment['original_name'])?>" style="max-width:100%;height:auto"><div class="mt-3"><a href="<?=View::e($fileUrl)?>" target="_blank" rel="noopener">Open full-size image</a></div></div></div>
<?php endif; ?>
