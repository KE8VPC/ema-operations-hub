<?php
declare(strict_types=1);
namespace App\Core {final class Settings {public static array $values=[];public static function get(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}}
namespace {
require dirname(__DIR__,2).'/modules/operational-map/src/MapData.php';require dirname(__DIR__,2).'/modules/operational-map/src/MapInitialView.php';
use Modules\OperationalMap\MapInitialView;
$n=0;function check(bool $ok):void{global $n;if(!$ok)throw new RuntimeException('Initial map view check failed');$n++;}
$site=['default_latitude'=>'45.25','default_longitude'=>'-100.5','default_zoom'=>'7'];$workspace=['default_latitude'=>'12.5','default_longitude'=>'34.5','default_zoom'=>'13'];
check(MapInitialView::resolve($workspace,$site)===['latitude'=>12.5,'longitude'=>34.5,'zoom'=>13.0]);check(MapInitialView::resolve([],$site)===['latitude'=>45.25,'longitude'=>-100.5,'zoom'=>7.0]);
check(MapInitialView::resolve([],[])===['latitude'=>0.0,'longitude'=>0.0,'zoom'=>1.0]);check(MapInitialView::resolve(['default_latitude'=>0,'default_longitude'=>0],[])['zoom']===9.0);
foreach(['','bogus',null,true,INF,91,-91,[]] as $bad)check(MapInitialView::resolve(['default_latitude'=>$bad,'default_longitude'=>30],$site)['latitude']===45.25);
foreach(['',null,181,-181,INF] as $bad)check(MapInitialView::resolve(['default_latitude'=>30,'default_longitude'=>$bad],$site)['longitude']===-100.5);
check(MapInitialView::resolve(['default_latitude'=>90,'default_longitude'=>180,'default_zoom'=>22],[])['zoom']===22.0);
check(MapInitialView::resolve(['default_latitude'=>-90,'default_longitude'=>-180,'default_zoom'=>0],[])['zoom']===9.0);
App\Core\Settings::$values=['mapping.default_latitude'=>'45.25','mapping.default_longitude'=>'-100.5','mapping.default_zoom'=>'7'];check(MapInitialView::resolve([])===MapInitialView::resolve([],$site));
App\Core\Settings::$values=[];check(MapInitialView::resolve([])['zoom']===1.0);
echo "$n map default precedence, validation and real display-settings checks passed.\n";
}
