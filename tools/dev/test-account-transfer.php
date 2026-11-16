<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Config,Database,ConfigurationBackup,AccessTransfer,TwoFactor,ModuleRegistry};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_accounttransfer'))throw new RuntimeException('Disposable account-transfer target only.');
$target=Database::connection();$targetKey=Config::get('app.key');$setup=$target->query('SELECT * FROM users LIMIT 1')->fetch();
$sourceConfig=require $argv[2].'/config/app.php';if($sourceConfig['db']['host']!=='127.0.0.1'||$sourceConfig['db']['port']!=33317||!str_starts_with($sourceConfig['db']['name'],'ema_smoke_'))throw new RuntimeException('Disposable source only.');
$source=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$sourceConfig['db']['name'].';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$tag=bin2hex(random_bytes(6));$uid=0;$role=0;
try{
    Config::merge(['app'=>['key'=>$sourceConfig['app']['key']]]);Database::useConnection($source);(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
    $source->prepare("INSERT INTO roles(name,slug,description,is_system,created_at) VALUES(?,?,?,0,NOW())")->execute(['Custom transfer role','transfer-'.$tag,'Fixture']);$role=(int)$source->lastInsertId();$source->prepare("INSERT INTO role_permissions(role_id,permission_id) SELECT ?,id FROM permissions WHERE slug='incidents.view'")->execute([$role]);
    $password='fixture-password-'.$tag;$secret='JBSWY3DPEHPK3PXP';$email='transfer-'.$tag.'@example.invalid';
    $source->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,two_factor_enabled,two_factor_secret,created_at,updated_at) VALUES(1,?,?,?,1,1,?,NOW(),NOW())')->execute(['Transferred fixture',$email,password_hash($password,PASSWORD_DEFAULT),TwoFactor::encrypt($secret)]);$uid=(int)$source->lastInsertId();
    $source->prepare('INSERT INTO user_roles(user_id,role_id) VALUES(?,?)')->execute([$uid,$role]);$source->prepare("INSERT INTO user_organizations(user_id,organization_id,is_active,can_view_incidents,can_update_incidents,unit_identifier,created_at,updated_at) VALUES(?,1,1,1,0,?,NOW(),NOW())")->execute([$uid,'UNIT-'.$tag]);
    if(App\Core\ConfigurationBackup::exists($source,'agency_user_roles'))$source->prepare('INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_at) VALUES(?,1,?,NOW())')->execute([$uid,$role]);
    $source->prepare('INSERT INTO two_factor_recovery_codes(user_id,code_hash,created_at) VALUES(?,?,NOW())')->execute([$uid,password_hash('recovery-fixture',PASSWORD_DEFAULT)]);
    $source->prepare("INSERT INTO email_notification_preferences(user_id,category,is_enabled,updated_at) VALUES(?,'incident_created',0,NOW())")->execute([$uid]);
    $backup=ConfigurationBackup::export($source,1,false,true,1);$sealed=ConfigurationBackup::seal($backup,'A long test backup passphrase');check(!str_contains($sealed,$email)&&!str_contains($sealed,$secret),'account material encrypted in file');$backup=ConfigurationBackup::open($sealed,'A long test backup passphrase');check($backup['version']===2,'account format version distinguishes older exports');
    Config::merge(['app'=>['key'=>$targetKey]]);Database::useConnection($target);(new ReflectionProperty(ModuleRegistry::class,'manifests'))->setValue(null,null);
    $target->prepare("INSERT INTO passkey_attempts(ip_hash,action_kind,created_at_utc) VALUES(?,'authentication',NOW())")->execute([random_bytes(32)]);
    $target->prepare('INSERT INTO passkey_users(user_id,user_handle,created_at_utc) VALUES(?,?,NOW())')->execute([$setup['id'],random_bytes(32)]);
    $target->prepare("INSERT INTO passkey_credentials(user_id,credential_id,public_key,rp_id,label,created_at_utc)
        VALUES(?,?,'fixture-public-key','example.invalid','Setup passkey',NOW())")->execute([$setup['id'],random_bytes(32)]);
    $backup['access']['roles'][0]['permissions'][]='epcr.manage';
    $backup['access']['roles'][0]['permissions'][]='epcr.view';
    $backup['modules'][]=['id'=>'epcr','enabled'=>true];
    $preview=ConfigurationBackup::preview($target,$backup);check(!$preview['errors'],'setup passkeys and historic ePCR grants allow a fresh MySQL restore preview');
    $target->beginTransaction();
    try {
        $target->exec("INSERT INTO users(name,email,password_hash,created_at,updated_at)
            VALUES('Extra destination account','extra-restore-fixture@example.invalid','fixture',NOW(),NOW())");
        check((bool)array_filter(ConfigurationBackup::preview($target,$backup)['errors'],
            static fn(string $error):bool=>str_contains($error,'Restore before adding other accounts')), 'Extra destination account still blocks restore');
    } finally {
        $target->rollBack();
    }
    $bad=$backup;$bad['access']['roles'][0]['permissions'][]='missing.fixture.permission';check((bool)ConfigurationBackup::preview($target,$bad)['errors'],'missing permissions block restore');
    ConfigurationBackup::restore($target,$backup,(int)$setup['id'],(int)$setup['organization_id']);
    check((int)$target->query('SELECT COUNT(*) FROM passkey_attempts')->fetchColumn()===1
        && (int)$target->query('SELECT COUNT(*) FROM passkey_credentials')->fetchColumn()===1
        && (int)$target->query('SELECT COUNT(*) FROM passkey_users')->fetchColumn()===1,
        'Setup administrator passkey and rate-limit history preserved');
    check((int)$target->query("SELECT COUNT(*) FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id
        WHERE p.slug IN ('epcr.view','epcr.manage')")->fetchColumn()===0,'Retired permissions are never granted');
    $q=$target->prepare('SELECT * FROM users WHERE email=?');$q->execute([$email]);$user=$q->fetch();check((bool)$user&&password_verify($password,$user['password_hash']),'user and existing password restored');check(TwoFactor::decrypt($user['two_factor_secret'])===$secret,'authenticator portable across different installation keys');
    $q=$target->prepare('SELECT p.slug FROM role_permissions rp JOIN permissions p ON p.id=rp.permission_id JOIN roles r ON r.id=rp.role_id JOIN user_roles ur ON ur.role_id=r.id WHERE ur.user_id=? AND r.slug=?');$q->execute([$user['id'],'transfer-'.$tag]);check($q->fetchColumn()==='incidents.view','custom role and named permissions assigned');
    $q=$target->prepare('SELECT unit_identifier,can_update_incidents FROM user_organizations WHERE user_id=?');$q->execute([$user['id']]);$membership=$q->fetch();check($membership['unit_identifier']==='UNIT-'.$tag&&!(bool)$membership['can_update_incidents'],'membership identifiers and restrictions preserved');
    $q=$target->prepare('SELECT code_hash FROM two_factor_recovery_codes WHERE user_id=?');$q->execute([$user['id']]);check(password_verify('recovery-fixture',$q->fetchColumn()),'unused recovery code hashes preserved');
    $q=$target->prepare('SELECT password_hash,two_factor_secret,email FROM users WHERE id=?');$q->execute([$setup['id']]);$current=$q->fetch();check($current['password_hash']===$setup['password_hash']&&$current['two_factor_secret']===$setup['two_factor_secret']&&$current['email']===$setup['email'],'setup administrator login unchanged');
    $q=$target->prepare("SELECT is_enabled FROM email_notification_preferences WHERE user_id=? AND category='incident_created'");$q->execute([$user['id']]);check($q->fetchColumn()===0,'notification preference preserved');
    $q=$target->prepare('SELECT r.slug FROM agency_user_roles ar JOIN roles r ON r.id=ar.role_id WHERE ar.user_id=?');$q->execute([$user['id']]);check($q->fetchColumn()==='transfer-'.$tag,'agency-scoped custom role remapped and preserved');
    check((int)$target->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1')->fetchColumn()===0,'scheduled jobs remain off');
}finally{Config::merge(['app'=>['key'=>$sourceConfig['app']['key']]]);Database::useConnection($source);if($uid)$source->prepare('DELETE FROM users WHERE id=?')->execute([$uid]);if($role)$source->prepare('DELETE FROM roles WHERE id=?')->execute([$role]);}
