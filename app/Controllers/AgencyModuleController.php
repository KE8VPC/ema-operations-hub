<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyModules,Audit,Auth,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Url,View};
final class AgencyModuleController
{
 private function agency():array
 {
  Auth::requirePermission('agency_admin.manage');$user=Auth::user();$id=Auth::isSystemAdmin()?(int)Request::input('organization_id',$user['organization_id']??0):(int)($user['organization_id']??0);$q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$agency=$q->fetch();if(!$agency)throw new HttpException(403,'Choose an active agency.');
  if(!Auth::isSystemAdmin()){$q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$q->execute([(int)$user['id'],$id]);if(!$q->fetchColumn())throw new HttpException(403,'An active agency management membership is required.');}return $agency;
 }
 public function index():void{$agency=$this->agency();$modules=array_filter(ModuleRegistry::all(),static fn($m)=>empty($m['core']));$agencies=Auth::isSystemAdmin()?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];View::render('admin/agency-modules',compact('agency','modules','agencies'));}
 public function save():void
 {
  $agency=$this->agency();Csrf::verify();if(!\App\Core\ConfigurationBackup::exists(Database::connection(),'agency_module_preferences'))throw new HttpException(409,'Apply System Update 105 for agency module availability.');$id=(string)Request::input('module_id');$module=ModuleRegistry::get($id);if(!$module||!empty($module['core']))throw new HttpException(422,'Choose an optional module.');$enabled=Request::input('is_enabled')==='1';
  Database::connection()->prepare('INSERT INTO agency_module_preferences(organization_id,module_id,is_enabled,updated_by,updated_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([(int)$agency['id'],$id,$enabled?1:0,(int)Auth::realUser()['id']]);AgencyModules::reset();Audit::log('agency.module_availability_saved','organization',(int)$agency['id'],['module_id'=>$id,'is_enabled'=>$enabled]);Session::flash('success',$module['name'].($enabled?' enabled':' turned off').' for '.$agency['name'].'. Other agencies are unchanged.');Url::redirect('agency-admin/modules?organization_id='.$agency['id']);
 }
}
