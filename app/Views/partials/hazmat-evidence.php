<?php
use App\Core\{Csrf,HazmatEvidence,ModuleRegistry,Url,View};
$hazmatCopies=HazmatEvidence::forTarget($hazmatTargetType,(int)$hazmatTargetId,$hazmatTargetType==='sitrep'?($report??null):null);
$hazmatManage=isset(ModuleRegistry::available()['hazmat'])&&HazmatEvidence::canAttach($hazmatTargetType,(int)$hazmatTargetId);
?>
<?php if($hazmatCopies):?><section class="mt-4"><h2 class="h4">Fixed HazMat references</h2>
<?php foreach($hazmatCopies as $hazmatCopy):?><article class="card mb-3"><div class="card-body"><h3 class="h5"><?=View::e($hazmatCopy['data']['reference']['record']['fields']['name'])?></h3><p class="small">CAS/category <?=View::e($hazmatCopy['data']['reference']['record']['fields']['identifier'])?> · <?=View::e($hazmatCopy['data']['reference']['source']['edition'])?> · Captured <?=View::e($hazmatCopy['data']['captured_at_utc'])?> UTC</p>
<?php if($hazmatCopy['data']['context']!==''):?><p><?=nl2br(View::e($hazmatCopy['data']['context']))?></p><?php endif;?>
<details><summary>View saved values, provenance and code notes</summary><?php HazmatEvidence::render([$hazmatCopy]);?></details>
<?php if($hazmatManage):?><form method="post" class="mt-3" action="<?=Url::to('hazmat/attachments/detach')?>"><?=Csrf::field()?><input type="hidden" name="target_type" value="<?=View::e($hazmatTargetType)?>"><input type="hidden" name="target_id" value="<?=(int)$hazmatTargetId?>"><input type="hidden" name="copy_id" value="<?=(int)$hazmatCopy['id']?>"><button class="btn btn-sm btn-outline-danger">Remove from current record</button></form><?php endif;?></div></article><?php endforeach;?></section><?php endif;?>
<?php if($hazmatManage):?><p><a class="btn btn-outline-primary" href="<?=View::e(Url::to('hazmat/attachments?target_type='.$hazmatTargetType.'&target_id='.(int)$hazmatTargetId))?>">Attach local HazMat reference</a></p><?php endif;?>
