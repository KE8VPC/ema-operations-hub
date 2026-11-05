<?php
declare(strict_types=1);
namespace App\Core {
    class Auth { public static function can(string $p):bool{return false;} }
    class ModuleRegistry { public static function available():array{return [];} public static function get(string $id):array{return ['enabled'=>true,'path'=>ROOT_PATH.'/modules/'.$id];} }
    class Config { public static function get(string $key,mixed $default=null):mixed{return $key==='app.name'?'OPSHUB':$default;} }
    class Migrations { public const APP_VERSION='1.3.57'; }
    class AgencyPreview { public static function active():bool{return false;} }
    class Url { public static function to(string $path):string{return '/hub/'.$path;} }
    class Settings { public static function get(string $key,mixed $default=''):mixed{return $default;} }
    class SafeHtml { public static function footer(string $text):string{return htmlspecialchars($text,ENT_QUOTES,'UTF-8');} }
    class ReportBranding { public static function fromData(array $data):array{return [];} }
    class Database { public static function connection():object{return new \stdClass();} }
    class ConfigurationBackup { public static function exists(object $pdo,string $table):bool{return false;} }
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));
    require ROOT_PATH.'/app/Core/HttpException.php';
    require ROOT_PATH.'/app/Core/View.php';
    require ROOT_PATH.'/app/Core/WeatherEvidence.php';require ROOT_PATH.'/app/Core/WeatherForecast.php';
    require ROOT_PATH.'/app/Core/UtilityEvidence.php';
    require ROOT_PATH.'/app/Core/HazmatEvidence.php';
    require ROOT_PATH.'/modules/eoc-coordination/src/Core/SitrepDetails.php';
    require ROOT_PATH.'/modules/eoc-coordination/src/Core/SitrepPhotos.php';
    class_alias(\Modules\EocCoordination\Core\SitrepDetails::class,'App\\Core\\SitrepDetails');
    class_alias(\Modules\EocCoordination\Core\SitrepPhotos::class,'App\\Core\\SitrepPhotos');
    set_error_handler(static function($severity,$message,$file,$line){throw new \ErrorException($message,0,$severity,$file,$line);});
    $out=ROOT_PATH.'/outputs/report-pagination';if(!is_dir($out))mkdir($out,0750,true);
    $defaults=static function(string $view,string $variable):array{
        preg_match_all('/\$'.preg_quote($variable,'/').'\[\x27([^\x27]+)\x27\]/',file_get_contents(ROOT_PATH.'/'.$view),$matches);
        return array_fill_keys($matches[1],null);
    };
    $branding=['organization_id'=>1,'organization_name'=>'Fictional Test Agency','organization_logo_file'=>'fixture.png','organization_report_header'=>'LOCAL PRINT FIXTURE - NOT AN OPERATIONAL RECORD','organization_phone'=>'','organization_email'=>'','organization_website'=>'','organization_report_footer'=>'Fictional evidence retained for layout review.'];
    $long=str_repeat('Long reporting narrative includes conditions, actions and provenance. ',100);
    $unbroken=str_repeat('LongIdentifier',12);
    $image=file_get_contents($out.'/portrait.png');
    $photo=['key'=>'incident:1','caption'=>'Synthetic portrait photo with caption for pagination review.','original_name'=>'portrait.png','source'=>'Local synthetic fixture','copied_at'=>'2026-10-28 12:00:00','image'=>base64_encode($image),'mime'=>'image/png','image_sha256'=>hash('sha256',$image)];
    $graph='<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 220" role="img" aria-label="Synthetic station graph"><rect width="800" height="220" fill="#eef5fb"/><path d="M 20 180 L 180 80 L 350 130 L 550 40 L 780 100" fill="none" stroke="#164e72" stroke-width="4"/><text x="30" y="35" font-size="20">Synthetic station graph - mph</text></svg>';
    $snapshot=['id'=>1,'organization_id'=>1,'source_kind'=>'wind','title'=>'Synthetic saved weather evidence','captured_at'=>'2026-10-28 12:00:00','data'=>['facts'=>['Source'=>'Local synthetic fixture','Long identifier'=>$unbroken],'rows'=>[],'graphs'=>[$graph,$graph],'forecast'=>['source'=>'Synthetic forecast fixture','source_url'=>'https://example.invalid/','issued_at_utc'=>'2026-10-28 10:00:00','fetched_at_utc'=>'2026-10-28 11:00:00','stale_at_capture'=>false,'latitude'=>40,'longitude'=>-84,'periods'=>[]]]];
    for($i=1;$i<=65;$i++)$snapshot['data']['rows'][]=['Type'=>'Observed fixture','Location'=>'Fictional station '.$i,'Wind speed (mph)'=>'5','Gust (mph)'=>'Unknown','Wind FROM (degrees)'=>'180','Observed / valid (UTC)'=>'2026-10-28 12:00:00','Status'=>'Fixture'];
    for($i=1;$i<=24;$i++)$snapshot['data']['forecast']['periods'][]=['startTime'=>'2026-10-28 '.str_pad((string)($i-1),2,'0',STR_PAD_LEFT).':00:00','windSpeed'=>'5 mph','windDirection'=>'S','temperature'=>20,'temperatureUnit'=>'C','shortForecast'=>'Synthetic forecast condition '.$i,'probabilityOfPrecipitation'=>['value'=>$i===1?0:50,'unitCode'=>'wmoUnit:percent']];
    $render=static function(string $name,string $view,array $data)use($out):void{ob_start();\App\Core\View::render($view,$data,'print');file_put_contents($out.'/'.$name.'.html',ob_get_clean());};
    foreach([false,true] as $extended){
        $incident=$defaults('app/Views/incidents/report.php','incident')+$branding;
        $incident=array_replace($incident,$branding,['id'=>1,'name'=>'Synthetic incident '.($extended?'long':'short'),'incident_number'=>'TEST-ONLY-1','opened_at'=>'2026-10-28 12:00:00','type_name'=>'Exercise','status_name'=>'Draft','priority_name'=>'Low','record_classification'=>'Test','incident_commander'=>'Fictional operator','address'=>'','location_description'=>'','latitude'=>null,'longitude'=>null,'description'=>$extended?$long.' '.$unbroken:'Short initial report.']);
        $participants=[['organization_name'=>$extended?$unbroken:'Fictional mutual aid','participation_type'=>'mutual_aid','participation_status'=>'assigned','role_name'=>'Support','dispatched_at'=>'2026-10-28 12:00:00','arrived_at'=>'2026-10-28 12:15:00','released_at'=>'']];
        $activity=[];for($i=1;$i<=($extended?40:1);$i++)$activity[]=['created_at'=>'2026-10-28 12:00:00','activity_type'=>'Operational Note','content'=>'Entry '.$i.' '.($extended?str_repeat('Documented action. ',5):'Short note.'),'corrected_at'=>null,'author_name'=>'Fictional operator'];
        if($extended)$activity[0]['content'].=' Long activity identifier: '.str_repeat('TestActivityIdentifier',24);
        $narratives=$extended?[['organization_name'=>'Fictional agency','unit_name'=>'Unit 1','submitted_at'=>'2026-10-28 12:00:00','author_name'=>'Fictional operator','response_at'=>'','arrival_at'=>'','clear_at'=>'','narrative_text'=>$long]]:[];
        $photos=$extended?[['id'=>1,'caption'=>'Synthetic portrait','original_name'=>'portrait.png','created_at'=>'2026-10-28 12:00:00','uploader_name'=>'Fixture'],['id'=>2,'caption'=>'Synthetic landscape','original_name'=>'landscape.png','created_at'=>'2026-10-28 12:00:00','uploader_name'=>'Fixture']]:[];
        $otherAttachments=[];$mapSummary=null;
        $render('incident-'.($extended?'long':'short'),'incidents/report',compact('incident','participants','activity','narratives','photos','otherAttachments','mapSummary'));
        $report=$defaults('modules/eoc-coordination/Views/sitreps/report.php','report');
        $report=array_replace($report,$branding,['report_number'=>'TEST-SITREP-1','title'=>'Synthetic situation report','workflow_status'=>'draft','revision_number'=>1,'distribution_classification'=>'internal','record_classification'=>'Test','period_start'=>'2026-10-28 00:00:00','period_end'=>'2026-10-28 12:00:00']);
        foreach(['executive_summary','current_situation','impacts','actions_completed','planned_actions','resource_status','unmet_needs','weather_summary'] as $key)$report[$key]=$extended?substr($long,0,1400):'Short fictional report section.';
        $details=['prepared_name'=>'Fictional operator','declaration_status'=>'not_reported','weather_snapshots'=>$extended?[$snapshot]:[],'photos'=>$extended?[$photo,$photo,$photo]:[]];
        $report['reporting_details_json']=json_encode($details,JSON_THROW_ON_ERROR);
        $reportPhotos=$details['photos'];$cocorahsCopies=[];
        $render('sitrep-'.($extended?'long':'short'),'sitreps/report',compact('report','reportPhotos','cocorahsCopies'));
        if(!$extended){
            foreach(['executive_summary','current_situation','impacts','actions_completed','planned_actions','resource_status','unmet_needs','weather_summary'] as $key)$report[$key]='';
            $render('sitrep-empty','sitreps/report',compact('report','reportPhotos','cocorahsCopies'));
        }
    }
    $activation=array_replace($defaults('modules/eoc-coordination/Views/eoc/report.php','activation'),$branding,['id'=>1,'name'=>'Synthetic long EOC report','activation_number'=>'TEST-EOC-1','status'=>'Activated','activation_level'=>'Monitoring','record_classification'=>'Test','activated_at'=>'2026-10-28 12:00:00','deactivated_at'=>null,'eoc_manager'=>'Fictional operator','location'=>'Fictional EOC']);
    foreach(['objectives','priorities','situation_summary','unmet_needs','planned_actions'] as $key)$activation[$key]=substr($long,0,1800);
    $periods=$incidents=[];$render('eoc-long','eoc/report',compact('activation','periods','incidents'));
    $owner=['name'=>'Fictional Test Agency','logo_file'=>'fixture.png'];
    ob_start();\App\Core\View::renderModule('weather','snapshot',compact('snapshot','owner'),'print');file_put_contents($out.'/weather-long.html',ob_get_clean());
    $metrics=[];foreach(['response_seconds','arrival_seconds','scene_seconds','total_seconds'] as $key)$metrics[$key]=['average'=>60,'sample'=>1,'excluded'=>0];
    foreach(['bar','table'] as $style){
        $report=['filters'=>['start'=>'2026-10-01','end'=>'2026-10-28','chart_style'=>$style],'branding'=>['id'=>1,'name'=>'Fictional agency'],'summary'=>['incidents'=>50,'open'=>20,'closed'=>30,'mutual_aid_assignments'=>2,'metrics'=>$metrics],'groups'=>['organization'=>['Fictional agency'=>50],'type'=>[],'status'=>['Open'=>20,'Closed'=>30],'priority'=>['Low'=>50]],'rows'=>[]];
        for($i=1;$i<=35;$i++)$report['groups']['type']['Synthetic type '.$i]=1;
        ob_start();\App\Core\View::renderModule('reports-analytics','incident-print',compact('report'),'print');file_put_contents($out.'/volume-'.$style.'.html',ob_get_clean());
    }
    $assessment=array_replace($defaults('modules/damage-assessment/Views/report.php','assessment'),$branding,['assessment_uuid'=>'TEST-ONLY-ASSESSMENT','record_version'=>1,'status'=>'draft','assessment_type'=>'residential','severity'=>'minor','verified_severity'=>null,'address'=>'Synthetic assessment','incident_number'=>'TEST-ONLY-1','incident_name'=>'Synthetic incident','deleted_at'=>null,'field_notes'=>substr($long,0,2200)]);
    foreach(['immediate_hazards','utility_conditions','needs_referrals'] as $key)$assessment[$key]='Synthetic conditions only.';
    $photos=[];for($i=1;$i<=5;$i++)$photos[]=['id'=>$i,'caption'=>'Synthetic photo '.$i,'view_category'=>'exterior','captured_at'=>'2026-10-28 12:00:00','latitude'=>null,'longitude'=>null,'gps_accuracy_meters'=>null];
    $reviews=[];ob_start();\App\Core\View::renderModule('damage-assessment','report',compact('assessment','photos','reviews'),'print');file_put_contents($out.'/damage-long.html',ob_get_clean());
    $observed=$snapshot;unset($observed['data']['forecast']);$observed['title']='Observations only fixture';
    ob_start();\App\Core\View::renderModule('weather','snapshot',['snapshot'=>$observed,'owner'=>$owner],'print');file_put_contents($out.'/weather-observed.html',ob_get_clean());
    $forecastOnly=$snapshot;$forecastOnly['data']['rows']=[];$forecastOnly['data']['graphs']=[];$forecastOnly['title']='Forecast only fixture';
    ob_start();\App\Core\View::renderModule('weather','snapshot',['snapshot'=>$forecastOnly,'owner'=>$owner],'print');file_put_contents($out.'/weather-forecast-only.html',ob_get_clean());
    require ROOT_PATH.'/modules/hazmat/src/RegulatoryCatalog.php';
    $catalog=new \Modules\Hazmat\RegulatoryCatalog(null,false);$reference=$catalog->export($catalog->find('0e2305a31195-355'));$copies=[];
    for($i=1;$i<=4;$i++){
        $payload=['format'=>'opshub-hazmat-evidence-v1','organization_id'=>1,'is_restricted'=>false,'target_type'=>'incident','target_id'=>1,'captured_by'=>1,'captured_by_name'=>'Fictional operator','captured_at_utc'=>'2026-10-30 12:00:00','context'=>'Reference '.$i.' '.str_repeat('ContextToken',40),'reference'=>$reference];
        $json=json_encode($payload,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $copies[]=['organization_id'=>1,'is_restricted'=>0,'target_type'=>'incident','target_id'=>1,'snapshot_json'=>$json,'snapshot_sha256'=>hash('sha256',$json)];
    }
    ob_start();echo '<h1>Synthetic HazMat pagination report</h1><p>Public catalog values with fictional capture metadata and context.</p>';\App\Core\HazmatEvidence::render($copies);$content=ob_get_clean();$data=[];
    ob_start();require ROOT_PATH.'/app/Views/layouts/print.php';file_put_contents($out.'/hazmat-long.html',ob_get_clean());
    echo "13 synthetic reports rendered through real templates and print layout; no private configuration, provider or operational data loaded.\n";
}
