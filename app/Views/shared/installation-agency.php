<?php
use App\Core\{Auth,SingleAgencyMode,View};
$installationAgencyField=$installationAgencyField??'organization_id';
if(!in_array($installationAgencyField,['organization_id','owner_organization_id','agency_id'],true))throw new \LogicException('Invalid agency field.');
$installationAgencyId=SingleAgencyMode::organizationId();
?>
<input type="hidden" name="<?=$installationAgencyField?>" value="<?=$installationAgencyId?>">
<span class="form-control-plaintext d-block"><?=View::e(Auth::user()['organization_name']??($installationAgencyId?'Configured agency':'Agency not configured'))?></span>
