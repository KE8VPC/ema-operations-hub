<?php use App\Core\{Config,Url,View};$f=$report['filters'];$s=$report['summary'];$branding=$report['branding'];?>
<style>.eoc-report-table{width:100%;table-layout:fixed}.eoc-report-table th,.eoc-report-table td{overflow-wrap:anywhere}@media print{.eoc-report-table{font-size:9pt}}</style>
<header class="report-header avoid-break"><div class="d-flex align-items-start gap-3">
 <?php if(!empty($branding['logo_file'])):?><img class="report-agency-logo" src="<?=View::e(Url::to('organization-logo?id='.(int)$branding['id']))?>" alt="Agency logo"><?php endif;?>
 <div><div><?=View::e($branding['name']??Config::get('app.name'))?></div><?php if(!empty($branding['report_header_text'])):?><div><?=View::e($branding['report_header_text'])?></div><?php endif;?>
 <h1 class="h2">EOC Activation Report</h1><p>Activations started <?=View::e(View::dateTime($f['start'],false))?> through <?=View::e(View::dateTime($f['end'],false))?> · <?=View::e($report['timezone'])?><br>Generated <?=View::e(View::dateTime(date('Y-m-d H:i:s')))?></p></div>
</div></header>
<p><strong>Filters:</strong> Current status <?=View::e($f['status']?:'All')?> · Classification <?=View::e($f['classification']?:'All')?></p>
<p><strong>Activations:</strong> <?=$s['total']?> · <strong>Active:</strong> <?=$s['active']?> · <strong>Monitoring:</strong> <?=$s['monitoring']?> · <strong>Deactivated:</strong> <?=$s['deactivated']?><?php if($s['other_status']):?> · Other recorded status <?=$s['other_status']?><?php endif;?></p>
<p><strong>Recorded duration, deactivated activations:</strong> <?=$s['duration_average']===null?'Not available':number_format($s['duration_average']/60,1).' min average'?> · Valid sample <?=$s['duration_sample']?> · Missing or invalid <?=$s['duration_excluded']?>.</p>
<p class="small">Status is current, not historical as of the selected end date. Earlier activations still in progress are outside this start-date filter. Active durations are not estimated; missing or invalid deactivation times are excluded from the average. This register excludes staffing and private log entries.</p>
<?php $print=true;View::renderModulePartial('reports-analytics','eoc-table',compact('report','print'));?>
<?php if(!empty($branding['report_footer_text'])):?><footer class="border-top mt-4 pt-2 small"><?=View::e($branding['report_footer_text'])?></footer><?php endif;?>
