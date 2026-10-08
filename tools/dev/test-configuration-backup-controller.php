<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $admin=false;public static function requireLogin():void{}public static function isSystemAdmin():bool{return self::$admin;}public static function user(){return ['id'=>1,'organization_id'=>1];}}
 class Csrf {public static bool $ok=false;public static function verify(){if(!self::$ok)throw new HttpException(419,'CSRF rejected');}public static function field(){return '';}}
 class Session {public static array $values=[];public static function get($key){return self::$values[$key]??null;}public static function forget($key){unset(self::$values[$key]);}}
 class View {public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function render($view,$values){extract($values);require ROOT_PATH.'/app/Views/'.$view.'.php';}}
 class Url {public static function to($v){return '/EOCHUB/'.$v;}}
}
namespace {
define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/HttpException.php';require ROOT_PATH.'/app/Core/ConfigurationBackup.php';require ROOT_PATH.'/app/Controllers/ConfigurationBackupController.php';$c=new App\Controllers\ConfigurationBackupController();$n=0;
function rejected($fn,$code){global $n;try{$fn();}catch(App\Core\HttpException $e){if($e->status===$code){$n++;return;}throw $e;}throw new RuntimeException('Action should be denied');}
foreach(['index','download','preview','restore','cancel'] as $method)rejected(fn()=>$c->$method(),403);
App\Core\Auth::$admin=true;foreach(['download','preview','restore','cancel'] as $method)rejected(fn()=>$c->$method(),419);
App\Core\Csrf::$ok=true;$_FILES=['configuration_backup'=>['error'=>UPLOAD_ERR_OK,'tmp_name'=>__FILE__,'size'=>10]];rejected(fn()=>$c->preview(),422);
$_POST=['confirmation'=>'wrong'];rejected(fn()=>$c->restore(),422);$_POST=['confirmation'=>'RESTORE'];App\Core\Session::$values=['configuration_restore'=>['expires'=>time()-1,'user_id'=>1,'token'=>'invalid']];rejected(fn()=>$c->restore(),409);
$preview=['agencies'=>['<script>unsafe</script>'],'settings'=>1,'credentials'=>true,'counts'=>['organizations'=>1],'errors'=>['<script>blocked</script>']];ob_start();require ROOT_PATH.'/app/Views/admin/configuration-backup.php';$html=ob_get_clean();if(str_contains($html,'<script>unsafe</script>')||str_contains($html,'<script>blocked</script>'))throw new RuntimeException('Preview text not escaped');$n++;
file_put_contents(ROOT_PATH.'/outputs/configuration-backup-preview-fixture.html',$html);echo "Configuration backup controller: $n authorization, CSRF, upload, expiry, confirmation and escaped-preview checks passed.\n";
}
