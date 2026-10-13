<?php
use App\Core\{Auth,Csrf,ModuleRegistry,Url,UtilityEvidence,View};
$utilityCopies=UtilityEvidence::forTarget($weatherTargetType,(int)$weatherTargetId);
if($utilityCopies):?><section class="report-evidence mt-4"><h2 class="h4">Utility outage evidence</h2><?php foreach($utilityCopies as $utilityCopy){UtilityEvidence::render([$utilityCopy]);if(!empty($weatherCanAttach)&&isset(ModuleRegistry::available()['utility-outages'])&&Auth::can('utility_outages.manage')):?>
<form class="no-print mb-3" method="post" action="<?=Url::to('utility-outages/snapshots/detach')?>"><?=Csrf::field()?><input type="hidden" name="snapshot_id" value="<?=(int)$utilityCopy['id']?>"><input type="hidden" name="target_type" value="<?=View::e($weatherTargetType)?>"><input type="hidden" name="target_id" value="<?=(int)$weatherTargetId?>"><button class="btn btn-sm btn-outline-danger">Remove from this record</button></form>
<?php endif;}?></section><?php endif;?>
