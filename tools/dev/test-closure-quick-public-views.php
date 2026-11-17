<?php
declare(strict_types=1);
namespace App\Core {
 class SingleAgencyMode {public static bool $single=true;public static function enabled(){return self::$single;}public static function organizationId(){return 1;}}
 class Auth {public static bool $publisher=true;public static function user(){return ['id'=>1,'organization_name'=>'Fixture agency'];}public static function can($p){return $p!=='mapping.public_closures.manage'||self::$publisher;}public static function isSystemAdmin(){return true;}}
 class ModuleRegistry {public static function enabled(){return [];}public static function available(){return [];}}
 class Url {public static function to($p){return '/EOCHUB/'.$p;}}
 class View {public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
 class Csrf {public static function field(){return '<input type="hidden" name="_csrf" value="fixture">';}}
}
namespace {
$root=dirname(__DIR__,2);define('ROOT_PATH',$root);require $root.'/modules/operational-map/src/MapInitialView.php';$checks=0;$settings=[];
function check($ok,$label){global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
foreach(['incidents','public','facilities','gis','sar','combined'] as $workspace){$renderFeatures=[];$facilities=[];$incidents=[];$damageAssessments=[];$weatherAlerts=['features'=>[]];$ohgoTraffic=['features'=>[]];$sarIncidents=[];$sarIncidentId=0;$gisSources=[];$mapPayload='{}';$facilityEditBase='';ob_start();require $root.'/modules/operational-map/Views/index.php';$html=ob_get_clean();check(str_contains($html,'Add road closure')===in_array($workspace,['incidents','public'],true),'Scoped closure button '.$workspace);}
ob_start();require $root.'/modules/operational-map/Views/hub.php';$html=ob_get_clean();check(!str_contains($html,'Manage road closures'),'Maps landing no closure management');
$closure=['id'=>0,'ohgo_id'=>0,'organization_id'=>1,'name'=>'Main Street','incident_id'=>null,'reason'=>'Flooding','description'=>'Internal notes','start_latitude'=>40.5,'start_longitude'=>-84.3,'end_latitude'=>'','end_longitude'=>'','effective_at'=>'2026-10-06T12:00','expected_reopen_at'=>'','is_active'=>1];$organizations=[['id'=>1,'name'=>'Fixture agency']];$incidents=[];$settings=[];$publicAvailable=true;$publication=null;ob_start();require $root.'/modules/operational-map/Views/road-closure-form.php';$html=ob_get_clean();check(str_contains($html,'name="make_public"')&&str_contains($html,'Requires Manage public road closures permission'),'Immediate checkbox guidance');check(str_contains($html,'name="public_description"'),'Separate public note');
$publisherHtml=$html;check(!str_contains($html,'name="organization_id" required'),'Solo form has no agency selector');
App\Core\Auth::$publisher=false;ob_start();require $root.'/modules/operational-map/Views/road-closure-form.php';$html=ob_get_clean();check(!str_contains($html,'name="make_public"')&&!str_contains($html,'name="publication_settings_present"'),'Nonpublisher has no publication controls');
App\Core\SingleAgencyMode::$single=false;ob_start();require $root.'/modules/operational-map/Views/road-closure-form.php';$html=ob_get_clean();check(!str_contains($html,'<select class="form-select" name="organization_id"'),'Legacy mode flag cannot restore agency selection');$html=$publisherHtml;
file_put_contents($root.'/outputs/closure-public-fixture.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'.file_get_contents($root.'/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'</style></head><body class="p-3">'.$html.'</body></html>');echo "Closure UI: $checks view checks passed.\n";
}
