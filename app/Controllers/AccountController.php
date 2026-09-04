<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\Request;use App\Core\Session;use App\Core\SessionRegistry;use App\Core\Url;use App\Core\View;
final class AccountController
{
 public function password():void{Auth::requireLogin();View::render('account/password');}
 public function updatePassword():void{Auth::requireLogin();Csrf::verify();$current=(string)Request::input('current_password');$password=(string)Request::input('password');$confirm=(string)Request::input('password_confirmation');$user=Auth::user();if(!password_verify($current,$user['password_hash'])){Session::flash('error','The current password is incorrect.');Url::redirect('account/password');}if(strlen($password)<12||strlen($password)>4096){Session::flash('error','The new password must contain between 12 and 4,096 characters.');Url::redirect('account/password');}if($password!==$confirm){Session::flash('error','The password confirmation does not match.');Url::redirect('account/password');}Database::connection()->prepare('UPDATE users SET password_hash=?,must_change_password=0,updated_at=NOW() WHERE id=?')->execute([password_hash($password,PASSWORD_DEFAULT),$user['id']]);SessionRegistry::revokeUser((int)$user['id'],session_id());Audit::log('account.password_changed','user',(int)$user['id']);Session::flash('success','Password changed. Other sessions were signed out.');Url::redirect('dashboard');}
}
