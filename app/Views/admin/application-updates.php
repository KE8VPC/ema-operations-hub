<?php use App\Core\{Csrf,Url,View}; $pendingQueue=!empty($queue)&&!in_array($queue['phase'],['complete','cancelled'],true);$pendingRun=$pendingQueue||$run&&!in_array($run['phase'],['complete','cancelled'],true); ?>
<h1>Application updates</h1>
<p>Installed build <strong><?=(int)$identity['build']?></strong> · Version <?=View::e($identity['version'])?></p>
<p><strong>Workflow:</strong> <?=View::e($mode==='local'?'Local development — signed ZIP in /updates':($mode==='server'?'Release server with local ZIP fallback':'Disabled — configuration needs correction'))?></p>
<?php if(!$pendingRun):?><a class="btn btn-outline-secondary mb-3" href="<?=Url::to('admin/updates')?>">Database updates</a><?php endif;?>
<?php if($error):?><p class="alert alert-danger"><?=View::e($error)?></p><?php endif;?>
<?php if(!$configured):?>
<section class="card card-body mb-3"><h2 class="h4">One-time update setup</h2>
<p>Your signed-in administrator session authorizes setup. Prepare private update storage before using a signed package. Local development needs no release server. This step does not install an update or enable automatic checks.</p>
<?php if($setupPlan):?>
<details class="mb-3"><summary>Proposed private storage</summary><code><?=View::e($setupPlan['work_dir'])?></code><p class="small mb-0">Outside the public website, separate for this installation. Application configuration and uploaded files are unchanged.</p></details>
<form method="post" action="<?=Url::to('admin/application-updates/setup')?>"><?=Csrf::field()?>
<button class="btn btn-primary">Prepare private update storage</button></form>
<?php else:?><p class="alert alert-info mb-0"><?=View::e($setupError??'An operator must configure the trusted public signing key and private storage using the Application Updates setup guide.')?></p><?php endif;?></section>
<?php else:?>
<?php if(!empty($queue))require __DIR__.'/application-update-queue.php'; ?>
<?php if(!$pendingRun):?>
<?php if(!empty($sourceEditable)):?>
<form method="post" action="<?=Url::to('admin/application-updates/source')?>" class="d-flex flex-wrap align-items-end gap-2 mb-3"><?=Csrf::field()?>
<div><label for="update-channel" class="form-label">Release source</label><select id="update-channel" class="form-select" name="channel">
<option value="">Local ZIP only</option><option value="stable" <?=($channel??'')==='stable'?'selected':''?>>GitHub · Stable</option><option value="preview" <?=($channel??'')==='preview'?'selected':''?>>GitHub · Preview</option>
</select></div><button class="btn btn-outline-primary">Save release source</button></form>
<?php endif;?>
<?php if($remoteEnabled):?>
<div class="d-flex flex-wrap gap-2 mb-3"><form method="post" action="<?=Url::to('admin/application-updates/check')?>"><?=Csrf::field()?><button class="btn btn-outline-primary">Check for updates</button></form><form method="post" action="<?=Url::to('admin/application-updates/schedule')?>"><?=Csrf::field()?><label><input type="checkbox" name="enabled" value="1" <?=$automatic?'checked':''?>> Check automatically</label> <button class="btn btn-outline-primary">Save check preference</button></form></div>
<?php require __DIR__.'/application-update-check-status.php'; ?>
<?php else:?><p class="alert alert-info"><?=$mode==='local'?'Local development is active. Release-server checks and downloads are off.':'A release-server address is not configured. Local signed packages remain available.'?></p><?php endif;?>
<?php if(isset($catalog)):?><section class="card card-body mb-3"><h2 class="h4">Local update queue</h2>
<p>Upload numbered signed ZIPs into <code>/updates</code>, for example <code>opshub-update-2026110506-to-2026110507.zip</code>. Starting and target builds come from the signed package, not its filename. Up to 25 packages / 500 MiB can be checked together.</p>
<?php if($catalog['problem']):?><p class="alert alert-warning" role="status"><?=View::e($catalog['problem'])?></p><?php endif;?>
<?php if($catalog['entries']):?><div class="table-responsive"><table class="table table-sm"><thead><tr><th>Package</th><th>Build path</th><th>Status</th></tr></thead><tbody><?php foreach($catalog['entries'] as $entry):?><tr><td class="text-break"><?=View::e($entry['name'])?></td><td><?php if(isset($entry['offer'])):?><?=(int)$entry['offer']['base_build']?> → <?=(int)$entry['offer']['build']?><?php else:?>Unknown<?php endif;?></td><td><?=View::e($entry['status'])?></td></tr><?php endforeach;?></tbody></table></div><?php else:?><p>No local release packages found.</p><?php endif;?>
<?php if($catalog['chain']):?><p><?=count($catalog['chain'])?> update<?=count($catalog['chain'])===1?'':'s'?> ready in sequence, ending at build <?=(int)$catalog['target']?>. Preparation verifies private copies and shows the changes for approval.</p><form method="post" action="<?=Url::to('admin/application-updates/queue/stage')?>" class="d-flex flex-wrap gap-2"><?=Csrf::field()?><input type="hidden" name="plan" value="<?=View::e($catalog['plan'])?>"><button class="btn btn-outline-primary" name="mode" value="next">Prepare next update</button><button class="btn btn-primary" name="mode" value="all" <?=$catalog['problem']?'disabled':''?>>Prepare all <?=count($catalog['chain'])?> updates</button></form><?php endif;?></section><?php endif;?>
<section class="card card-body mb-3"><h2 class="h4">Uploaded update · release.zip</h2>
<?php $uploadState=$uploaded['state']??'unavailable'; ?>
<?php if($uploadState==='available'):?><p class="alert alert-success" role="status"><strong>New signed update detected</strong><br>Build <?=(int)$uploaded['base_build']?> → <?=(int)$uploaded['build']?>. Inspect and prepare it for review. Installation still requires approval and verified backups.</p>
<?php elseif($uploadState==='installed'):?><p class="alert alert-info" role="status">The uploaded package targets the installed build (<?=(int)$uploaded['build']?>). No new update is available from this ZIP. Replace it when the next signed package is ready.</p>
<?php elseif($uploadState==='older'):?><p class="alert alert-info" role="status">The uploaded package is older than the installed build. Replace it with a package prepared for this installation.</p>
<?php elseif($uploadState==='incompatible'):?><p class="alert alert-warning" role="status">A signed package for build <?=(int)$uploaded['build']?> is present, but it does not match this installation's upgrade path. Use a package prepared for the installed build shown above.</p>
<?php elseif($uploadState==='invalid'):?><p class="alert alert-warning" role="status">The uploaded ZIP could not be verified. It may be incomplete, invalid, or signed by a different publisher. Finish uploading a trusted signed release.zip before inspection.</p>
<?php elseif($uploadState==='absent'):?><p role="status">No uploaded update package was found.</p>
<?php else:?><p role="status">Uploaded-package status is unavailable. You can inspect a signed package manually.</p><?php endif;?>
<p>The original single-package method still accepts <code>/updates/release.zip</code>. Use numbered filenames and the queue above to keep multiple releases together. Ordinary clean-install or file-transfer ZIPs are not accepted.</p>
<?php if(in_array($uploadState,['available','unavailable'],true)):?><form method="post" action="<?=Url::to('admin/application-updates/local')?>"><?=Csrf::field()?><button class="btn btn-outline-primary">Inspect and prepare update</button></form><?php endif;?></section>
<p class="small text-secondary">Every update requires a publisher signature, a compatible build and verified backups. <?=!empty($automaticCodeUpdates)?'The hosting scheduler can install eligible code-only updates. Database updates require your approval.':'Automatic checks notify the site administrator. Installation requires approval.'?></p>
<?php if($remoteEnabled&&$offer):?>
<section class="card card-body mb-3"><h2 class="h4">Release <?=View::e($offer['version'])?> · Build <?=(int)$offer['build']?></h2><p><?=View::e((string)($offer['notes']??''))?></p>
<?php if(($offer['expires']??0)<time()):?><p>The cached release offer expired. Check for updates again.</p><?php elseif($offer['build']<=$identity['build']):?><p>You have this build or a newer one.</p><?php elseif($offer['base_build']!==$identity['build']):?><p>This release requires an intermediate build. Contact the release operator.</p><?php elseif(!$run||in_array($run['phase'],['complete','cancelled'],true)):?><form method="post" action="<?=Url::to('admin/application-updates/stage')?>"><?=Csrf::field()?><button class="btn btn-primary">Download and verify</button></form><?php endif;?></section>
<?php endif;?>
<?php endif;?>
<?php if($run&&!$pendingQueue&&(!isset($queue)||!in_array($run['id'],$queue['runs']??[],true))):?>
<?php $phaseLabels=['staged'=>'Ready to install','backup'=>'Creating backups','copy'=>'Installing files','migrate'=>'Applying database updates','health'=>'Verifying installation','complete'=>'Update complete','recovery_required'=>'Update needs recovery','cancelled'=>'Update cancelled']; ?>
<section class="card card-body"><h2 class="h4" data-update-heading><?=View::e($phaseLabels[$run['phase']]??'Update status')?></h2><p>Build <?=(int)$run['offer']['base_build']?> → <?=(int)$run['offer']['build']?> · <?=count($run['manifest']['files'])?> files · <?=count($run['migrations'])?> database updates</p>
<?php if(!empty($run['offer']['notes'])):?><p><?=View::e($run['offer']['notes'])?></p><?php endif;?>
<details class="mb-2" data-update-files><summary>Files included (<?=count($run['manifest']['files'])?>)</summary><ul class="small mt-2 mb-0"><?php foreach($run['manifest']['files'] as $file):?><li><code class="text-break"><?=View::e($file['path'])?></code></li><?php endforeach;?></ul></details>
<?php if($run['migrations']):?><details><summary>Database updates included</summary><ul><?php foreach($run['migrations'] as $migration):?><li><?=View::e($migration)?></li><?php endforeach;?></ul></details><?php endif;?>
<?php if($run['backups']):?><p>Verified database recovery archive and site-file backup retained in private update storage. Database backup ID <?=(int)$run['backups']['database_backup_id']?>.</p><?php endif;?>
<?php if($run['phase']==='recovery_required'):?><p class="alert alert-danger">Installation stopped. Maintenance remains active. <?=View::e((string)$run['error'])?> Use the Application Updates recovery guide; changing files alone does not undo database changes.</p>
<?php elseif($run['phase']==='complete'):?><p class="alert alert-success">File hashes, database updates and the sign-in page verified. Verify affected workflows.</p>
<p>The installed package may remain in <code>/updates/release.zip</code>; inspecting it does not reinstall it. Future packages can use numbered filenames in the queue above, or replace <code>release.zip</code> for the original single-package method.</p>
<?php elseif($run['phase']==='staged'||in_array($run['phase'],['backup','copy','migrate','health'],true)&&!$canContinue):?>
<p>Your signed-in administrator session authorizes this action. Review the package and confirm installation below. Installation temporarily pauses normal access and background jobs. Both backups must verify before application files change. Configuration, uploads, existing server rules and module activation preferences are preserved.</p>
<form method="post" action="<?=Url::to('admin/application-updates/begin')?>"><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>">
<label class="form-check d-block mb-3"><input class="form-check-input" type="checkbox" name="reviewed_update" value="1" required><span class="form-check-label">I have reviewed this update.</span></label>
<button class="btn btn-primary">Back up and install / resume</button></form>
<?php if($run['phase']==='staged'):?><form method="post" action="<?=Url::to('admin/application-updates/cancel')?>" class="mt-2"><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>"><button class="btn btn-outline-secondary">Cancel prepared update</button></form><?php endif;?>
<?php elseif($canContinue&&in_array($run['phase'],['backup','copy','migrate','health'],true)):?>
<form method="post" action="<?=Url::to('admin/application-updates/step')?>" data-application-update data-update-phase="<?=View::e($run['phase'])?>" data-update-total-migrations="<?=count($run['migrations'])?>"><?=Csrf::field()?><input type="hidden" name="run" value="<?=View::e($run['id'])?>"><button class="btn btn-primary">Resume update</button><p class="mt-2 mb-0"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true" data-update-spinner hidden></span><span role="status" data-update-status>Continuing approved update…</span></p></form>
<script src="<?=Url::to('public/assets/application-updates.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/application-updates.js'),0,12))?>" defer></script>
<?php endif;?></section>
<?php endif;?>
<?php endif;?>
