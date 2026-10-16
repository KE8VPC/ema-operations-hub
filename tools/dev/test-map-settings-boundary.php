<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static bool $site=false;public static bool $allowed=true;public static function requirePermission(string $p):void{if(!self::$allowed)throw new HttpException(403,'Denied');}public static function isSystemAdmin():bool{return self::$site;}public static function user():array{return ['id'=>7,'organization_id'=>1];}}
 final class Settings {public static array $writes=[];public static function set(string $key,mixed $value,int $user):void{self::$writes[$key]=$value;}}
 final class Csrf {public static int $checks=0;public static function verify():void{self::$checks++;}}
 final class Audit {public static function log(...$args):void{}}
 final class Session {public static function flash(...$args):void{}}
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $p):never{throw new Redirect($p);}}
 final class View {public static int $renders=0;public static function renderModule(...$args):void{self::$renders++;}}
}
namespace Modules\OperationalMap {final class MapData {public static int $reads=0;public static function displaySettings():array{self::$reads++;return [];}public static function editableFacilities():array{return [];}}}
namespace {
use App\Core\{Auth,Settings,Csrf,View,HttpException,Redirect};use Modules\OperationalMap\MapData;
$root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/Request.php';require $root.'/modules/operational-map/src/Controllers/MapController.php';
$controller=new Modules\OperationalMap\Controllers\MapController();$_POST=['basemap_enabled'=>'1','openfreemap_style'=>'liberty','max_zoom'=>'18','default_zoom'=>'9','default_latitude'=>'40.5','default_longitude'=>'-84.3'];
$checks=0;function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
foreach(['settings','saveSettings'] as $method){$denied=false;try{$controller->$method();}catch(HttpException $e){$denied=$e->status===403;}catch(Redirect){}check($denied,'Agency mapping permission cannot use global '.$method);}
check(Settings::$writes===[]&&MapData::$reads===0&&View::$renders===0&&Csrf::$checks===0,'Agency rejection precedes shared settings reads/writes');
Auth::$site=true;$controller->settings();check(MapData::$reads===1&&View::$renders===1,'Site settings view retained');try{$controller->saveSettings();}catch(Redirect){}check(count(Settings::$writes)===6,'Six global display settings saved');check(Settings::$writes['mapping.default_longitude']==='-84.3'&&Settings::$writes['mapping.openfreemap_style']==='liberty','Valid map settings preserved');check(Csrf::$checks===1,'Site write retains CSRF');
Settings::$writes=[];$_POST['openfreemap_style']='https://unapproved.invalid/style.json';$denied=false;try{$controller->saveSettings();}catch(HttpException $e){$denied=$e->status===422;}check($denied&&Settings::$writes===[],'Provider style allowlist retained');
Auth::$allowed=false;foreach(['settings','saveSettings'] as $method){$denied=false;try{$controller->$method();}catch(HttpException $e){$denied=$e->status===403;}check($denied,'Management permission retained: '.$method);}
echo "$checks map settings boundary checks passed. No hosted settings changed.\n";
}
