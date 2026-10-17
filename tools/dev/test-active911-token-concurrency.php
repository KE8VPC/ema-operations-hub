<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Config {public static string $key;public static function get(string $name,mixed $default=null):mixed{return $name==='app.key'?self::$key:$default;}}
}
namespace Modules\Active911Cad {
 final class TransportFixture {public static array $options=[];public static bool $fail=false;}
 function curl_init(string $url):object{if($url!=='https://console.active911.com/interface/dev/api_access.php')throw new \RuntimeException('Unexpected endpoint');return new \stdClass();}
 function curl_setopt_array(object $handle,array $options):bool{TransportFixture::$options=$options;return true;}
 function curl_setopt(object $handle,int $option,mixed $value):bool{TransportFixture::$options[$option]=$value;return true;}
 function curl_exec(object $handle):bool{
  \App\Core\Database::connection()->exec('UPDATE fixture_provider_calls SET calls=calls+1');
  if(TransportFixture::$fail)return false;
  $body=json_encode(['access_token'=>'fictional-access','expires_in'=>3600],JSON_THROW_ON_ERROR);
  return (TransportFixture::$options[CURLOPT_WRITEFUNCTION])($handle,$body)===strlen($body);
 }
 function curl_error(object $handle):string{return 'Fictional transport failure';}
 function curl_getinfo(object $handle,int $option):int|string{return $option===CURLINFO_RESPONSE_CODE?200:'application/json';}
}
namespace {
 use App\Core\{Config,Database,SecretBox};use Modules\Active911Cad\{Active911Importer,TransportFixture};
 $root=dirname(__DIR__,2);foreach(['app/Core/HttpException.php','app/Core/SecretBox.php','modules/active911-cad/src/Active911Importer.php'] as $file)require $root.'/'.$file;
 function connect(?string $db=null):PDO{$pdo=new PDO('mysql:host=127.0.0.1;port=33317'.($db?';dbname='.$db:'').';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);$pdo->exec("SET time_zone='+00:00'");date_default_timezone_set('UTC');return $pdo;}
 function token(bool $allow=true):array{
  $connection=['id'=>1,'encrypted_refresh_token'=>SecretBox::encrypt('fictional-refresh','active911-refresh-token')];$reused=false;
  $result=(new ReflectionMethod(Active911Importer::class,'accessToken'))->invokeArgs(new Active911Importer(),[$connection,&$reused,$allow]);return ['token'=>$result,'reused'=>$reused];
 }
 if(($argv[1]??'')==='--worker'){
  $db=$argv[2]??'';if(!preg_match('/^ema_smoke_tokens_[a-f0-9]{10}$/D',$db))throw new RuntimeException('Disposable fixture only');
  Config::$key=$argv[3];Database::$pdo=connect($db);echo json_encode(token(),JSON_THROW_ON_ERROR);exit;
 }
 $admin=connect();$db='ema_smoke_tokens_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');Config::$key=bin2hex(random_bytes(32));$workers=[];$checks=0;
 $check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
 try{
  $pdo=Database::$pdo=connect($db);$pdo->exec('CREATE TABLE cad_provider_adapter_states(connection_id INT PRIMARY KEY,encrypted_access_token TEXT,access_token_expires_at DATETIME,backoff_until DATETIME,updated_at DATETIME);INSERT INTO cad_provider_adapter_states(connection_id) VALUES(1);CREATE TABLE fixture_provider_calls(calls INT);INSERT INTO fixture_provider_calls VALUES(0)');
  $pdo->query("SELECT GET_LOCK('ema-active911-token-1',10)");
  foreach([1,2] as $unused){$process=proc_open([PHP_BINARY,'-n','-d','extension_dir='.ini_get('extension_dir'),'-d','extension=pdo_mysql','-d','extension=sodium','-d','extension=curl',__FILE__,'--worker',$db,Config::$key],[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('Worker unavailable');fclose($pipes[0]);$workers[]=[$process,$pipes];}
  $deadline=microtime(true)+10;
  do{$waiting=(int)$admin->query("SELECT COUNT(*) FROM information_schema.PROCESSLIST WHERE DB='$db' AND INFO LIKE 'SELECT GET_LOCK%'")->fetchColumn();if($waiting===2)break;usleep(25000);}while(microtime(true)<$deadline);
  $check($waiting===2,'Both token requests reached the advisory lock');$pdo->query("SELECT RELEASE_LOCK('ema-active911-token-1')");$results=[];
  while($workers){[$process,$pipes]=array_shift($workers);$stdout=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($process);$check($exit===0,'Worker failed: '.$stderr);$results[]=json_decode($stdout,true,32,JSON_THROW_ON_ERROR);}
  $check((int)$pdo->query('SELECT calls FROM fixture_provider_calls')->fetchColumn()===1,'One provider exchange across overlapping requests');
  $check(array_column($results,'token')===['fictional-access','fictional-access'],'Both callers receive the same decrypted token');
  $check(count(array_filter($results,static fn($result)=>$result['reused']))===1,'Waiting request reuses the freshly saved cache');
  $check($pdo->query('SELECT encrypted_access_token FROM cad_provider_adapter_states')->fetchColumn()!=='fictional-access','Token persisted encrypted');
  $pdo->exec('UPDATE cad_provider_adapter_states SET encrypted_access_token=NULL,access_token_expires_at=NULL');TransportFixture::$fail=true;
  try{token();throw new RuntimeException('Transport failure accepted');}catch(RuntimeException $e){$check(str_contains($e->getMessage(),'Fictional transport failure'),'Failed exchange reported');}
  $check((int)$pdo->query('SELECT calls FROM fixture_provider_calls')->fetchColumn()===2,'One failed exchange attempted');
  try{token();throw new RuntimeException('Backoff ignored');}catch(RuntimeException $e){$check(str_contains($e->getMessage(),'paused for 15 minutes'),'Persisted backoff blocks immediate retry');}
  $check((int)$pdo->query('SELECT calls FROM fixture_provider_calls')->fetchColumn()===2,'Backoff performs no transport call');
  $check((int)$admin->query("SELECT IS_FREE_LOCK('ema-active911-token-1')")->fetchColumn()===1,'Failure releases advisory lock');
  $pdo->exec('UPDATE cad_provider_adapter_states SET backoff_until=NULL');
  try{token(false);throw new RuntimeException('Explicit no-exchange mode ignored');}catch(RuntimeException $e){$check(str_contains($e->getMessage(),'valid cached access token'),'Explicit no-exchange mode rejects an empty cache');}
  $check((int)$pdo->query('SELECT calls FROM fixture_provider_calls')->fetchColumn()===2,'Explicit no-exchange mode performs no transport call');
  echo "$checks token concurrency, encryption, backoff and lock-release checks passed; real MySQL locks and SecretBox, fictional transport only.\n";
 }finally{
  $admin->query("SELECT RELEASE_LOCK('ema-active911-token-1')");foreach($workers as [$process,$pipes]){proc_terminate($process);foreach($pipes as $pipe)if(is_resource($pipe))fclose($pipe);proc_close($process);}$admin->exec('DROP DATABASE `'.$db.'`');
 }
}
