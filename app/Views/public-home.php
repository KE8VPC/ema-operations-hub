<?php use App\Core\Auth;use App\Core\Url;use App\Core\View;$pageTitle=$values['title'];?>
<?php if($values['enabled']!=='1'):?>
<section class="public-hero rounded-4 p-4 p-lg-5 shadow-sm"><p class="text-uppercase fw-semibold small mb-2 opacity-75">Public information portal</p><h1 class="display-5 fw-bold"><?=View::e($values['title'])?></h1><p class="lead mb-4">Public status information is not currently published.</p><a class="btn btn-light btn-lg" href="<?=Url::to(Auth::check()?'dashboard':'login')?>"><?=Auth::check()?'Open staff dashboard':'Staff sign in'?></a></section>
<?php else:?>
<section class="public-hero rounded-4 p-4 p-lg-5 shadow-sm mb-4"><div class="row align-items-center g-4"><div class="col-lg-8"><?php if($branding):?><img class="public-agency-logo mb-3" src="<?=Url::to('organization-logo?id='.$branding['id'])?>" alt="<?=View::e($branding['name'])?> logo"><?php endif;?><p class="text-uppercase fw-semibold small mb-2 opacity-75"><?=View::e($values['eyebrow'])?></p><h1 class="display-4 fw-bold mb-3"><?=View::e($values['title'])?></h1><p class="lead mb-0 public-preserve-lines"><?=View::e($values['introduction'])?></p></div><div class="col-lg-4 text-lg-end"><a class="btn btn-light btn-lg" href="<?=Url::to(Auth::check()?'dashboard':'login')?>"><?=Auth::check()?'Open staff dashboard':'Staff sign in'?></a></div></div></section>

<?php if($values['notice_title']!==''||$values['notice_text']!==''):?><section class="alert alert-warning border-0 shadow-sm p-4 mb-4" aria-labelledby="public-notice-title"><h2 class="h4" id="public-notice-title"><?=View::e($values['notice_title']?:'Public notice')?></h2><div class="public-preserve-lines"><?=View::e($values['notice_text'])?></div></section><?php endif;?>

<?php if ($weatherFeed['enabled']): ?>
<section class="mb-4" aria-labelledby="public-weather-alerts-title">
 <div class="d-flex justify-content-between align-items-center gap-3 mb-2"><h2 class="h4 mb-0" id="public-weather-alerts-title">Current weather alerts</h2><span class="small text-secondary">Official NWS information</span></div>
 <?php if ($weatherFeed['message'] !== ''): ?>
  <div class="alert alert-warning mb-0"><?=View::e($weatherFeed['message'])?></div>
 <?php elseif (!$weatherFeed['alerts']): ?>
  <div class="alert alert-success mb-0">No qualifying active NWS alerts are currently published for the monitored area.</div>
 <?php else: ?><div class="row g-3">
  <?php foreach ($weatherFeed['alerts'] as $alert):
   $publicColor = in_array($alert['severity'], ['Extreme','Severe'], true) ? 'danger' : ($alert['severity'] === 'Moderate' ? 'warning' : 'info');
   $publicHeadline = $alert['headline'] ?: $alert['area_description'];
   $publicExpires = $alert['ends_at'] ?: ($alert['expires_at'] ?: 'Not specified');
  ?>
  <div class="col-12"><article class="card border-<?=$publicColor?> shadow-sm"><div class="card-body"><div class="d-flex flex-column flex-lg-row justify-content-between gap-2"><div><span class="badge text-bg-<?=$publicColor?> mb-2"><?=View::e($alert['severity'])?></span><h3 class="h5"><?=View::e($alert['event_name'])?></h3><p class="mb-2"><?=View::e($publicHeadline)?></p><div class="small text-secondary"><?=View::e($alert['area_description'])?></div></div><div class="small text-secondary text-lg-end">Expires <?=View::e($publicExpires)?></div></div><a class="btn btn-sm btn-outline-<?=$publicColor?> mt-3" href="<?=View::e($alert['source_url'])?>" target="_blank" rel="noopener noreferrer">Open official NWS alert</a></div></article></div>
  <?php endforeach; ?>
 </div><?php endif; ?>
</section>
<?php endif; ?>

<div class="row g-4 mb-4">
 <?php if($values['show_eoc']==='1'):?><div class="col-lg-6"><section class="card shadow-sm h-100 public-status-card" style="--status-color:<?=View::e($values['eoc_color'])?>"><div class="card-body p-4"><p class="text-uppercase text-secondary fw-semibold small mb-2">EOC operational status</p><h2 class="h3 mb-3"><?=View::e($values['eoc_level'])?></h2><?php if($values['eoc_summary']!==''):?><p class="public-preserve-lines mb-3"><?=View::e($values['eoc_summary'])?></p><?php endif;?><small class="text-secondary">Last verified: <?=View::e($values['eoc_verified_at']?:'Not specified')?></small></div></section></div><?php endif;?>
 <?php if($values['show_weather']==='1'):?><div class="col-lg-6"><section class="card shadow-sm h-100"><div class="card-body p-4"><p class="text-uppercase text-secondary fw-semibold small mb-2">Current weather summary</p><h2 class="h3 mb-3"><?=View::e($values['weather_location']?:'Local conditions')?></h2><p class="public-preserve-lines mb-3"><?=View::e($values['weather_summary']?:'No current summary has been published.')?></p><small class="text-secondary">Updated: <?=View::e($values['weather_updated_at']?:'Not specified')?> · Manually published</small></div></section></div><?php endif;?>
 <?php if($values['show_eoc']!=='1'&&$values['show_weather']!=='1'):?><div class="col-12"><div class="alert alert-light border mb-0">No public operational status or weather summary is currently published.</div></div><?php endif;?>
</div>

<div class="row g-4"><div class="col-lg-7"><section class="card shadow-sm h-100"><div class="card-body p-4"><h2 class="h4">Public contact information</h2><p class="text-secondary">For an immediate life-threatening emergency, call 911. Do not use this website to request emergency response.</p><div class="d-flex flex-wrap gap-2"><?php if($values['contact_phone']!==''):?><a class="btn btn-outline-primary" href="tel:<?=View::e(preg_replace('/[^0-9+]/','',$values['contact_phone']))?>">Call <?=View::e($values['contact_phone'])?></a><?php endif;?><?php if($values['contact_email']!==''):?><a class="btn btn-outline-primary" href="mailto:<?=View::e($values['contact_email'])?>">Email</a><?php endif;?><?php if($values['contact_website']!==''):?><a class="btn btn-outline-primary" href="<?=View::e($values['contact_website'])?>" target="_blank" rel="noopener noreferrer">Agency website</a><?php endif;?></div><?php if($values['contact_phone']===''&&$values['contact_email']===''&&$values['contact_website']===''):?><p class="text-secondary mb-0">Public contact links have not yet been configured.</p><?php endif;?></div></section></div><div class="col-lg-5"><section class="card shadow-sm h-100"><div class="card-body p-4"><h2 class="h4">Preparedness and updates</h2><p>Review public preparedness information and application release updates.</p><div class="d-grid gap-2"><?php if($values['preparedness_url']!==''):?><a class="btn btn-primary" href="<?=View::e($values['preparedness_url'])?>" target="_blank" rel="noopener noreferrer">Preparedness information</a><?php endif;?><a class="btn btn-outline-secondary" href="<?=Url::to('changelog')?>">Project updates</a></div></div></section></div></div>
<?php endif;?>
