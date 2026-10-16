<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static function can($p){return true;}public static function isSystemAdmin(){return true;}}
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
$closure=['id'=>0,'ohgo_id'=>0,'organization_id'=>1,'name'=>'Main Street','incident_id'=>null,'reason'=>'Flooding','description'=>'Internal notes','start_latitude'=>40.5,'start_longitude'=>-84.3,'end_latitude'=>'','end_longitude'=>'','effective_at'=>'2026-10-06T12:00','expected_reopen_at'=>'','is_active'=>1];$organizations=[['id'=>1,'name'=>'Fixture agency']];$incidents=[];$settings=[];$publicAvailable=true;$publication=null;ob_start();require $root.'/modules/operational-map/Views/road-closure-form.php';$html=ob_get_clean();check(str_contains($html,'name="make_public"')&&str_contains($html,'No separate approval is needed'),'Immediate checkbox guidance');check(str_contains($html,'name="public_description"'),'Separate public note');
file_put_contents($root.'/outputs/closure-public-fixture.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="p-3">'.$html.'</body></html>');echo "Closure UI: $checks view checks passed.\n";
}
