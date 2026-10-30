<?php
declare(strict_types=1);
namespace App\Core;
final class Auth
{
 private static ?array $user=null;
 private static ?array $permissions=null;
 private static array $systemAdmin=[];
 public static function attempt(string $email,string $password):bool
 {
  $pdo=Database::connection();$stmt=$pdo->prepare('SELECT u.*,o.name organization_name,r.name role_name FROM users u LEFT JOIN organizations o ON o.id=u.organization_id LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN roles r ON r.id=ur.role_id WHERE LOWER(u.email)=LOWER(?) LIMIT 1');$stmt->execute([trim($email)]);$user=$stmt->fetch()?:null;
  if(!$user||!$user['is_active']||($user['locked_until']&&strtotime($user['locked_until'])>time())||!password_verify($password,$user['password_hash'])){if($user){$lock=date('Y-m-d H:i:s',time()+(int)Config::get('security.lockout_seconds',900));$failure=$pdo->prepare('UPDATE users SET locked_until=CASE WHEN failed_login_attempts+1>=? THEN ? ELSE NULL END,failed_login_attempts=failed_login_attempts+1 WHERE id=?');$failure->bindValue(1,(int)Config::get('security.max_login_attempts',5),\PDO::PARAM_INT);$failure->bindValue(2,$lock);$failure->bindValue(3,(int)$user['id'],\PDO::PARAM_INT);$failure->execute();}Audit::log('auth.login_failed','user',$user['id']??null,['email'=>$email]);self::queueFailedSignInNotice($user);return false;}
  return self::completePasswordAttempt($user);
 }
 private static function completePasswordAttempt(array $verified):bool
 {
  $pdo=Database::connection();
  // Keep expensive password verification outside the lock; recheck before granting authority.
  $pdo->beginTransaction();$sessionChanged=false;
  try{
   $q=$pdo->prepare('SELECT * FROM users WHERE id=? FOR UPDATE');$q->execute([$verified['id']]);$current=$q->fetch();
   if(!$current||!$current['is_active']||($current['locked_until']&&strtotime($current['locked_until'])>time())||!hash_equals((string)$verified['password_hash'],(string)$current['password_hash'])||strcasecmp((string)$verified['email'],(string)$current['email'])!==0){$pdo->rollBack();return false;}
   $user=array_replace($verified,$current);$twoFactor=!empty($user['two_factor_enabled'])||Passkeys::hasForUser((int)$user['id']);
   if($twoFactor){$sessionChanged=true;TwoFactor::begin($user);}
   else{
    $sessionChanged=true;session_regenerate_id(true);Session::forget('user_id');
    if(!SessionRegistry::register((int)$user['id'])){$pdo->rollBack();Audit::log('auth.session_registration_failed','user',(int)$user['id']);return false;}
    $pdo->prepare('UPDATE users SET failed_login_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?')->execute([$user['id']]);
   }
   $pdo->commit();
  }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($sessionChanged){Session::forget('user_id');Session::forget('two_factor_pending');}throw $error;}
  self::$user=null;
  if(!$twoFactor)Session::put('user_id',(int)$user['id']);
  Audit::log($twoFactor?'auth.two_factor_challenge_started':'auth.login','user',(int)$user['id']);return true;
 }
 private static function queueFailedSignInNotice(?array $user):void
 {
  if(!$user||empty($user['email_verified_at']))return;
  try{
   $window=date('YmdHi',time()-(time()%900));
   EmailManager::queue((int)$user['id'],(string)$user['email'],(string)$user['name'],'Sign-in attempt blocked','A password sign-in attempt for your OPSHUB account was not accepted. If this was not you, change your password and contact your organization administrator.','<p>A password sign-in attempt for your OPSHUB account was not accepted.</p><p>If this was not you, change your password and contact your organization administrator.</p>','failed_sign_in','failed-sign-in-'.(int)$user['id'].'-'.$window);
  }catch(\Throwable $e){ErrorHandler::log($e,'failed-sign-in-email');}
 }
 /** Called by Passkeys only after signature verification under its user/credential locks. */
 public static function completePasskeySession(array $user,int $credentialId):void
 {
  if(!Database::connection()->inTransaction())throw new \LogicException('Passkey completion requires the authentication transaction.');
  session_regenerate_id(true);Session::forget('user_id');
  if(!SessionRegistry::register((int)$user['id']))throw new HttpException(503,'A secure session could not be created. Please try again.');
  foreach(['two_factor_pending','two_factor_verified','passkey_ceremony','two_factor_enrollment_secret','mfa_verified'] as $key)Session::forget($key);
  Session::put('user_id',(int)$user['id']);Passkeys::markVerified($user,$credentialId);self::refresh();
 }
 public static function realUser():?array
 {
  if(self::$user!==null)return self::$user;$id=Session::get('user_id');if(!$id)return null;if(!SessionRegistry::valid((int)$id)){Session::destroy();return null;}$stmt=Database::connection()->prepare('SELECT u.*,o.name organization_name,r.name role_name FROM users u LEFT JOIN organizations o ON o.id=u.organization_id LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN roles r ON r.id=ur.role_id WHERE u.id=? AND u.is_active=1 LIMIT 1');$stmt->execute([$id]);self::$user=$stmt->fetch()?:null;return self::$user;
 }
 public static function user():?array{$real=self::realUser();return $real?AgencyWorkspace::effectiveUser(AgencyPreview::effectiveUser($real)):null;}
 public static function check():bool{return self::user()!==null;}
 public static function isSystemAdmin(?int $userId=null):bool{if($userId===null&&AgencyWorkspace::ready()&&!AgencyPreview::active()&&!SingleAgencyMode::enabled()&&AgencyWorkspace::id()>0)return false;$id=$userId??(int)(self::user()['id']??0);if(!$id)return false;if(array_key_exists($id,self::$systemAdmin))return self::$systemAdmin[$id];$stmt=Database::connection()->prepare("SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=? AND r.slug='system-admin' LIMIT 1");$stmt->execute([$id]);return self::$systemAdmin[$id]=(bool)$stmt->fetchColumn();}
 public static function requireLogin():void{if(!self::check()){Session::flash('error','Please sign in to continue.');Url::redirect('login');}}
 public static function can(string $permission):bool{if(InstallationBoundary::retiredPermission($permission))return false;$user=self::user();if(!$user)return false;if(preg_match('/^(incidents|incident_activity|incident_narratives|incident_config)\./',$permission)&&!isset(ModuleRegistry::enabled()['incidents']))return false;$systemAdmin=self::isSystemAdmin();$organization=(int)($user['organization_id']??0);if($systemAdmin){if(SingleAgencyMode::enabled()&&$organization>0&&!AgencyModules::permissionAllowed($permission,$organization))return false;return true;}if(!AgencyModules::permissionAllowed($permission,$organization))return false;return self::hasAssignedPermission($permission);}
 public static function hasAssignedPermission(string $permission):bool{if(InstallationBoundary::retiredPermission($permission))return false;$user=self::user();if(!$user)return false;if(self::isSystemAdmin())return true;if(AgencyWorkspace::ready()){if(self::$permissions===null)self::$permissions=AgencyWorkspace::permissions($user);return isset(self::$permissions[$permission]);}if(self::$permissions===null){$stmt=Database::connection()->prepare('SELECT DISTINCT p.slug FROM user_roles ur JOIN role_permissions rp ON rp.role_id=ur.role_id JOIN permissions p ON p.id=rp.permission_id WHERE ur.user_id=?');$stmt->execute([$user['id']]);self::$permissions=array_fill_keys($stmt->fetchAll(\PDO::FETCH_COLUMN),true);}return isset(self::$permissions[$permission]);}
 public static function requirePermission(string $permission):void{self::requireLogin();if(!self::can($permission))throw new HttpException(403,'You do not have permission to access this page.');}
 public static function refresh():void{self::$user=null;self::$permissions=null;self::$systemAdmin=[];AgencyPreview::reset();AgencyWorkspace::reset();AgencyScope::resetCaches();}
 public static function logout():void{if(self::check())Audit::log('auth.logout','user',(int)self::user()['id']);SessionRegistry::revokeCurrent();self::$user=null;self::$permissions=null;self::$systemAdmin=[];Session::destroy();}
}
