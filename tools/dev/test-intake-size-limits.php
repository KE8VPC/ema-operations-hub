<?php
declare(strict_types=1);
namespace App\Core {
    final class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'Expired');}}
    final class Database {public static function connection():never{throw new \RuntimeException('Unexpected database access');}}
    final class ErrorHandler {public static function log(\Throwable $error,string $channel=''):void{throw $error;}}
}
namespace Modules\Active911Cad {
    // Exercise actual request buffering without network or provider credentials.
    final class HttpFixture {public static array $options=[],$chunks=[];public static int $status=200;}
    function curl_init(string $url):object{return new \stdClass();}
    function curl_setopt_array(object $handle,array $options):bool{HttpFixture::$options=$options;return true;}
    function curl_setopt(object $handle,int $option,mixed $value):bool{HttpFixture::$options[$option]=$value;return true;}
    function curl_exec(object $handle):bool {
        $write=HttpFixture::$options[CURLOPT_WRITEFUNCTION]??throw new \RuntimeException('Missing response cap');
        foreach(HttpFixture::$chunks as $chunk)if($write($handle,$chunk)!==strlen($chunk))return false;
        return true;
    }
    function curl_error(object $handle):string{return 'Fictional transport stop';}
    function curl_getinfo(object $handle,int $option):int|string{return $option===CURLINFO_RESPONSE_CODE?HttpFixture::$status:'application/json';}
}
namespace {
    use App\Core\Csrf;
    use Modules\Active911Cad\{Active911Importer,HttpFixture};
    if(!extension_loaded('curl'))throw new RuntimeException('cURL constants required; no network calls are made.');
    $root=dirname(__DIR__,2);
    foreach(['app/Core/HttpException.php','app/Core/Request.php','modules/active911-cad/src/Active911Importer.php','modules/damage-assessment/src/Controllers/FieldController.php'] as $file)require $root.'/'.$file;
    $checks=0;
    $check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
    $post=new ReflectionMethod(Active911Importer::class,'post');$importer=new Active911Importer();
    foreach([32,2097152] as $size){
        $json='{"ok":"'.str_repeat('x',$size-9).'"}';
        $check(strlen($json)===$size,'Exact fixture byte length');
        HttpFixture::$chunks=str_split($json,65536);
        $result=$post->invoke($importer,'https://example.invalid/token',['refresh_token'=>'fictional']);
        $check(isset($result['ok']),'Within-limit response accepted');
        $check(HttpFixture::$options[CURLOPT_FOLLOWLOCATION]===false&&HttpFixture::$options[CURLOPT_POST]===true,'OAuth request retains POST and no redirects');
    }
    foreach([[str_repeat('x',2097153)],[str_repeat('x',2097152),'x']] as $chunks){
        HttpFixture::$chunks=$chunks;
        try{$post->invoke($importer,'https://example.invalid/token',[]);throw new RuntimeException('Oversized response accepted');}
        catch(RuntimeException $error){$check(str_contains($error->getMessage(),'2 MiB'),'Oversized single or multiple chunks rejected');}
    }
    $controller=new Modules\DamageAssessment\Controllers\FieldController();
    $sync=static function(mixed $payload)use($controller):array{
        $_GET=[];$_POST=['payload'=>$payload];ob_start();
        try{$controller->sync();$body=ob_get_contents();$status=http_response_code();}
        finally{ob_end_clean();}
        return [$status,json_decode($body,true,64,JSON_THROW_ON_ERROR)];
    };
    foreach([[str_repeat('x',1048577),413],[['unexpected'],422],['{',422],['null',422],['{}',422],['',422]] as [$input,$status]){
        [$actual,$body]=$sync($input);$check($actual===$status&&$body['status']==='error','Invalid/oversized input rejected with controlled response');
    }
    // Construct by measuring delimiters so this remains an exact boundary check.
    $atLimit=json_encode(['padding'=>str_repeat('x',1048576-strlen('{"padding":""}'))],JSON_THROW_ON_ERROR);
    $check(strlen($atLimit)===1048576,'Exact field payload boundary');
    [$status,$body]=$sync($atLimit);
    $check($status===422&&str_contains($body['message'],'incomplete'),'At-limit JSON reaches normal field validation');
    Csrf::$valid=false;[$status]=$sync(str_repeat('x',1048577));$check($status===419,'CSRF still checked before payload processing');
    echo "$checks intake size-limit checks passed; no network, database or email writes.\n";
}
