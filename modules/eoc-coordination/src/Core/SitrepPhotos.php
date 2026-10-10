<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;
use App\Core\{AgencyScope,Auth,ConfigurationBackup,Database,HttpException,ModuleRegistry};
/** Small immutable raster copies live with report details and revision backups. */
final class SitrepPhotos
{
 public const MAX_PHOTOS=10;
 public static function choices(?int $incident):array
 {
  if(!$incident||!Auth::can('incidents.view')||!AgencyScope::incidentCan($incident,'view'))return [];
  [$restriction,$args]=AgencyScope::restrictionSql('i');$pdo=Database::connection();$q=$pdo->prepare('SELECT i.id,i.is_restricted FROM incidents i WHERE i.id=? AND i.voided_at IS NULL AND '.$restriction);$q->execute([$incident,...$args]);$row=$q->fetch();if(!$row)return [];
  $q=$pdo->prepare("SELECT id,stored_name,original_name,mime_type,sha256,caption FROM uploads WHERE incident_id=? AND mime_type IN ('image/jpeg','image/png') ORDER BY id DESC LIMIT 100");$q->execute([$incident]);$out=[];
  foreach($q->fetchAll() as $photo){$key='incident:'.$photo['id'];$out[$key]=$photo+['key'=>$key,'source'=>'Incident photo','incident_id'=>$incident,'is_restricted'=>(int)$row['is_restricted']];}
  if(isset(ModuleRegistry::available()['damage-assessment'])&&Auth::can('damage_assessment.view')&&ConfigurationBackup::exists($pdo,'damage_assessment_photos')){
   $q=$pdo->prepare("SELECT p.id,p.stored_name,p.original_name,p.mime_type,p.sha256,p.caption,d.id assessment_id,d.address FROM damage_assessment_photos p JOIN damage_assessments d ON d.id=p.assessment_id WHERE d.incident_id=? AND d.deleted_at IS NULL AND p.deleted_at IS NULL AND p.mime_type IN ('image/jpeg','image/png') ORDER BY p.id DESC LIMIT 100");$q->execute([$incident]);
   foreach($q->fetchAll() as $photo){$key='damage:'.$photo['id'];$out[$key]=$photo+['key'=>$key,'source'=>'Damage assessment #'.$photo['assessment_id'],'incident_id'=>$incident,'is_restricted'=>(int)$row['is_restricted']];}
  }
  return $out;
 }
 public static function copySelection(mixed $ids,mixed $captions,mixed $orders,array $previous,?int $incident,string $distribution):array
 {
  if(!is_array($ids)||count($ids)>self::MAX_PHOTOS||!is_array($captions)||!is_array($orders))throw new HttpException(422,'Select up to 10 photos with valid captions and order.');
  $available=self::choices($incident);$old=[];foreach($previous as $copy)$old[$copy['key']]=$copy;$copies=[];
  foreach($ids as $key){if(!is_string($key)||!preg_match('/^(incident|damage):[1-9][0-9]*$/D',$key))throw new HttpException(422,'Choose valid report photos.');if(isset($copies[$key]))continue;
   if(isset($old[$key]))$copy=$old[$key];elseif(isset($available[$key])){$source=$available[$key];$image=self::image($source);$copy=['key'=>$key,'source'=>$source['source'],'incident_id'=>$incident,'is_restricted'=>$source['is_restricted'],'original_name'=>$source['original_name'],'source_sha256'=>$source['sha256'],'image'=>$image['data'],'mime'=>$image['mime'],'image_sha256'=>$image['sha256'],'copied_at'=>date('Y-m-d H:i:s')];}else throw new HttpException(404,'A selected photo is unavailable for this incident or your permissions.');
   $caption=$captions[$key]??($copy['caption']??($available[$key]['caption']??''));$order=$orders[$key]??count($copies)+1;
   if(!is_scalar($caption)||mb_strlen((string)$caption)>500||!is_scalar($order)||!preg_match('/^[0-9]{1,3}$/D',(string)$order)||(int)$order<1||(int)$order>100)throw new HttpException(422,'Use captions up to 500 characters and order numbers from 1 to 100.');
   if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted photos require restricted SITREP distribution.');
   $copy['caption']=trim((string)$caption);$copy['order']=(int)$order;$copies[$key]=$copy;
  }
  uasort($copies,static fn($a,$b)=>$a['order']<=>$b['order']);return array_values($copies);
 }
 public static function checkDistribution(array $photos,string $distribution):void{foreach($photos as $photo)if(!empty($photo['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted photos require restricted SITREP distribution.');}
 public static function dataUri(array $photo):string
 {
  $bytes=base64_decode((string)($photo['image']??''),true);$mime=$photo['mime']??'';
  if(!is_string($bytes)||strlen($bytes)>256000||!in_array($mime,['image/jpeg','image/png'],true)||!hash_equals((string)($photo['image_sha256']??''),hash('sha256',$bytes)))throw new HttpException(409,'A saved report photo failed its integrity check.');
  return 'data:'.$mime.';base64,'.base64_encode($bytes);
 }
 private static function image(array $photo):array
 {
  $root=realpath(ROOT_PATH.'/storage/uploads');$path=$root?realpath($root.'/'.$photo['stored_name']):false;
  if(!$root||!$path||!str_starts_with(str_replace('\\','/',$path),rtrim(str_replace('\\','/',$root),'/').'/')||!is_file($path))throw new HttpException(404,'Photo file not found.');
  if(filesize($path)>10485760)throw new HttpException(422,'This source photo is too large for a report copy.');
  $info=@getimagesize($path);if(!$info||!in_array($info['mime']??'', ['image/jpeg','image/png'],true)||$info['mime']!==$photo['mime_type'])throw new HttpException(422,'Choose a valid JPEG or PNG photo.');
  if($info[0]*$info[1]>10000000)throw new HttpException(422,'Resize this photo to 10 megapixels or less before including it in a report.');
  $bytes=file_get_contents($path);if(!is_string($bytes)||!hash_equals($photo['sha256'],hash('sha256',$bytes)))throw new HttpException(409,'Source photo failed its integrity check.');
  $mime=$info['mime'];
  if(function_exists('imagecreatefromstring')){
   $image=@imagecreatefromstring($bytes);if(!$image)throw new HttpException(422,'This photo cannot be prepared for printing.');
   try{
    if($mime==='image/jpeg'&&function_exists('exif_read_data')){$exif=@exif_read_data($path);$angle=match((int)($exif['Orientation']??1)){3=>180,6=>-90,8=>90,default=>0};if($angle){$rotated=imagerotate($image,$angle,0);if($rotated){unset($image);$image=$rotated;}}}
    $scale=min(1,1400/max(imagesx($image),imagesy($image)));$w=max(1,(int)round(imagesx($image)*$scale));$h=max(1,(int)round(imagesy($image)*$scale));$canvas=imagecreatetruecolor($w,$h);imagefill($canvas,0,0,imagecolorallocate($canvas,255,255,255));imagecopyresampled($canvas,$image,0,0,0,0,$w,$h,imagesx($image),imagesy($image));
    try{foreach([80,65,45] as $quality){ob_start();try{imagejpeg($canvas,null,$quality);$bytes=ob_get_contents();}finally{ob_end_clean();}if(strlen($bytes)<=256000)break;}}finally{unset($canvas);} $mime='image/jpeg';
   }finally{unset($image);}
  }
  if(strlen($bytes)>256000)throw new HttpException(422,'This photo needs a smaller report copy. Resize it or enable PHP GD image support.');
  return ['data'=>base64_encode($bytes),'mime'=>$mime,'sha256'=>hash('sha256',$bytes)];
 }
}
