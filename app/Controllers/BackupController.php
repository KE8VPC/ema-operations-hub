<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Audit,Auth,BackupVault,Csrf,Database,HttpException,Scheduler,Session,Settings,Url,View};
final class BackupController
{
    public static function agencies():array
    {
        Auth::requireLogin();$pdo=Database::connection();
        if(Auth::isSystemAdmin())return \App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizations():$pdo->query('SELECT id,name FROM organizations ORDER BY name')->fetchAll();
        if(!Auth::can('agency_admin.manage')||!Auth::can('backups.manage_agency'))throw new HttpException(403,'Agency backup requires agency administration and agency backup permission.');
        if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){$id=(int)(Auth::user()['organization_id']??0);if(!\App\Core\AgencyWorkspace::canManage($id))throw new HttpException(403,'Agency management access is required.');$q=$pdo->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return $q->fetchAll();}
        $q=$pdo->prepare('SELECT o.id,o.name FROM organizations o JOIN user_organizations uo ON uo.organization_id=o.id WHERE uo.user_id=? AND uo.is_active=1 AND uo.can_manage_users=1 ORDER BY o.name');$q->execute([Auth::user()['id']]);return $q->fetchAll();
    }
    private function scope():?int
    {
        $agencies=self::agencies();$value=(string)($_POST['organization_id']??$_GET['organization_id']??(Auth::isSystemAdmin()?'site':(string)($agencies[0]['id']??'')));
        if($value==='site'){if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administrators can access site backups.');return null;}
        if(!ctype_digit($value)||!in_array((int)$value,array_map('intval',array_column($agencies,'id')),true))throw new HttpException(403,'You do not administer this agency.');return (int)$value;
    }
    public function index():void
    {
        $organizationId=$this->scope();$agencies=self::agencies();$q=Database::connection()->prepare('SELECT * FROM core_backups WHERE organization_id <=> ? ORDER BY id DESC LIMIT 20');$q->execute([$organizationId]);$backups=$q->fetchAll();
        $job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='core_weekly_backup'")->fetch()?:[];$password=null;
        if($_SERVER['REQUEST_METHOD']==='POST'){Csrf::verify();$password=BackupVault::password($organizationId);Audit::log('backup.password_viewed','backup',null,['organization_id'=>$organizationId]);}
        View::render('admin/backups',compact('organizationId','agencies','backups','job','password'));
    }
    public function create():void
    {
        $id=$this->scope();Csrf::verify();$result=BackupVault::create($id,(int)Auth::user()['id']);Audit::log('backup.created','backup',$result['id'],['organization_id'=>$id]);
        Session::flash($result['missing']?'error':'success','Backup saved. '.$result['tables'].' tables and '.$result['files'].' files included.'.($result['missing']?' '.$result['missing'].' referenced files were unavailable; review its manifest.':''));Url::redirect('admin/backups?organization_id='.($id??'site'));
    }
    private function row():array
    {
        $scope=$this->scope();$q=Database::connection()->prepare('SELECT * FROM core_backups WHERE id=? AND organization_id <=> ?');$q->execute([(int)($_POST['backup_id']??0),$scope]);$row=$q->fetch();if(!$row)throw new HttpException(404,'Backup not found.');return $row;
    }
    public function download():void
    {
        Csrf::verify();$row=$this->row();$path=BackupVault::path($row['file_token']);if(!is_file($path)||!hash_equals($row['sha256'],hash_file('sha256',$path)))throw new HttpException(409,'The backup is missing or damaged. Create a new copy.');
        Audit::log('backup.downloaded','backup',(int)$row['id']);header('Content-Type: application/zip');header('Content-Disposition: attachment; filename="opshub-'.$row['scope'].'-backup-'.date('Ymd-His',strtotime($row['created_at'])).'.zip"');header('Cache-Control: private, no-store');header('X-Content-Type-Options: nosniff');header('Content-Length: '.filesize($path));readfile($path);
    }
    public function delete():void
    {
        Csrf::verify();$row=$this->row();if(($_POST['confirmation']??'')!=='DELETE')throw new HttpException(422,'Type DELETE to remove this stored backup.');BackupVault::remove($row);Audit::log('backup.deleted','backup',(int)$row['id']);Session::flash('success','Stored backup deleted. Downloaded copies are unchanged.');Url::redirect('admin/backups?organization_id='.($row['organization_id']??'site'));
    }
    public function schedule():void
    {
        Auth::requireLogin();if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administrators manage automatic backups.');Csrf::verify();
        $enabled=isset($_POST['enabled'])?1:0;$pseudo=isset($_POST['allow_pseudo_cron'])?1:0;
        Database::connection()->prepare("UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?=1,NOW(),NULL),updated_at=NOW() WHERE job_key='core_weekly_backup'")->execute([$enabled,$pseudo,$enabled]);
        Audit::log('backup.schedule_updated','backup',null,['enabled'=>$enabled,'pseudo_cron'=>$pseudo]);Session::flash('success','Automatic backup settings saved.');Url::redirect('admin/backups');
    }
}
