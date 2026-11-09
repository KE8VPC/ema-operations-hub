<?php use App\Core\{Url,View}; ?>
<div class="mb-4"><h1 class="h2">Settings &amp; Administration</h1><p class="text-secondary">Configure this installation, manage users, and find module settings.</p>
<label class="form-label" for="settings-filter">Find a setting</label><input class="form-control" id="settings-filter" type="search" placeholder="Try users, weather, email, backups&hellip;" aria-controls="settings-directory" autocomplete="off"></div>
<div id="settings-directory" class="row g-3">
<?php foreach($groups as $name=>$items):?><section class="col-12 col-md-6 col-xl-4" data-settings-group><div class="card h-100"><div class="card-body"><h2 class="h5"><?=View::e($name)?></h2><ul class="list-unstyled mb-0">
<?php foreach($items as $item):?><li class="mb-2" data-settings-item><a class="d-block py-1" href="<?=View::e(Url::to($item['url']))?>"><?=View::e($item['label'])?></a></li><?php endforeach;?>
</ul></div></div></section><?php endforeach;?></div>
<p id="settings-empty" class="alert alert-info mt-3" role="status" hidden>No matching settings. Try a different search.</p>
<script>
(()=>{const input=document.getElementById('settings-filter');input.addEventListener('input',()=>{const terms=input.value.toLocaleLowerCase().trim().split(/\s+/).filter(Boolean);let count=0;document.querySelectorAll('[data-settings-group]').forEach(group=>{let visible=0;group.querySelectorAll('[data-settings-item]').forEach(item=>{const text=(group.querySelector('h2').textContent+' '+item.textContent).toLocaleLowerCase();item.hidden=!terms.every(term=>text.includes(term));if(!item.hidden)visible++;});group.hidden=!visible;count+=visible;});document.getElementById('settings-empty').hidden=count>0;});})();
</script>
