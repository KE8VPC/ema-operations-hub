<?php
use App\Core\{Auth,Url,View};
use Modules\ReportsAnalytics\EocActivationReport;
$f=$report['filters'];$s=$report['summary'];$query=http_build_query($f,'','&',PHP_QUERY_RFC3986);
?>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
 <div><h1 class="h2 mb-1">EOC activation report</h1><p class="text-secondary mb-0">Activations started <?=View::e(View::dateTime($f['start'],false))?> through <?=View::e(View::dateTime($f['end'],false))?> · <?=View::e($report['timezone'])?></p></div>
 <div class="d-flex flex-wrap align-items-start gap-2">
  <a class="btn btn-outline-secondary" href="<?=Url::to('reports')?>">Reports</a>
  <?php if(Auth::can('reports.print')):?><a class="btn btn-outline-primary" target="_blank" rel="noopener" href="<?=View::e(Url::to('reports/eoc/print?'.$query))?>">Printable report</a><?php endif;?>
  <?php if(Auth::can('reports.export')):?><a class="btn btn-outline-primary" href="<?=View::e(Url::to('reports/eoc/export?'.$query))?>">Export CSV</a><?php endif;?>
 </div>
</div>
<form id="eoc-report-filters" method="get" action="<?=Url::to('reports/eoc')?>" class="row g-3 mb-4">
 <div class="col-sm-6 col-lg-2"><label class="form-label" for="eoc-start">Start date</label><input type="date" id="eoc-start" name="start" value="<?=View::e($f['start'])?>" class="form-control" required></div>
 <div class="col-sm-6 col-lg-2"><label class="form-label" for="eoc-end">End date</label><input type="date" id="eoc-end" name="end" value="<?=View::e($f['end'])?>" class="form-control" required></div>
 <div class="col-sm-6 col-lg-3"><label class="form-label" for="eoc-status">Current status</label><select id="eoc-status" name="status" class="form-select"><option value="">All statuses</option><?php foreach(EocActivationReport::STATUSES as $status):?><option value="<?=View::e($status)?>" <?=$f['status']===$status?'selected':''?>><?=View::e($status)?></option><?php endforeach;?></select></div>
 <div class="col-sm-6 col-lg-3"><label class="form-label" for="eoc-classification">Classification</label><select id="eoc-classification" name="classification" class="form-select"><option value="">All classifications</option><?php foreach(EocActivationReport::CLASSIFICATIONS as $classification):?><option value="<?=View::e($classification)?>" <?=$f['classification']===$classification?'selected':''?>><?=View::e($classification)?></option><?php endforeach;?></select></div>
 <div class="col-lg-2 d-flex align-items-end gap-2"><button class="btn btn-primary">Run report</button><a class="btn btn-outline-secondary" href="<?=Url::to('reports/eoc')?>">Reset</a></div>
</form>
<?php $reportFormId='eoc-report-filters';View::renderModulePartial('reports-analytics','periods',compact('report','reportFormId'));?>
<p class="small text-secondary">Includes all classifications unless filtered. Status is current, not historical as of the selected end date. The date filter uses the activation start, so earlier activations still in progress are outside this report.</p>
<div class="row g-3 mb-3"><?php foreach(['total'=>'Activations','active'=>'Active','monitoring'=>'Monitoring','deactivated'=>'Deactivated'] as $key=>$label):?><div class="col-6 col-lg-3"><div class="card h-100"><div class="card-body"><div class="text-secondary"><?=$label?></div><div class="h3 mb-0"><?=$s[$key]?></div></div></div></div><?php endforeach;?></div>
<?php if($s['other_status']):?><p class="alert alert-warning"><?=$s['other_status']?> activation(s) have an unrecognized recorded status and remain included in the total.</p><?php endif;?>
<p><strong>Recorded duration, deactivated activations:</strong> <?=$s['duration_average']===null?'Not available':number_format($s['duration_average']/60,1).' min average'?> · Valid sample <?=$s['duration_sample']?> · Missing or invalid <?=$s['duration_excluded']?>.</p>
<?php View::renderModulePartial('reports-analytics','eoc-table',compact('report'));?>
<p class="small text-secondary">Duration uses the recorded activation/deactivation times in the installation timezone. Active and monitoring durations are not estimated. No staffing, private log entries or public-status publication is included.</p>
