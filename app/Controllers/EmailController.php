<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\EmailManager;
use App\Core\EmailTokens;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Scheduler;
use App\Core\SecretBox;
use App\Core\Session;
use App\Core\SessionRegistry;
use App\Core\Settings;
use App\Core\SmtpClient;
use App\Core\Url;
use App\Core\View;

final class EmailController
{
    private const CATEGORIES=[
        'river_alert'=>['label'=>'River gauge alerts','description'=>'Email me once when a configured gauge level is reached for an agency I can view.'],
        'incident_created'=>['label'=>'New incident created','description'=>'Email me when an incident I am authorized to view is created.'],
        'pager_detected'=>['label'=>'Pager audio detected','description'=>'Email me when a pager recording is detected for an agency I can view.'],
        'failed_sign_in'=>['label'=>'Failed sign-in attempts','description'=>'Email me when this account has a failed sign-in attempt.'],
        'incident_shared'=>['label'=>'Incident shared with me','description'=>'Email me when I am added to an incident as a participant.'],
    ];

    private static function categories():array
    {
        $categories=self::CATEGORIES;
        if(!isset(\App\Core\ModuleRegistry::enabled()['river-gauges'])||!Auth::can('river_gauges.view'))unset($categories['river_alert']);
        return $categories;
    }

    public function settings():void
    {
        Auth::requirePermission('email.manage');$pdo=Database::connection();
        $values=['enabled'=>Settings::get('email.enabled','0'),'host'=>Settings::get('email.smtp_host',''),'port'=>Settings::get('email.smtp_port','587'),'encryption'=>Settings::get('email.smtp_encryption','starttls'),'username'=>Settings::get('email.smtp_username',''),'password_saved'=>Settings::get('email.smtp_password_encrypted','')!=='','from_email'=>Settings::get('email.from_email',''),'from_name'=>Settings::get('email.from_name','OPSHUB'),'reply_to'=>Settings::get('email.reply_to',''),'last_test_at'=>Settings::get('email.last_test_at',''),'last_test_status'=>Settings::get('email.last_test_status','not_tested'),'last_test_message'=>Settings::get('email.last_test_message','No SMTP test has been completed.')];
        if(in_array(trim((string)$values['from_name']),['EMA Operations Hub','Operations Hub'],true))$values['from_name']='OPSHUB';
        $job=$pdo->query("SELECT * FROM scheduled_jobs WHERE job_key='email_queue_delivery'")->fetch()?:[];
        $counts=[];foreach($pdo->query('SELECT status,COUNT(*) count FROM email_queue GROUP BY status')->fetchAll() as $row)$counts[$row['status']]=(int)$row['count'];
        $recent=$pdo->query('SELECT id,recipient_email,subject,category,status,attempts,sent_at,last_error,created_at FROM email_queue ORDER BY id DESC LIMIT 25')->fetchAll();
        View::render('admin/email-settings',compact('values','job','counts','recent'));
    }
    public function templates():void
    {
        Auth::requirePermission('email.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can change site email templates.');
        $types=\App\Core\EmailTemplates::TYPES;$type=(string)Request::input('type','system');
        if(!isset($types[$type]))throw new HttpException(404,'Email type not found.');
        $values=\App\Core\EmailTemplates::values($type);$preview=null;
        if($_SERVER['REQUEST_METHOD']==='POST'){
            Csrf::verify();$prefix=trim((string)Request::input('prefix',''));
            if(mb_strlen($prefix)>80||preg_match('/[\r\n\x00]/',$prefix))throw new HttpException(422,'Use a subject prefix of up to 80 characters on one line.');
            $values=['prefix'=>$prefix,'intro'=>\App\Core\EmailTemplates::clean((string)Request::input('intro','')),'footer'=>\App\Core\EmailTemplates::clean((string)Request::input('footer','')),'subject'=>trim((string)Request::input('subject','')),'body'=>\App\Core\EmailTemplates::clean((string)Request::input('body',''))];
            $action=(string)Request::input('action','preview');
            if($action!=='reset')\App\Core\EmailTemplates::validate($type,$values);
            if($action==='save'||$action==='reset'){
                if($action==='reset')$values=['prefix'=>'','intro'=>'','footer'=>'','subject'=>'','body'=>''];
                foreach($values as $key=>$value)Settings::set('email.template.'.$type.'.'.$key,$value,(int)Auth::user()['id']);
                Audit::log('email.template_updated','email',null,['type'=>$type,'reset'=>$action==='reset']);
                Session::flash('success',$action==='reset'?'Default email template restored.':'Email template saved. New messages will use this template.');Url::redirect('admin/email/templates?type='.rawurlencode($type));
            }
            $preview=\App\Core\EmailTemplates::apply($type,'OPSHUB sample message','Fictional sample message and link: https://example.org/sample','<p>Fictional sample message and link: <a href="https://example.org/sample">Open sample</a></p>',$values,['recipient'=>'Sample Member','incident_number'=>'TEST-001','incident_name'=>'Fictional training incident','agency'=>'Example Fire Department','rule_name'=>'Example pager','file_name'=>'sample-page.mp3','status'=>'Ready','url'=>'https://example.org/sample','link_label'=>'Open sample']);
        }
        View::render('admin/email-templates',compact('types','type','values','preview'));
    }
    public function saveSettings():void
    {
        Auth::requirePermission('email.manage');Csrf::verify();$user=(int)Auth::user()['id'];
        $password=(string)Request::input('password');if(strlen($password)>1000)throw new HttpException(422,'The SMTP password is too long.');$currentPassword='';try{$currentPassword=EmailManager::config()['password'];}catch(\Throwable){}$resolvedPassword=Request::input('clear_password')?'':($password!==''?$password:$currentPassword);
        $config=['host'=>trim((string)Request::input('host')),'port'=>(int)Request::input('port',587),'encryption'=>(string)Request::input('encryption','starttls'),'username'=>trim((string)Request::input('username')),'password'=>$resolvedPassword,'from_email'=>strtolower(trim((string)Request::input('from_email'))),'from_name'=>trim((string)Request::input('from_name')),'reply_to'=>strtolower(trim((string)Request::input('reply_to')))];EmailManager::validate($config);
        if($password!==''&&!SecretBox::available())throw new HttpException(503,'Protected secret storage is unavailable. Check System Health.');
        foreach(['email.smtp_host'=>$config['host'],'email.smtp_port'=>(string)$config['port'],'email.smtp_encryption'=>$config['encryption'],'email.smtp_username'=>$config['username'],'email.from_email'=>$config['from_email'],'email.from_name'=>$config['from_name'],'email.reply_to'=>$config['reply_to']] as $key=>$value)Settings::set($key,$value,$user);
        if($password!=='')Settings::set('email.smtp_password_encrypted',SecretBox::encrypt($password,'smtp-password'),$user);
        if(Request::input('clear_password'))Settings::set('email.smtp_password_encrypted','',$user);
        $enabled=Request::input('enabled')?'1':'0';$fingerprint=EmailManager::fingerprint($config);$tested=hash_equals((string)Settings::get('email.last_test_fingerprint',''),$fingerprint);if($enabled==='1'&&!$tested)throw new HttpException(422,'Send a successful SMTP test after the latest connection changes before enabling outbound email.');if(!$tested){Settings::set('email.last_test_status','not_tested',$user);Settings::set('email.last_test_message','Connection settings changed; send another SMTP test.',$user);}Settings::set('email.enabled',$enabled,$user);$pseudo=Request::input('allow_pseudo_cron')?1:0;
        Database::connection()->prepare('UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?=1,NOW(),NULL),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=?')->execute([$enabled==='1'?1:0,$enabled==='1'?$pseudo:0,$enabled==='1'?1:0,'email_queue_delivery']);
        Audit::log('email.settings_updated','email',null,['enabled'=>$enabled==='1','host'=>$config['host'],'port'=>$config['port'],'encryption'=>$config['encryption'],'pseudo_cron'=>$enabled==='1'&&$pseudo===1]);Session::flash('success','Email delivery settings saved. Run a test before relying on account messages.');Url::redirect('admin/email');
    }
    public function test():void
    {
        Auth::requirePermission('email.manage');Csrf::verify();$recipient=strtolower(trim((string)Request::input('recipient')));if(!filter_var($recipient,FILTER_VALIDATE_EMAIL))throw new HttpException(422,'Enter a valid test recipient.');
        try{$config=EmailManager::config();EmailManager::validate($config);(new SmtpClient())->send($config,$recipient,'Email administrator','OPSHUB SMTP test',"This test confirms that the application connected to the configured SMTP server and submitted a message.\n\nNo account or operational notification was generated.",null);Settings::set('email.last_test_at',date('Y-m-d H:i:s'),(int)Auth::user()['id']);Settings::set('email.last_test_status','success',(int)Auth::user()['id']);Settings::set('email.last_test_fingerprint',EmailManager::fingerprint($config),(int)Auth::user()['id']);Settings::set('email.last_test_message','SMTP test message accepted for delivery.',(int)Auth::user()['id']);Audit::log('email.smtp_test_succeeded','email',null,['recipient'=>$recipient]);Session::flash('success','SMTP accepted the test message. Confirm it arrived before enabling invitations or recovery.');}
        catch(\Throwable $e){Settings::set('email.last_test_at',date('Y-m-d H:i:s'),(int)Auth::user()['id']);Settings::set('email.last_test_status','failed',(int)Auth::user()['id']);Settings::set('email.last_test_fingerprint','',(int)Auth::user()['id']);Settings::set('email.last_test_message',mb_substr($e->getMessage(),0,500),(int)Auth::user()['id']);Audit::log('email.smtp_test_failed','email');throw new HttpException(502,'SMTP test failed: '.$e->getMessage());}Url::redirect('admin/email');
    }
    public function runQueue():void{Auth::requirePermission('email.manage');Csrf::verify();$result=Scheduler::run('email_queue_delivery','manual',(int)Auth::user()['id']);Session::flash($result['status']==='success'?'success':'error',$result['message']);Url::redirect('admin/email');}

    public function forgot():void{View::render('auth/forgot-password',[],'guest');}
    public function requestRecovery():void
    {
        Csrf::verify();$email=strtolower(trim((string)Request::input('email')));$requested=null;
        if(filter_var($email,FILTER_VALIDATE_EMAIL)){
            $pdo=Database::connection();$stmt=$pdo->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) LIMIT 1');$stmt->execute([$email]);$id=$stmt->fetchColumn();
            if($id){
                // Serialize the cooldown, token replacement and queue write for this account.
                $pdo->beginTransaction();
                try{
                    $stmt=$pdo->prepare('SELECT id,name,email,is_active,email_verified_at FROM users WHERE id=? FOR UPDATE');$stmt->execute([$id]);$user=$stmt->fetch();
                    if($user&&strcasecmp((string)$user['email'],$email)===0&&$user['is_active']&&$user['email_verified_at']&&EmailManager::enabled()&&$this->tokenAllowed((int)$user['id'],'recovery')){
                        $token=EmailTokens::issue((int)$user['id'],'recovery',60,null,(string)$user['email']);$url=Url::to('reset-password?token='.rawurlencode($token));
                        $this->queueLink($user,'Password recovery',$url,'Use this link within 60 minutes to set a new password. If you did not request recovery, ignore this message.','security','recovery-'.$token);$requested=(int)$user['id'];
                    }
                    $pdo->commit();
                }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
            }
        }
        if($requested)Audit::log('auth.password_recovery_requested','user',$requested);
        Session::flash('success','If that verified active account exists and email delivery is available, a recovery message has been queued.');Url::redirect('login');
    }
    public function reset():void{$token=(string)Request::input('token');$record=EmailTokens::find($token,'recovery');View::render('auth/reset-password',compact('token','record'),'guest');}
    public function saveReset():void
    {
        Csrf::verify();$token=(string)Request::input('token');$password=(string)Request::input('password');if(strlen($password)<12||strlen($password)>4096||$password!==(string)Request::input('password_confirmation'))throw new HttpException(422,'Enter matching passwords containing at least 12 characters.');$pdo=Database::connection();$pdo->beginTransaction();try{$record=EmailTokens::find($token,'recovery',true);if(!$record)throw new HttpException(422,'This recovery link is invalid or expired.');$pdo->prepare('UPDATE users SET password_hash=?,must_change_password=0,failed_login_attempts=0,locked_until=NULL,updated_at=NOW() WHERE id=? AND is_active=1')->execute([password_hash($password,PASSWORD_DEFAULT),$record['user_id']]);EmailTokens::consume((int)$record['id']);$pdo->prepare("UPDATE email_tokens SET used_at=NOW() WHERE user_id=? AND purpose='recovery' AND used_at IS NULL")->execute([$record['user_id']]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}SessionRegistry::revokeUser((int)$record['user_id']);Audit::log('auth.password_recovered','user',(int)$record['user_id']);Session::flash('success','Your password was changed. Sign in with the new password.');Url::redirect('login');
    }

    public function invite():void
    {
        $this->requireInvite();[$organizations,$roles,$delegated]=$this->inviteOptions();View::render('admin/user-invite',compact('organizations','roles','delegated'));
    }
    public function sendInvite():void
    {
        $this->requireInvite();Csrf::verify();if(!EmailManager::enabled())throw new HttpException(422,'Enable and test email delivery before sending invitations.');[$organizations,$roles,$delegated]=$this->inviteOptions();$allowedOrganizations=array_map('intval',array_column($organizations,'id'));$allowedRoles=array_map('intval',array_column($roles,'id'));$name=trim((string)Request::input('name'));$email=strtolower(trim((string)Request::input('email')));$organization=(int)Request::input('organization_id');$role=(int)Request::input('role_id');if($name===''||mb_strlen($name)>190||!filter_var($email,FILTER_VALIDATE_EMAIL)||!in_array($organization,$allowedOrganizations,true)||!in_array($role,$allowedRoles,true))throw new HttpException(422,'Enter a valid invitee, organization, and permitted role.');$pdo=Database::connection();$check=$pdo->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) LIMIT 1');$check->execute([$email]);if($check->fetchColumn())throw new HttpException(422,'That email address already belongs to an account.');$manageUsers=0;$roleSlug=$pdo->prepare('SELECT slug FROM roles WHERE id=?');$roleSlug->execute([$role]);if($roleSlug->fetchColumn()==='agency-admin')$manageUsers=1;
        $pdo->beginTransaction();try{$pdo->prepare('INSERT INTO users(organization_id,name,email,email_verified_at,password_hash,must_change_password,is_active,created_at,updated_at) VALUES(?,?,?,NULL,?,0,0,NOW(),NOW())')->execute([$organization,$name,$email,password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT)]);$userId=(int)$pdo->lastInsertId();$pdo->prepare('INSERT INTO user_roles(user_id,role_id) VALUES(?,?)')->execute([$userId,$role]);$pdo->prepare('INSERT INTO user_organizations(user_id,organization_id,membership_role,is_primary,is_active,can_view_incidents,can_create_incidents,can_update_incidents,can_view_restricted,can_manage_users,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,1,0,1,1,0,0,?,?,?,NOW(),NOW())')->execute([$userId,$organization,'primary',$manageUsers,(int)Auth::user()['id'],(int)Auth::user()['id']]);if(\App\Core\AgencyWorkspace::ready())$pdo->prepare('INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_at) VALUES(?,?,?,NOW())')->execute([$userId,$organization,$role]);$token=EmailTokens::issue($userId,'invitation',4320,(int)Auth::user()['id'],$email);$url=Url::to('accept-invitation?token='.rawurlencode($token));$queued=$this->queueLink(['id'=>$userId,'email'=>$email,'name'=>$name],'Application invitation',$url,'An administrator invited you to OPSHUB. Use this link within 72 hours to choose a password and activate your account.','security','invite-'.$userId.'-'.hash('sha256',$token));if(!$queued)throw new HttpException(503,'The invitation could not be queued. Check email delivery settings.');$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('admin.user_invited','user',$userId,['organization_id'=>$organization,'delegated'=>$delegated]);Session::flash('success','Invitation queued. The account remains inactive until the recipient accepts it.');Url::redirect('admin/users');
    }
    public function acceptInvite():void{$token=(string)Request::input('token');$record=EmailTokens::find($token,'invitation');View::render('auth/accept-invitation',compact('token','record'),'guest');}
    public function activateInvite():void
    {
        Csrf::verify();$token=(string)Request::input('token');$password=(string)Request::input('password');if(strlen($password)<12||strlen($password)>4096||$password!==(string)Request::input('password_confirmation'))throw new HttpException(422,'Enter matching passwords containing at least 12 characters.');$pdo=Database::connection();$pdo->beginTransaction();try{$record=EmailTokens::find($token,'invitation',true);if(!$record)throw new HttpException(422,'This invitation is invalid or expired.');$activate=$pdo->prepare('UPDATE users SET password_hash=?,email_verified_at=NOW(),is_active=1,must_change_password=0,updated_at=NOW() WHERE id=? AND is_active=0');$activate->execute([password_hash($password,PASSWORD_DEFAULT),$record['user_id']]);if($activate->rowCount()!==1)throw new HttpException(409,'This invitation account is no longer awaiting activation.');$pdo->prepare('UPDATE user_organizations SET is_active=1,updated_at=NOW() WHERE user_id=?')->execute([$record['user_id']]);EmailTokens::consume((int)$record['id']);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}Audit::log('auth.invitation_accepted','user',(int)$record['user_id']);Session::flash('success','Your account is active. Sign in with your new password.');Url::redirect('login');
    }

    public function account():void
    {
        Auth::requireLogin();$user=Auth::user();$preferences=[];$stmt=Database::connection()->prepare('SELECT category,is_enabled FROM email_notification_preferences WHERE user_id=?');$stmt->execute([$user['id']]);foreach($stmt->fetchAll() as $row)$preferences[$row['category']]=(bool)$row['is_enabled'];$categories=self::categories();View::render('account/email',compact('user','preferences','categories'));
    }
    public function savePreferences():void{Auth::requireLogin();Csrf::verify();$pdo=Database::connection();$stmt=$pdo->prepare('INSERT INTO email_notification_preferences(user_id,category,is_enabled,updated_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled),updated_at=NOW()');foreach(self::categories() as $category=>$definition)$stmt->execute([Auth::user()['id'],$category,Request::input('category_'.$category)?1:0]);Audit::log('account.email_preferences_updated','user',(int)Auth::user()['id']);Session::flash('success','Email notification preferences saved.');Url::redirect('account/email');}
    public function sendVerification():void{Auth::requireLogin();Csrf::verify();$user=Auth::user();if($user['email_verified_at']){Session::flash('success','Your email address is already verified.');Url::redirect('account/email');}if(!EmailManager::enabled())throw new HttpException(503,'Email delivery is not available.');if(!$this->tokenAllowed((int)$user['id'],'verification'))throw new HttpException(429,'Please wait before requesting another verification message.');$token=EmailTokens::issue((int)$user['id'],'verification',1440,(int)$user['id'],(string)$user['email']);$url=Url::to('verify-email?token='.rawurlencode($token));$this->queueLink($user,'Verify your email address',$url,'Use this link within 24 hours to verify your email address.','security','verify-'.hash('sha256',$token));Audit::log('account.email_verification_requested','user',(int)$user['id']);Session::flash('success','Verification message queued.');Url::redirect('account/email');}
    public function verify():void{$token=(string)Request::input('token');Database::connection()->beginTransaction();try{$record=EmailTokens::find($token,'verification',true);if(!$record)throw new HttpException(422,'This verification link is invalid or expired.');Database::connection()->prepare('UPDATE users SET email_verified_at=NOW(),updated_at=NOW() WHERE id=?')->execute([$record['user_id']]);EmailTokens::consume((int)$record['id']);Database::connection()->commit();}catch(\Throwable $e){if(Database::connection()->inTransaction())Database::connection()->rollBack();throw $e;}Audit::log('account.email_verified','user',(int)$record['user_id']);Session::flash('success','Email address verified.');Url::redirect(Auth::check()?'account/email':'login');}

    private function queueLink(array $user,string $subject,string $url,string $message,string $category,string $dedupe):bool
    {
        $app=(string)\App\Core\Config::get('app.name','OPSHUB');if(in_array(trim($app),['EMA Operations Hub','Operations Hub'],true))$app='OPSHUB';$text=$message."\n\n".$url."\n\nIf you were not expecting this message, you can ignore it.";$html='<p>'.View::e($message).'</p><p><a href="'.View::e($url).'">Continue to '.View::e($app).'</a></p><p>If you were not expecting this message, you can ignore it.</p>';return EmailManager::queue((int)$user['id'],(string)$user['email'],(string)$user['name'],$subject,$text,$html,$category,$dedupe,['template_type'=>str_starts_with($url,Url::to('reset-password'))?'recovery':(str_starts_with($url,Url::to('accept-invitation'))?'invitation':'verification'),'url'=>$url,'link_label'=>'Continue to '.$app]);
    }
    private function tokenAllowed(int $userId,string $purpose):bool{$stmt=Database::connection()->prepare('SELECT COUNT(*) FROM email_tokens WHERE user_id=? AND purpose=? AND created_at>=DATE_SUB(NOW(),INTERVAL 5 MINUTE)');$stmt->execute([$userId,$purpose]);return (int)$stmt->fetchColumn()===0;}
    private function requireInvite():void{Auth::requireLogin();if(!Auth::can('users.manage')&&!Auth::can('users.manage_organization')&&!Auth::can('users.invite_organization'))throw new HttpException(403,'You do not have permission to invite users.');}
    private function inviteOptions():array
    {
        $pdo=Database::connection();$delegated=!Auth::isSystemAdmin()&&!Auth::can('users.manage');if($delegated){$stmt=$pdo->prepare('SELECT o.id,o.name FROM user_organizations uo JOIN organizations o ON o.id=uo.organization_id WHERE uo.user_id=? AND uo.is_active=1 AND uo.can_manage_users=1 AND o.is_active=1 AND o.allows_user_accounts=1 ORDER BY o.name');$stmt->execute([Auth::user()['id']]);$organizations=$stmt->fetchAll();if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){$id=(int)(Auth::user()['organization_id']??0);$organizations=\App\Core\AgencyWorkspace::canManage($id)?$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 AND allows_user_accounts=1 AND id='.$id)->fetchAll():[];}$roles=$pdo->query("SELECT id,name FROM roles WHERE slug IN('operator','viewer') ORDER BY name")->fetchAll();}else{$organizations=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizations():$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 AND allows_user_accounts=1 ORDER BY name')->fetchAll();$roles=$pdo->query("SELECT id,name FROM roles WHERE slug IN('agency-admin','operator','viewer') ORDER BY name")->fetchAll();}if(!$organizations)throw new HttpException(403,'No organization is available for delegated invitations.');return [$organizations,$roles,$delegated];
    }
}
