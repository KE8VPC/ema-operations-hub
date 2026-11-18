<?php use App\Core\{Auth,Url,View};use Modules\ReportsAnalytics\DamageActivityReport;
$f=$report['filters'];$query=http_build_query($f,'','&',PHP_QUERY_RFC3986);?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
 <div><h1 class="h2 mb-1">Damage-assessment activity</h1><p class="text-secondary mb-0">Assessments created <?=View::e(View::dateTime($f['start'],false))?> through <?=View::e(View::dateTime($f['end'],false))?> · <?=View::e($report['timezone'])?></p></div>
 <div class="d-flex flex-wrap gap-2 align-items-start">
  <a class="btn btn-outline-secondary" href="<?=Url::to('reports')?>">Reports</a>
  <?php if(Auth::can('reports.print')&&Auth::can('damage_assessment.print')):?><a class="btn btn-outline-primary" target="_blank" rel="noopener" href="<?=View::e(Url::to('reports/damage/print?'.$query))?>">Printable report</a><?php endif;?>
  <?php if(Auth::can('reports.export')&&Auth::can('damage_assessment.export')):?><a class="btn btn-outline-primary" href="<?=View::e(Url::to('reports/damage/export?'.$query))?>">Export CSV</a><?php endif;?>
 </div>
</div>
<form id="damage-report-filters" method="get" action="<?=Url::to('reports/damage')?>" class="row g-3 mb-3">
 <div class="col-sm-6 col-lg-2"><label class="form-label" for="damage-start">Start date</label><input id="damage-start" name="start" type="date" class="form-control" value="<?=View::e($f['start'])?>" required></div>
 <div class="col-sm-6 col-lg-2"><label class="form-label" for="damage-end">End date</label><input id="damage-end" name="end" type="date" class="form-control" value="<?=View::e($f['end'])?>" required></div>
 <?php foreach(['status'=>['Current status',DamageActivityReport::STATUSES],'assessment_type'=>['Assessment type',DamageActivityReport::TYPES],'classification'=>['Incident classification',DamageActivityReport::CLASSIFICATIONS]] as $key=>[$label,$values]):?>
 <div class="col-sm-6 col-lg-2">
  <label class="form-label" for="damage-<?=$key?>"><?=$label?></label>
  <select id="damage-<?=$key?>" name="<?=$key?>" class="form-select"><option value="">All</option><?php foreach($values as $value):?><option value="<?=View::e($value)?>" <?=$f[$key]===$value?'selected':''?>><?=View::e(ucwords(str_replace('_',' ',$value)))?></option><?php endforeach;?></select>
 </div>
 <?php endforeach;?>
 <div class="col-lg-2 d-flex gap-2 align-items-end"><button class="btn btn-primary">Run report</button><a class="btn btn-outline-secondary" href="<?=Url::to('reports/damage')?>">Reset</a></div>
</form>
<?php $reportFormId='damage-report-filters';View::renderModulePartial('reports-analytics','periods',compact('report','reportFormId'));?>
<p class="small text-secondary">Dates use the server-created assessment record, not the device observation time. Counts describe current workflow state, not historical state at the end date. Drafts and all incident classifications are included unless filtered.</p>
<?php View::renderModulePartial('reports-analytics','damage-summary',compact('report'));?>
<h2 class="h5 mt-4">Assessment register</h2>
<?php View::renderModulePartial('reports-analytics','damage-table',compact('report'));?>
<p class="small text-secondary">Initial and locally verified severity are separate. Only records currently marked Verified contribute to verified-severity counts. Addresses, coordinates, photos, people counts and private notes are outside this report.</p>
