<?php
declare(strict_types=1);
namespace App\Core {
 function stream_socket_client($target,&$number,&$message,$timeout,$flags,$context){$socket=fopen('php://temp','r+');\fwrite($socket,\SmtpFixture::$responses);rewind($socket);\SmtpFixture::$writes='';return $socket;}
 function fwrite($socket,string $data):int{\SmtpFixture::$writes.=$data;return strlen($data);}
 function stream_get_meta_data($socket):array{return ['timed_out'=>false];}
}
namespace {
 require dirname(__DIR__,2).'/app/Core/SmtpClient.php';
 final class SmtpFixture {public static string $responses='',$writes='';}
 $config=['host'=>'mail.example.invalid','port'=>25,'encryption'=>'none','username'=>'','password'=>'','from_email'=>'sender@example.invalid','from_name'=>'Fixture','reply_to'=>''];
 $prefix="220 ready\r\n250 hello\r\n250 sender\r\n250 recipient\r\n354 data\r\n";$n=0;
 foreach([
  ['accepted normal',"250 accepted\r\n221 bye\r\n",true],
  ['accepted then disconnected',"250 accepted\r\n",true],
  ['accepted then QUIT rejected',"250 accepted\r\n500 no quit\r\n",true],
  ['DATA rejected',"550 rejected\r\n",false],
  ['acceptance missing','',false],
 ] as [$name,$tail,$expected]){
  SmtpFixture::$responses=$prefix.$tail;$ok=true;try{(new App\Core\SmtpClient())->send($config,'recipient@example.invalid','Fixture','Test','Body');}catch(RuntimeException){$ok=false;}
  if($ok!==$expected)throw new RuntimeException('Unexpected send outcome: '.$name);$n++;
  if(str_contains(SmtpFixture::$writes,'QUIT')!==str_starts_with($tail,'250'))throw new RuntimeException('QUIT must follow accepted DATA only');$n++;
 }
 echo "$n SMTP acceptance checks passed (real client with in-memory transport; no network or email).\n";
}
