<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
?>
<details class="mt-2"><summary class="btn btn-sm btn-outline-primary">Edit label</summary>
<form method="post" action="<?=Url::to($memberEditAction)?>" class="row g-2 mt-1">
<?=Csrf::field()?><input type="hidden" name="connection_id" value="<?=(int)$member['connection_id']?>"><input type="hidden" name="member_id" value="<?=(int)$member['id']?>">
<div class="col-sm-6"><label class="form-label small">Active911 value</label><input class="form-control form-control-sm" name="external_key" maxlength="190" required value="<?=View::e($member['external_key'])?>"></div>
<div class="col-sm-6"><label class="form-label small">Name shown in Hub</label><input class="form-control form-control-sm" name="display_name" maxlength="190" required value="<?=View::e($member['display_name'])?>"></div>
<div class="col-12"><button class="btn btn-sm btn-primary">Save label changes</button><div class="form-text">Corrects this directory entry. Existing routing rules and previously imported calls keep their saved values.</div></div>
</form></details>
