<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Audit,Auth,Csrf,Database,HttpException,Request,Session,Settings,SingleAgencyMode,Url,View};

/** One-time explicit resolution for ambiguous legacy databases; never merges records. */
final class InstallationAgencyController
{
    public function index():void
    {
        Auth::requirePermission('organizations.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Administrator access required.');
        if(SingleAgencyMode::organizationId()>0)Url::redirect('agency-admin');
        $agencies=Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
        View::render('admin/installation-agency',compact('agencies'));
    }
    public function save():void
    {
        Auth::requirePermission('organizations.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Administrator access required.');Csrf::verify();
        if(SingleAgencyMode::organizationId()>0)throw new HttpException(409,'This installation already has its agency.');
        $real=Auth::realUser();if(!password_verify((string)Request::input('current_password'),$real['password_hash']))throw new HttpException(422,'Your current password was not accepted.');
        $id=(int)Request::input('organization_id');$pdo=Database::connection();$pdo->beginTransaction();
        try{
            // Serialize setup choices using the existing installation setting row.
            $pdo->prepare("INSERT IGNORE INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES('installation.mode','single_agency',?,NOW())")->execute([(int)$real['id']]);
            $lock=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='mysql'?' FOR UPDATE':'';
            $pdo->query("SELECT setting_key FROM app_settings WHERE setting_key='installation.mode'".$lock)->fetchAll();
            if(SingleAgencyMode::organizationId()>0)throw new HttpException(409,'Another administrator has already selected the installation agency.');
            $q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active existing agency.');
            Settings::set(SingleAgencyMode::KEY,(string)$id,(int)$real['id']);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Auth::refresh();Audit::log('installation.agency_selected','organization',$id,['records_moved'=>false]);Session::flash('success','Installation agency selected. Other legacy records were retained without granting access.');Url::redirect('agency-admin');
    }
}
