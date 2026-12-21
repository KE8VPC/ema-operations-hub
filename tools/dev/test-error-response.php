<?php
declare(strict_types=1);
namespace App\Core {
 // Exercise the HTTP rendering branch here; test-cli-error-reporting.py also
 // verifies both transports in real CLI and loopback HTTP processes.
 const PHP_SAPI = 'cli-server';
 final class Config {public static bool $installed=true;public static function installed():bool{return self::$installed;}public static function get(string $key):bool{return false;}}
 final class Auth {public static bool $signedIn=false;public static bool $fail=false;public static function check():bool{if(self::$fail)throw new \RuntimeException('private auth failure');return self::$signedIn;}}
 final class View {public static string $layout='';public static bool $fail=false;public static function render(string $view,array $data,string $layout):void{self::$layout=$layout;echo 'render-start';if(self::$fail)throw new \RuntimeException('private rendering failure');echo $data['pageTitle'];}}
}
namespace {
 use App\Core\{Auth,Config,View,ErrorHandler,HttpException};
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/HttpException.php';require ROOT_PATH.'/app/Core/ErrorHandler.php';
 $checks=0;function check(bool $ok):void{global $checks;if(!$ok)throw new RuntimeException('Check '.($checks+1).' failed');$checks++;}
 function response(Throwable $e):string{ob_start();ErrorHandler::handle($e);return ob_get_clean();}
 $body=response(new HttpException(404,'Not found'));check(http_response_code()===404);check(View::$layout==='public');check(str_contains($body,'Page not found'));
 Auth::$signedIn=true;response(new HttpException(404,'Not found'));check(View::$layout==='app');
 Config::$installed=false;response(new HttpException(404,'Not found'));check(View::$layout==='installer');
 Config::$installed=true;View::$fail=true;$body=response(new RuntimeException('private database error'));check(http_response_code()===500);check(!str_contains($body,'private'));check(!str_contains($body,'render-start'));check(str_contains($body,'incident was logged'));
 View::$fail=false;Auth::$fail=true;$body=response(new HttpException(404,'<script>'));check(str_contains($body,'&lt;script&gt;'));check(!str_contains($body,'render-start'));check(ob_get_level()===0);
 echo "$checks error response checks passed.\n";
}
