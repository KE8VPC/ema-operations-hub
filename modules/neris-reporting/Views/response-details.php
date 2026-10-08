<?php
use App\Core\NerisResponseDetails;
use App\Core\View;
use App\Core\Url;
$response=NerisResponseDetails::saved($report);
$responseZone=$response['timezone']??\App\Core\Config::get('app.timezone','America/New_York');
$aidRows=$response['aid']??[];if(!$aidRows)$aidRows=[[]];
$renderAid=static function(array $aid,string $index):void{?>
<fieldset class="border rounded p-3 mb-3 response-entry" data-kind="aid"><legend class="float-none w-auto fs-6 px-2">Aid with another agency</legend><div class="row g-3">
<?php foreach(['agency_name'=>['Other agency name',200],'department_neris_id'=>['Other agency NERIS Entity ID (if known)',10]] as $key=>[$label,$limit]):$id='response-aid-'.$index.'-'.$key;?><div class="col-md-6"><label class="form-label" for="<?=$id?>"><?=$label?></label><input class="form-control" id="<?=$id?>" name="aid[<?=$index?>][<?=$key?>]" maxlength="<?=$limit?>" value="<?=View::e($aid[$key]??'')?>"></div><?php endforeach;?>
<?php foreach(['aid_direction'=>['Which direction?',['GIVEN'=>'Our reporting agency gave aid','RECEIVED'=>'Our reporting agency received aid']],'aid_type'=>['Nature of the aid',['ACTING_AS_AID'=>'Acting as aid','IN_LIEU_AID'=>'In lieu aid','SUPPORT_AID'=>'Support aid']]] as $key=>[$label,$options]):$id='response-aid-'.$index.'-'.$key;?><div class="col-md-6"><label class="form-label" for="<?=$id?>"><?=$label?></label><select class="form-select" id="<?=$id?>" name="aid[<?=$index?>][<?=$key?>]"><option value="">Not yet confirmed</option><?php foreach($options as $code=>$text):?><option value="<?=$code?>" <?=($aid[$key]??'')===$code?'selected':''?>><?=$text?></option><?php endforeach;?></select></div><?php endforeach;?>
</div><p class="form-text">Direction is relative to the reporting agency selected above. A name alone can be saved while the official Entity ID is unknown.</p><button type="button" class="btn btn-outline-danger btn-sm" data-remove-response>Remove this aid entry</button></fieldset>
<?php };?>
<section class="col-12 mt-4" id="neris-response-details"><input type="hidden" name="response_details_present" value="1"><h2 class="h5">Agency-wide actions and aid</h2><p class="text-secondary">This section describes the reporting agency’s overall response. Record what each unit did on its own unit page above; review confirmed unit actions before adding them to the agency summary. Older unit records stay available until moved. Nothing is sent externally.</p>
<?php $actionSubject='the reporting agency';?>
<?php require ROOT_PATH.'/modules/neris-reporting/Views/actions.php';?>
<h3 class="h6 mt-4">Aid given or received</h3><label class="form-label" for="response-aid-status">Was another agency involved through aid?</label><select class="form-select mb-3" id="response-aid-status" name="aid_status"><?php foreach([''=>'Not yet confirmed','none'=>'No aid given or received','recorded'=>'Aid given or received'] as $code=>$label):?><option value="<?=$code?>" <?=($response['aid_status']??'unknown')===($code?:'unknown')?'selected':''?>><?=$label?></option><?php endforeach;?></select>
<p class="form-text">An incident shared in the Hub does not automatically mean operational aid. Record what actually happened.</p><div data-response-list="aid"><?php foreach($aidRows as $index=>$aid)$renderAid($aid,(string)$index);?></div><button type="button" class="btn btn-outline-primary" data-add-response="aid">Add another aid entry</button><template id="response-template-aid"><?php $renderAid([],'__INDEX__');?></template><p class="small text-secondary mt-2" role="status" id="response-entry-status"></p><noscript><p>Enable JavaScript to add more entries. The displayed entries can still be saved.</p></noscript>
</section><script src="<?=View::e(Url::to('public/assets/neris-response.js?v=2'))?>" defer></script>
