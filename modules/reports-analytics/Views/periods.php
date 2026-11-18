<?php use App\Core\View;use Modules\ReportsAnalytics\ReportPeriods;?>
<div class="d-flex flex-wrap gap-2 align-items-center mb-3 no-print" role="group" aria-label="Quick report periods">
 <span class="small text-secondary">Quick period:</span>
 <?php foreach(ReportPeriods::options() as $key=>$period):$selected=$report['filters']['start']===$period['start']&&$report['filters']['end']===$period['end'];?>
 <button type="submit" name="period" value="<?=$key?>" form="<?=View::e($reportFormId)?>" formnovalidate class="btn btn-sm <?=$selected?'btn-primary':'btn-outline-secondary'?>" aria-pressed="<?=$selected?'true':'false'?>" title="<?=View::e($period['start'].' through '.$period['end'])?>"><?=View::e($period['label'])?></button>
 <?php endforeach;?>
</div>
