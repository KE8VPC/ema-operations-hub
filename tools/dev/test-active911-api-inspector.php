<?php
namespace App\Core {
 class Database {public static \PDO $pdo;public static function connection(){return self::$pdo;}}
 class SecretBox {public static function available(){return true;}public static function decrypt($value,$purpose){return $value;}}
 class Config {public static function get($key,$default=null){return $default;}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
 class Auth {public static bool $admin=true;public static array $perms=['active911.manage'=>true,'active911.raw'=>true];public static function requirePermission($p){if(!(self::$perms[$p]??false))throw new HttpException(403,'Denied');}public static function isSystemAdmin(){return self::$admin;}}
 class Csrf {public static bool $ok=true;public static function verify(){if(!self::$ok)throw new HttpException(403,'CSRF');}public static function field(){return '<input type="hidden" name="csrf" value="fixture">';}}
 class Request {public static array $values=[];public static function input($key,$default=null){return self::$values[$key]??$default;}}
 class View {public static array $data=[];public static function renderModule($m,$v,$d){self::$data=$d;}public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
 class Url {public static function to($path){return '/EOCHUB/'.$path;}}
}
namespace Modules\Active911Cad {
 class MockHttp {public static array $calls=[];public static bool $large=false;public static int $status=200;}
 function extension_loaded($name){return true;}
 function curl_init($url){return (object)['url'=>$url,'options'=>[]];}
 function curl_setopt_array($ch,$opts){$ch->options=$opts;return true;}
 function curl_setopt($ch,$key,$value){$ch->options[$key]=$value;return true;}
 function curl_exec($ch){
  MockHttp::$calls[]=['url'=>$ch->url,'method'=>$ch->options[CURLOPT_CUSTOMREQUEST]??'POST'];
  if(MockHttp::$large)$body=['result'=>'success','message'=>str_repeat('x',2097153)];
  elseif(str_ends_with($ch->url,'api/'))$body=['result'=>'success','message'=>['agency'=>['id'=>100,'name'=>'Team A','access_token'=>'hidden-value']]];
  elseif(str_contains($ch->url,'alert_minutes'))$body=['result'=>'success','message'=>['alerts'=>[['id'=>1],['id'=>1],['id'=>2],['id'=>3],['id'=>4]]]];
  else $body=['result'=>'success','message'=>['alert'=>['id'=>basename($ch->url),'address'=>'100 EXAMPLE ST','city'=>'EXAMPLE','details'=>"Example call\nWS: TEAM_A",'created'=>'2026-10-06T20:00:00Z','future_metric'=>12,'unit_responses'=>[['id'=>'U1','response'=>null],['id'=>'U2','response'=>'on_scene']]]]];
  $raw=json_encode($body);if(isset($ch->options[CURLOPT_WRITEFUNCTION]))return ($ch->options[CURLOPT_WRITEFUNCTION])($ch,$raw)===strlen($raw);return $raw;
 }
 function curl_error($ch){return 'fixture write limit';}
 function curl_getinfo($ch,$key){return $key===CURLINFO_RESPONSE_CODE?MockHttp::$status:'application/json';}
}
namespace {
$root=dirname(__DIR__,2);foreach(['CURLOPT_RETURNTRANSFER','CURLOPT_FOLLOWLOCATION','CURLOPT_CONNECTTIMEOUT','CURLOPT_TIMEOUT','CURLOPT_HTTPHEADER','CURLOPT_POST','CURLOPT_CUSTOMREQUEST','CURLOPT_POSTFIELDS','CURLOPT_WRITEFUNCTION','CURLINFO_RESPONSE_CODE','CURLINFO_CONTENT_TYPE'] as $i=>$constant)if(!defined($constant))define($constant,5000+$i);
require $root.'/modules/active911-cad/src/Active911Importer.php';require $root.'/modules/active911-cad/src/ApiInspection.php';require $root.'/modules/active911-cad/src/Controllers/ApiInspectorController.php';
use App\Core\{Auth,Csrf,Database,Request,View,HttpException};use Modules\Active911Cad\{Active911Importer,ApiInspection,MockHttp};
$p=new PDO('sqlite::memory:');$p->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);Database::$pdo=$p;
$p->exec("CREATE TABLE cad_provider_connections(id INTEGER,connection_name TEXT,adapter_mode TEXT,credential_state TEXT,is_enabled INTEGER);CREATE TABLE cad_provider_adapter_states(connection_id INTEGER,encrypted_access_token TEXT,access_token_expires_at TEXT);INSERT INTO cad_provider_connections VALUES(1,'Example connection','active911_oauth','configured',1);INSERT INTO cad_provider_adapter_states VALUES(1,'fixture-token','2099-01-01');CREATE TABLE cad_provider_profiles(id INTEGER,provider_key TEXT);INSERT INTO cad_provider_profiles VALUES(1,'active911');CREATE TABLE cad_events(id INTEGER,provider_profile_id INTEGER,provider_event_id TEXT,raw_payload TEXT,normalized_json TEXT,last_seen_at TEXT,address TEXT,city TEXT);INSERT INTO cad_events VALUES(1,1,'1','{\"event\":{\"address\":\"Example\"}}','{}','2026-10-06','Example','EXAMPLE')");
$count=0;function check($ok,$label){global $count;if(!$ok)throw new RuntimeException($label);$count++;}
function fail($action,$part){try{$action();throw new RuntimeException('Expected failure');}catch(RuntimeException $e){check(str_contains($e->getMessage(),$part),'Failure '.$part);}}
$importer=new Active911Importer();$before=(int)$p->query('SELECT total_changes()')->fetchColumn();$report=$importer->inspectConnection(1,1);check(count(MockHttp::$calls)===3&&$report['request_count']===3,'Bounded one-call sample');check($report['normalized'][0]['page_group_detected']==='TEAM_A','Page group explanation');
MockHttp::$calls=[];$report=$importer->inspectConnection(1,99);check(count(MockHttp::$calls)===5&&count($report['normalized'])===3,'Maximum three distinct detail calls');check(count(array_filter(MockHttp::$calls,fn($call)=>$call['method']!=='GET'||str_contains($call['url'],'api_access.php')))===0,'No write or token endpoint');check((int)$p->query('SELECT total_changes()')->fetchColumn()===$before,'Inspection performs no database mutation');
$prepared=ApiInspection::prepare($report);check(!str_contains(json_encode($prepared),'hidden-value'),'Provider credential value redacted');$rows=array_values(array_filter($prepared['fields'],fn($row)=>$row['path']==='$.message.alert.unit_responses[].response'));check($rows[0]['count']===2&&$rows[0]['nonempty']===1&&str_contains($rows[0]['types'],'null'),'Nested arrays and null completeness');check(str_contains(ApiInspection::usage('$.message.alert.future_metric'),'not mapped'),'Unknown provider field shown as opportunity');check(!str_contains(ApiInspection::usage('$.message.agency.id'),'Call identity'),'Agency id not misidentified as alert id');check(str_contains(ApiInspection::usage('$.event.provider_event_id'),'Call identity'),'Normalized envelope fields recognized');
$removed=0;$safe=ApiInspection::redact(['refresh_token'=>'x','nested'=>['api_key'=>'y'],'url'=>'https://example.invalid/?access_token=abc&ok=1','header'=>'Bearer abc123'],$removed);check($removed===2&&!str_contains(json_encode($safe),'abc'),'Nested and embedded credential redaction');
MockHttp::$calls=[];$p->exec("UPDATE cad_provider_adapter_states SET access_token_expires_at='2000-01-01'");fail(fn()=>$importer->inspectConnection(1),'valid saved Access Token');check(!MockHttp::$calls,'Expired cache makes no provider request');$p->exec("UPDATE cad_provider_adapter_states SET access_token_expires_at='2099-01-01'");MockHttp::$status=401;fail(fn()=>$importer->inspectConnection(1),'authentication was rejected');check(count(MockHttp::$calls)===1,'Rejected access token never renewed');MockHttp::$status=200;MockHttp::$large=true;fail(fn()=>$importer->inspectConnection(1),'2 MiB');MockHttp::$large=false;
$controller=new Modules\Active911Cad\Controllers\ApiInspectorController();Auth::$admin=false;fail(fn()=>$controller->index(),'Site Administrators');Auth::$admin=true;Auth::$perms['active911.raw']=false;fail(fn()=>$controller->index(),'Denied');Auth::$perms['active911.raw']=true;Csrf::$ok=false;fail(fn()=>$controller->inspect(),'CSRF');Csrf::$ok=true;Request::$values=['mode'=>'stored','event_id'=>1];MockHttp::$calls=[];$controller->inspect();check(!MockHttp::$calls&&View::$data['report']['request_count']===0,'Stored view makes no API request');check(str_contains(View::$data['report']['origin'],'not the original'),'Stored projection clearly identified');
$prepared['responses'][0]['body']['message']['agency']['name']='</script><script>bad()</script>';View::$data['report']=$prepared;extract(View::$data);ob_start();require $root.'/modules/active911-cad/Views/api-inspector.php';$html=ob_get_clean();check(!str_contains($html,'<script>bad()'),'Provider values escaped in page and export');check(str_contains($html,'Download inspection JSON')&&str_contains($html,'api-field-filter'),'Development export and filter controls');file_put_contents($root.'/outputs/active911-api-inspector-fixture.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="p-3">'.$html.'</body></html>');
echo "$count Active911 inspector checks passed using fictional provider responses.\n";
}
