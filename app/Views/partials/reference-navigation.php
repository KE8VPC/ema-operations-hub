<?php
use App\Core\{Url,View};
$hazmatItems=array_values(array_filter($resourceNavigation,static fn($item)=>$item['module_id']==='hazmat'));
?>
<?php if($hazmatItems):?><li class="nav-item"><a class="nav-link <?=$pathActive(['/hazmat','/erg','/safety-references'])?'active':''?>" href="<?=Url::to('hazmat')?>">HazMat</a></li>
<?php else:?><?php foreach($resourceNavigation as $reference):?><li class="nav-item"><a class="nav-link <?=$pathActive(['/'.trim($reference['url'],'/')])?'active':''?>" href="<?=View::e(Url::to($reference['url']))?>"><?=View::e($reference['module_id']==='safety-references'?'NIOSH':$reference['label'])?></a></li><?php endforeach;?><?php endif;?>
<?php if($documentNavigation):?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=$pathActive(['/procedures'])?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Document Library</a><ul class="dropdown-menu">
<?php foreach(['procedures'=>'All documents','procedures/agreements'=>'MOUs and agreements','procedures?type=form'=>'Forms and templates','procedures?type=plan'=>'Plans','procedures?type=policy'=>'Policies','procedures?type=procedure'=>'Procedures / SOPs','procedures?type=checklist'=>'Checklists'] as $documentPath=>$documentLabel):?><li><a class="dropdown-item" href="<?=View::e(Url::to($documentPath))?>"><?=View::e($documentLabel)?></a></li><?php endforeach;?>
</ul></li><?php endif;?>
