<?php
declare(strict_types=1);
namespace App\Updates;
use App\Core\{Config,Request};

/** Every bootstrapped request/job holds a shared lock until shutdown. */
final class Gate
{
    private static mixed $shared=null;
    private static function path(string $name):string
    {
        $dir=ROOT_PATH.'/storage/cache';if(is_link(ROOT_PATH.'/storage')||is_link($dir)||!is_dir($dir))throw new \RuntimeException('Update lock storage is unavailable.');
        $path=$dir.'/'.$name;if(is_link($path))throw new \RuntimeException('Update lock must not be a link.');return $path;
    }
    public static function maintenance():bool{return is_file(self::path('application-update-maintenance.json'));}
    public static function enter():void
    {
        if(!Config::installed())return;
        $path=Request::path();
        if(PHP_SAPI==='cli'&&defined('OPSHUB_UPDATE_WORKER')&&OPSHUB_UPDATE_WORKER===true)return;
        if(PHP_SAPI!=='cli'&&(str_starts_with($path,'/admin/application-updates')||self::maintenance()&&in_array($path,['/login','/logout','/two-factor/challenge','/two-factor/cancel','/passkeys/authenticate/options','/passkeys/authenticate/finish','/account/security','/account/password','/account/two-factor/setup','/account/two-factor/enable','/account/passkeys/options','/account/passkeys/register'],true)))return;
        $lock=fopen(self::path('application-update.lock'),'c');
        if(!$lock||!flock($lock,LOCK_SH|LOCK_NB)||self::maintenance()){
            if(is_resource($lock))fclose($lock);
            if(PHP_SAPI==='cli'){fwrite(STDERR,"Application update in progress; job skipped.\n");exit(75);}
            http_response_code(503);header('Retry-After: 60');header('Cache-Control: no-store');echo 'OPSHUB is temporarily unavailable while an application update is in progress.';exit;
        }
        self::$shared=$lock;
        // Keep the resource alive through shutdown callbacks, including pseudo-cron.
    }
    public static function exclusive():mixed
    {
        $lock=fopen(self::path('application-update.lock'),'c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB)){if(is_resource($lock))fclose($lock);throw new \RuntimeException('Requests or jobs are still running. Retry the update step shortly.');}return $lock;
    }
    public static function set(bool $enabled,string $id=''):void
    {
        $path=self::path('application-update-maintenance.json');
        if($enabled){if(file_put_contents($path,json_encode(['run'=>$id,'started'=>time()]),LOCK_EX)===false)throw new \RuntimeException('Maintenance marker could not be written.');chmod($path,0600);}
        elseif(is_file($path)&&!unlink($path))throw new \RuntimeException('Maintenance marker could not be cleared.');
    }
}
