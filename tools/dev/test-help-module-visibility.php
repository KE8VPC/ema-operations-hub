<?php
declare(strict_types=1);
namespace App\Core { final class Auth {public static array $denied=[];public static function can(string $permission):bool{return !in_array($permission,self::$denied,true);}} }
namespace {
require dirname(__DIR__,2).'/modules/help-center/src/GuideVisibility.php';
use Modules\HelpCenter\GuideVisibility;use App\Core\Auth;
$guides=array_merge(require dirname(__DIR__,2).'/modules/help-center/guides.php',require dirname(__DIR__,2).'/modules/help-center/integration-guides.php',require dirname(__DIR__,2).'/modules/help-center/single-agency-guides.php');
$core=array_values(array_filter($guides,static fn($guide)=>GuideVisibility::available($guide,['help-center'=>[]])));
function check(bool $ok,string $label):void{if(!$ok)throw new \RuntimeException($label);echo "PASS $label\n";}
check(!GuideVisibility::available(['permission'=>'river_gauges.view'],['help-center'=>[]]),'river guides hidden when river module disabled');
check(!GuideVisibility::available(['permission'=>'cocorahs.view'],['help-center'=>[]]),'CoCoRaHS guides hidden when precipitation monitoring is disabled');
check(GuideVisibility::available(['permission'=>'cocorahs.view'],['cocorahs'=>[]]),'CoCoRaHS guides shown when precipitation monitoring is enabled');
check(!GuideVisibility::available(['permission'=>'epcr.view'],['help-center'=>[]]),'ePCR guides hidden when ePCR module disabled');
check(GuideVisibility::available(['permission'=>'river_gauges.view'],['river-gauges'=>[]]),'river guides restored with module');
check(count($core)>0&&count($core)<count($guides),'disabled module guides removed while core help remains');
$titles=array_column($core,'title');check(!in_array('Agency NERIS reporting suggestions',$titles,true)&&!in_array('Reference lookup',$titles,true),'mixed-permission module topics correctly hidden');
foreach($core as $guide)check(!preg_match('/^(river_gauges|epcr|neris_reports|eoc|eoc_status|sitreps|pager_audio|mapping|weather_alerts|damage_assessment|active911|situational_awareness|reports|procedures)\./',$guide['permission']??''),'core-only topic: '.$guide['title']);
check(GuideVisibility::available(['permission'=>'neris_reports.view'],['neris-reporting'=>[]]),'enabled module topic restored');Auth::$denied=['neris_reports.view'];check(!GuideVisibility::available(['permission'=>'neris_reports.view'],['neris-reporting'=>[]]),'enabled module still requires permission');
$reference=['permission'=>'','modules_any'=>['safety-references'=>'safety_references.view','emergency-response-guidebook'=>'erg.view']];check(GuideVisibility::available($reference,['emergency-response-guidebook'=>[]]),'reference topic allowed for enabled ERG');Auth::$denied=['erg.view'];check(!GuideVisibility::available($reference,['emergency-response-guidebook'=>[]]),'reference topic respects permission');
check(count(array_filter($core,static fn($guide)=>($guide['section']??'operations')==='integration'))>0,'core integration guides preserved');
$gpims=current(array_filter($guides,static fn($guide)=>$guide['title']==='GPIMS inventory, usage and checkout'));
Auth::$denied=[];check(!GuideVisibility::available($gpims,['help-center'=>[]]),'GPIMS guide hidden when its module is disabled');
check(GuideVisibility::available($gpims,['gpims'=>[]]),'GPIMS guide shown for an enabled module and authorized reader');
Auth::$denied=['gpims.view'];check(!GuideVisibility::available($gpims,['gpims'=>[]]),'GPIMS guide requires inventory viewing permission');
}
