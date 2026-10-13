<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Audit,Auth,Csrf,HttpException,Request,Session,Settings,SiteNotice,Url,View};
final class SiteNoticeController
{
 private function authorize():void{Auth::requireLogin();if(!Auth::isSystemAdmin())throw new HttpException(403,'Site notices can be changed only in the Site Administrator workspace.');}
 public function index():void{$this->authorize();$values=SiteNotice::current();View::render('admin/site-notice',compact('values'));}
 public function save():void
 {
  $this->authorize();Csrf::verify();$values=SiteNotice::validate(['enabled'=>Request::input('enabled'),'title'=>Request::input('title'),'message'=>Request::input('message'),'style'=>Request::input('style')]);
  Settings::set('site.notice',json_encode($values,JSON_THROW_ON_ERROR),(int)Auth::realUser()['id']);Audit::log('settings.site_notice_updated','settings',null,['enabled'=>$values['enabled'],'style'=>$values['style']]);Session::flash('success',$values['enabled']?'Site notice is now displayed to all signed-in users.':'Site notice is turned off. Your message is saved.');Url::redirect('admin/site-notice');
 }
}
