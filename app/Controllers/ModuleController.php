<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Auth;use App\Core\Csrf;use App\Core\HttpException;use App\Core\ModuleMigrator;use App\Core\ModuleRegistry;use App\Core\Request;use App\Core\Session;use App\Core\Url;use App\Core\View;
final class ModuleController
{
 public function index():void{Auth::requirePermission('modules.manage');$modules=ModuleRegistry::catalog();$discoveryFailures=ModuleRegistry::failures();foreach($modules as &$module){try{$module['pending_migrations']=ModuleMigrator::pending($module);}catch(\Throwable $e){$module['migration_error']=$e->getMessage();$module['pending_migrations']=[];}}unset($module);View::render('admin/modules',compact('modules','discoveryFailures'));}
 public function activate():void{Auth::requirePermission('modules.manage');Csrf::verify();$id=(string)Request::input('module_id');ModuleRegistry::activate($id,(int)Auth::user()['id']);Session::flash('success','Module activated.');Url::redirect('admin/modules');}
 public function deactivate():void{Auth::requirePermission('modules.manage');Csrf::verify();$reason=trim((string)Request::input('reason'));if(mb_strlen($reason)<5||mb_strlen($reason)>500)$this->fail('A deactivation reason between 5 and 500 characters is required.');ModuleRegistry::deactivate((string)Request::input('module_id'),(int)Auth::user()['id'],$reason);Session::flash('success','Module deactivated; its data and migration history were preserved.');Url::redirect('admin/modules');}
 public function migrate():void{Auth::requirePermission('modules.manage');Csrf::verify();$module=ModuleRegistry::get((string)Request::input('module_id'));if(!$module)throw new HttpException(404,'Module was not detected.');if(!empty($module['component_of']))throw new HttpException(409,'Apply database updates through the Weather module.');$done=ModuleMigrator::apply($module,(int)Auth::user()['id']);Session::flash('success',$done?'Applied '.count($done).' module migration(s).':'The module database is current.');Url::redirect('admin/modules');}
 private function fail(string $message):never{Session::flash('error',$message);Url::redirect('admin/modules');}
}
