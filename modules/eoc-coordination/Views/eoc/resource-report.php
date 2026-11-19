<?php use App\Core\{Url, View}; ?>
<link rel="stylesheet" href="<?=View::e(Url::to('public/assets/eoc-resource-report.css'))?>?v=1">
<div class="no-print mb-3">
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('eoc/view?id='.(int)$activation['id'].'#resource-status'))?>">Back to activation</a>
        <button class="btn btn-primary" onclick="window.print()">Print resource requests</button>
    </div>
    <form method="get" action="<?=View::e(Url::to('eoc/resource-report'))?>" class="row g-2 align-items-end">
        <input type="hidden" name="id" value="<?=(int)$activation['id']?>">
        <div class="col-md-5"><label for="resource-report-period" class="form-label">Operational period</label>
            <select name="period" id="resource-report-period" class="form-select">
                <option value="">All operational periods</option>
                <option value="0" <?=$period==='0'?'selected':''?>>Activation-wide requests</option>
                <?php foreach ($periods as $row): ?><option value="<?=(int)$row['id']?>" <?=$period!==''&&(int)$period===(int)$row['id']?'selected':''?>>Period <?=(int)$row['period_number']?> · <?=View::e(View::dateTime($row['start_at']))?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-5"><label for="resource-report-status" class="form-label">Status</label>
            <select name="status" id="resource-report-status" class="form-select"><option value="">All statuses</option>
                <?php foreach ($statuses as $value=>$label): ?><option value="<?=View::e($value)?>" <?=$status===$value?'selected':''?>><?=View::e($label)?></option><?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-outline-primary" type="submit">Apply filters</button></div>
    </form>
</div>
<header class="report-header mb-3">
    <?php if (!empty($activation['organization_logo_file'])): ?><img class="report-agency-logo" src="<?=View::e(Url::to('organization-logo?id='.(int)$activation['organization_id']))?>" alt="<?=View::e($activation['organization_name'])?> logo"><?php endif; ?>
    <div><?=View::e($activation['organization_name'])?></div>
    <h1 class="h2">EOC resource requests</h1>
    <div><strong><?=View::e($activation['activation_number'])?></strong> · <?=View::e($activation['name'])?></div>
    <div><?=View::e($activation['record_classification']??'Operational')?> · <?=View::e($activation['status'])?><?php if (!empty($activation['voided_at'])): ?> · Voided activation<?php endif; ?></div>
    <div><?=View::e($periodLabel)?> · <?=View::e($status===''?'All statuses':$statuses[$status])?></div>
</header>
<p>Current recorded status at report generation; this is not an order or confirmation of availability. Times use <?=View::e(date_default_timezone_get())?>.</p>
<p><strong><?=count($requests)?> viewable requests</strong><?php foreach ($counts as $key=>$count): ?><?php if ($count): ?> · <?=View::e($statuses[$key])?>: <?=$count?><?php endif; ?><?php endforeach; ?></p>
<?php if (!$requests): ?><p>No viewable resource requests match these filters.</p><?php endif; ?>
<?php foreach ($requests as $item): ?>
<section class="eoc-resource-report-entry border-top pt-3 mt-3">
    <div class="eoc-resource-report-heading">
        <h2 class="h5">Request <?=(int)$item['request_number']?> · <?=View::e($item['resource_name'])?></h2>
        <p><strong><?=View::e($statuses[$item['status']]??$item['status'])?></strong> · <?=View::e(ucfirst($item['priority']))?> priority<?php if ($item['sensitivity']==='restricted'): ?> · <strong>Restricted</strong><?php endif; ?></p>
    </div>
    <dl class="eoc-resource-report-facts">
        <dt>Quantity / unit</dt><dd><?=View::e($item['quantity'])?> <?=View::e($item['quantity_unit']?:'(unit not recorded)')?></dd>
        <dt>Operational period</dt><dd><?=$item['period_number']!==null?'Period '.(int)$item['period_number']:($item['operational_period_id']===null?'Activation-wide':'Period unavailable')?></dd>
        <dt>Requested by</dt><dd><?=View::e($item['requested_by']?:'Not recorded')?> · <?=View::e($item['requesting_organization_name'])?></dd>
        <dt>Assigned resource / supplier</dt><dd><?=View::e($item['assigned_resource']?:'Not recorded')?><?php if ($item['supplying_organization_name']): ?> · <?=View::e($item['supplying_organization_name'])?><?php endif; ?></dd>
        <dt>Needed by</dt><dd><?=View::e($item['needed_at']?View::dateTime($item['needed_at']):'Not recorded')?></dd>
        <dt>Fulfilled at</dt><dd><?=View::e($item['fulfilled_at']?View::dateTime($item['fulfilled_at']):'Not recorded')?></dd>
        <dt>Last updated</dt><dd><?=View::e(View::dateTime($item['updated_at']))?> · <?=View::e($item['updated_by_name']?:'Not recorded')?></dd>
    </dl>
    <?php foreach (['description'=>'Description / specifications', 'notes'=>'Fulfillment / status notes'] as $field=>$label): ?>
        <?php if (trim((string)$item[$field])!==''): ?><h3 class="h6"><?=View::e($label)?></h3><div class="eoc-resource-report-text"><?=nl2br(View::e($item[$field]))?></div><?php endif; ?>
    <?php endforeach; ?>
</section>
<?php endforeach; ?>
