<?php
declare(strict_types=1);
require __DIR__.'/passkey-test-bootstrap.php';
use App\Core\{Auth,Config,Database,HttpException,PasskeyProtocol,Passkeys,Session,SessionRegistry,Settings,Totp,TwoFactor};

$checks = 0;
function checkPasskey(bool $condition, string $message): void { global $checks; if (!$condition) throw new RuntimeException($message); $checks++; }
function rejectPasskey(callable $work, string $message, ?int $status = null): void {
    try { $work(); } catch (HttpException|\lbuchs\WebAuthn\WebAuthnException $error) { checkPasskey($status === null || ($error instanceof HttpException && $error->status === $status), $message.' returned the wrong status'); return; }
    throw new RuntimeException($message.' was accepted');
}

$protocol = new PasskeyProtocol('https://opshub.test', 'opshub.test', 'Local fixture');
$key = new SyntheticPasskey(); $handle = random_bytes(32);
$options = $protocol->createOptions($handle,'fixture@example.invalid','Fictional user',[]);
checkPasskey($options['publicKey']['authenticatorSelection']['userVerification'] === 'required' && $options['publicKey']['authenticatorSelection']['residentKey'] === 'required', 'Registration must require UV and resident credentials');
$registration = $key->create($options['publicKey']); $stored = $protocol->register($registration, $options['challenge']);
checkPasskey(hash_equals($stored['credential_id'], $key->id) && str_contains($stored['public_key'],'BEGIN PUBLIC KEY'), 'Registration did not retain the verified public credential');
$get = $protocol->getOptions();
checkPasskey($get['publicKey']['userVerification'] === 'required' && empty($get['publicKey']['allowCredentials']), 'Passwordless selection must require user verification without account enumeration');
$assertion = $key->get($get['publicKey'],$handle);
checkPasskey($protocol->authenticate($assertion,$get['challenge'],$stored)['sign_count'] === 1, 'Valid signature rejected');
foreach (['https://child.opshub.test','https://evilopshub.test','https://opshub.test.evil.test','https://opshub.test:444','http://opshub.test'] as $origin) rejectPasskey(fn()=>$protocol->authenticate($key->get($get['publicKey'],$handle,1,5,['origin'=>$origin]),$get['challenge'],$stored),'Wrong exact origin',403);
foreach ([['crossOrigin'=>true],['topOrigin'=>'https://opshub.test'],['challenge'=>PasskeyProtocol::encode(random_bytes(32))],['type'=>'webauthn.create']] as $change) rejectPasskey(fn()=>$protocol->authenticate($key->get($get['publicKey'],$handle,1,5,$change),$get['challenge'],$stored),'Invalid client data');
foreach ([0,1,4] as $flags) rejectPasskey(fn()=>$protocol->authenticate($key->get($get['publicKey'],$handle,1,$flags),$get['challenge'],$stored),'Missing presence/verification');
$bad = $assertion; $bad['response']['signature'] = PasskeyProtocol::encode(random_bytes(70)); rejectPasskey(fn()=>$protocol->authenticate($bad,$get['challenge'],$stored),'Bad signature');
$bad = $assertion; $bad['id'] = PasskeyProtocol::encode(random_bytes(32)); rejectPasskey(fn()=>$protocol->authenticate($bad,$get['challenge'],$stored),'Mismatched credential ID',422);
$counter = $stored; $counter['sign_count'] = 1; rejectPasskey(fn()=>$protocol->authenticate($assertion,$get['challenge'],$counter),'Non-backup counter replay');
$wrongRp=$get['publicKey'];$wrongRp['rpId']='different.test';rejectPasskey(fn()=>$protocol->authenticate($key->get($wrongRp,$handle),$get['challenge'],$stored),'Wrong RP hash');
foreach([0x41,0x44] as $flags)rejectPasskey(fn()=>$protocol->register($key->create($options['publicKey'],$flags),$options['challenge']),'Registration without both presence and verification');
foreach (['AA==','A','%%%',['not text'],str_repeat('x',2000)] as $encoding) rejectPasskey(fn()=>PasskeyProtocol::decode($encoding,32),'Noncanonical/oversized encoding',422);
$synced = new SyntheticPasskey(); $backup = $protocol->register($synced->create($options['publicKey'],0x4d),$options['challenge']); $backup['sign_count'] = 5;
$backupResult = $protocol->authenticate($synced->get($get['publicKey'],$handle,0,0x1d),$get['challenge'],$backup);
checkPasskey($backupResult['sign_count'] === 5 && $backupResult['backed_up'] === 1 && $backupResult['counter_warning'], 'Synced key counter/backup state mishandled');
rejectPasskey(fn()=>$protocol->authenticate($synced->get($get['publicKey'],$handle,6,5),$get['challenge'],$backup),'Backup eligibility changed',403);
rejectPasskey(fn()=>$protocol->authenticate($key->get($get['publicKey'],$handle,1,0x15),$get['challenge'],$stored),'Backup state without eligibility',403);
$configured=Config::$values['app.base_url'];Config::$values['app.base_url']='https://opshub.test:444/hub';checkPasskey(Passkeys::origin()['origin']==='https://opshub.test:444'&&Passkeys::origin()['rp_id']==='opshub.test','Configured nondefault HTTPS port mishandled');
foreach(['http://opshub.test/hub','https://user@opshub.test/hub','https://opshub.test/hub?override=1'] as $badUrl){Config::$values['app.base_url']=$badUrl;rejectPasskey(fn()=>Passkeys::origin(),'Invalid configured origin',503);}Config::$values['app.base_url']=$configured;

$pdo = passkeyFixtureDatabase(); passkeyFixtureSession();
checkPasskey(Auth::attempt('fixture-1@example.invalid',PASSKEY_FIXTURE_PASSWORD),'Initial password setup session failed');
rejectPasskey(fn()=>Passkeys::registrationOptions('Virtual laptop','incorrect',''),'Wrong enrollment password',403);
$creation = Passkeys::registrationOptions('Virtual laptop',PASSKEY_FIXTURE_PASSWORD,''); $first = new SyntheticPasskey();
Passkeys::register($first->create($creation));
$user = Auth::realUser();
checkPasskey(Passkeys::hasForUser(1) && Passkeys::verifiedFor($user) && !TwoFactor::enrollmentRequired($user), 'Verified enrollment failed required-MFA policy');
$rows = Passkeys::listing(1); $firstId = (int)$rows[0]['id'];
$q = $pdo->prepare('SELECT user_handle FROM passkey_users WHERE user_id=1');$q->execute();$userHandle = $q->fetchColumn();
rejectPasskey(fn()=>Passkeys::register($first->create($creation)),'Registration replay',403);
$pendingOptions = Passkeys::registrationOptions('Expired',PASSKEY_FIXTURE_PASSWORD,'');$state=Session::get('passkey_ceremony');$state['expires']=time()-1;Session::put('passkey_ceremony',$state);
rejectPasskey(fn()=>Passkeys::register((new SyntheticPasskey())->create($pendingOptions)),'Expired registration',403);
checkPasskey(count(Passkeys::listing(1))===1,'Expired/replayed registration wrote a credential');

Session::forget('user_id');Session::forget('passkey_verified');Auth::refresh();
$login = Passkeys::authenticationOptions();
$unregistered = new SyntheticPasskey();
try {
    Passkeys::authenticate($unregistered->get($login,$userHandle));
    throw new RuntimeException('A key known only to the browser was accepted.');
} catch (HttpException $error) {
    checkPasskey($error->status===403 && str_contains($error->getMessage(),'Account Security') && Auth::realUser()===null,
        'A browser-only key should offer account recovery guidance without granting access.');
}
$login = Passkeys::authenticationOptions();
rejectPasskey(fn()=>Passkeys::authenticate($first->get($login,random_bytes(32))),'Foreign user handle',403);
$login = Passkeys::authenticationOptions(); Passkeys::authenticate($first->get($login,$userHandle,1));
checkPasskey((int)Auth::realUser()['id']===1 && SessionRegistry::valid(1) && Passkeys::verifiedFor(Auth::realUser()),'Passwordless authentication did not create registered authority');
rejectPasskey(fn()=>Passkeys::authenticate($first->get($login,$userHandle,2)),'Authentication replay',403);
checkPasskey(!TwoFactor::required(Auth::realUser()),'A verified passkey did not meet required MFA');
$before=(int)$pdo->query('SELECT COUNT(*) FROM app_sessions')->fetchColumn();
checkPasskey(Auth::attempt('fixture-1@example.invalid',PASSKEY_FIXTURE_PASSWORD),'Password alternative failed');
checkPasskey(Session::get('user_id')===null && !empty(TwoFactor::pending()['passkeys']) && empty(TwoFactor::pending()['authenticator']),'Password alone bypassed a registered passkey');
checkPasskey((int)$pdo->query('SELECT COUNT(*) FROM app_sessions')->fetchColumn()===$before,'Pending password sign-in registered authority');
$login = Passkeys::authenticationOptions(); Passkeys::authenticate($first->get($login,$userHandle,2));
checkPasskey(TwoFactor::pending()===null && Passkeys::verifiedFor(Auth::realUser()),'Passkey failed to complete the bound password-pending flow');
rejectPasskey(fn()=>Passkeys::revoke($firstId,PASSKEY_FIXTURE_PASSWORD,''),'Last required method removal',409);
$secondCreation=Passkeys::registrationOptions('Backup key',PASSKEY_FIXTURE_PASSWORD,'');$second=new SyntheticPasskey();Passkeys::register($second->create($secondCreation));
checkPasskey(count(Passkeys::listing(1))===2,'Second key enrollment failed');
$secondId=(int)Passkeys::listing(1)[1]['id'];
Passkeys::revoke($firstId,PASSKEY_FIXTURE_PASSWORD,'');
checkPasskey(Session::get('user_id')===null && count(Passkeys::listing(1))===1,'Revocation did not sign out or preserve the other key');
$login=Passkeys::authenticationOptions();rejectPasskey(fn()=>Passkeys::authenticate($first->get($login,$userHandle,3)),'Revoked key',403);
$login=Passkeys::authenticationOptions();Passkeys::authenticate($second->get($login,$userHandle,1));

$secret=Totp::secret();$pdo->prepare('UPDATE users SET two_factor_enabled=1,two_factor_secret=? WHERE id=1')->execute([TwoFactor::encrypt($secret)]);Auth::refresh();
checkPasskey(Auth::attempt('fixture-1@example.invalid',PASSKEY_FIXTURE_PASSWORD),'Existing password/authenticator alternative failed');
$pending=TwoFactor::pending();$code=Totp::at($secret,intdiv(time(),30));
checkPasskey(TwoFactor::verifyChallenge($pending,$code),'Existing authenticator verification failed');TwoFactor::complete(1,$pending['email_hash']);
checkPasskey(SessionRegistry::valid(1) && TwoFactor::recentlyVerified(Auth::realUser()),'Authenticator fallback did not register a recent verified session');
$newOptions=Passkeys::registrationOptions('After authenticator login',PASSKEY_FIXTURE_PASSWORD,'');checkPasskey(!empty($newOptions['challenge']),'Recent authenticator verification did not authorize enrollment');
Session::forget('passkey_ceremony');Session::forget('user_id');Session::forget('passkey_verified');Auth::refresh();
$login=Passkeys::authenticationOptions();$q->closeCursor();unset($q);$pdo->exec('DROP TABLE app_sessions');
rejectPasskey(fn()=>Passkeys::authenticate($second->get($login,$userHandle,2)),'Session registry failure',503);
checkPasskey(Session::get('user_id')===null && Session::get('passkey_verified')===null,'Session failure retained user authority');
$q=$pdo->prepare('SELECT sign_count FROM passkey_credentials WHERE id=?');$q->execute([$secondId]);checkPasskey((int)$q->fetchColumn()===1,'Session failure committed credential changes');
$q->closeCursor();unset($q);$pdo->exec('DROP TABLE passkey_attempts');
$resetSchema=static function():void{foreach(['schema'=>null,'credentialTable'=>false,'schemaError'=>null,'counts'=>[]] as $name=>$value)(new ReflectionProperty(Passkeys::class,$name))->setValue(null,$value);};$resetSchema();
checkPasskey(!Passkeys::ready()&&Passkeys::hasForUser(1),'Partial migration concealed an existing credential');
$pdo->beginTransaction();Passkeys::revokeAll(1);checkPasskey((int)$pdo->query('SELECT COUNT(*) FROM passkey_credentials WHERE revoked_at_utc IS NULL')->fetchColumn()===0,'Partial schema prevented administrator credential revocation');$pdo->rollBack();
try{SessionRegistry::revokeUser(1,null,true);throw new RuntimeException('Strict session-revocation failure was suppressed');}catch(PDOException){checkPasskey(true,'Strict session-revocation error surfaced');}
$pdo->exec('UPDATE users SET two_factor_enabled=0,two_factor_secret=NULL WHERE id=1');Session::forget('user_id');Session::forget('two_factor_pending');Auth::refresh();
checkPasskey(Auth::attempt('fixture-1@example.invalid',PASSKEY_FIXTURE_PASSWORD)&&Session::get('user_id')===null&&TwoFactor::pending()!==null,'Partial schema permitted password-only authority');
Session::forget('two_factor_pending');Auth::refresh();$pdo->failSchema=true;$resetSchema();
rejectPasskey(fn()=>Auth::attempt('fixture-1@example.invalid',PASSKEY_FIXTURE_PASSWORD),'Unknown security schema failed open',503);
checkPasskey(Session::get('user_id')===null,'Schema-read failure retained login authority');
rejectPasskey(fn()=>Passkeys::revokeAll(1),'Unknown credential schema permitted recovery reset',503);
foreach(['passkey_users','passkey_credentials','passkey_attempts'] as $table){
    checkPasskey(in_array($table,(new ReflectionClass(\App\Core\BackupVault::class))->getConstant('PRIVATE_TABLES'),true)
        &&!array_key_exists($table,\App\Core\ConfigurationBackup::schema()),'Private credential table permitted in portable exports: '.$table);
}
$pdo->failSchema=false;$pdo->exec('CREATE TABLE app_settings(setting_key TEXT PRIMARY KEY,setting_value TEXT)');
$export=\App\Core\ConfigurationBackup::export($pdo,1,false);
foreach(['passkey_users','passkey_credentials','passkey_attempts'] as $table)checkPasskey(!array_key_exists($table,$export['tables']),'Portable export included '.$table);
checkPasskey(array_column($export['tables']['organizations'],'id')===[1],'Portable export escaped configured agency');
session_write_close();
echo "$checks real-signature/passkey/session/fallback checks passed. Synthetic keys and SQLite SQL adapter only; no production account or device enrollment.\n";
