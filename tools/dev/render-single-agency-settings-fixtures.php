<?php
declare(strict_types=1);
namespace App\Core {
    class Auth {public static function user():array{return ['id'=>7,'organization_id'=>1,'organization_name'=>'Fictional Test Agency'];}public static function isSystemAdmin():bool{return true;}public static function can(string $permission):bool{return true;}}
    class SingleAgencyMode {public static function organizationId():int{return 1;}public static function enabled():bool{return true;}}
    class Csrf {public static function field():string{return '<input type="hidden" name="_csrf" value="local-fixture">';}}
    class Url {public static function to(string $path):string{return '/hub/'.$path;}}
    class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}}
    class HubSearch {public static function types():array{return ['incidents'=>'Incidents'];}}
    class Migrations {const APP_VERSION='fixture';}
    class Settings {public static function get(string $key,mixed $default=''):mixed{return $default;}}
    class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
    class AgencyModules {public static function preference(string $id,int $org):bool{return true;}public static function allows(string $id,int $org):bool{return true;}}
    class ModuleRegistry {
        public static function enabled():array{return ['weather-alerts'=>['name'=>'Alerts'],'wind-conditions'=>['name'=>'Wind'],'cocorahs'=>['name'=>'CoCoRaHS'],'agency-sharing'=>['name'=>'Agency links'],'active911-cad'=>['name'=>'Active911'],'situational-awareness'=>['name'=>'Dashboard'],'operational-map'=>['name'=>'Maps']];}
        public static function available():array{return self::enabled();}public static function get(string $id):array{return self::enabled()[$id]??[];}
    }
    class WeatherPreferences {const SECTIONS=['weather-alerts'=>'Alerts','river-gauges'=>'River gauges','cocorahs'=>'CoCoRaHS','wind-conditions'=>'Wind and conditions'];public static function canConfigure(string $id):bool{return true;}public static function counties(string $raw):array{return explode(',',$raw);}}
}
namespace Modules\UtilityOutages {class Providers {const SOURCES=['fictional'=>['name'=>'Fictional provider']];}class Store {public static function cache(string $key):array{return ['payload'=>['counties'=>['AUGLAIZE'=>0]]];}}}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/Scheduler.php';
    set_error_handler(static function($severity,$message,$file,$line){throw new ErrorException($message,0,$severity,$file,$line);});
    App\Core\Database::$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    App\Core\Database::$pdo->exec("CREATE TABLE scheduled_jobs(job_key TEXT,is_enabled INT,allow_pseudo_cron INT);INSERT INTO scheduled_jobs VALUES('wind_observation_poll',0,0),('weather_alert_poll',0,0),('cocorahs_daily_poll',0,0),('utility_outage_poll',0,0)");
    $output=ROOT_PATH.'/outputs/single-agency-settings-fixtures';if(!is_dir($output))mkdir($output,0777,true);
    $render=static function(string $name,string $path,array $data)use($output):void{
        extract($data);ob_start();require ROOT_PATH.'/'.$path;$body=ob_get_clean();
        file_put_contents($output.'/'.$name.'.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="../bootstrap-5.3.8-ui-test.css"></head><body><main class="container py-4">'.$body.'</main></body></html>');
    };
    $extensions=[];foreach(['help-center','weather','hazmat','incident-tool','incompatible'] as $id)$extensions[]=['id'=>$id,'name'=>$id,'type'=>'module','version'=>'1.0','core'=>$id==='help-center','compatible'=>$id!=='incompatible','dependencies'=>$id==='incident-tool'?['weather']:[]];
    $render('installer','app/Views/installer.php',['ready'=>true,'checks'=>[['PHP 8.1 or newer',true],['PDO MySQL',true],['Writable storage',true],['JSON extension',true]],'detectedPath'=>'/hub','detectedUrl'=>'https://example.invalid/hub','extensions'=>$extensions]);
    $render('wind','modules/wind-conditions/Views/settings.php',['org'=>1,'config'=>['latitude'=>40.5,'longitude'=>-84.2,'checks_enabled'=>false],'stations'=>[]]);
    $render('weather','modules/weather/Views/settings-home.php',['agency'=>['id'=>1,'name'=>'Fictional Test Agency']]);
    $render('alerts','modules/weather/Views/settings.php',['agency'=>['id'=>1,'name'=>'Fictional Test Agency'],'selectedSection'=>'weather-alerts','alerts'=>['state'=>'OH','ugc'=>'OHC011','checks_enabled'=>false],'coco'=>[],'stations'=>[],'alertContact'=>'admin@example.invalid','alertJob'=>['interval_seconds'=>300]]);
    $render('cocorahs','modules/weather/Views/settings.php',['agency'=>['id'=>1,'name'=>'Fictional Test Agency'],'selectedSection'=>'cocorahs','alerts'=>[],'coco'=>['state'=>'OH','counties'=>'AZ','checks_enabled'=>false],'stations'=>[['county_code'=>'AZ','station_number'=>'OH-AZ-1','station_name'=>'Fictional station','agency_selected'=>true]]]);
    $render('utility','modules/utility-outages/Views/settings.php',['org'=>1,'organizations'=>[],'organizationName'=>'Fictional Test Agency','config'=>['providers'=>['fictional'=>['AUGLAIZE']],'checks_enabled'=>false],'discovery'=>null]);
    $jobs=[];foreach(['wind_observation_poll','utility_outage_poll','cocorahs_daily_poll'] as $key)$jobs[]=['job_key'=>$key,'display_name'=>$key,'is_enabled'=>0,'allow_pseudo_cron'=>0,'interval_seconds'=>300,'last_completed_at'=>null,'next_run_at'=>null,'last_result'=>null];
    $render('scheduler','app/Views/admin/scheduled-jobs.php',['jobs'=>$jobs,'runs'=>[],'enabled'=>false,'checkInterval'=>60]);
    $manualAgencies=[['id'=>1,'name'=>'Fictional Mutual Aid Agency','abbreviation'=>'FMA','notes'=>'Local directory record','is_active'=>1]];
    $render('directory','app/Views/admin/participating-agencies.php',['ready'=>true,'agencies'=>$manualAgencies]);
    $render('participation','app/Views/incidents/participating-agencies.php',['participants'=>[],'canManage'=>true,'incident'=>['id'=>1],'participationReady'=>true,'participatingAgencies'=>$manualAgencies]);
    $render('links','modules/agency-sharing/Views/settings.php',['agencies'=>$manualAgencies,'links'=>[1=>'https://agency.example/hub']]);
    $render('agency-field','app/Views/shared/installation-agency.php',[]);
    $render('search','app/Views/search.php',['agencies'=>[['id'=>1,'name'=>'Fictional Test Agency']],'query'=>'','type'=>'','agency'=>0,'groups'=>[]]);
    $render('eoc-resource','modules/eoc-coordination/Views/eoc/resource-status.php',['resourceRequests'=>[],'activation'=>['id'=>1,'organization_id'=>1,'organization_name'=>'Fictional Test Agency','voided_at'=>null],'editingResourceRequest'=>null,'periods'=>[]]);
    $render('pager-identities','plugins/pager-audio/Views/candidates.php',['filter'=>'pending','counts'=>['pending'=>1,'approved'=>0,'closed'=>0,'all'=>1],'candidates'=>[['id'=>1,'filename_key'=>'fictional','suggested_name'=>'Fictional identity','status'=>'pending','first_detected_at'=>'2026-10-26','last_detected_at'=>'2026-10-26','detection_count'=>1,'review_notes'=>'','recordings'=>[]]],'organizations'=>[['id'=>1,'name'=>'Fictional Test Agency']]]);
    $render('agency-admin','app/Views/admin/agency-administration.php',['organization'=>['id'=>1,'name'=>'Fictional Test Agency','allow_shared_dispatch_incident_creation'=>1],'counts'=>['maps'=>0,'documents'=>0,'connections'=>0],'nerisModuleEnabled'=>true,'nerisIdentity'=>['external_entity_id'=>'FD00000003']]);
    echo "Fifteen real single-agency templates rendered with strict PHP error handling; fictional data only.\n";
}
