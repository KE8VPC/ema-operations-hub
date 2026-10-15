<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Settings {public static function get(string $key,mixed $default=null):mixed{return ['email.enabled'=>'1','email.smtp_host'=>'smtp.example.invalid','email.from_email'=>'sender@example.invalid'][$key]??$default;}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 final class ErrorHandler {public static function log(\Throwable $e,string $where=''):void{}}
 final class SmtpClient {public static array $sent=[];public static bool $fail=false;public function send(...$args):void{if(self::$fail)throw new \RuntimeException('Fictional SMTP failure');self::$sent[]=$args;}}
 final class ModuleRegistry {public static bool $active=true;public static function enabled():array{return self::$active?self::all():[];}public static function all():array{return ['incidents'=>['id'=>'incidents','core'=>false,'dependencies'=>[]]];}public static function get(string $id):?array{return self::all()[$id]??null;}}
 final class ConfigurationBackup {public static function exists(\PDO $pdo,string $table):bool{$q=$pdo->prepare('SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute([$table]);return (bool)$q->fetchColumn();}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));spl_autoload_register(static function(string $class):void{if(str_starts_with($class,'App\\')){require ROOT_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';}});
 use App\Core\{Database,EmailManager,IncidentNotificationAccess,AgencyModules,ModuleRegistry,SmtpClient};
 $admin=new PDO('mysql:host=127.0.0.1;port=33317','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$db='ema_smoke_mail_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');$n=0;
 $check=static function(bool $ok,string $label)use(&$n):void{if(!$ok)throw new RuntimeException($label);$n++;};
 try{
 $pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);Database::$pdo=$pdo;
 $pdo->exec("CREATE TABLE users(id BIGINT PRIMARY KEY,email VARCHAR(100),is_active INT,email_verified_at DATETIME NULL);INSERT INTO users VALUES(1,'member@example.invalid',1,NOW()),(2,'other@example.invalid',1,NOW()),(3,'root@example.invalid',1,NOW());
 CREATE TABLE organizations(id BIGINT PRIMARY KEY,is_active INT);INSERT INTO organizations VALUES(1,1),(2,1);
 CREATE TABLE roles(id BIGINT PRIMARY KEY,slug VARCHAR(40));INSERT INTO roles VALUES(1,'viewer'),(2,'system-admin');
 CREATE TABLE user_roles(user_id BIGINT,role_id BIGINT);INSERT INTO user_roles VALUES(1,1),(2,1),(3,2);
 CREATE TABLE permissions(id BIGINT PRIMARY KEY,slug VARCHAR(100));INSERT INTO permissions VALUES(1,'incidents.view'),(2,'incidents.view_restricted');
 CREATE TABLE role_permissions(role_id BIGINT,permission_id BIGINT);INSERT INTO role_permissions VALUES(1,1),(1,2);
 CREATE TABLE agency_user_roles(user_id BIGINT,organization_id BIGINT,role_id BIGINT);
 CREATE TABLE user_organizations(user_id BIGINT,organization_id BIGINT,is_active INT,can_view_incidents INT,can_view_restricted INT);
 CREATE TABLE agency_module_preferences(organization_id BIGINT,module_id VARCHAR(40),is_enabled INT);
 CREATE TABLE incidents(id BIGINT PRIMARY KEY,organization_id BIGINT,is_restricted INT,voided_at DATETIME NULL);
 CREATE TABLE incident_shares(incident_id BIGINT,organization_id BIGINT,revoked_at DATETIME NULL,expires_at DATETIME NULL);
 CREATE TABLE email_notification_preferences(user_id BIGINT,category VARCHAR(60),is_enabled INT);
 CREATE TABLE email_queue(id BIGINT AUTO_INCREMENT PRIMARY KEY,user_id BIGINT NULL,recipient_email VARCHAR(100),recipient_name VARCHAR(100),subject VARCHAR(255),text_body TEXT,html_body TEXT,category VARCHAR(60),status VARCHAR(30),attempts INT,available_at DATETIME,dedupe_key VARCHAR(190) UNIQUE,created_at DATETIME,updated_at DATETIME,locked_at DATETIME NULL,sent_at DATETIME NULL,last_error TEXT NULL);");
 $reset=static function()use($pdo):void{
  $pdo->exec("DELETE FROM email_queue;DELETE FROM user_organizations;INSERT INTO user_organizations VALUES(1,1,1,1,0),(2,2,1,1,0);DELETE FROM agency_user_roles;INSERT INTO agency_user_roles VALUES(1,1,1),(2,2,1);DELETE FROM incidents;INSERT INTO incidents VALUES(1,1,0,NULL),(2,1,1,NULL),(3,2,0,NULL);DELETE FROM incident_shares;INSERT INTO incident_shares VALUES(3,1,NULL,NULL);DELETE FROM agency_module_preferences;DELETE FROM email_notification_preferences;INSERT INTO email_notification_preferences VALUES(1,'incident_created',1),(1,'incident_shared',1),(2,'incident_created',1),(3,'incident_created',1);UPDATE users SET is_active=1,email_verified_at=NOW();UPDATE users SET email='member@example.invalid' WHERE id=1;UPDATE organizations SET is_active=1;DELETE FROM role_permissions;INSERT INTO role_permissions VALUES(1,1),(1,2);");
  SmtpClient::$sent=[];SmtpClient::$fail=false;ModuleRegistry::$active=true;AgencyModules::reset();
 };
 $queue=static function(int $incident=1,string $category='incident_created',int $user=1,?string $key=null)use($pdo):bool{$q=$pdo->prepare('SELECT email FROM users WHERE id=?');$q->execute([$user]);$email=$q->fetchColumn();$key??=$category==='incident_shared'?"incident-shared-$incident-1-$user":"incident-created-$incident-$user";return EmailManager::queue($user,$email,'Fixture','Incident test','Protected incident content','<p>Protected incident content</p>',$category,$key,['incident_number'=>'TEST','incident_name'=>'Fictional incident','url'=>'https://example.invalid/incident']);};
 $denied=static function(string $label,callable $change,int $incident=1,string $category='incident_created')use($reset,$queue,$check,$pdo):void{
  $reset();$check($queue($incident,$category),$label.' starts authorized');$change();AgencyModules::reset();$result=EmailManager::deliver();$row=$pdo->query('SELECT status,locked_at FROM email_queue')->fetch();
  $check($result['sent']===0&&count(SmtpClient::$sent)===0,$label.' sends nothing');$check($row['status']==='cancelled'&&$row['locked_at']===null,$label.' cancels and unlocks');$check($result['errors']===0,$label.' is cancellation not delivery failure');
 };
 foreach([
  'inactive recipient'=>"UPDATE users SET is_active=0 WHERE id=1",
  'unverified recipient'=>"UPDATE users SET email_verified_at=NULL WHERE id=1",
  'changed recipient email'=>"UPDATE users SET email='new@example.invalid' WHERE id=1",
  'inactive membership'=>"UPDATE user_organizations SET is_active=0 WHERE user_id=1",
  'membership removed'=>"DELETE FROM user_organizations WHERE user_id=1",
  'view capability removed'=>"UPDATE user_organizations SET can_view_incidents=0 WHERE user_id=1",
  'role removed'=>"DELETE FROM agency_user_roles WHERE user_id=1",
  'permission removed'=>"DELETE FROM role_permissions WHERE permission_id=1",
  'incident voided'=>"UPDATE incidents SET voided_at=NOW() WHERE id=1",
  'incident missing'=>"DELETE FROM incidents WHERE id=1",
  'incident becomes restricted'=>"UPDATE incidents SET is_restricted=1 WHERE id=1",
  'agency disabled'=>"UPDATE organizations SET is_active=0 WHERE id=1",
  'agency module off'=>"INSERT INTO agency_module_preferences VALUES(1,'incidents',0)",
  'notification opt out'=>"UPDATE email_notification_preferences SET is_enabled=0 WHERE user_id=1"
 ] as $label=>$sql)$denied($label,fn()=>$pdo->exec($sql));
 $denied('global module off',static function():void{ModuleRegistry::$active=false;});
 $denied('share revoked',fn()=>$pdo->exec('UPDATE incident_shares SET revoked_at=NOW()'),3,'incident_shared');
 $denied('share expired',fn()=>$pdo->exec('UPDATE incident_shares SET expires_at=DATE_SUB(NOW(),INTERVAL 1 MINUTE)'),3,'incident_shared');
 $denied('stale sending row',fn()=>$pdo->exec("UPDATE email_queue SET status='sending',locked_at=DATE_SUB(NOW(),INTERVAL 20 MINUTE);UPDATE users SET is_active=0 WHERE id=1"));
 $reset();$check(!$queue(2),'Restricted permission alone cannot enqueue');$pdo->exec('UPDATE user_organizations SET can_view_restricted=1 WHERE user_id=1');$check($queue(2),'Restricted grant and permission enqueue');$r=EmailManager::deliver();$check($r['sent']===1&&count(SmtpClient::$sent)===1,'Authorized restricted recipient delivered');
 $reset();$pdo->exec('UPDATE user_organizations SET can_view_restricted=1 WHERE user_id=1');$check($queue(2),'Restricted revoke fixture queues');$pdo->exec('DELETE FROM role_permissions WHERE permission_id=2');$r=EmailManager::deliver();$check($r['sent']===0&&count(SmtpClient::$sent)===0,'Restricted permission revocation blocks delivery');
 foreach(['','incident-created-1-2','incident-created-1-1-junk','incident-shared-3-1-2'] as $key){$reset();$check(!$queue(1,'incident_created',1,$key),'Malformed or mismatched source identity denied');}
 $reset();$pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=3;INSERT INTO user_organizations VALUES(1,2,1,1,1);INSERT INTO agency_user_roles VALUES(1,2,1)');$check(!$queue(3,'incident_shared'),'Restricted shared mail cannot combine rights from another workspace');
 $reset();$check($queue(),'Restricted membership revoke fixture enqueues');$pdo->exec('UPDATE incidents SET is_restricted=1 WHERE id=1;UPDATE user_organizations SET can_view_restricted=1 WHERE user_id=1');$pdo->exec('UPDATE user_organizations SET can_view_restricted=0 WHERE user_id=1');$r=EmailManager::deliver();$check($r['sent']===0&&count(SmtpClient::$sent)===0,'Live restricted membership bit required at delivery');
 $reset();$check($queue(),'Ordinary incident enqueues');$r=EmailManager::deliver();$check($r['sent']===1&&count(SmtpClient::$sent)===1,'Ordinary authorized mail sends');
 $reset();$check($queue(3,'incident_shared'),'Shared recipient enqueues');$r=EmailManager::deliver();$check($r['sent']===1,'Live share delivers');
 $reset();$pdo->exec('INSERT INTO user_organizations VALUES(1,2,1,1,0);INSERT INTO agency_user_roles VALUES(1,2,1)');$check($queue(3),'Secondary agency own incident enqueues');$r=EmailManager::deliver();$check($r['sent']===1,'Secondary agency delivery independent of worker session');
 $reset();$check($queue(2,'incident_created',3),'Platform admin restricted incident enqueues without membership');$r=EmailManager::deliver();$check($r['sent']===1,'Platform admin delivers');
 $reset();$pdo->exec('UPDATE users SET is_active=0,email_verified_at=NULL WHERE id=1');$check(EmailManager::queue(1,'member@example.invalid','Fixture','Recovery','Original message',null,'security'),'Inactive unverified recovery remains queued');$check(EmailManager::queue(null,'outside@example.invalid','Outside','Gauge','Gauge message',null,'river_alert_external'),'External alert remains queued');$r=EmailManager::deliver();$check($r['sent']===2,'Security and external paths retained');
 $reset();$check($queue(),'Retry fixture enqueues');SmtpClient::$fail=true;$r=EmailManager::deliver(1);$check($r['errors']===1,'SMTP failure remains retryable');SmtpClient::$fail=false;$pdo->exec('UPDATE email_queue SET available_at=NOW();UPDATE users SET is_active=0 WHERE id=1');$r=EmailManager::deliver();$check($r['sent']===0&&count(SmtpClient::$sent)===0,'Retry checks current access again');
 echo "$n incident email authorization checks passed. Disposable local MySQL and in-memory SMTP stub; no mail sent.\n";
 }finally{$admin->exec('DROP DATABASE `'.$db.'`');}
}
