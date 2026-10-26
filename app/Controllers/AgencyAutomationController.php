<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyAutomation,AgencyWorkspace,Audit,Auth,Csrf,Database,HttpException,Request,Session,Url,View};
final class AgencyAutomationController
{
 private function agency():array
 {
  Auth::requirePermission('agency_admin.manage');$id=(int)(Auth::user()['organization_id']??0);
  if(!$id||!AgencyWorkspace::canManage($id))throw new HttpException(403,'Choose an agency workspace you administer.');
  $q=Database::connection()->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return $q->fetch()?:throw new HttpException(403,'Agency unavailable.');
 }
 public function index():void{if(\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin())Url::redirect('admin/scheduled-jobs');$agency=$this->agency();$items=AgencyAutomation::ITEMS;View::render('admin/agency-automation',compact('agency','items'));}
 public function save():void
 {
  Csrf::verify();$agency=$this->agency();if(!AgencyAutomation::ready())throw new HttpException(409,'Apply System Update 107 first.');
  $key=(string)Request::input('automation_key');$enabled=(string)Request::input('is_enabled');
  if(!isset(AgencyAutomation::ITEMS[$key])||!in_array($enabled,['0','1'],true))throw new HttpException(422,'Choose an automatic task and enable or pause it.');
  Database::connection()->prepare('INSERT INTO agency_automation_preferences(organization_id,automation_key,is_enabled,updated_by,updated_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$agency['id'],$key,(int)$enabled,Auth::realUser()['id']]);
  AgencyAutomation::reset();Audit::log('agency.automation_saved','organization',(int)$agency['id'],['automation_key'=>$key,'is_enabled'=>(bool)$enabled]);Session::flash('success',AgencyAutomation::ITEMS[$key]['name'].($enabled==='1'?' enabled':' paused').' for this agency.');Url::redirect('agency-admin/automation');
 }
}
