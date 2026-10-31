<?php
declare(strict_types=1);
namespace App\Core {
    class Settings {public static function get($key,$default=null){return str_ends_with($key,'.fill_screen')?($GLOBALS['fixtureFill']?'1':'0'):$default;}}
    class Url {public static function to(string $path):string{return '/hub/'.$path;}}
    class View {
        public static function e($value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}
        public static function dateTime($value):string{return (string)$value;}
        public static function renderModulePartial($module,$view,$data=[]):void{extract($data);require ROOT_PATH.'/modules/'.$module.'/Views/'.$view.'.php';}
    }
}
namespace Modules\SituationalAwareness {
    class SourceHealth {public static function staleMinutes():int{return 15;}public static function youtubeWatchUrl(string $url):?string{return null;}}
    class IncidentSummary {public const TYPES=[];}
    class WindMonitor {public static function allowed($org):bool{return false;}}
    class UtilityMonitor {public static function allowed($org):bool{return false;}}
}
namespace {
    if(PHP_SAPI!=='cli')throw new RuntimeException('CLI layout fixture only');
    define('ROOT_PATH',dirname(__DIR__,2));
    $count=max(0,min(80,(int)($argv[1]??12)));$columns=max(1,min(6,(int)($argv[2]??3)));
    $wallboard=($argv[3]??'wallboard')==='wallboard';$GLOBALS['fixtureFill']=($argv[4]??'')==='fill';
    $dashboard=['id'=>17,'name'=>'Synthetic TV display','grid_columns'=>$columns,'show_stale_notices'=>1,'auto_refresh_enabled'=>0,'tiles'=>[]];
    for($i=0;$i<$count;$i++){
        $type=['weather_alerts','call_volume','external','wind_conditions','utility_outages','active_users'][$i%6];
        $tile=['id'=>$i+1,'title'=>($i+1).' · '.ucwords(str_replace('_',' ',$type)),'tile_type'=>$type,'sources'=>[],'fit_mode'=>'contain','rotation_seconds'=>30,'refresh_seconds'=>300];
        if($type==='weather_alerts')$tile['internal_data']=['state'=>'stale','message'=>'Stale · Saved NWS readings; last check 14:20.','count'=>2,'highest_severity'=>'Severe','alerts'=>[['event_name'=>'Synthetic thunderstorm warning','headline'=>'Test county · Expires 15:00','area_description'=>'Test county']],'can_open'=>true];
        if($type==='call_volume')$tile['internal_data']=['state'=>'available','scope'=>'Test Agency','open'=>2,'closed'=>20,'today'=>3,'month'=>16,'year'=>123,'monthly_average'=>12.3,'updated'=>'14:20'];
        if($type==='active_users')$tile['internal_data']=['state'=>'restricted','scope'=>'Test Agency','minutes'=>15,'count'=>null,'names_visible'=>false,'users'=>[]];
        if($type==='external')$tile['sources']=[['source_type'=>'image','source_url'=>'https://fixture.test/radar.svg','label'=>'Synthetic radar','attribution'=>'Fixture source','check_status'=>'unavailable','check_age_seconds'=>0,'check_message'=>'Unavailable · Synthetic source check failed.']];
        $dashboard['tiles'][]=$tile;
    }
    $formalStatus=null;
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body style="margin:0;background:#071018">';
    if($wallboard)require ROOT_PATH.'/modules/situational-awareness/Views/wallboard.php';
    else{echo '<main style="padding:16px"><h1 style="color:white">Synthetic portal dashboard</h1>';\App\Core\View::renderModulePartial('situational-awareness','grid',compact('dashboard','wallboard'));echo '</main>';}
    echo '</body></html>';
}
