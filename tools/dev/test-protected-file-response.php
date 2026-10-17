<?php
declare(strict_types=1);
namespace App\Core {
 final class ResponseFixture {public static array $headers=[];public static int $status=200;}
 function header(string $header,bool $replace=true,int $code=0):void{ResponseFixture::$headers[]=$header;if($code)ResponseFixture::$status=$code;}
 function http_response_code(?int $code=null):int{if($code!==null)ResponseFixture::$status=$code;return ResponseFixture::$status;}
}
namespace {
 $root=dirname(__DIR__,2);
 if(($argv[1]??'')==='--worker'){
  require $root.'/app/Core/HttpException.php';require $root.'/app/Core/ProtectedFileResponse.php';
  $file=tmpfile();if(!$file)throw new RuntimeException('Fixture file unavailable');fwrite($file,'0123456789');$path=stream_get_meta_data($file)['uri'];$_SERVER['HTTP_RANGE']=base64_decode($argv[2],true);ob_start();
  register_shutdown_function(static function()use($file):void{$body=ob_get_clean();fclose($file);echo json_encode(['status'=>App\Core\ResponseFixture::$status,'headers'=>App\Core\ResponseFixture::$headers,'body'=>$body],JSON_THROW_ON_ERROR);});
  App\Core\ProtectedFileResponse::send($path,'application/pdf',"../../bad\"\r\nX-Injected: yes.pdf",false,($argv[3]??'1')==='1');
 }
 $cases=[['',200,'0123456789'],['bytes=0-0',206,'0'],['bytes=2-5',206,'2345'],['bytes=7-',206,'789'],['bytes=-3',206,'789'],['bytes=-30',206,'0123456789'],['bytes=0-99',206,'0123456789'],['bytes=9-9',206,'9'],['bytes=10-',416,''],['bytes=6-2',416,''],['bytes=-0',416,''],['bytes=-',416,''],['bytes=0-1,4-5',416,''],['items=0-1',416,''],['bytes=+1-2',416,''],['bytes=abc-def',416,''],['bytes='.str_repeat('9',40).'-',416,''],['bytes=0-'.str_repeat('9',40),206,'0123456789'],["bytes=0-1\r\nInjected: yes",416,''],['invalid but ranges off',200,'0123456789',false]];
 $n=0;
 foreach($cases as [$range,$status,$body]){
  $allow=$range!=='invalid but ranges off';$pipes=[];$proc=proc_open([PHP_BINARY,__FILE__,'--worker',base64_encode($range),$allow?'1':'0'],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($proc))throw new RuntimeException('Worker unavailable');fclose($pipes[0]);$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($proc)!==0||$err!=='')throw new RuntimeException('Response fixture failed');$result=json_decode($out,true,512,JSON_THROW_ON_ERROR);
  if($result['status']!==$status||$result['body']!==$body)throw new RuntimeException('Range response mismatch');$n++;
  if(!in_array('Content-Length: '.strlen($body),$result['headers'],true))throw new RuntimeException('Wrong byte length');$n++;
  foreach($result['headers'] as $header)if(str_contains($header,"\r")||str_contains($header,"\n")||str_starts_with($header,'X-Injected:'))throw new RuntimeException('Filename injected header');$n++;
  if($status!==416){if(!in_array('Cache-Control: private, no-store',$result['headers'],true)||!in_array('X-Content-Type-Options: nosniff',$result['headers'],true))throw new RuntimeException('Private response protections missing');$n++;}
 }
 echo "$n protected file range/header checks passed (real sender and temporary fictional file, subprocess capture; HTTP header/status adapters, no network).\n";
}
