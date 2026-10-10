<?php use App\Core\{AgencyAutomation,AgencyModules,Csrf,ModuleRegistry,Url,View}; ?>
<h1 class="h2">Agency automatic tasks</h1>
<p>Manage automatic work for <?=View::e($agency['name'])?>. Site Administration must enable the shared scheduler. Pausing a task keeps its settings and records and does not prevent manual checks or exports. An already running task may finish.</p>
<?php if(!AgencyAutomation::ready()):?><div class="alert alert-warning">Apply System Update 107 before saving these settings.</div><?php endif;?>
<div class="row g-3">
<?php foreach($items as $key=>$item): if($item['module']&&(!isset(ModuleRegistry::enabled()[$item['module']])||!AgencyModules::allows($item['module'],(int)$agency['id'])))continue;$enabled=AgencyAutomation::allows($key,(int)$agency['id']);?>
<div class="col-md-6"><section class="card card-body h-100"><h2 class="h5"><?=View::e($item['name'])?></h2><p><?=View::e($item['help'])?></p><p class="fw-semibold"><?=View::e(AgencyAutomation::status($key,(int)$agency['id']))?></p>
<p class="small text-secondary"><?=View::e(match($key){'audio'=>'Last saved agency audio','backup'=>'Last saved agency backup',default=>'Last agency source check'})?>: <?=View::e(AgencyAutomation::lastActivity($key,(int)$agency['id'])??'None recorded')?></p>
<form method="post" action="<?=Url::to('agency-admin/automation')?>" class="mt-auto"><?=Csrf::field()?><input type="hidden" name="automation_key" value="<?=View::e($key)?>"><input type="hidden" name="is_enabled" value="<?=$enabled?'0':'1'?>"><button class="btn btn-outline-primary" <?=!AgencyAutomation::ready()?'disabled':''?>><?=$enabled?'Pause for this agency':'Enable for this agency'?></button></form></section></div>
<?php endforeach;?></div>
<p class="mt-3 text-secondary">Connection intervals and results remain on your Active911 and river gauge settings pages. Weather alerts and GIS feeds are shared site services; this page does not change their schedules.</p>
