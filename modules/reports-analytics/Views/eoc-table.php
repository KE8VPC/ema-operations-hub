<?php use App\Core\{Url,View}; $print=$print??false;?>
<?php if(!$report['rows']):?><p>No accessible activations match these filters.</p><?php else:?>
<div class="table-responsive print-table-flow"><table class="table table-sm align-middle eoc-report-table">
 <colgroup><col style="width:26%"><col style="width:9%"><col style="width:12%"><col style="width:12%"><col style="width:15%"><col style="width:15%"><col style="width:11%"></colgroup>
 <caption>EOC activation register · <?=count($report['rows'])?> records</caption>
 <thead><tr><th scope="col">Activation</th><th scope="col">Level</th><th scope="col">Current status</th><th scope="col">Record class</th><th scope="col">Activated</th><th scope="col">Deactivated</th><th scope="col">Duration</th></tr></thead>
 <tbody><?php foreach($report['rows'] as $row):?><tr>
  <td class="text-break"><?php if($print):?><strong><?=View::e($row['name'])?></strong><?php else:?><a href="<?=View::e(Url::to('eoc/view?id='.(int)$row['id']))?>"><?=View::e($row['name'])?></a><?php endif;?><div class="small text-secondary"><?=View::e($row['activation_number'])?></div></td>
  <td class="text-break"><?=View::e($row['activation_level'])?></td><td><?=View::e($row['status'])?></td><td><?=View::e($row['record_classification'])?></td>
  <td><?=View::e(View::dateTime($row['activated_at']))?></td><td><?=View::e(View::dateTime($row['deactivated_at']))?></td>
  <td><?=$row['duration_seconds']===null?'Not available':number_format($row['duration_seconds']/60,1).' min'?></td>
 </tr><?php endforeach;?></tbody>
</table></div>
<?php endif;?>
