<?php use App\Core\{Url,View};$print=$print??false;$label=static fn(?string $value):string=>$value===null||$value===''?'Not recorded':ucwords(str_replace('_',' ',$value));?>
<?php if(!$report['rows']):?><p>No accessible assessments match these filters.</p><?php else:?>
<div class="table-responsive print-table-flow"><table class="table table-sm align-middle damage-activity-table">
 <colgroup><col style="width:16%"><col style="width:18%"><col style="width:12%"><col style="width:14%"><col style="width:14%"><col style="width:14%"><col style="width:12%"></colgroup>
 <caption>Damage-assessment activity register · <?=count($report['rows'])?> records</caption>
 <thead><tr><th scope="col">Assessment</th><th scope="col">Incident</th><th scope="col">Current status</th><th scope="col">Type</th><th scope="col">Initial severity</th><th scope="col">Verified severity</th><th scope="col">Created</th></tr></thead>
 <tbody>
 <?php foreach($report['rows'] as $row):?>
 <tr>
  <td class="text-break"><?php if($print):?><?=View::e($row['assessment_uuid'])?><?php else:?><a href="<?=View::e(Url::to('damage-assessments/form?id='.(int)$row['id']))?>"><?=View::e($row['assessment_uuid'])?></a><?php endif;?></td>
  <td class="text-break"><?=View::e($row['incident_name'])?><div class="small text-secondary"><?=View::e($row['incident_number'])?> · <?=View::e($row['record_classification'])?></div></td>
  <td><?=View::e($label($row['status']))?></td><td class="text-break"><?=View::e($label($row['assessment_type']))?></td><td><?=View::e($label($row['severity']))?></td>
  <td><?=View::e($row['status']==='verified'?$label($row['current_verified_severity']):'Not verified')?></td><td><?=View::e(View::dateTime($row['created_at']))?></td>
 </tr>
 <?php endforeach;?>
 </tbody>
</table></div>
<?php endif;?>
