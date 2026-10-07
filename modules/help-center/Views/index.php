<?php
use App\Core\Url;
use App\Core\View;
?>
<h1>Help &amp; How-To</h1>
<?php if (\App\Core\Auth::can('help-center.print')): ?>
<a class="btn btn-outline-primary mb-3" target="_blank" rel="noopener" href="<?=View::e(Url::to('help/report?'.http_build_query(['q'=>$query,'section'=>$section])))?>">Printable matching guides</a>
<?php endif; ?>
<p class="text-secondary">Running EMA Operations Hub <?=View::e(\App\Core\Migrations::APP_VERSION)?>. These system guides describe available workflows; follow your agency's approved procedures when using operational records.</p>
<nav class="d-flex flex-wrap gap-2 mb-4" aria-label="Help sections">
<?php foreach(['all'=>'All guides']+$sections as $key=>$label): ?><a class="btn <?=$section===$key?'btn-primary':'btn-outline-primary'?>" <?=$section===$key?'aria-current="page"':''?> href="<?=View::e(Url::to('help?section='.$key))?>"><?=View::e($label)?> <span class="badge text-bg-light"><?=(int)($key==='all'?array_sum($sectionCounts):$sectionCounts[$key])?></span></a><?php endforeach; ?>
</nav>
<form method="get" action="<?=Url::to('help')?>" class="mb-4">
    <input type="hidden" name="section" value="<?=View::e($section)?>">
    <label for="help-search" class="form-label">Search available guides</label>
    <div class="input-group">
        <input id="help-search" name="q" class="form-control" maxlength="200" value="<?=View::e($query)?>">
        <button class="btn btn-primary">Search</button>
        <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('help?section='.$section))?>">Clear</a>
    </div>
</form>
<p><strong><?=View::e($section==='all'?'All guides':$sections[$section])?></strong> · <?=count($guides)?> <?=count($guides)===1?'guide':'guides'?><?=$query!==''?' matching this search':' available'?><?php if($query!==''): ?> · Search: <strong><?=View::e($query)?></strong><?php endif; ?></p>
<?php if (!$guides): ?><div class="alert alert-info"><p class="mb-2">No guides in <?=View::e($section==='all'?'All guides':$sections[$section])?> match this search. Your other Help sections are still available.</p><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('help?section='.$section))?>">Show all guides in this section</a><?php foreach($sections as $otherKey=>$otherLabel):if($otherKey===$section||!$matchingCounts[$otherKey])continue; ?><a class="btn btn-sm btn-outline-primary" href="<?=View::e(Url::to('help?'.http_build_query(['section'=>$otherKey,'q'=>$query])))?>"><?=(int)$matchingCounts[$otherKey]?> matching guide<?=$matchingCounts[$otherKey]===1?'':'s'?> in <?=View::e($otherLabel)?></a><?php endforeach; ?></div></div><?php endif; ?>
<?php foreach($sections as $sectionKey=>$sectionLabel): $sectionGuides=array_values(array_filter($guides,static fn(array $guide):bool=>($guide['section']??'operations')===$sectionKey));if(!$sectionGuides)continue; ?>
<section class="mb-5" aria-labelledby="help-section-<?=View::e($sectionKey)?>">
<h2 class="h3 mb-3" id="help-section-<?=View::e($sectionKey)?>"><?=View::e($sectionLabel)?></h2>
<?php if($sectionKey==='integration'): ?><p class="text-secondary">Start with guide 1 and follow the numbered steps. Code examples are reference material for a developer; this Help page does not run or install them.</p><details class="mb-3"><summary>Jump to a step</summary><ol class="mt-2"><?php foreach($sectionGuides as $jumpIndex=>$jumpGuide): ?><li><a href="#integration-guide-<?=(int)$jumpIndex?>"><?=View::e($jumpGuide['title'])?></a></li><?php endforeach; ?></ol></details><?php endif; ?>
<div class="row g-3">
<?php foreach ($sectionGuides as $guideIndex=>$guide): ?>
    <div class="col-12 <?=$sectionKey==='integration'?'':'col-lg-6'?>">
        <article class="card h-100" <?=$sectionKey==='integration'?'id="integration-guide-'.(int)$guideIndex.'"':''?>>
            <div class="card-body">
                <h3 class="h5"><?=View::e($guide['title'])?></h3>
                <span class="badge text-bg-secondary mb-2"><?=View::e($sectionKey==='integration'?'Integration guide':'System guide')?></span>
                <ol>
                <?php foreach ($guide['steps'] as $step): ?>
                    <li class="mb-2"><?=View::e($step)?></li>
                <?php endforeach; ?>
                </ol>
                <?php View::renderModulePartial('help-center','guide-examples',compact('guide')); ?>
            </div>
        </article>
    </div>
<?php endforeach; ?>
</div>

</section>
<?php endforeach; ?>
