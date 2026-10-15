<?php
declare(strict_types=1);
namespace App\Core;
final class TwoFactor
{
 public static function available():bool{return extension_loaded('sodium')&&self::key()!==null;}
 public static function encrypt(string $secret):string{$key=self::key();if($key===null)throw new HttpException(503,'Two-factor encryption is not available. Check the System Health page.');$nonce=random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);return base64_encode($nonce.sodium_crypto_secretbox($secret,$nonce,$key));}
 public static function decrypt(string $value):string{$key=self::key();$raw=base64_decode($value,true);if($key===null||$raw===false||strlen($raw)<=SODIUM_CRYPTO_SECRETBOX_NONCEBYTES)throw new HttpException(500,'The two-factor secret could not be read.');$nonce=substr($raw,0,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);$secret=sodium_crypto_secretbox_open(substr($raw,SODIUM_CRYPTO_SECRETBOX_NONCEBYTES),$nonce,$key);if($secret===false)throw new HttpException(500,'The two-factor secret could not be decrypted.');return $secret;}
 public static function policyRequired(array $user):bool{$role=self::roleKey((string)($user['role_name']??''));return Settings::get('security.2fa.'.$role,'optional')==='required';}
 public static function required(array $user):bool{if(!empty($user['two_factor_enabled']))return false;if(!empty($user['two_factor_required']))return true;if(!self::policyRequired($user))return false;$deadline=$user['two_factor_deadline']??null;if(!$deadline){$days=max(0,min(30,(int)Settings::get('security.2fa.grace_days','7')));$deadline=date('Y-m-d H:i:s',time()+$days*86400);Database::connection()->prepare('UPDATE users SET two_factor_deadline=? WHERE id=? AND two_factor_deadline IS NULL')->execute([$deadline,$user['id']]);return $days===0;}return strtotime((string)$deadline)<=time();}
 private static function attemptLimit():int{return max(3,(int)Settings::get('security.2fa.max_attempts','5'));}
 private static function failedAttempts(int $userId):int
 {
  $q=Database::connection()->prepare('SELECT COUNT(*) FROM two_factor_attempts WHERE user_id=? AND succeeded=0 AND created_at>=DATE_SUB(NOW(),INTERVAL 15 MINUTE)');$q->execute([$userId]);return (int)$q->fetchColumn();
 }
 public static function begin(array $user):void
 {
  if(self::failedAttempts((int)$user['id'])>=self::attemptLimit())throw new HttpException(429,'Too many verification attempts. Try again later.');
  $emailHash=hash('sha256',strtolower((string)$user['email']));Session::forget('user_id');session_regenerate_id(true);Session::put('two_factor_pending',['user_id'=>(int)$user['id'],'email_hash'=>$emailHash,'expires'=>time()+max(60,(int)Settings::get('security.2fa.challenge_minutes','5')*60),'attempts'=>0]);
 }
 /** Serialize the shared budget and both verification paths across pending sessions. */
 public static function verifyChallenge(array $pending,string $code,bool $recovery=false):bool
 {
  $pdo=Database::connection();$pdo->beginTransaction();
  try{
   $q=$pdo->prepare('SELECT id,two_factor_secret,two_factor_last_step,is_active,two_factor_enabled FROM users WHERE id=? FOR UPDATE');$q->execute([(int)$pending['user_id']]);$user=$q->fetch();
   if(!$user||!$user['is_active']||!$user['two_factor_enabled']||!$user['two_factor_secret']){Session::forget('two_factor_pending');throw new HttpException(403,'This verification request is no longer valid.');}
   if(self::failedAttempts((int)$user['id'])>=self::attemptLimit()){Session::forget('two_factor_pending');throw new HttpException(429,'Too many verification attempts. Try again later.');}
   $valid=false;
   if($recovery)$valid=self::useRecoveryCode((int)$user['id'],$code);
   else{
    $step=Totp::verify(self::decrypt($user['two_factor_secret']),$code);
    if($step!==null){$claim=$pdo->prepare('UPDATE users SET two_factor_last_step=? WHERE id=? AND COALESCE(two_factor_last_step,-1)<?');$claim->execute([$step,$user['id'],$step]);$valid=$claim->rowCount()===1;}
   }
   if(!$valid)$pdo->prepare('INSERT INTO two_factor_attempts(user_id,email_hash,ip_address,succeeded,created_at) VALUES(?,?,?,?,NOW())')->execute([$user['id'],$pending['email_hash'],$_SERVER['REMOTE_ADDR']??null,0]);
   $pdo->commit();return $valid;
  }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
 }
 public static function pending():?array{$pending=Session::get('two_factor_pending');if(!is_array($pending)||($pending['expires']??0)<time()){Session::forget('two_factor_pending');return null;}return $pending;}
 public static function cancelPending():void{Session::forget('two_factor_pending');session_regenerate_id(true);}
 public static function fail(array $pending):void
 {
  // The shared failed attempt was committed by verifyChallenge before this local counter.
  $attempts=(int)($pending['attempts']??0)+1;
  if($attempts>=self::attemptLimit()){Session::forget('two_factor_pending');throw new HttpException(429,'Too many verification attempts. Sign in again.');}
  $pending['attempts']=$attempts;Session::put('two_factor_pending',$pending);
 }
 public static function complete(int $userId,string $emailHash):void{Database::connection()->prepare('INSERT INTO two_factor_attempts(user_id,email_hash,ip_address,succeeded,created_at) VALUES(?,?,?,?,NOW())')->execute([$userId,$emailHash,$_SERVER['REMOTE_ADDR']??null,1]);Session::forget('two_factor_pending');session_regenerate_id(true);Session::put('user_id',$userId);if(!SessionRegistry::register($userId)){Session::forget('user_id');Audit::log('auth.session_registration_failed','user',$userId,['after'=>'two_factor']);throw new HttpException(503,'A secure session could not be created. Please try again.');}Database::connection()->prepare('UPDATE users SET failed_login_attempts=0,locked_until=NULL,last_login_at=NOW() WHERE id=?')->execute([$userId]);Audit::log('auth.two_factor_succeeded','user',$userId);}
 public static function recoveryCodes(int $userId):array{$pdo=Database::connection();$codes=[];$pdo->beginTransaction();try{$pdo->prepare('DELETE FROM two_factor_recovery_codes WHERE user_id=?')->execute([$userId]);$statement=$pdo->prepare('INSERT INTO two_factor_recovery_codes(user_id,code_hash,created_at) VALUES(?,?,NOW())');for($i=0;$i<10;$i++){$raw=strtoupper(bin2hex(random_bytes(5)));$code=substr($raw,0,5).'-'.substr($raw,5);$statement->execute([$userId,password_hash(str_replace('-','',$code),PASSWORD_DEFAULT)]);$codes[]=$code;}$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}return $codes;}
 public static function useRecoveryCode(int $userId,string $code):bool{$code=strtoupper(preg_replace('/[^A-F0-9]/','',$code));if(strlen($code)!==10)return false;$s=Database::connection()->prepare('SELECT id,code_hash FROM two_factor_recovery_codes WHERE user_id=? AND used_at IS NULL');$s->execute([$userId]);foreach($s->fetchAll() as $row)if(password_verify($code,$row['code_hash'])){$update=Database::connection()->prepare('UPDATE two_factor_recovery_codes SET used_at=NOW() WHERE id=? AND used_at IS NULL');$update->execute([$row['id']]);return $update->rowCount()===1;}return false;}
 private static function key():?string{if(!extension_loaded('sodium'))return null;$configured=(string)Config::get('app.key','');$key=ctype_xdigit($configured)&&strlen($configured)===64?hex2bin($configured):null;return is_string($key)&&strlen($key)===SODIUM_CRYPTO_SECRETBOX_KEYBYTES?$key:null;}
 private static function roleKey(string $name):string{return match($name){'System Administrator'=>'system_admin','Agency Administrator'=>'agency_admin','Operator'=>'operator',default=>'viewer'};}
}
