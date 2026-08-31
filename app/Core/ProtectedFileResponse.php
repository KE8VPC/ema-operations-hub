<?php
declare(strict_types=1);
namespace App\Core;

final class ProtectedFileResponse
{
    public static function send(string $path,string $mime,string $downloadName,bool $inline=false,bool $allowRange=false):never
    {
        $size=filesize($path);if(!is_int($size)||$size<1)throw new HttpException(404,'File not found.');
        $start=0;$end=$size-1;$status=200;
        if($allowRange&&!empty($_SERVER['HTTP_RANGE'])){
            $range=trim((string)$_SERVER['HTTP_RANGE']);
            if(!preg_match('/^bytes=(\d*)-(\d*)$/',$range,$match)||($match[1]===''&&$match[2]===''))self::rangeError($size);
            if($match[1]===''){$suffix=(int)$match[2];if($suffix<1)self::rangeError($size);$start=max(0,$size-$suffix);}else{$start=(int)$match[1];$end=$match[2]===''?$end:(int)$match[2];}
            if($start>$end||$start>=$size)self::rangeError($size);$end=min($end,$size-1);$status=206;
        }
        $safeName=preg_replace('/[^A-Za-z0-9._-]/','_',basename($downloadName))?:'protected-file';
        http_response_code($status);header('Content-Type: '.$mime);header('X-Content-Type-Options: nosniff');header('Cache-Control: private, no-store');
        header('Content-Disposition: '.($inline?'inline':'attachment').'; filename="'.$safeName.'"');
        if($allowRange)header('Accept-Ranges: bytes');
        if($status===206)header("Content-Range: bytes $start-$end/$size");
        $length=$end-$start+1;header('Content-Length: '.$length);
        $handle=fopen($path,'rb');if(!$handle)throw new HttpException(404,'File not found.');
        try{if($start&&fseek($handle,$start)!==0)throw new \RuntimeException('Protected file seek failed.');$remaining=$length;while($remaining>0&&!feof($handle)){if(connection_aborted())break;$chunk=fread($handle,min(1048576,$remaining));if($chunk===false)throw new \RuntimeException('Protected file read failed.');echo $chunk;$remaining-=strlen($chunk);if(function_exists('fastcgi_finish_request')&&$remaining===0)break;}}finally{fclose($handle);}exit;
    }
    private static function rangeError(int $size):never{http_response_code(416);header('Content-Range: bytes */'.$size);header('Content-Length: 0');exit;}
}
