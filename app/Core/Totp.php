<?php
declare(strict_types=1);
namespace App\Core;
final class Totp
{
 private const ALPHABET='ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
 public static function secret():string{return self::base32Encode(random_bytes(20));}
 public static function verify(string $secret,string $code,int $window=1,?int $now=null):?int
 {
  $code=preg_replace('/\D/','',$code);if(strlen($code)!==6)return null;$step=intdiv($now??time(),30);
  for($offset=-$window;$offset<=$window;$offset++){if(hash_equals(self::at($secret,$step+$offset),$code))return $step+$offset;}return null;
 }
 public static function at(string $secret,int $step):string
 {
  $key=self::base32Decode($secret);$counter=pack('N2',intdiv($step,4294967296),$step%4294967296);$hash=hash_hmac('sha1',$counter,$key,true);$offset=ord($hash[19])&15;$number=((ord($hash[$offset])&127)<<24)|((ord($hash[$offset+1])&255)<<16)|((ord($hash[$offset+2])&255)<<8)|(ord($hash[$offset+3])&255);return str_pad((string)($number%1000000),6,'0',STR_PAD_LEFT);
 }
 public static function uri(string $issuer,string $email,string $secret):string{$label=rawurlencode($issuer.':'.$email);return 'otpauth://totp/'.$label.'?secret='.$secret.'&issuer='.rawurlencode($issuer).'&algorithm=SHA1&digits=6&period=30';}
 private static function base32Encode(string $data):string{$bits='';foreach(str_split($data) as $byte)$bits.=str_pad(decbin(ord($byte)),8,'0',STR_PAD_LEFT);$out='';foreach(str_split($bits,5) as $chunk){$chunk=str_pad($chunk,5,'0');$out.=self::ALPHABET[bindec($chunk)];}return $out;}
 private static function base32Decode(string $value):string{$value=strtoupper(preg_replace('/[^A-Z2-7]/i','',$value));$bits='';foreach(str_split($value) as $char){$position=strpos(self::ALPHABET,$char);if($position===false)throw new \InvalidArgumentException('Invalid Base32 value.');$bits.=str_pad(decbin($position),5,'0',STR_PAD_LEFT);}$out='';foreach(str_split($bits,8) as $byte)if(strlen($byte)===8)$out.=chr(bindec($byte));return $out;}
}
