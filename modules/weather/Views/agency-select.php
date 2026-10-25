<?php use App\Core\{Url,View};?>
<h1>Weather settings</h1>
<p>Choose an agency to configure its Weather monitoring. Site-wide provider settings are available below.</p>
<form class="mb-4" method="get" action="<?=Url::to('agency-admin/weather')?>">
    <label class="form-label" for="weather-agency">Agency</label>
    <div class="d-flex flex-wrap gap-2">
        <select id="weather-agency" class="form-select" name="organization_id" required>
            <?php foreach($agencies as $a):?><option value="<?=(int)$a['id']?>"><?=View::e($a['name'])?></option><?php endforeach;?>
        </select>
        <button class="btn btn-primary">Open agency settings</button>
    </div>
</form>
<?php require __DIR__.'/site-settings-links.php';?>
