<?php
declare(strict_types=1);
namespace App\Core {
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Settings {public static function get(string $k,mixed $d=null):mixed{return ['email.enabled'=>'1','email.smtp_host'=>'smtp.example.invalid','email.from_email'=>'sender@example.invalid'][$k]??$d;}}
 final class Config {public static function get(string $k,mixed $d=null):mixed{return $d;}}
 final class IncidentNotificationAccess {public static bool $allowed=true,$replace=false;public static function allows(...$args):bool{if(self::$replace)Database::connection()->exec("UPDATE email_queue SET attempts=attempts+1,status='sending',last_error='New worker',locked_at='2099-01-01'");return self::$allowed;}public static function applies(string $c):bool{return false;}}
 final class AgencyModules {public static function notificationAllowed(...$args):bool{return true;}}
 final class ErrorHandler {public static function log(...$args):void{}}
 final class SmtpClient {public static bool $replace=false,$fail=false;public static int $calls=0;public function send(...$args):void{self::$calls++;if(self::$replace)Database::connection()->exec("UPDATE email_queue SET attempts=attempts+1,status='sending',last_error='New worker',locked_at='2099-01-01'");if(self::$fail)throw new \RuntimeException('Fixture rejection');}}
}
namespace {
 use App\Core\{Database,EmailManager,SmtpClient};require dirname(__DIR__,2).'/app/Core/EmailManager.php';
 final class FixturePdo extends \Pdo\Sqlite {
  private function translate(string $s):string{return str_replace([' FOR UPDATE','DATE_SUB(NOW(),INTERVAL 15 MINUTE)','DATE_ADD(NOW(),INTERVAL ? SECOND)','NOW()'],['',"datetime('now','-15 minutes')","datetime('now','+' || ? || ' seconds')","datetime('now')"],$s);}
  public function prepare(string $s,array $options=[]):\PDOStatement|false{return parent::prepare($this->translate($s),$options);}
  public function query(string $s,?int $mode=null,mixed ...$args):\PDOStatement|false{return $mode===null?parent::query($this->translate($s)):parent::query($this->translate($s),$mode,...$args);}
 }
 $pdo=new FixturePdo('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE email_queue(id INT,user_id INT,recipient_email TEXT,recipient_name TEXT,subject TEXT,text_body TEXT,html_body TEXT,category TEXT,dedupe_key TEXT,status TEXT,attempts INT,available_at TEXT,locked_at TEXT,updated_at TEXT,sent_at TEXT,last_error TEXT)');$n=0;
 foreach([false,true] as $replace)foreach([false,true] as $fail){$pdo->exec("DELETE FROM email_queue;INSERT INTO email_queue(id,recipient_email,subject,text_body,category,status,attempts,available_at) VALUES(1,'test@example.invalid','Test','Body','system','queued',0,'2000-01-01')");SmtpClient::$replace=$replace;SmtpClient::$fail=$fail;EmailManager::deliver(1);$r=$pdo->query('SELECT * FROM email_queue')->fetch();
  if($replace){if($r['status']!=='sending'||$r['locked_at']!=='2099-01-01'||$r['last_error']!=='New worker')throw new RuntimeException('Old worker overwrote newer attempt');}
  elseif($r['status']!==($fail?'queued':'sent')||$r['locked_at']!==null)throw new RuntimeException('Current owner completion failed');$n++;
 }
 $reset=static function()use($pdo):void{$pdo->exec("DELETE FROM email_queue;INSERT INTO email_queue(id,recipient_email,subject,text_body,category,status,attempts,available_at) VALUES(1,'test@example.invalid','Test','Body','system','queued',0,'2000-01-01')");SmtpClient::$replace=false;SmtpClient::$fail=false;SmtpClient::$calls=0;App\Core\IncidentNotificationAccess::$allowed=true;App\Core\IncidentNotificationAccess::$replace=false;};
 foreach([false,true] as $replace){$reset();App\Core\IncidentNotificationAccess::$allowed=false;App\Core\IncidentNotificationAccess::$replace=$replace;$result=EmailManager::deliver(1);$r=$pdo->query('SELECT * FROM email_queue')->fetch();
  if(SmtpClient::$calls!==0||$result['errors']!==0||$r['status']!==($replace?'sending':'cancelled')||$r['locked_at']!==($replace?'2099-01-01':null))throw new RuntimeException('Cancellation ownership or no-send failure');$n++;
 }
 $reset();SmtpClient::$fail=true;$pdo->exec('UPDATE email_queue SET attempts=4');EmailManager::deliver(1);$r=$pdo->query('SELECT * FROM email_queue')->fetch();if($r['status']!=='failed'||(int)$r['attempts']!==5||$r['locked_at']!==null)throw new RuntimeException('Retry cap failed');$n++;
 $reset();$pdo->exec("UPDATE email_queue SET status='sending',locked_at='2099-01-01'");EmailManager::deliver(1);if(SmtpClient::$calls!==0)throw new RuntimeException('Fresh lease reclaimed');$n++;
 $reset();$pdo->exec("UPDATE email_queue SET status='sending',locked_at='2000-01-01',attempts=1");EmailManager::deliver(1);$r=$pdo->query('SELECT * FROM email_queue')->fetch();if($r['status']!=='sent'||(int)$r['attempts']!==2||SmtpClient::$calls!==1)throw new RuntimeException('Stale lease recovery failed');$n++;
 echo "$n email delivery ownership checks passed (real queue helper, SQLite dialect adapter, simulated successor and SMTP; no email).\n";
}
