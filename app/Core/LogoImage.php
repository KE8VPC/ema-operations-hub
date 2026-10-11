<?php
declare(strict_types=1);
namespace App\Core;

final class LogoImage
{
    public static function variant(string $requested):string{return $requested==='nav'?'nav':'report';}
    public static function optimized(string $source,string $mime,string $variant='report',?string $cacheDirectory=null):array
    {
        $fallback=['path'=>$source,'mime'=>$mime,'bytes'=>(int)filesize($source),'optimized'=>false];
        $variant=self::variant($variant);$maximum=$variant==='nav'?256:768;
        if(!extension_loaded('gd'))return $fallback;
        $cacheDirectory??=ROOT_PATH.'/storage/cache/branding-images';
        $lock=null;$temporary=null;
        try{
            $info=getimagesize($source);
            if(!$info||($info['mime']??'')!==$mime||$info[0]<1||$info[1]<1||$info[0]>4000||$info[1]>4000)return $fallback;
            if(max($info[0],$info[1])<=$maximum&&$fallback['bytes']<32768)return $fallback;
            $format=function_exists('imagewebp')?'webp':($mime==='image/jpeg'?'jpg':'png');
            $key=hash('sha256','logo-v1|'.$source.'|'.filesize($source).'|'.filemtime($source).'|'.$variant.'|'.$format);
            if(is_link($cacheDirectory)||is_link(dirname($cacheDirectory))||(file_exists(dirname($cacheDirectory))&&!is_dir(dirname($cacheDirectory))))return $fallback;
            if(!is_dir($cacheDirectory)&&!mkdir($cacheDirectory,0750,true)&&!is_dir($cacheDirectory))return $fallback;
            $path=$cacheDirectory.'/'.$key.'.'.$format;
            $type=['webp'=>'image/webp','jpg'=>'image/jpeg','png'=>'image/png'][$format];
            if(is_file($path)&&!is_link($path))return ['path'=>$path,'mime'=>$type,'bytes'=>(int)filesize($path),'optimized'=>true];
            if(is_link($path)||is_link($path.'.lock'))return $fallback;
            $lock=fopen($path.'.lock','c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB))return $fallback;
            clearstatcache(true,$path);
            if(is_file($path))return ['path'=>$path,'mime'=>$type,'bytes'=>(int)filesize($path),'optimized'=>true];
            $limit=trim((string)ini_get('memory_limit'));$available=PHP_INT_MAX;
            if($limit!==''&&$limit!=='-1'){$unit=strtolower(substr($limit,-1));$budget=(float)$limit*match($unit){'g'=>1073741824,'m'=>1048576,'k'=>1024,default=>1};$available=max(0,(int)$budget-memory_get_usage(true));}
            // Conservative decode/resample allowance; leave memory for the request.
            if($info[0]*$info[1]*12+16777216>$available)return $fallback;
            $image=match($mime){'image/png'=>imagecreatefrompng($source),'image/jpeg'=>imagecreatefromjpeg($source),'image/webp'=>function_exists('imagecreatefromwebp')?imagecreatefromwebp($source):false,default=>false};
            if(!$image)return $fallback;
            if($mime==='image/jpeg'&&function_exists('exif_read_data')){
                $exif=@exif_read_data($source);$orientation=(int)($exif['Orientation']??1);
                if(in_array($orientation,[2,4,5,7],true))imageflip($image,IMG_FLIP_HORIZONTAL);
                $angle=match($orientation){3,4=>180,5,6=>-90,7,8=>90,default=>0};
                if($angle){$rotated=imagerotate($image,$angle,0);if($rotated)$image=$rotated;}
            }
            $width=imagesx($image);$height=imagesy($image);$scale=min(1,$maximum/max($width,$height));
            $w=max(1,(int)round($width*$scale));$h=max(1,(int)round($height*$scale));$small=imagecreatetruecolor($w,$h);
            imagealphablending($small,false);imagesavealpha($small,true);imagefill($small,0,0,imagecolorallocatealpha($small,0,0,0,127));
            imagecopyresampled($small,$image,0,0,0,0,$w,$h,$width,$height);unset($image);
            $temporary=$path.'.'.bin2hex(random_bytes(8)).'.tmp';
            $ok=match($format){'webp'=>imagewebp($small,$temporary,82),'jpg'=>imagejpeg($small,$temporary,85),default=>imagepng($small,$temporary,9)};unset($small);
            if(!$ok||!is_file($temporary)||filesize($temporary)<1||filesize($temporary)>=$fallback['bytes'])return $fallback;
            if(!rename($temporary,$path))return $fallback;$temporary=null;
            return ['path'=>$path,'mime'=>$type,'bytes'=>(int)filesize($path),'optimized'=>true];
        }catch(\Throwable){return $fallback;}
        finally{
            if($temporary&&is_file($temporary))try{unlink($temporary);}catch(\Throwable){}
            if(is_resource($lock)){flock($lock,LOCK_UN);fclose($lock);}
        }
    }
    public static function serve(string $source,string $mime,string $variant,bool $public=false):void
    {
        $image=self::optimized($source,$mime,$variant);
        $etag='"'.hash_file('sha256',$image['path']).'"';
        $versioned=(string)Request::input('v','')===basename($source);
        header('Cache-Control: '.($public?'public':'private').($versioned?', max-age=3600':', max-age=0, must-revalidate'));
        header('ETag: '.$etag);header('X-Content-Type-Options: nosniff');header('Content-Type: '.$image['mime']);
        if(trim((string)($_SERVER['HTTP_IF_NONE_MATCH']??''))===$etag){http_response_code(304);return;}
        header('Content-Length: '.$image['bytes']);readfile($image['path']);
    }
}
