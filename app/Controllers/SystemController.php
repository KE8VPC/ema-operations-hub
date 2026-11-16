<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Migrations;use App\Core\Request;use App\Core\Scheduler;use App\Core\Session;use App\Core\Settings;use App\Core\Url;use App\Core\View;
final class SystemController
{
 private const DIRECT_JOB_SETTINGS=['gis_snapshot_step'];
 public function updates():void{Auth::requireLogin();if(!Auth::isSystemAdmin())throw new \App\Core\HttpException(403,'Only a System Administrator can run updates.');$pending=Migrations::pending();View::render('admin/updates',compact('pending'));}
 public function apply():void{Auth::requireLogin();if(!Auth::isSystemAdmin())throw new \App\Core\HttpException(403,'Only a System Administrator can run updates.');Csrf::verify();$done=Migrations::apply();Session::flash('success',$done?'Applied '.count($done).' database update(s).':'The database is already current.');Url::redirect('admin/updates');}
 public function scheduler():void{Auth::requirePermission('scheduler.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Global scheduled-job administration requires a System Administrator.');$pdo=Database::connection();$jobs=array_values(array_filter($pdo->query('SELECT * FROM scheduled_jobs ORDER BY display_name')->fetchAll(),static fn(array $job):bool=>Scheduler::visible($job['job_key'])));$runs=array_values(array_filter($pdo->query('SELECT r.*,u.name started_by_name FROM scheduled_job_runs r LEFT JOIN users u ON u.id=r.started_by ORDER BY r.started_at DESC LIMIT 50')->fetchAll(),static fn(array $run):bool=>Scheduler::visible($run['job_key'])));$enabled=Settings::get('scheduler.pseudo_cron_enabled','0')==='1';$checkInterval=(int)Settings::get('scheduler.check_interval_seconds','60');View::render('admin/scheduled-jobs',compact('jobs','runs','enabled','checkInterval'));}
 public function saveScheduler():void{Auth::requirePermission('scheduler.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Global scheduled-job administration requires a System Administrator.');Csrf::verify();$user=Auth::user();if(!password_verify((string)Request::input('current_password'),$user['password_hash']))throw new HttpException(422,'Your current password was not accepted.');$enabled=Request::input('pseudo_cron_enabled')?'1':'0';$interval=min(600,max(30,(int)Request::input('check_interval_seconds',60)));Settings::set('scheduler.pseudo_cron_enabled',$enabled,(int)$user['id']);Settings::set('scheduler.check_interval_seconds',(string)$interval,(int)$user['id']);Audit::log('scheduler.settings_updated','scheduler',null,['pseudo_cron_enabled'=>$enabled==='1','check_interval_seconds'=>$interval]);Session::flash('success','Scheduled-job settings saved.');Url::redirect('admin/scheduled-jobs');}
 public function saveJob():void{Auth::requirePermission('scheduler.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Global scheduled-job administration requires a System Administrator.');Csrf::verify();$key=(string)Request::input('job_key');if(!in_array($key,self::DIRECT_JOB_SETTINGS,true))throw new HttpException(422,'That background job must be configured from its own settings page.');$enabled=Request::input('is_enabled')?1:0;$pseudo=$enabled&&Request::input('allow_pseudo_cron')?1:0;$pdo=Database::connection();$stmt=$pdo->prepare('UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?=1,NOW(),NULL),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=?');$stmt->execute([$enabled,$pseudo,$enabled,$key]);if($stmt->rowCount()===0&&!$pdo->query("SELECT 1 FROM scheduled_jobs WHERE job_key=".$pdo->quote($key))->fetchColumn())throw new HttpException(404,'Scheduled job not found.');Audit::log('scheduler.job_settings_updated','scheduled_job',null,['job_key'=>$key,'enabled'=>$enabled===1,'allow_pseudo_cron'=>$pseudo===1]);Session::flash('success',$enabled?'GIS snapshot scheduling enabled.':'GIS snapshot scheduling disabled.');Url::redirect('admin/scheduled-jobs');}
 public function runJob():void
 {
  Auth::requirePermission('scheduler.manage');
  if(!Auth::isSystemAdmin())throw new HttpException(403,'Global scheduled-job administration requires a System Administrator.');
  Csrf::verify();
  $key=Request::input('job_key');
  if(!is_string($key)||Scheduler::settingsPath($key)===null)throw new HttpException(422,'That background job cannot be started manually.');
  $result=Scheduler::run($key,'manual',(int)Auth::user()['id']);
  Audit::log('scheduler.manual_run','scheduled_job',null,['job_key'=>$key,'status'=>$result['status']]);
  Session::flash($result['status']==='success'?'success':'error',(string)$result['message']);
  Url::redirect('admin/scheduled-jobs');
 }
}
