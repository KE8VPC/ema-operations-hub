<?php
use App\Core\{ModuleRegistry,WeatherPreferences};
$problems=[];foreach(WeatherPreferences::SECTIONS as $id=>$label){$section=ModuleRegistry::get($id);if($section&&($section['failure_count']??0)>=3)$problems[]=$label.': paused after repeated component errors; review protected logs and re-enable through Weather provider services.';if($section&&$section['enabled']){$health=ModuleRegistry::health($section);if($health['status']==='error')$problems[]=$label.': '.$health['message'];}}
if(!WeatherPreferences::ready())$problems[]='Apply the Weather workspace migration.';
return ['status'=>$problems?'error':'healthy','message'=>$problems?implode(' | ',$problems):'Weather sections, agency monitoring and retained reporting evidence ready.'];
