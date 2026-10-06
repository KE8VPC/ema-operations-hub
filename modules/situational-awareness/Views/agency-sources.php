<?php
use App\Core\{Csrf,Url,View};
$sourceTypes=$tile['tile_type']==='rss_feed'?['rss'=>'RSS or Atom feed']:['image'=>'Remote image / camera snapshot','video'=>'Camera video / browser-playable stream','iframe'=>'Embedded website / radar / map / camera player','link'=>'Website link'];
$editSources=$tile['sources'];$editSources[]=['id'=>0,'label'=>'','source_type'=>array_key_first($sourceTypes),'source_url'=>'','attribution'=>'','sort_order'=>count($tile['sources'])+1];
?>
<div class="mt-3 border-top pt-3">
<p class="small text-secondary">Add a public HTTPS source. Use a provider embed URL for maps, radar or camera players. Video must be playable by the browser; RTSP feeds need a provider web player. If embedding is blocked, viewers can open the source separately. Do not include passwords or private tokens in URLs. Site-approved domain rules apply.</p>
<?php foreach($editSources as $source): ?>
<form class="row g-2 border rounded p-3 mb-2" method="post" action="<?=Url::to('agency-admin/dashboards/source')?>">
<?=Csrf::field()?>
<input type="hidden" name="tile_id" value="<?=(int)$tile['id']?>"><input type="hidden" name="id" value="<?=(int)$source['id']?>">
<div class="col-md-4"><label class="form-label">Source type</label><select class="form-select" name="source_type"><?php foreach($sourceTypes as $key=>$label):?><option value="<?=View::e($key)?>" <?=$source['source_type']===$key?'selected':''?>><?=View::e($label)?></option><?php endforeach;?></select></div>
<div class="col-md-4"><label class="form-label">Name</label><input class="form-control" name="label" maxlength="190" value="<?=View::e($source['label'])?>"></div>
<div class="col-md-4"><label class="form-label">Order</label><input class="form-control" type="number" name="sort_order" min="1" max="999" value="<?=(int)$source['sort_order']?>"></div>
<div class="col-12"><label class="form-label">Source URL</label><input class="form-control" type="url" name="source_url" maxlength="1000" required placeholder="https://provider.example/source" value="<?=View::e($source['source_url'])?>"></div>
<div class="col-md-8"><label class="form-label">Credit / attribution</label><input class="form-control" name="attribution" maxlength="500" value="<?=View::e($source['attribution'])?>"></div>
<div class="col-md-4 d-flex align-items-end"><button class="btn btn-primary"><?=$source['id']?'Save source':'Add source'?></button></div>
</form>
<?php if($source['id']):?><div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
<a class="btn btn-sm btn-outline-secondary" href="<?=View::e($source['source_url'])?>" target="_blank" rel="noopener noreferrer">Preview / open source</a>
<form method="post" action="<?=Url::to('agency-admin/dashboards/source/test')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$source['id']?>"><button class="btn btn-sm btn-outline-primary">Check availability</button></form>
<form method="post" action="<?=Url::to('agency-admin/dashboards/source/delete')?>"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$source['id']?>"><button class="btn btn-sm btn-outline-danger">Remove source</button></form>
<span class="small text-secondary"><?=View::e($source['check_message']??'Availability not checked yet.')?></span>
</div><?php endif;?>
<?php endforeach;?>
<a class="btn btn-outline-primary mb-2" href="<?=Url::to('situational-awareness?dashboard='.(int)$dashboard['id'])?>">Preview dashboard</a>
</div>
