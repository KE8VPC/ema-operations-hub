<?php
declare(strict_types=1);
namespace App\Core {
    class View {public static function e($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}public static function dateTime($value){return $value;}public static function incidentLabel($id,$name){return $id.' - '.$name;}}
    class Url {public static function to($path){return '/hub/'.$path;}}
    class Csrf {public static function field(){return '<input type="hidden" name="_csrf" value="fixture">';}}
    class Auth {public static function can($permission){return true;}}
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));$count=(int)($argv[1]??1);$canCollaborate=true;$incident=['id'=>1];$activity=[['id'=>1,'activity_type'=>'Operational Note','created_at'=>'2026-11-05 12:00:00']];
    $source=file_get_contents(ROOT_PATH.'/app/Views/incidents/show.php');preg_match('~<\?php if \(\$canCollaborate && Auth::can\(\x27incident_activity.correct\x27\).*?<\?php endif; \?>~s',$source,$match);if(!$match)throw new RuntimeException('Correction form not found');
    $linkedContext=array_fill_keys(['formal_status','eei','objectives','resource_requests','eoc_log_entries','staffing','handoffs','activation','period','incident','activities','operational'],null);$linkedContext['generated_at']='2026-11-05 12:00:00';
    $linkedContext['incident']=['incident_number'=>'TEST-1','name'=>'Synthetic incident briefing','type_name'=>'Exercise','status_name'=>'Draft','priority_name'=>'Low','address'=>'','location_description'=>'','description'=>'SYNTHETIC CONTENT. '.str_repeat('Long briefing narrative. ',12).str_repeat('UnbrokenIdentifier',30)];
    if($count>=2)$linkedContext['activation']=['activation_number'=>'EOC-TEST','name'=>'Synthetic activation','activation_level'=>'Test','status'=>'Draft','situation_summary'=>'Saved source situation','objectives'=>'Test objective','unmet_needs'=>'None recorded','planned_actions'=>'None recorded'];
    if($count>=3)$linkedContext['period']=['period_number'=>1,'start_at'=>'2026-11-05 12:00','end_at'=>'2026-11-05 18:00','situation_summary'=>'Test only','objectives'=>'Test','weather_summary'=>'Not recorded','safety_message'=>'Not recorded'];
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"><style>@media(min-width:992px){main{margin-left:260px;width:calc(100% - 260px)}}main{padding:16px;overflow-wrap:anywhere}</style></head><body><main><div class="row g-3"><div class="col-lg-8">';
    eval('use App\\Core\\{Auth,Csrf,Url,View}; ?>'.$match[0]);echo '</div></div>';require ROOT_PATH.'/modules/eoc-coordination/Views/sitreps/linked-context.php';echo '</main></body></html>';
}
