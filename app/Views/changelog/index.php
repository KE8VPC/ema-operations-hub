<?php use App\Core\View;$lines=static fn($value)=>array_values(array_filter(array_map('trim',preg_split('/\R/',(string)$value))));?>
<div class="text-center mx-auto mb-5" style="max-width:760px"><span class="badge text-bg-primary mb-3">Product progress</span><h1 class="display-5 fw-semibold">What’s new</h1><p class="lead text-secondary">Released improvements and features for EMA Operations Hub. Development and testing work remains private until it is approved for release.</p></div>
<div class="mx-auto" style="max-width:900px">
<?php foreach($releases as $release):?>
 <article class="card shadow-sm mb-4 <?=$release['is_pinned']?'border-primary':''?>">
  <div class="card-body p-4 p-md-5">
   <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mb-3"><div><span class="badge text-bg-success">Released</span><?php if($release['is_pinned']):?> <span class="badge text-bg-primary">Latest</span><?php endif;?><h2 class="h3 mt-2 mb-1"><?=View::e($release['title'])?></h2><div class="text-secondary">Version <?=View::e($release['version'])?></div></div><?php if($release['release_date']):?><time class="text-secondary" datetime="<?=View::e($release['release_date'])?>"><?=View::e(date('F j, Y',strtotime($release['release_date'])))?></time><?php endif;?></div>
   <?php if($release['summary']):?><p><?=nl2br(View::e($release['summary']))?></p><?php endif;?>
   <div class="row g-4">
   <?php foreach(['additions'=>'Added','improvements'=>'Improved','fixes'=>'Fixed','security_notes'=>'Security'] as $field=>$heading):?><?php $items=$lines($release[$field]);if($items):?><section class="col-md-6"><h3 class="h6 text-uppercase text-secondary"><?=View::e($heading)?></h3><ul class="mb-0"><?php foreach($items as $item):?><li><?=View::e($item)?></li><?php endforeach;?></ul></section><?php endif;?><?php endforeach;?>
   </div>
  </div>
 </article>
<?php endforeach;?>
<?php if(!$releases):?><div class="alert alert-light border text-center">No public release notes have been published yet.</div><?php endif;?>
</div>
