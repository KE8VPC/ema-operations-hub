<?php
declare(strict_types=1);
namespace App\Core {
    class Config {public static function load():void{}public static function installed():bool{return true;}}
    class Settings {public static function get($key,$default=''){return str_contains($GLOBALS['cleanupCase'],'policy')&&$key==='security.2fa.system_admin'?'required':$default;}}
    class Passkeys {public static function verifiedFor(array $user):bool{return false;}}
    class Auth {public static function realUser():array{return ['id'=>7,'role_name'=>'System Administrator','two_factor_enabled'=>str_contains($GLOBALS['cleanupCase'],'enabled')?1:0,'two_factor_required'=>str_contains($GLOBALS['cleanupCase'],'individual')?1:0,'must_change_password'=>str_contains($GLOBALS['cleanupCase'],'password')?1:0];}public static function isSystemAdmin($id=null):bool{return true;}}
    class Session {public static function start():void{}public static function get($key,$default=null){return $key==='two_factor_pending'&&str_contains($GLOBALS['cleanupCase'],'pending')?['expires'=>time()+120]:$default;}public static function forget($key):void{}}
    class Redirect extends \RuntimeException{}
    class Url {public static function redirect($path):never{throw new Redirect($path);}}
    class Csrf {public static function verify():void{throw new \RuntimeException('CSRF_REACHED_NO_WRITE');}public static function field():string{return '';}}
}
namespace {
    $root=dirname(__DIR__,2);
    if(isset($argv[1])){
        $GLOBALS['cleanupCase']=$argv[1];$_SERVER['REQUEST_METHOD']=str_ends_with($argv[1],'post')?'POST':'GET';
        require $root.'/app/Core/TwoFactor.php';
        try{require $root.'/opshub-cleanup-once-20261010.php';}catch(App\Core\Redirect $e){echo 'REDIRECT:'.$e->getMessage();}
        exit;
    }
    $n=0;
    foreach(['policy-get','policy-post','individual-get','individual-post','pending-get','pending-post','password-post','optional-get','optional-post','enabled-policy-get','enabled-policy-post'] as $case){
        $proc=proc_open([PHP_BINARY,__FILE__,$case],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($proc))throw new RuntimeException('Child failed');fclose($pipes[0]);$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($proc);
        if($exit!==0||$err!=='')throw new RuntimeException($case.': '.$err);
        $expected=str_contains($case,'pending')?'REDIRECT:two-factor/challenge':(str_contains($case,'password')?'REDIRECT:account/password':(!str_contains($case,'enabled')&&(str_contains($case,'policy')||str_contains($case,'individual'))?'REDIRECT:account/two-factor/setup':(str_ends_with($case,'post')?'CSRF_REACHED_NO_WRITE':'OPSHUB one-time file cleanup')));
        if(!str_contains($out,$expected))throw new RuntimeException($case.' did not reach '.$expected);
        if(str_starts_with($expected,'REDIRECT:')&&str_contains($out,'CSRF_REACHED'))throw new RuntimeException('Gate ran after POST handling');
        $n++;
    }
    echo "$n cleanup entry-point GET/POST checks passed (real script and TwoFactor policy, identity/session adapters; no cleanup writes).\n";
}
