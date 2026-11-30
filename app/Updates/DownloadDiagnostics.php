<?php
declare(strict_types=1);
namespace App\Updates;

/** Presentation only: the original transport and verification failures still stop execution. */
final class DownloadDiagnostics
{
    public static function run(callable $operation,string $channel,bool $bridge=false):mixed
    {
        try{return $operation();}catch(\RuntimeException $error){
            if($error->getMessage()==='Release download failed (HTTP 404).'){
                $source=$channel==='preview'?'GitHub · Preview':'GitHub · Stable';
                $message=$bridge
                    ? $source.' has no compatible upgrade path for this installed build. Contact the publisher for a signed bridge update.'
                    : 'No release feed is published for '.$source.'. Check the selected release source or contact the publisher. Your source has not been changed.';
                throw new \RuntimeException($message,0,$error);
            }
            if($error->getMessage()==='Expired, replayed or incompatible update feed.'){
                throw new \RuntimeException('The signed release feed is expired, replayed or incompatible. Contact the publisher to check or renew it. Verification has stopped the update.',0,$error);
            }
            throw $error;
        }
    }
}
