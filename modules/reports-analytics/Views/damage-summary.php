<?php use App\Core\View;$s=$report['summary'];$print=$print??false;?>
<?php if($print):?>
<p><strong>Assessments:</strong> <?=$s['total']?> · Verified <?=$s['verified']?> · Submitted <?=$s['submitted']?> · Needs correction <?=$s['needs_correction']?></p>
<?php else:?>
<div class="row g-3 mb-3 damage-summary-cards">
 <?php foreach(['total'=>'Assessments','verified'=>'Verified','submitted'=>'Submitted','needs_correction'=>'Needs correction'] as $key=>$label):?>
 <div class="col-6 col-lg-3">
  <div class="card h-100"><div class="card-body"><div class="text-secondary"><?=$label?></div><div class="h3 mb-0"><?=$s[$key]?></div></div></div>
 </div>
 <?php endforeach;?>
</div>
<?php endif;?>
<?php if($s['verified_without_severity']):?><p class="small"><?=$s['verified_without_severity']?> Verified record(s) have no recorded verified severity. Initial severity is not substituted.</p><?php endif;?>
<div class="row g-3 damage-report-groups">
 <?php foreach(['status'=>'Current workflow status','type'=>'Assessment type','initial_severity'=>'Initial severity','verified_severity'=>'Locally verified severity'] as $key=>$title):?>
 <section class="col-md-6 col-xl-3"><h2 class="h6"><?=$title?></h2>
  <?php if(!$report['groups'][$key]):?><p class="small text-secondary">No records in this group.</p><?php else:?>
  <table class="table table-sm"><thead><tr><th scope="col">Value</th><th scope="col" class="text-end">Count</th></tr></thead><tbody>
   <?php foreach($report['groups'][$key] as $label=>$count):?><tr><td class="text-break"><?=View::e(ucwords(str_replace('_',' ',$label)))?></td><td class="text-end"><?=$count?></td></tr><?php endforeach;?>
  </tbody></table>
  <?php endif;?>
 </section>
 <?php endforeach;?>
</div>
