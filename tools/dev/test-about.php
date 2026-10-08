<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $signedIn=true;public static function requireLogin():void{if(!self::$signedIn)throw new \RuntimeException('Sign in');}public static function user(){return ['name'=>'Fixture User','organization_name'=>'Fixture Agency'];}public static function can($p){return true;}public static function isSystemAdmin(){return true;}}
 class Appearance {public static function current(){return ['theme'=>'classic','layout'=>getenv('ABOUT_LAYOUT')?:'left','logo_url'=>null,'brand_name'=>'Operations Hub','agency_name'=>''];}}
 class Config {public static function get($key,$fallback=null){return $key==='app.name'?'Operations Hub':$fallback;}}
 class Csrf {public static function field(){return '<input type="hidden" name="_csrf" value="fixture">';}}
 class Migrations {const APP_VERSION='fixture';public static function pending(){return [];}}
 class ModuleMigrator {public static function pending(...$args){return [];}}
 class ModuleRegistry {public static function enabled(){return ['eoc-coordination'=>['enabled'=>true],'help-center'=>['enabled'=>true]];}public static function navigation(){return [['module_id'=>'operational-map','url'=>'operational-map','label'=>'Maps','permission'=>'mapping.view']];}public static function all(){return [];}}
 class Request {public static function path(){return '/about';}}
 class SafeHtml {public static function footer($s){return $s;}}
 class Session {public static function pullFlash($s){return null;}}
 class Settings {public static function get($s,$d=null){return $d;}}
 class Url {public static function to($s){return '/EOCHUB/'.ltrim($s,'/');}}
 class View {public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function render($name,$data=[]){extract($data);ob_start();require ROOT_PATH.'/app/Views/'.$name.'.php';$content=ob_get_clean();require ROOT_PATH.'/app/Views/layouts/app.php';}}
}
namespace {
define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Controllers/AboutController.php';$c=new App\Controllers\AboutController();App\Core\Auth::$signedIn=false;$denied=false;try{$c->index();}catch(RuntimeException){$denied=true;}if(!$denied)throw new RuntimeException('Anonymous route not denied');App\Core\Auth::$signedIn=true;
ob_start();$c->index();$html=ob_get_clean();$dom=new DOMDocument();@$dom->loadHTML($html);$xp=new DOMXPath($dom);$links=$xp->query('//nav[@aria-label="Primary navigation"]//a[contains(@class,"nav-link")]');$last=$links->item($links->length-1);if(trim($last->textContent)!=='About'||$last->getAttribute('aria-current')!=='page')throw new RuntimeException('About must be last and active');
foreach(['Mike Beam','OpenAI Codex','Current capabilities','Future development','The Bootstrap Authors','MapLibre contributors','2009 Kazuhiko Arase','OpenStreetMap contributors'] as $text)if(!str_contains($html,$text))throw new RuntimeException('Missing '.$text);
if(str_contains($html,'license notice is missing'))throw new RuntimeException('Incomplete notices');
file_put_contents(ROOT_PATH.'/outputs/about-fixture-'.(getenv('ABOUT_LAYOUT')?:'left').'.html',$html);echo "About: sign-in guard, last/active navigation, content and three license notices passed.\n";
}
