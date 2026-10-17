<?php
declare(strict_types=1);
namespace App\Core {
 final class LogFixture {public static array $writes=[];}
 function is_dir(string $path):bool{return true;}
 function error_log(string $message,int $type=0,?string $destination=null,?string $headers=null):bool{LogFixture::$writes[]=[$message,$destination];return true;}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Core/ErrorHandler.php';
 function fixtureCredentialFailure(string $credential,array $context):never{throw new RuntimeException('Fixture failure');}
 $oldArgs=ini_get('zend.exception_ignore_args');$oldLength=ini_get('zend.exception_string_param_max_len');ini_set('zend.exception_ignore_args','0');ini_set('zend.exception_string_param_max_len','1024');
 try{
  try{fixtureCredentialFailure('fixture-secret-not-real-4827',['Authorization'=>'Bearer fictional-token']);}catch(Throwable $error){App\Core\ErrorHandler::log($error,"../../unsafe\nchannel");}
  [$message,$path]=App\Core\LogFixture::$writes[0];$n=0;
  foreach(['fixture-secret','fictional-token','Authorization'] as $forbidden){if(str_contains($message,$forbidden))throw new RuntimeException('Function arguments leaked into log');$n++;}
  foreach(['RuntimeException: Fixture failure','fixtureCredentialFailure','test-error-log-trace.php'] as $needed){if(!str_contains($message,$needed))throw new RuntimeException('Diagnostic trace context lost');$n++;}
  if(dirname($path)!==ROOT_PATH.'/storage/logs'||str_contains(basename($path),'..')||str_contains($path,"\n"))throw new RuntimeException('Log channel escaped destination');$n++;
  $errors=[new RuntimeException('Message marker intentionally kept')];
  try{array_map(static function(string $credential):never{throw new RuntimeException('Internal callback marker');},['fixture-secret-not-real-4827']);}catch(Throwable $error){$errors[]=$error;}
  foreach($errors as $error){App\Core\ErrorHandler::log($error);[$logged]=App\Core\LogFixture::$writes[array_key_last(App\Core\LogFixture::$writes)];if(str_contains($logged,'fixture-secret')||!str_contains($logged,$error->getMessage())||!str_contains($logged,'{main}'))throw new RuntimeException('Empty/internal trace formatting failed');$n++;}
  echo "$n error-log trace checks passed (real logger with captured write; argument recording deliberately enabled, fictional credentials only).\n";
 }finally{ini_set('zend.exception_ignore_args',(string)$oldArgs);ini_set('zend.exception_string_param_max_len',(string)$oldLength);}
}
