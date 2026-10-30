<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Config;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Request;use App\Core\Session;use App\Core\SessionRegistry;use App\Core\Totp;use App\Core\TwoFactor;use App\Core\Url;use App\Core\View;
final class TwoFactorController
{
 public function challenge():void{$pending=TwoFactor::pending();if(!$pending)Url::redirect('login');View::render('auth/two-factor-challenge',compact('pending'),'guest');}
 public function cancel():void{Csrf::verify();$pending=TwoFactor::pending();if($pending){TwoFactor::cancelPending();Audit::log('auth.two_factor_challenge_cancelled','user',(int)$pending['user_id']);Session::flash('success','The unfinished sign-in was cancelled. You can sign in with a different account.');}Url::redirect('login');}
 public function verify():void
 {
  Csrf::verify();$pending=TwoFactor::pending();if(!$pending)Url::redirect('login');
  $recovery=Request::input('use_recovery')==='1';
  if(!TwoFactor::verifyChallenge($pending,trim((string)Request::input('code')),$recovery)){
   TwoFactor::fail($pending);Audit::log('auth.two_factor_failed','user',(int)$pending['user_id']);Session::flash('error','The verification code was invalid or already used.');Url::redirect('two-factor/challenge');
  }
  TwoFactor::complete((int)$pending['user_id'],$pending['email_hash']);if($recovery)Audit::log('auth.two_factor_recovery_used','user',(int)$pending['user_id']);Url::redirect('dashboard');
 }
 public function setup():void{Auth::requireLogin();if(!TwoFactor::available())throw new HttpException(503,'Authenticator setup is unavailable until Sodium and the application encryption key pass System Health.');$user=Auth::user();if($user['two_factor_enabled'])Url::redirect('account/security');$secret=Session::get('two_factor_enrollment_secret');if(!$secret){$secret=Totp::secret();Session::put('two_factor_enrollment_secret',$secret);Audit::log('auth.two_factor_enrollment_started','user',(int)$user['id']);}$uri=Totp::uri((string)Config::get('app.name','OPSHUB'),(string)$user['email'],$secret);View::render('account/two-factor-setup',compact('secret','uri'));}
 public function enable():void{Auth::requireLogin();Csrf::verify();$secret=(string)Session::get('two_factor_enrollment_secret','');$step=$secret?Totp::verify($secret,(string)Request::input('code')):null;if($step===null){Session::flash('error','Enter the current six-digit code from your authenticator app.');Url::redirect('account/two-factor/setup');}$user=Auth::user();Database::connection()->prepare('UPDATE users SET two_factor_enabled=1,two_factor_secret=?,two_factor_confirmed_at=NOW(),two_factor_last_step=?,two_factor_deadline=NULL WHERE id=?')->execute([TwoFactor::encrypt($secret),$step,$user['id']]);$codes=TwoFactor::recoveryCodes((int)$user['id']);Session::forget('two_factor_enrollment_secret');Session::put('new_recovery_codes',$codes);Auth::refresh();Audit::log('auth.two_factor_enabled','user',(int)$user['id']);Url::redirect('account/two-factor/recovery-codes');}
 public function recoveryCodes():void{Auth::requireLogin();$codes=Session::get('new_recovery_codes');if(!$codes)Url::redirect('account/security');View::render('account/recovery-codes',compact('codes'));}
 public function acknowledgeCodes():void{Auth::requireLogin();Csrf::verify();Session::forget('new_recovery_codes');Session::flash('success','Two-factor authentication is active.');Url::redirect('account/security');}
 public function security():void{Auth::requireLogin();$user=Auth::user();$remaining=0;if($user['two_factor_enabled']){$s=Database::connection()->prepare('SELECT COUNT(*) FROM two_factor_recovery_codes WHERE user_id=? AND used_at IS NULL');$s->execute([$user['id']]);$remaining=(int)$s->fetchColumn();}$passkeys=\App\Core\Passkeys::listing((int)$user['id']);$passkeysAvailable=\App\Core\Passkeys::available();View::render('account/security',compact('user','remaining','passkeys','passkeysAvailable'));}
 public function regenerate():void{Auth::requireLogin();Csrf::verify();$user=Auth::user();if(!$user['two_factor_enabled']||!password_verify((string)Request::input('current_password'),$user['password_hash'])){Session::flash('error','Your current password was not accepted.');Url::redirect('account/security');}$codes=TwoFactor::recoveryCodes((int)$user['id']);Session::put('new_recovery_codes',$codes);Audit::log('auth.two_factor_recovery_regenerated','user',(int)$user['id']);Url::redirect('account/two-factor/recovery-codes');}
}
