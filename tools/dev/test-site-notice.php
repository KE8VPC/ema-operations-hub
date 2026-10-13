<?php
namespace App\Core {
 class Settings {static string $value='{}';static function get($k,$d=null){return self::$value;}}
 class View {static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
 class Auth {static bool $admin=false;static function requireLogin(){}static function isSystemAdmin(){return self::$admin;}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/HttpException.php';require ROOT_PATH.'/app/Core/SiteNotice.php';require ROOT_PATH.'/app/Controllers/SiteNoticeController.php';
 $n=0;$check=function($v)use(&$n){if(!$v)throw new RuntimeException('Check failed');$n++;};
 $check(App\Core\SiteNotice::current()['message']===''&&!App\Core\SiteNotice::current()['enabled']);
 foreach([['enabled'=>'1','message'=>''],['message'=>'text','style'=>'bad'],['message'=>str_repeat('a',3001)]] as $input){try{App\Core\SiteNotice::validate($input);throw new RuntimeException('Invalid input accepted');}catch(App\Core\HttpException $e){$check($e->status===422);}}
 $check(!App\Core\SiteNotice::validate(['message'=>'saved','enabled'=>'0'])['enabled']);
 try{(new App\Controllers\SiteNoticeController())->index();throw new RuntimeException('Agency accessed settings');}catch(App\Core\HttpException $e){$check($e->status===403);}
 $render=function(){ob_start();require ROOT_PATH.'/app/Views/partials/site-notice.php';return ob_get_clean();};$check(trim($render())==='');
 App\Core\Settings::$value=json_encode(App\Core\SiteNotice::validate(['enabled'=>'1','title'=>'<b>test</b>','message'=>"<script>alert(1)</script>\nsecond line",'style'=>'warning']));$html=$render();$check(str_contains($html,'alert-warning')&&!str_contains($html,'<script>')&&str_contains($html,'&lt;script&gt;')&&str_contains($html,'d-print-none'));
 App\Core\Settings::$value=json_encode(['enabled'=>false,'message'=>'saved']);$check(trim($render())==='');echo "$n site notice validation, access and rendering checks passed.\n";
}
