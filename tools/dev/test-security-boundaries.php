<?php
declare(strict_types=1);
namespace App\Core {
 final class Redirect extends \RuntimeException {}
 final class Url {public static function redirect(string $url):void{throw new Redirect($url);}}
 final class EventBus {public static array $events=[];public static function publish(...$args):void{self::$events[]=$args;}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class ErrorHandler {public static array $errors=[];public static function log(\Throwable $e,string $where=''):void{self::$errors[]=$e->getMessage();}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{$q=$pdo->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);return (bool)$q->fetchColumn();}}
 final class ModuleRegistry {public static function all():array{return ['incidents'=>['id'=>'incidents','core'=>false,'dependencies'=>[],'permissions'=>[]],'damage-assessment'=>['id'=>'damage-assessment','core'=>false,'dependencies'=>[],'permissions'=>[]]];}public static function enabled():array{return self::all();}public static function get(string $id):?array{return self::all()[$id]??null;}public static function requireActive(string $id):void{}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));spl_autoload_register(static function($class){if(str_starts_with($class,'App\\')){$f=ROOT_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($f))require $f;}});
 use App\Core\{Auth,AgencyScope,AgencyWorkspace,Config,Database,Session,SessionRegistry,TwoFactor,Totp,HttpException};
 function verifyFixtureChallenge(array $pending,string $code,bool $recovery=false):bool{Session::put('two_factor_pending',$pending);return TwoFactor::verifyChallenge($pending,$code,$recovery);}
 Config::load();Config::merge(['app'=>['key'=>bin2hex(random_bytes(32)),'session_name'=>'opshub_security_fixture','base_path'=>'/'],'security'=>['session_lifetime'=>7200]]);
 // Child processes exercise concurrent requests against the same disposable account budget.
 if(($argv[1]??'')==='--attempt-worker'){
  $workerDb=$argv[2]??'';if(!preg_match('/^ema_smoke_security_[a-f0-9]{10}$/D',$workerDb))throw new RuntimeException('Disposable database only');
  Database::$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$workerDb,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
  Session::start();try{$workerUser=Database::connection()->query('SELECT * FROM users WHERE id=1')->fetch();TwoFactor::begin($workerUser);echo verifyFixtureChallenge(TwoFactor::pending(),'invalid',true)?'accepted':'failed';}catch(HttpException $e){echo (string)$e->status;}exit;
 }
 $admin=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$db='ema_smoke_security_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');
 $count=0;$check=static function(bool $ok,string $label)use(&$count):void{if(!$ok)throw new RuntimeException($label);++$count;};
 $deny=static function(callable $fn,int $status,string $label)use($check):void{try{$fn();throw new RuntimeException($label.' unexpectedly allowed');}catch(HttpException $e){$check($e->status===$status,$label);}};
 try {
  $pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db.';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);Database::$pdo=$pdo;
  $pdo->exec("CREATE TABLE users(id BIGINT PRIMARY KEY,organization_id BIGINT NULL,name VARCHAR(100),email VARCHAR(100),is_active INT,two_factor_enabled INT,two_factor_secret TEXT,two_factor_last_step BIGINT NULL); INSERT INTO users VALUES(1,1,'Fixture','fixture@example.invalid',1,1,NULL,NULL),(2,2,'Other','other@example.invalid',1,1,NULL,NULL);
 CREATE TABLE organizations(id BIGINT PRIMARY KEY,name VARCHAR(100),is_active INT); INSERT INTO organizations VALUES(1,'Fixture agency',1),(2,'Other agency',1);
 CREATE TABLE roles(id BIGINT PRIMARY KEY,slug VARCHAR(100),name VARCHAR(100)); INSERT INTO roles VALUES(1,'viewer','Viewer'),(2,'system-admin','System Administrator');
 CREATE TABLE user_roles(user_id BIGINT,role_id BIGINT); INSERT INTO user_roles VALUES(1,1),(2,1);
 CREATE TABLE permissions(id BIGINT PRIMARY KEY,slug VARCHAR(100));INSERT INTO permissions VALUES(1,'incidents.view_restricted');
 CREATE TABLE role_permissions(role_id BIGINT,permission_id BIGINT);
 CREATE TABLE agency_user_roles(user_id BIGINT,organization_id BIGINT,role_id BIGINT);
 INSERT INTO agency_user_roles VALUES(1,1,1);
 CREATE TABLE user_organizations(user_id BIGINT,organization_id BIGINT,is_active INT,is_primary INT,can_view_incidents INT,can_update_incidents INT,can_view_restricted INT,can_create_incidents INT); INSERT INTO user_organizations VALUES(1,1,1,1,1,1,0,1);
 CREATE TABLE incidents(id BIGINT PRIMARY KEY,organization_id BIGINT,is_restricted INT);INSERT INTO incidents VALUES(1,1,0),(2,1,1),(3,2,0),(4,2,1);
 CREATE TABLE incident_shares(incident_id BIGINT,organization_id BIGINT,access_level VARCHAR(30),revoked_at DATETIME NULL,expires_at DATETIME NULL);INSERT INTO incident_shares VALUES(3,1,'manager',NULL,NULL),(4,1,'manager',NULL,NULL);
 CREATE TABLE app_sessions(session_id VARCHAR(128) PRIMARY KEY,user_id BIGINT,ip_address VARCHAR(45),user_agent VARCHAR(500),created_at DATETIME,last_activity_at DATETIME,revoked_at DATETIME NULL,INDEX(user_id));
 CREATE TABLE app_settings(setting_key VARCHAR(190) PRIMARY KEY,setting_value TEXT,updated_by BIGINT NULL,updated_at DATETIME);
 CREATE TABLE two_factor_attempts(id BIGINT AUTO_INCREMENT PRIMARY KEY,user_id BIGINT,email_hash CHAR(64),ip_address VARCHAR(45),succeeded INT,created_at DATETIME,INDEX(user_id,created_at));
 CREATE TABLE two_factor_recovery_codes(id BIGINT AUTO_INCREMENT PRIMARY KEY,user_id BIGINT,code_hash VARCHAR(255),used_at DATETIME NULL,created_at DATETIME);
 CREATE TABLE damage_assessments(id BIGINT PRIMARY KEY,incident_id BIGINT,deleted_at DATETIME NULL,assessment_uuid CHAR(36),record_version INT);INSERT INTO damage_assessments VALUES(1,2,NULL,'11111111-1111-1111-1111-111111111111',2);
 CREATE TABLE field_devices(id BIGINT PRIMARY KEY,device_uuid CHAR(36),user_id BIGINT,organization_id BIGINT,status VARCHAR(30),revoked_at DATETIME NULL,offline_authorized_until DATETIME);INSERT INTO field_devices VALUES(1,'22222222-2222-2222-2222-222222222222',1,1,'active',NULL,DATE_ADD(NOW(),INTERVAL 1 DAY));
 CREATE TABLE damage_sync_receipts(idempotency_key CHAR(64) PRIMARY KEY,device_id BIGINT,user_id BIGINT,assessment_uuid CHAR(36),response_json TEXT);
 CREATE TABLE damage_assessment_conflicts(id BIGINT AUTO_INCREMENT PRIMARY KEY,assessment_id BIGINT,device_id BIGINT,server_version INT,client_version INT,client_payload TEXT,created_at DATETIME);
 CREATE TABLE damage_assessment_photos(id BIGINT PRIMARY KEY,assessment_id BIGINT,deleted_at DATETIME NULL,stored_name VARCHAR(255));INSERT INTO damage_assessment_photos VALUES(1,1,NULL,'must-not-be-read.jpg');");
  $pdo->exec("ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT 'fixture',ADD COLUMN locked_until DATETIME NULL");Session::start();$newSession=static function():void{session_regenerate_id(true);};
  foreach(['revoked','expired','missing','wrong-user'] as $state){$newSession();$old=session_id();if($state!=='missing'){SessionRegistry::register(1);if($state==='revoked')SessionRegistry::revokeUser(1);if($state==='expired')$pdo->prepare('UPDATE app_sessions SET last_activity_at=DATE_SUB(NOW(),INTERVAL 3 HOUR) WHERE session_id=?')->execute([$old]);}$newSession();$next=session_id();$check(!SessionRegistry::rotate($state==='wrong-user'?2:1,$old),'Reject '.$state.' predecessor');$q=$pdo->prepare('SELECT COUNT(*) FROM app_sessions WHERE session_id=?');$q->execute([$next]);$check((int)$q->fetchColumn()===0,'No successor for '.$state);}
  $newSession();SessionRegistry::register(1);$old=session_id();$check(!SessionRegistry::rotate(1,$old),'Reject identical IDs');$newSession();$check(SessionRegistry::rotate(1,$old),'Active predecessor rotates');$check(SessionRegistry::valid(1),'Successor is valid');$q=$pdo->prepare('SELECT revoked_at FROM app_sessions WHERE session_id=?');$q->execute([$old]);$check((bool)$q->fetchColumn(),'Predecessor retired');$newSession();$check(!SessionRegistry::rotate(1,$old),'Predecessor cannot rotate twice');
  $newSession();SessionRegistry::register(1);$old=session_id();$newSession();SessionRegistry::register(1);$collision=session_id();$pdo->prepare('UPDATE app_sessions SET revoked_at=NOW() WHERE session_id=?')->execute([$collision]);$check(!SessionRegistry::rotate(1,$old),'Collision does not revive successor');$q->execute([$old]);$check($q->fetchColumn()===null,'Collision rolls back predecessor');
  $newSession();Session::put('user_id',1);Session::put('_created',time()-1801);SessionRegistry::register(1);SessionRegistry::revokeUser(1);session_write_close();Session::start();$check(!Session::get('user_id'),'Full aged-session startup cannot revive revoked login');
  $secret=Totp::secret();$pdo->prepare('UPDATE users SET two_factor_secret=? WHERE id=1')->execute([TwoFactor::encrypt($secret)]);
  TwoFactor::begin($pdo->query('SELECT * FROM users WHERE id=1')->fetch());$pending=TwoFactor::pending();
  for($i=0;$i<5;$i++)$check(!verifyFixtureChallenge($pending,'not-a-code'),'Preissued challenge failure '.$i);
  $code=Totp::at($secret,intdiv(time(),30));$deny(fn()=>verifyFixtureChallenge($pending,$code),429,'Shared budget blocks correct code on another pending challenge');
  $check((int)$pdo->query('SELECT COUNT(*) FROM two_factor_attempts WHERE succeeded=0')->fetchColumn()===5,'Failed attempts committed exactly once');
  $check($pdo->query('SELECT two_factor_last_step FROM users WHERE id=1')->fetchColumn()===null,'Throttled TOTP not consumed');
  Session::put('two_factor_pending',$pending);$check(TwoFactor::pending()!==null,'Throttle does not block pending challenge navigation');TwoFactor::cancelPending();$check(TwoFactor::pending()===null,'Cancellation remains available');
  $pdo->exec('DELETE FROM two_factor_attempts');$check(verifyFixtureChallenge($pending,$code),'Valid TOTP accepted below budget');$check(!verifyFixtureChallenge($pending,$code),'TOTP replay rejected');
  $codes=TwoFactor::recoveryCodes(1);$check(verifyFixtureChallenge($pending,$codes[0],true),'Valid recovery accepted');$check(!verifyFixtureChallenge($pending,$codes[0],true),'Recovery replay rejected');
  $pdo->exec('DELETE FROM two_factor_attempts');for($i=0;$i<5;$i++)verifyFixtureChallenge($pending,'bad');$deny(fn()=>verifyFixtureChallenge($pending,$codes[1],true),429,'Budget protects recovery path');$check(TwoFactor::useRecoveryCode(1,$codes[1]),'Blocked recovery not consumed');
  $pdo->exec('DELETE FROM two_factor_attempts');for($i=0;$i<4;$i++)verifyFixtureChallenge($pending,'bad');
  $workers=[];$workerCommand=[PHP_BINARY,'-d','extension_dir=' . ini_get('extension_dir'),'-d','extension=pdo_mysql','-d','extension=sodium',__FILE__,'--attempt-worker',$db];
  for($i=0;$i<2;$i++){$pipes=[];$proc=proc_open($workerCommand,[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($proc))throw new RuntimeException('Cannot run concurrent test');fclose($pipes[0]);$workers[]=[$proc,$pipes];}
  $out=[];foreach($workers as [$proc,$pipes]){$out[]=trim(stream_get_contents($pipes[1]));$error=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);if(proc_close($proc)!==0||$error!=='')throw new RuntimeException('Concurrent worker failed: '.$error);}sort($out);
  $check($out===['429','failed'],'Concurrent challenges share final attempt');$check((int)$pdo->query('SELECT COUNT(*) FROM two_factor_attempts WHERE succeeded=0')->fetchColumn()===5,'Concurrent failure budget not exceeded');
  Session::put('user_id',1);Session::put('agency_workspace_id',1);Session::put('agency_workspace_selected',true);SessionRegistry::register(1);Auth::refresh();
  $check(AgencyScope::incidentCan(1,'manager'),'Ordinary own incident retained');$check(AgencyScope::incidentCan(3,'manager'),'Unrestricted shared manager retained');$check(!AgencyScope::incidentCan(2,'view')&&!AgencyScope::incidentCan(2,'manager'),'Restricted owner denied without grant');$check(!AgencyScope::incidentCan(4,'view'),'Restricted shared recipient denied');$check(!AgencyScope::incidentCan(999,'view'),'Missing incident denied');
  require ROOT_PATH.'/modules/damage-assessment/src/Controllers/DamageAssessmentController.php';$controller=new Modules\DamageAssessment\Controllers\DamageAssessmentController();$_GET=['id'=>1];$deny(fn()=>$controller->photo(),404,'Direct restricted damage photo denied before reading file');$_GET=['incident_id'=>2];$deny(fn()=>$controller->export(),404,'Restricted CSV export denied');
  require ROOT_PATH.'/modules/damage-assessment/src/Controllers/FieldController.php';$field=new Modules\DamageAssessment\Controllers\FieldController();$process=new ReflectionMethod($field,'process');
  $payload=['assessment_uuid'=>'11111111-1111-1111-1111-111111111111','device_uuid'=>'22222222-2222-2222-2222-222222222222','idempotency_key'=>str_repeat('a',64),'incident_id'=>1,'record_version'=>2,'client_created_at'=>'2026-10-15 10:00:00','client_updated_at'=>'2026-10-15 10:00:00'];
  $deny(fn()=>$process->invoke($field,$payload,null),403,'Field incident substitution rejected');$payload['record_version']=1;$deny(fn()=>$process->invoke($field,$payload,null),403,'Stale substituted field update rejected before conflict');$check((int)$pdo->query('SELECT COUNT(*) FROM damage_assessment_conflicts')->fetchColumn()===0,'Unauthorized field update creates no conflict');$check((int)$pdo->query('SELECT record_version FROM damage_assessments WHERE id=1')->fetchColumn()===2,'Unauthorized field update preserves record');
  $receipt=$pdo->prepare('INSERT INTO damage_sync_receipts VALUES(?,?,?,?,?)');$receipt->execute([$payload['idempotency_key'],1,1,$payload['assessment_uuid'],'{"status":"synced"}']);$deny(fn()=>$process->invoke($field,$payload,null),403,'Cached receipt cannot bypass field assessment authorization');$pdo->exec('DELETE FROM damage_sync_receipts');
  $pdo->exec('INSERT INTO role_permissions VALUES(1,1)');Auth::refresh();$check(!AgencyScope::incidentCan(2,'view'),'Permission alone is insufficient');$pdo->exec('UPDATE user_organizations SET can_view_restricted=1 WHERE user_id=1');Auth::refresh();$check(AgencyScope::incidentCan(2,'manager'),'Authorized restricted owner retained');$check(!AgencyScope::incidentCan(4,'manager'),'Own restricted grant does not authorize shared restricted record');
  $payload['incident_id']=2;$payload['record_version']=2;$receipt->execute([$payload['idempotency_key'],1,1,$payload['assessment_uuid'],'{"status":"synced"}']);$check($process->invoke($field,$payload,null)['status']==='synced','Authorized matching field receipt replay retained');$pdo->exec('UPDATE damage_sync_receipts SET user_id=2');$deny(fn()=>$process->invoke($field,$payload,null),409,'Receipt cannot cross user binding');
  $pdo->exec('INSERT INTO user_roles VALUES(1,2)');Session::put('agency_workspace_id',0);Auth::refresh();$check(AgencyScope::incidentCan(4,'manager'),'Platform administrator access retained');
  $pdo->exec("ALTER TABLE incidents ADD incident_number VARCHAR(40) DEFAULT 'TEST',ADD voided_at DATETIME NULL,ADD voided_by BIGINT NULL,ADD void_reason TEXT NULL,ADD restored_at DATETIME NULL,ADD restored_by BIGINT NULL,ADD updated_at DATETIME NULL; INSERT INTO permissions VALUES(2,'incidents.void'),(3,'incidents.restore'); INSERT INTO role_permissions VALUES(1,2),(1,3); DELETE FROM user_roles WHERE user_id=1 AND role_id=2; DELETE FROM role_permissions WHERE permission_id=1; UPDATE user_organizations SET can_view_restricted=0 WHERE user_id=1;");
  Session::put('agency_workspace_id',1);Auth::refresh();
  $life=new App\Controllers\RecordLifecycleController();
  $act=static function(int $id,bool $restore=false)use($life):void{$_POST=['id'=>$id,'reason'=>'Fixture correction','_csrf'=>App\Core\Csrf::token()];$restore?$life->restoreIncident():$life->voidIncident();};
  $success=static function(int $id,bool $restore=false)use($act,$check):void{try{$act($id,$restore);throw new RuntimeException('Missing redirect');}catch(App\Core\Redirect $e){$check($e->getMessage()===($restore?'incidents/view?id='.$id:'incidents'),'Authorized lifecycle redirects');}};
  $deny(fn()=>$act(2),403,'Restricted void denied');
  $check($pdo->query('SELECT voided_at FROM incidents WHERE id=2')->fetchColumn()===null,'Denied void preserves incident');
  $pdo->exec('UPDATE incidents SET voided_at=NOW() WHERE id=2');
  $deny(fn()=>$act(2,true),403,'Restricted restore denied');
  $check((bool)$pdo->query('SELECT voided_at FROM incidents WHERE id=2')->fetchColumn(),'Denied restore preserves incident');
  $check(count(App\Core\EventBus::$events)===0,'Denied lifecycle emits no event');
  $success(1);$check((bool)$pdo->query('SELECT voided_at FROM incidents WHERE id=1')->fetchColumn(),'Ordinary incident voided');
  $deny(fn()=>$act(1),409,'Duplicate void rejected');$success(1,true);
  $check($pdo->query('SELECT voided_at FROM incidents WHERE id=1')->fetchColumn()===null,'Ordinary incident restored');
  $deny(fn()=>$act(1,true),409,'Duplicate restore rejected');
  $deny(fn()=>$act(3),403,'Shared manager cannot void another agency incident');
  $pdo->exec('INSERT INTO role_permissions VALUES(1,1); UPDATE user_organizations SET can_view_restricted=1 WHERE user_id=1');Auth::refresh();
  $success(2,true);$success(2);$check((bool)$pdo->query('SELECT voided_at FROM incidents WHERE id=2')->fetchColumn(),'Restricted authorized owner lifecycle retained');
  $pdo->exec('INSERT INTO user_roles VALUES(1,2)');Session::put('agency_workspace_id',0);Auth::refresh();
  $success(4);$success(4,true);$check($pdo->query('SELECT voided_at FROM incidents WHERE id=4')->fetchColumn()===null,'Platform administrator recovery retained');
  session_write_close();echo $count." security boundary regression checks passed. Disposable local MySQL; no hosted exploitation.\n";
 } finally {if(session_status()===PHP_SESSION_ACTIVE)session_write_close();$admin->exec('DROP DATABASE `'.$db.'`');}
}
