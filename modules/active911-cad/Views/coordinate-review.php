<?php
use App\Core\View;
$normalized=json_decode((string)($event['normalized_json']??''),true);
$coordinateInfo=$normalized['coordinate_sources']??null;
if(!$coordinateInfo){$coordinateInfo=\Modules\Active911Cad\DispatchCoordinates::inspect($event);}
?>
<div class="card mt-3"><div class="card-header fw-semibold">Map coordinates</div><div class="card-body">
<?php foreach(['provider'=>'Structured Active911 fields','details'=>'Dispatch details'] as $key=>$label):?><div><strong><?=View::e($label)?>:</strong> <?=View::e(isset($coordinateInfo[$key])?$coordinateInfo[$key]['latitude'].', '.$coordinateInfo[$key]['longitude']:'No unambiguous valid pair')?></div><?php endforeach;?>
<div class="small mt-2">Selected source: <?=View::e($coordinateInfo['source']==='details'?'Dispatch details':($coordinateInfo['source']==='provider'?'Structured Active911 fields':'None'))?></div>
<?php if($coordinateInfo['conflict']):?><div class="alert alert-warning mt-2 mb-0">The coordinate sources differ by approximately <?=View::e(number_format($coordinateInfo['distance_m']/1000,1))?> km. Verify the location before using the incident map.</div><?php endif;?>
<?php if($coordinateInfo['ambiguous_details']):?><div class="alert alert-warning mt-2 mb-0">The details contain multiple different coordinate values. No single details location was selected.</div><?php endif;?>
</div></div>
