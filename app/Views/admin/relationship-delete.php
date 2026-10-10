<?php use App\Core\{Csrf,Url,View};?>
<h1 class="h2">Delete sharing relationship</h1>
<p class="lead"><?=View::e($relationship['owner_name'])?> &rarr; <?=View::e($relationship['partner_name'])?></p>
<p>This deletes this direction's rule and stops future sharing through it. A reverse relationship, if present, remains.</p>
<p><strong><?=(int)$shareCount?></strong> current incident shares are marked as automatically granted by this agency relationship.</p>
<form class="card border-danger" method="post" action="<?=Url::to('admin/agency-relationships/delete')?>"><div class="card-body"><?=Csrf::field()?><input type="hidden" name="id" value="<?=(int)$relationship['id']?>">
<fieldset class="mb-3"><legend class="h5">Existing automatic incident access</legend>
<label class="form-check mb-2"><input class="form-check-input" type="radio" name="existing_access" value="keep" checked><span class="form-check-label">Keep access already granted; delete only the relationship rule.</span></label>
<label class="form-check"><input class="form-check-input" type="radio" name="existing_access" value="revoke"><span class="form-check-label">Remove incident access currently marked as automatically granted by this relationship.</span></label></fieldset>
<p class="small text-secondary">Manual shares, participant access and other access paths remain. Older records identify automatic sharing by the agency pair, not by a specific version of the rule. Review individual incident sharing if further access needs removal.</p>
<label class="form-label" for="relationship-confirmation">Type DELETE to confirm</label><input class="form-control mb-3" id="relationship-confirmation" name="confirmation" pattern="DELETE" required autocomplete="off">
<div class="d-flex flex-wrap gap-2"><button class="btn btn-danger">Delete relationship</button><a class="btn btn-outline-secondary" href="<?=Url::to('admin/agency-relationships')?>">Cancel</a></div></div></form>
