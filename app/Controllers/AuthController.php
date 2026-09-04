<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth; use App\Core\Csrf; use App\Core\Request; use App\Core\Session; use App\Core\TwoFactor; use App\Core\Url; use App\Core\View;
final class AuthController {
 public function login(): void { if(Auth::check())Url::redirect('dashboard'); View::render('auth/login',[],'guest'); }
 public function authenticate(): void { Csrf::verify(); if(Auth::attempt((string)Request::input('email'),(string)Request::input('password'))){if(Session::get('two_factor_pending'))Url::redirect('two-factor/challenge');$user=Auth::user();if($user&&TwoFactor::policyRequired($user)&&empty($user['two_factor_enabled']))Url::redirect('account/security');Url::redirect('dashboard');} Session::flash('error','Invalid credentials, inactive account, or temporarily locked account.'); Url::redirect('login'); }
 public function logout(): void { Csrf::verify(); Auth::logout(); Url::redirect('login'); }
}
