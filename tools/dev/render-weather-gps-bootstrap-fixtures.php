<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static function realUser():array{return self::user();}public static function user():array{return ['id'=>7,'name'=>'Fictional operator','organization_id'=>1,'organization_name'=>'Fictional agency'];}public static function can(string $p):bool{return true;}public static function isSystemAdmin():bool{return true;}public static function check():bool{return true;}}
 class Appearance {public static string $layout='sidebar';public static function current():array{return ['theme'=>'default','layout'=>self::$layout,'logo_url'=>'','brand_name'=>'OPSHUB','agency_name'=>'Fictional agency'];}}
 class Config {public static string $base='/hub';public static function get(string $key,mixed $default=null):mixed{return $key==='app.name'?'OPSHUB':$default;}}
 class Url {public static function to(string $p=''):string{return Config::$base.'/'.ltrim($p,'/');}public static function detectBasePath():string{return Config::$base;}}
 class Csrf {public static function field():string{return '<input type="hidden" name="_csrf" value="fixture-only">';}}
 class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
 class Migrations {const APP_VERSION='1.3.57';public static function pending():array{return [];}}
 class ModuleMigrator {public static function pendingWithComponents(array $m):array{return [];}}
 class ModuleRegistry {public static function available():array{return array_fill_keys(['incidents','reports-analytics','weather','wind-conditions','weather-alerts','agency-procedures','eoc-coordination','help-center'],[]);}public static function availableCatalog():array{return [];}public static function navigation():array{return [['module_id'=>'reports-analytics','label'=>'Reports','url'=>'reports','permission'=>'reports.view'],['module_id'=>'help-center','label'=>'Help','url'=>'help'],['module_id'=>'weather','label'=>'Weather overview','url'=>'weather'],['module_id'=>'wind-conditions','label'=>'Wind and conditions','url'=>'weather/wind'],['module_id'=>'weather','label'=>'Weather','url'=>'agency-admin/weather'],['module_id'=>'agency-procedures','label'=>'All documents','url'=>'procedures']];}}
 class Request {public static string $path='/incidents/create';public static function path():string{return self::$path;}}
 class Session {public static function pullFlash(string $type):?string{return null;}}
 class Settings {public static function get(string $key,mixed $default=''):mixed{return $default;}}
 class SiteIdentity {public static function legacyLabel(string $v):string{return $v;}}
 class HubSearch {public static function types():array{return ['incidents'=>'Incidents'];}}
 class AgencyWorkspace {public static function support():bool{return false;}}
 class AgencyPreview {public static function active():bool{return false;}}
 class SingleAgencyMode {public static function enabled():bool{return true;}public static function organizationId():int{return 1;}}
 class SiteNotice {public static function current():array{return [];}}
 class SafeHtml {public static function footer(string $v):string{return htmlspecialchars($v,ENT_QUOTES,'UTF-8');}}
 class FieldBrowserContext {public static function current():array{return ['user_id'=>7,'organization_id'=>1,'key'=>'fictional-field-context','stamp'=>1,'scope'=>'fictional-7-1','worker'=>'https://opshub.test'.Config::$base.'/field-assessment'];}}
 class ReportBranding {public static function fromData(array $data):array{return [];}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/AdministrationNavigation.php';require ROOT_PATH.'/app/Core/PrimaryNavigation.php';require ROOT_PATH.'/app/Core/WeatherEvidence.php';require ROOT_PATH.'/app/Core/WeatherForecast.php';
 set_error_handler(static function($level,$message,$file,$line){throw new ErrorException($message,0,$level,$file,$line);});
 $output=ROOT_PATH.'/outputs/weather-gps-bootstrap-fixtures';if(!is_dir($output))mkdir($output,0750,true);
 $render=static function(string $file,string $layoutFile,string $content,array $data=[])use($output):void{extract($data);ob_start();require ROOT_PATH.'/app/Views/layouts/'.$layoutFile.'.php';file_put_contents($output.'/'.$file.'.html',ob_get_clean());};
 $demo='<h1>Local Bootstrap layout fixture</h1><button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#fixture-collapse">Toggle sample panel</button><div id="fixture-collapse" class="collapse">Sample panel opened</div><button class="btn btn-secondary" type="button" data-bs-toggle="modal" data-bs-target="#fixture-modal">Open sample dialog</button><div class="modal fade" id="fixture-modal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h2>Sample dialog</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close sample dialog"></button></div><div class="modal-body">Local Bootstrap behavior</div></div></div></div>';
 foreach([''=> 'root','/hub'=>'sub'] as $base=>$suffix){App\Core\Config::$base=$base;
  foreach(['app','guest','public','installer','print','embed','appearance-preview','wallboard'] as $layout)$render($layout.'-'.$suffix,$layout,$demo,['detectedPath'=>$base,'theme'=>'default','layout'=>'top']);
  $render('dashboard-'.$suffix,'app',(static function():string{$metrics=['Active operational incidents'=>0];$metricLinks=['Active operational incidents'=>'incidents'];$installationProfile='';$updateRequired=false;$recent=$attention=[];$activeEoc=$formalStatus=null;$weatherFeed=$riverFeed=['present'=>false];ob_start();require ROOT_PATH.'/app/Views/dashboard.php';return ob_get_clean();})());
  foreach([false,true] as $editing){$incident=$editing?['id'=>42,'name'=>'Existing fictional incident','organization_id'=>1,'organization_name'=>'Fictional agency','latitude'=>'40','longitude'=>'-84']:null;$organizations=[['id'=>1,'name'=>'Fictional agency']];$types=$statuses=$priorities=[['id'=>1,'name'=>'Test']];ob_start();require ROOT_PATH.'/app/Views/incidents/form.php';$content=ob_get_clean();$render(($editing?'incident-edit':'incident-create').'-'.$suffix,'app',$content);}
  $org=1;$organizations=[];$config=[];$current=$manual=$graphs=[];$forecast=['issued_at_utc'=>gmdate('Y-m-d H:i:s'),'latitude'=>40,'longitude'=>-84,'data'=>['periods'=>[['startTime'=>'2026-10-27 01:00:00','windSpeed'=>'5 mph','windDirection'=>'SW','temperature'=>20,'temperatureUnit'=>'C','shortForecast'=>'Cloudy','probabilityOfPrecipitation'=>['value'=>0,'unitCode'=>'wmoUnit:percent']]]]];ob_start();require ROOT_PATH.'/modules/wind-conditions/Views/index.php';$content=ob_get_clean();$render('wind-'.$suffix,'app',$content);
  $frozen=['source_kind'=>'wind','title'=>'Fictional weather snapshot','captured_at'=>'2026-10-26 20:00:00','data'=>['facts'=>['Forecast selection'=>'Included separately'],'rows'=>[['Type'=>'Observed: NWS','Speed'=>'5 mph']],'graphs'=>[],'forecast'=>['source'=>'National Weather Service hourly forecast','source_url'=>'https://api.weather.gov/','issued_at_utc'=>'2026-10-26 19:00:00','fetched_at_utc'=>'2026-10-26 19:05:00','latitude'=>40,'longitude'=>-84,'periods'=>$forecast['data']['periods']]]];ob_start();App\Core\WeatherEvidence::render([$frozen]);$content=ob_get_clean();$render('forecast-report-'.$suffix,'print',$content);
 }
 echo "26 real layout/form/report fixtures rendered at root and /hub paths; no private configuration loaded.\n";
}
