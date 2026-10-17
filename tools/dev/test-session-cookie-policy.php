<?php
declare(strict_types=1);
// Real PHP session transport; registry rotation and configuration are adapters.
namespace App\Core {
    final class Config {
        public static function get(string $key,mixed $default=null):mixed {
            return ['app.session_name'=>'opshub_cookie_fixture','app.base_path'=>'/fixture'][$key]??$default;
        }
    }
    final class SessionRegistry {
        public static array $rotations=[];
        public static function rotate(int $user,string $old):bool {
            self::$rotations[]=[$user,$old,session_id()];
            return false;
        }
    }
}
namespace {
    use App\Core\{Session,SessionRegistry};
    require dirname(__DIR__,2).'/app/Core/Session.php';
    $directory=sys_get_temp_dir().'/opshub-cookie-fixture-'.bin2hex(random_bytes(8));
    if(!mkdir($directory,0700))throw new RuntimeException('Fixture directory unavailable');
    ini_set('session.save_handler','files');session_save_path($directory);
    $checks=0;
    $check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
    try {
        foreach([null,'off','on','1'] as $https) {
            if($https===null)unset($_SERVER['HTTPS']);else $_SERVER['HTTPS']=$https;
            ini_set('session.cache_limiter','public');
            session_id('');$_SESSION=[];Session::start();
            $check(session_cache_limiter()==='nocache','Application overrides cacheable hosting session policy');
            $parameters=session_get_cookie_params();
            $check($parameters['secure']===($https==='on'||$https==='1'),'HTTPS cookie flag');
            $check($parameters['httponly']===true,'HttpOnly flag');
            $check($parameters['samesite']==='Lax','SameSite policy');
            $check($parameters['path']==='/fixture','Installation cookie path');
            $check($parameters['lifetime']===0,'Browser-session cookie lifetime');
            $check(ini_get('session.use_strict_mode')==='1','Strict session IDs');
            $check(ini_get('session.use_only_cookies')==='1','Cookie-only session transport');
            $check(is_int(Session::get('_created')),'Creation marker');
            Session::put('user_id',7);Session::put('fixture_private','fictional');
            $old=session_id();Session::destroy();
            $check(session_status()===PHP_SESSION_ACTIVE&&session_id()!==$old,'Fresh anonymous session');
            $check(Session::get('user_id')===null&&Session::get('fixture_private')===null,'Authentication and private state cleared');
            Session::put('csrf_fixture','replacement');$replacement=session_id();session_write_close();
            session_id($replacement);Session::start();
            $check(Session::get('csrf_fixture')==='replacement','Replacement session persists');
            Session::put('user_id',7);Session::put('_created',time()-1900);$old=session_id();session_write_close();
            session_id($old);Session::start();
            $last=SessionRegistry::$rotations[array_key_last(SessionRegistry::$rotations)];
            $check($last===[7,$old,session_id()]&&session_id()!==$old,'Rotation transfers old and new IDs to registry');
            $check(Session::get('user_id')===null,'Failed registry rotation removes authentication');
            $check(Session::pullFlash('error')!==null,'Failed rotation provides sign-in message');
            session_write_close();
        }
    } finally {
        if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
        // Only files in the newly created, unpredictable fixture directory.
        foreach(glob($directory.'/sess_*')?:[] as $file)if(is_file($file))unlink($file);
        rmdir($directory);
    }
    echo "$checks PHP session cookie and rotation checks passed.\n";
}
