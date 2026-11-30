<?php use App\Core\View;use Modules\ReportsAnalytics\ReportPeriods;?>
<div class="d-flex flex-wrap gap-2 align-items-center mb-3 no-print" role="group" aria-label="Quick report periods">
 <span class="small text-secondary">Quick period:</span>
 <?php foreach(ReportPeriods::options() as $key=>$period):$selected=$report['filters']['start']===$period['start']&&$report['filters']['end']===$period['end'];?>
 <button type="submit" name="period" value="<?=$key?>" form="<?=View::e($reportFormId)?>" formnovalidate class="btn btn-sm <?=$selected?'btn-primary':'btn-outline-secondary'?>" aria-pressed="<?=$selected?'true':'false'?>" title="<?=View::e($period['start'].' through '.$period['end'])?>"><?=View::e($period['label'])?></button>
 <?php endforeach;?>
</div>
<div class="mb-3 no-print" data-report-link>
 <button type="button" class="btn btn-sm btn-outline-secondary" data-copy-report-link>Copy report link</button>
 <span class="small text-secondary ms-2" role="status" data-report-link-status></span>
 <div class="mt-2" data-report-link-fallback hidden>
  <label class="form-label small" for="report-link-value">Copy this link. Sign-in and report permissions are still required.</label>
  <input class="form-control" id="report-link-value" type="url" readonly>
 </div>
</div>
<script src="<?=View::e(\App\Core\Url::to('public/assets/report-link.js'))?>" defer></script>
