<?php
use App\Core\{Auth,ModuleRegistry,Request,Url,View};
$weatherLinks=[];
if(isset(ModuleRegistry::available()['weather-alerts'])&&Auth::can('weather_alerts.view')){$weatherLinks[]=['Alerts','weather-alerts'];$weatherLinks[]=['CoCoRaHS','weather/cocorahs'];}
if(isset(ModuleRegistry::available()['river-gauges'])&&Auth::can('river_gauges.view'))$weatherLinks[]=['River gauges','river-gauges'];
?>
<?php if($weatherLinks):?><nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Weather sections"><?php foreach($weatherLinks as [$label,$url]):$selected=Request::path()==='/'.$url;?><a class="btn btn-sm <?=$selected?'btn-primary':'btn-outline-primary'?>" <?=$selected?'aria-current="page"':''?> href="<?=View::e(Url::to($url))?>"><?=View::e($label)?></a><?php endforeach;?></nav><?php endif;?>
