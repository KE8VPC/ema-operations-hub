<?php
declare(strict_types=1);
namespace App\Core;

use App\Updates\Package;

/** Read-only status for the local distribution ZIP; installation re-verifies it. */
final class UploadedUpdateStatus
{
    public static function describe(string $root,array $identity,string $key,int $floor=0):array
    {
        $directory=$root.'/updates';$path=$directory.'/release.zip';
        if(is_link($directory)||is_link($path))return ['state'=>'invalid'];
        if(!file_exists($path))return ['state'=>'absent'];
        if(!class_exists(\ZipArchive::class)||!function_exists('sodium_crypto_sign_verify_detached'))return ['state'=>'unavailable'];
        try{
            // A zero floor permits identifying an old signed ZIP, never installing it.
            $offer=Package::localOffer($path,$key,0);
            $details=['build'=>$offer['build'],'base_build'=>$offer['base_build']];
            if($offer['build']===$identity['build'])return ['state'=>$offer['version']===$identity['version']?'installed':'incompatible']+$details;
            if($offer['build']<$identity['build'])return ['state'=>'older']+$details;
            if($offer['base_build']!==$identity['build']||$offer['build']<$floor||version_compare($offer['version'],$identity['version'],'<'))return ['state'=>'incompatible']+$details;
            return ['state'=>'available']+$details;
        }catch(\Throwable){return ['state'=>'invalid'];}
    }
}
