<?php
declare(strict_types=1);
namespace App\Core;
final class SafeHtml
{
 public static function footer(string $value):string
 {
  $value=strip_tags($value,'<a><strong><b><em><i><br>');
  return (string)preg_replace_callback('/<\s*(\/?)\s*(a|strong|b|em|i|br)\b([^>]*)>/i',static function(array $match):string{
   $closing=$match[1]==='/';$tag=strtolower($match[2]);if($tag==='br')return $closing?'':'<br>';if($closing)return '</'.$tag.'>';if($tag!=='a')return '<'.$tag.'>';
   if(!preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/is',$match[3],$hrefMatch))return '';$href=html_entity_decode(trim($hrefMatch[2]),ENT_QUOTES|ENT_HTML5,'UTF-8');if(!self::allowedUrl($href))return '';
   $title='';if(preg_match('/\btitle\s*=\s*(["\'])(.*?)\1/is',$match[3],$titleMatch))$title=' title="'.View::e(trim(strip_tags(html_entity_decode($titleMatch[2],ENT_QUOTES|ENT_HTML5,'UTF-8')))).'"';
   return '<a href="'.View::e($href).'"'.$title.' target="_blank" rel="noopener noreferrer">';
  },$value);
 }
 private static function allowedUrl(string $value):bool
 {
  if(preg_match('/^mailto:[^\s@]+@[^\s@]+$/i',$value))return true;$url=filter_var($value,FILTER_VALIDATE_URL);return $url!==false&&in_array(strtolower((string)parse_url($value,PHP_URL_SCHEME)),['http','https'],true);
 }
}
