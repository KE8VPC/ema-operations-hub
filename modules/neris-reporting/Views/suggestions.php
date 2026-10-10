<?php use App\Core\{Url,View};?>
<h1 class="h2">NERIS reporting suggestions</h1><p>Settings for <?=View::e($organization['name'])?>. Suggestions help preparers; they do not replace review of the actual response.</p><a href="<?=Url::to('neris-reports')?>">Back to NERIS</a>
<?php require ROOT_PATH.'/app/Views/admin/agency-neris-suggestions.php';?>
