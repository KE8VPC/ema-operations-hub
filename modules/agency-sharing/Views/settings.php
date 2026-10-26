<?php use App\Core\{Csrf,Url,View};?>
<h1>Optional agency installation links</h1>
<p class="alert alert-info"><strong>Preparation only — data exchange is disabled.</strong> Each agency manages its own OPSHUB installation. Saving a URL does not contact it, enroll credentials, grant access or send incident data. Mutual authorization and exchange will require a separate implementation and acceptance pass.</p>
<p><a href="<?=Url::to('admin/participating-agencies')?>">Manage manually entered participating agencies</a></p>
<?php if(!$agencies):?><p>Add a participating agency first.</p><?php endif;?>
<div class="row g-3"><?php foreach($agencies as $agency):?><div class="col-lg-6"><form method="post" action="<?=Url::to('admin/agency-links')?>" class="card card-body h-100">
<?=Csrf::field()?><input type="hidden" name="participating_agency_id" value="<?=(int)$agency['id']?>">
<h2 class="h5"><?=View::e($agency['name'])?></h2>
<label class="form-label">Their OPSHUB installation URL<input class="form-control" name="installation_url" type="url" maxlength="500" placeholder="https://agency.example/opshub" required value="<?=View::e($links[$agency['id']]??'')?>"></label>
<p class="form-text">Store the installation address only. Do not enter API keys or other credentials.</p>
<button class="btn btn-outline-primary align-self-start">Save prepared link</button>
</form></div><?php endforeach;?></div>
