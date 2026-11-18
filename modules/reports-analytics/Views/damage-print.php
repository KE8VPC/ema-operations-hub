<?php use App\Core\{Config,Url,View};$f=$report['filters'];$branding=$report['branding'];?>
<style>.damage-activity-table{width:100%;table-layout:fixed}.damage-activity-table th,.damage-activity-table td{overflow-wrap:anywhere}@media print{.damage-activity-table{font-size:9pt}.damage-report-groups>section{width:50%;break-inside:avoid;page-break-inside:avoid}.damage-report-groups{break-inside:auto}}</style>
<header class="report-header avoid-break"><div class="d-flex align-items-start gap-3">
 <?php if(!empty($branding['logo_file'])):?><img class="report-agency-logo" src="<?=View::e(Url::to('organization-logo?id='.(int)$branding['id']))?>" alt="Agency logo"><?php endif;?>
 <div><div><?=View::e($branding['name']??Config::get('app.name'))?></div><?php if(!empty($branding['report_header_text'])):?><div><?=View::e($branding['report_header_text'])?></div><?php endif;?>
 <h1 class="h2">Damage-Assessment Activity Report</h1><p>Assessments created <?=View::e(View::dateTime($f['start'],false))?> through <?=View::e(View::dateTime($f['end'],false))?> · <?=View::e($report['timezone'])?><br>Generated <?=View::e(View::dateTime(date('Y-m-d H:i:s')))?></p></div>
</div></header>
<p><strong>Filters:</strong> Current status <?=View::e($f['status']?:'All')?> · Assessment type <?=View::e($f['assessment_type']?:'All')?> · Incident classification <?=View::e($f['classification']?:'All')?></p>
<p class="small">Dates use server-created records. State is current rather than historical. All classifications and drafts are included unless filtered. Only currently Verified records contribute to verified-severity counts; missing values are not inferred from initial severity. Addresses, coordinates, photos, people counts and private notes are excluded.</p>
<?php $print=true;View::renderModulePartial('reports-analytics','damage-summary',compact('report','print'));?>
<h2 class="h5 mt-3">Assessment register</h2>
<?php View::renderModulePartial('reports-analytics','damage-table',compact('report','print'));?>
