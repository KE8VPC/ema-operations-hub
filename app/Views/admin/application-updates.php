<?php use App\Core\{Csrf,Url,View}; ?>
<h1>Application updates</h1>
<p>Installed build <strong><?=(int)$identity['build']?></strong> · Version <?=View::e($identity['version'])?></p>
<a class="btn btn-outline-secondary mb-3" href="<?=Url::to('admin/updates')?>">Database updates</a>
<?php if($error):?><p class="alert alert-danger"><?=View::e($error)?></p><?php endif;?>
<?php if(!$configured):?>
<p class="alert alert-info">The release service is not configured. An operator must configure the trusted release address, public signing key and private work folder using the Application Updates setup guide.</p>
<?php else:?>
<div class="d-flex flex-wrap gap-2 mb-3"><form method="post" action="<?=Url::to('admin/application-updates/check')?>"><?=Csrf::field()?><button class="btn btn-outline-primary">Check for updates</button></form><form method="post" action="<?=Url::to('admin/application-updates/schedule')?>"><?=Csrf::field()?><label><input type="checkbox" name="enabled" value="1" <?=$automatic?'checked':''?>> Check automatically</label> <button class="btn btn-outline-primary">Save check preference</button></form></div>
<section class="card card-body mb-3"><h2 class="h4">Use an uploaded package</h2><p>Place the signed <code>release.zip</code> in this installation’s <code>/updates</code> folder. Ordinary clean-install or file-transfer ZIPs are not accepted.</p><form method="post" action="<?=Url::to('admin/application-updates/local')?>"><?=Csrf::field()?><button class="btn btn-outline-primary">Inspect uploaded release.zip</button></form></section>
<p class="small text-secondary">Automatic checks only notify you. Installation requires approval. Automatic checks run through your existing scheduler.</p>
<?php if($offer):?>
<section class="card card-body mb-3"><h2 class="h4">Release <?=View::e($offer['version'])?> · Build <?=(int)$offer['build']?></h2><p><?=View::e((string)($offer['notes']??''))?></p>
<?php if(($offer['expires']??0)<time()):?><p>The cached release offer expired. Check for updates again.</p><?php elseif($offer['build']<=$identity['build']):?><p>You have this build or a newer one.</p><?php elseif($offer['base_build']!==$identity['build']):?><p>This release requires an intermediate build. Contact the release operator.</p><?php elseif(!$run||in_array($run['phase'],['complete','cancelled'],true)):?><form method="post" action="<?=Url::to('admin/application-updates/stage')?>"><?=Csrf::field()?><button class="btn btn-primary">Download and verify</button></form><?php endif;?></section>
<?php endif;?>
<?php if($run):?>
<section class="card card-body"><h2 class="h4">Update <?=View::e($run['phase'])?></h2><p>Build <?=(int)$run['offer']['base_build']?> → <?=(int)$run['offer']['build']?> · <?=count($run['manifest']['files'])?> files · <?=count($run['migrations'])?> database updates</p>
<?php if($run['migrations']):?><details><summary>Database updates included</summary><ul><?php foreach($run['migrations'] as $migration):?><li><?=View::e($migration)?></li><?php endforeach;?></ul></details><?php endif;?>
<?php if($run['backups']):?><p>Verified database recovery archive and site-file backup retained in private update storage. Database backup ID <?=(int)$run['backups']['database_backup_id']?>.</p><?php endif;?>
<?php if($run['phase']==='recovery_required'):?><p class="alert alert-danger">Installation stopped. Maintenance remains active. <?=View::e((string)$run['error'])?> Use the Application Updates recovery guide; changing files alone does not undo database changes.</p>
<?php elseif($run['phase']==='complete'):?><p class="alert alert-success">File hashes, database updates and the sign-in page verified. Verify affected workflows.</p>
<?php elseif($run['phase']==='staged'||in_array($run['phase'],['backup','copy','migrate','health'],true)&&!$canContinue):?>
<p>Installation temporarily pauses normal access and background jobs. Both backups must verify before application files change. Configuration, uploads, existing server rules and module activation preferences are preserved.</p>
<form method="post" action="<?=Url::to('admin/application-updates/begin')?>"><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>">
<label class="form-label d-block">Current password<input class="form-control" type="password" name="current_password" autocomplete="current-password" required></label>
<label class="form-label d-block">Authenticator code, if recent verification is unavailable<input class="form-control" name="code" inputmode="numeric" autocomplete="one-time-code"></label>
<label class="form-label d-block">Type INSTALL UPDATE<input class="form-control" name="confirmation" required autocomplete="off"></label>
<button class="btn btn-primary">Back up and install / resume</button></form>
<?php if($run['phase']==='staged'):?><form method="post" action="<?=Url::to('admin/application-updates/cancel')?>" class="mt-2"><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>"><button class="btn btn-outline-secondary">Cancel prepared update</button></form><?php endif;?>
<?php elseif($canContinue&&in_array($run['phase'],['backup','copy','migrate','health'],true)):?>
<form method="post" action="<?=Url::to('admin/application-updates/step')?>" data-application-update><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>"><button class="btn btn-primary">Continue update</button><p role="status" class="mt-2" data-update-status>Continuing approved update…</p></form>
<script src="<?=Url::to('public/assets/application-updates.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/application-updates.js'),0,12))?>" defer></script>
<?php endif;?></section>
<?php endif;?>
<?php endif;?>
