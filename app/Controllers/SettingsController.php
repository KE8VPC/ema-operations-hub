<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Migrations;use App\Core\Request;use App\Core\Session;use App\Core\Settings;use App\Core\Url;use App\Core\View;
final class SettingsController
{
 public function footer():void{Auth::requirePermission('settings.footer');$values=['organization'=>Settings::get('footer.organization',''),'copyright'=>Settings::get('footer.copyright','© {year}'),'credit'=>Settings::get('footer.credit',''),'show_version'=>Settings::get('footer.show_version','1')];View::render('admin/footer-settings',compact('values'));}
 public function saveFooter():void{Auth::requirePermission('settings.footer');Csrf::verify();$organization=trim((string)Request::input('organization'));$copyright=trim((string)Request::input('copyright'));$credit=trim((string)Request::input('credit'));if(!$organization||mb_strlen($organization)>190||mb_strlen($copyright)>500||mb_strlen($credit)>500){Session::flash('error','Enter a valid organization and keep footer fields within their limits.');Url::redirect('admin/footer-settings');}foreach(['organization'=>$organization,'copyright'=>$copyright,'credit'=>$credit,'show_version'=>Request::input('show_version')?'1':'0'] as $key=>$value)Settings::set('footer.'.$key,$value,(int)Auth::user()['id']);Audit::log('settings.footer_updated','settings');Session::flash('success','Footer settings saved.');Url::redirect('admin/footer-settings');}
}
