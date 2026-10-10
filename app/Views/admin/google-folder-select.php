<?php
use App\Core\GoogleExports;
use App\Core\View;
?>
<label class="form-label small" for="google-folder-<?=View::e($googleFormId??'export')?>">Save to</label>
<select class="form-select mb-2" id="google-folder-<?=View::e($googleFormId??'export')?>" name="google_folder_id">
<option value="">Agency default folder</option><option value="root">My Drive</option>
<?php foreach(GoogleExports::folders((int)$googleOrganizationId) as $folder):?><option value="<?=View::e($folder['folder_id'])?>"><?=View::e($folder['name'])?></option><?php endforeach;?>
</select>
