<?php
declare(strict_types=1);
namespace App\Core {final class Request {public static array $values=[];public static function input(string $key,mixed $default=null):mixed{return self::$values[$key]??$default;}}}
namespace {
require dirname(__DIR__,2).'/app/Core/LogoImage.php';
use App\Core\LogoImage;
$root=sys_get_temp_dir().'/opshub-logo-'.bin2hex(random_bytes(6));mkdir($root);$cache=$root.'/cache';$source=$root.'/logo.png';
set_error_handler(static fn($level,$message,$file,$line)=>throw new ErrorException($message,0,$level,$file,$line));
$n=0;function check(bool $ok,string $message):void{global $n;if(!$ok)throw new RuntimeException($message);$n++;}
try{
check(LogoImage::variant('nav')==='nav'&&LogoImage::variant('../../private')==='report','Variant allowlist');
if(!extension_loaded('gd')){file_put_contents($source,'fallback');$r=LogoImage::optimized($source,'image/png','nav',$cache);check(!$r['optimized']&&$r['path']===$source,'GD absent fallback');echo "$n logo checks passed without GD.\n";exit;}
$image=imagecreatetruecolor(1800,900);imagealphablending($image,false);imagesavealpha($image,true);imagefill($image,0,0,imagecolorallocatealpha($image,0,0,0,127));
for($x=100;$x<1700;$x++)imageline($image,$x,100,$x,800,imagecolorallocatealpha($image,$x%256,($x*7)%256,($x*13)%256,0));
imagepng($image,$source,6);unset($image);$before=hash_file('sha256',$source);
$originalTime=filemtime($source);
$r=LogoImage::optimized($source,'image/png','nav',$cache);$size=getimagesize($r['path']);check($r['optimized'],'Navigation optimized');check(max($size[0],$size[1])===256,'Navigation bound');check(abs($size[0]/$size[1]-2)<.02,'Aspect ratio preserved');check($r['bytes']<filesize($source),'Smaller transfer');check(hash_file('sha256',$source)===$before,'Original unchanged');
$small=$r['mime']==='image/webp'?imagecreatefromwebp($r['path']):imagecreatefrompng($r['path']);$alpha=(imagecolorat($small,0,0)>>24)&127;check($alpha>=120,'Transparency preserved');unset($small);
$mtime=filemtime($r['path']);check(filemtime($source)===$originalTime,'Source timestamp unchanged');$again=LogoImage::optimized($source,'image/png','nav',$cache);check($again['path']===$r['path']&&filemtime($again['path'])===$mtime,'Cached derivative reused');
$report=LogoImage::optimized($source,'image/png','report',$cache);check(max(getimagesize($report['path'])[0],getimagesize($report['path'])[1])===768,'Report bound');check($report['path']!==$r['path'],'Variants separate');
copy($source,$root.'/replacement.png');$replacement=LogoImage::optimized($root.'/replacement.png','image/png','nav',$cache);check($replacement['path']!==$r['path'],'Replacement identity busts cache');
$invalid=LogoImage::optimized($source,'image/jpeg','nav',$cache);check(!$invalid['optimized'],'MIME mismatch fallback');
file_put_contents($root.'/bad-cache','not a directory');$failed=LogoImage::optimized($source,'image/png','nav',$root.'/bad-cache/derived');check(!$failed['optimized'],'Unwritable cache fallback');
$old=ini_get('memory_limit');ini_set('memory_limit','32M');$low=LogoImage::optimized($source,'image/png','nav',$root.'/low-memory-cache');check(!$low['optimized'],'Memory guard fallback');ini_set('memory_limit',$old);
echo "$n logo optimization checks passed; source ".filesize($source)." bytes, navigation ".$r['bytes']." bytes, report ".$report['bytes']." bytes.\n";
}finally{
foreach(glob($root.'/*')?:[] as $p){if(is_dir($p)){foreach(glob($p.'/*')?:[] as $f)unlink($f);rmdir($p);}else unlink($p);}rmdir($root);
}
}
