<?php
declare(strict_types=1);
namespace App\Core;

final class EmailManager
{
    public static function enabled():bool{return Settings::get('email.enabled','0')==='1';}
    public static function config():array
    {
        $encrypted=(string)Settings::get('email.smtp_password_encrypted','');$password='';
        if($encrypted!=='')$password=SecretBox::decrypt($encrypted,'smtp-password');
        $fromName=(string)Settings::get('email.from_name',Config::get('app.name','OPSHUB'));
        if(in_array(trim($fromName),['EMA Operations Hub','Operations Hub'],true))$fromName='OPSHUB';
        return ['host'=>(string)Settings::get('email.smtp_host',''),'port'=>(int)Settings::get('email.smtp_port','587'),'encryption'=>(string)Settings::get('email.smtp_encryption','starttls'),'username'=>(string)Settings::get('email.smtp_username',''),'password'=>$password,'from_email'=>(string)Settings::get('email.from_email',''),'from_name'=>$fromName,'reply_to'=>(string)Settings::get('email.reply_to','')];
    }
    public static function validate(array $config):void
    {
        if(!filter_var($config['from_email']??'',FILTER_VALIDATE_EMAIL))throw new HttpException(422,'Enter a valid sender email address.');
        if(($config['reply_to']??'')!==''&&!filter_var($config['reply_to'],FILTER_VALIDATE_EMAIL))throw new HttpException(422,'Enter a valid reply-to address.');
        if(!preg_match('/^(?=.{1,253}$)([A-Za-z0-9](?:[A-Za-z0-9.-]*[A-Za-z0-9])?)$/',(string)($config['host']??'')))throw new HttpException(422,'Enter a valid SMTP hostname.');
        if(($config['port']??0)<1||$config['port']>65535||!in_array($config['encryption']??'',['none','starttls','tls'],true))throw new HttpException(422,'Select a valid SMTP port and encryption mode.');
        foreach(['username','from_name'] as $key)if(mb_strlen((string)($config[$key]??''))>190)throw new HttpException(422,'One or more SMTP fields are too long.');
    }
    public static function fingerprint(array $config):string{return hash('sha256',json_encode(array_intersect_key($config,array_flip(['host','port','encryption','username','password','from_email','from_name','reply_to'])),JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR));}
    public static function queue(?int $userId,string $email,string $name,string $subject,string $text,?string $html,string $category='system',?string $dedupe=null,array $context=[]):bool
    {
        if(!IncidentNotificationAccess::allows($userId,$email,$category,$dedupe))return false;
        if(!AgencyModules::notificationAllowed($userId,$category,$dedupe))return false;
        if(!self::enabled()||filter_var($email,FILTER_VALIDATE_EMAIL)===false)return false;
        if($userId&&$category!=='security'&&!self::preference($userId,$category))return false;
        $type=(string)($context['template_type']??$category);$context['recipient']=$name;
        [$subject,$text,$html]=EmailTemplates::apply($type,$subject,$text,$html,null,$context);
        $stmt=Database::connection()->prepare("INSERT IGNORE INTO email_queue(user_id,recipient_email,recipient_name,subject,text_body,html_body,category,status,attempts,available_at,dedupe_key,created_at,updated_at) VALUES(?,?,?,?,?,?,?,'queued',0,NOW(),?,NOW(),NOW())");
        $stmt->execute([$userId,strtolower($email),$name,mb_substr($subject,0,255),$text,$html,$category,$dedupe]);return $stmt->rowCount()===1;
    }
    public static function preference(int $userId,string $category):bool
    {
        $stmt=Database::connection()->prepare('SELECT is_enabled FROM email_notification_preferences WHERE user_id=? AND category=?');$stmt->execute([$userId,$category]);$value=$stmt->fetchColumn();if($value!==false&&$value!==null)return (int)$value===1;return !in_array($category,['incident_created','pager_detected','failed_sign_in','incident_shared','river_alert'],true);
    }
    public static function deliver(int $limit=5):array
    {
        if(!self::enabled())throw new \RuntimeException('Outbound email is disabled.');
        $limit=min(20,max(1,$limit));$pdo=Database::connection();$sent=0;$errors=0;$config=self::config();self::validate($config);$client=new SmtpClient();
        for($i=0;$i<$limit;$i++){
            $pdo->beginTransaction();try{$row=$pdo->query("SELECT * FROM email_queue WHERE ((status='queued' AND available_at<=NOW()) OR (status='sending' AND locked_at<DATE_SUB(NOW(),INTERVAL 15 MINUTE))) ORDER BY id LIMIT 1 FOR UPDATE")->fetch();if(!$row){$pdo->commit();break;}$pdo->prepare("UPDATE email_queue SET status='sending',locked_at=NOW(),attempts=attempts+1,updated_at=NOW() WHERE id=?")->execute([$row['id']]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
            try{
                $recipient=$row['user_id']?(int)$row['user_id']:null;
                if(!IncidentNotificationAccess::allows($recipient,$row['recipient_email'],$row['category'],$row['dedupe_key']) || !AgencyModules::notificationAllowed($recipient,$row['category'],$row['dedupe_key']) || (IncidentNotificationAccess::applies($row['category'])&&!self::preference((int)$recipient,$row['category']))){
                    $pdo->prepare("UPDATE email_queue SET status='cancelled',locked_at=NULL,last_error='Recipient access, notification preference or source availability changed',updated_at=NOW() WHERE id=? AND status='sending' AND attempts=?")->execute([$row['id'],(int)$row['attempts']+1]);continue;
                }
                $client->send($config,$row['recipient_email'],$row['recipient_name']??'',$row['subject'],$row['text_body'],$row['html_body']);$pdo->prepare("UPDATE email_queue SET status='sent',sent_at=NOW(),locked_at=NULL,last_error=NULL,updated_at=NOW() WHERE id=? AND status='sending' AND attempts=?")->execute([$row['id'],(int)$row['attempts']+1]);$sent++;}
            catch(\Throwable $e){$errors++;ErrorHandler::log($e,'email-queue');$attempts=(int)$row['attempts']+1;$status=$attempts>=5?'failed':'queued';$delay=min(3600,60*(2**min(5,$attempts)));$pdo->prepare("UPDATE email_queue SET status=?,available_at=DATE_ADD(NOW(),INTERVAL ? SECOND),locked_at=NULL,last_error=?,updated_at=NOW() WHERE id=? AND status='sending' AND attempts=?")->execute([$status,$delay,mb_substr($e->getMessage(),0,1000),$row['id'],$attempts]);}
        }
        return ['message'=>'Email queue processed.','sent'=>$sent,'errors'=>$errors,'waiting'=>(int)$pdo->query("SELECT COUNT(*) FROM email_queue WHERE status='queued'")->fetchColumn()];
    }
}
