<?php
declare(strict_types=1);
namespace App\Core;
final class SiteNotice
{
 public static function current():array
 {
  $value=json_decode((string)Settings::get('site.notice','{}'),true);
  return is_array($value)?array_merge(['enabled'=>false,'title'=>'','message'=>'','style'=>'info'],$value):['enabled'=>false,'title'=>'','message'=>'','style'=>'info'];
 }
 public static function validate(array $input):array
 {
  $title=trim((string)($input['title']??''));$message=trim((string)($input['message']??''));$style=(string)($input['style']??'info');$enabled=($input['enabled']??'')==='1';
  if(!in_array($style,['info','warning','danger'],true))throw new HttpException(422,'Choose a valid notice appearance.');
  if(mb_strlen($title)>190||mb_strlen($message)>3000)throw new HttpException(422,'Keep the title within 190 characters and the message within 3,000 characters.');
  if($enabled&&$message==='')throw new HttpException(422,'Enter a message before displaying the notice.');
  return compact('enabled','title','message','style');
 }
}
