<?php
declare(strict_types=1);
// Controller unit tests with explicit test doubles, not browser/session acceptance.
namespace App\Core {
    final class HttpException extends \RuntimeException { public function __construct(public int $status,string $message){parent::__construct($message);} }
    final class Auth {public static bool $admin=true;public static bool $permission=true;public static function requirePermission(string $p):void{if(!self::$permission)throw new HttpException(403,'No permission');}public static function isSystemAdmin():bool{return self::$admin;}public static function user():array{return ['id'=>1];}}
    final class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'Invalid CSRF');}}
    final class Request {public static array $post=[];public static function input(string $key,mixed $default=null):mixed{return self::$post[$key]??$default;}}
    final class Config {public static function get(string $key,mixed $default=null):mixed{return 'America/New_York';}}
    final class Database {public static int $queries=0;public static function connection():self{return new self();}public function query(string $sql):object{self::$queries++;return new class {public function fetch():array{return ['source_timezone'=>'America/New_York'];}public function fetchAll():array{return [];}};}}
    final class Settings {public static array $writes=[];public static function set(string $k,string $v,?int $id):void{self::$writes[]=[$k,$v,$id];}}
    final class Audit {public static int $count=0;public static function log(mixed ...$args):void{self::$count++;}}
    final class Session {public static function flash(mixed ...$args):void{}}
    final class Url {public static function redirect(string $url):never{throw new \TestRedirect($url);}}
    final class View {public static ?array $data=null;public static function renderModule(string $module,string $view,array $data):void{self::$data=$data;}}
}
namespace {
    final class TestRedirect extends RuntimeException {}
    require dirname(__DIR__,2).'/plugins/pager-audio/src/FilenameDecoder.php';
    require dirname(__DIR__,2).'/plugins/pager-audio/src/FilenameProfiles.php';
    require dirname(__DIR__,2).'/plugins/pager-audio/src/Controllers/FilenameProfileController.php';
    use App\Core\{Auth,Csrf,Request,Database,Settings,Audit,View,HttpException};
    use Plugins\PagerAudio\{FilenameProfiles,Controllers\FilenameProfileController};
    function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
    $controller=new FilenameProfileController();
    $profiles=FilenameProfiles::defaults();$profiles[1]['enabled']=1;
    Request::$post=['action'=>'preview','profiles'=>$profiles,'sample'=>'Wapak_FD_EMS_2026-09-11_22-37-53_Laptop2_980c0f.mp3'];
    Auth::$admin=false;
    foreach(['index','submit'] as $method){$status=0;try{$controller->$method();}catch(HttpException $e){$status=$e->status;}check($status===403&&Database::$queries===0&&Settings::$writes===[],'Non-system admin denied before database access: '.$method);}
    Auth::$admin=true;Auth::$permission=false;$status=0;try{$controller->submit();}catch(HttpException $e){$status=$e->status;}check($status===403&&Database::$queries===0,'Required permission enforced');
    Auth::$permission=true;Csrf::$valid=false;$status=0;try{$controller->submit();}catch(HttpException $e){$status=$e->status;}check($status===419&&Database::$queries===0,'CSRF rejection before preview or save');Csrf::$valid=true;
    $controller->submit();check(View::$data['preview']['status']==='matched'&&Settings::$writes===[]&&Audit::$count===0,'Preview renders extracted fields without persistence or audit write');
    Request::$post['action']='unexpected';$status=0;try{$controller->submit();}catch(HttpException $e){$status=$e->status;}check($status===422&&Settings::$writes===[],'Invalid action cannot save');
    Request::$post['action']='save';$overlap=$profiles[1];$overlap['name']='Specific';$overlap['receiver']='Laptop2';Request::$post['profiles'][]=$overlap;
    $status=0;try{$controller->submit();}catch(HttpException $e){$status=$e->status;}check($status===422&&Settings::$writes===[],'Ambiguous sample prevents save');
    Request::$post['profiles']=$profiles;$redirect='';try{$controller->submit();}catch(TestRedirect $e){$redirect=$e->getMessage();}
    check(count(Settings::$writes)===1&&Audit::$count===1&&$redirect==='admin/pager-audio/filename-profiles','Authorized save persists once and redirects');
}
