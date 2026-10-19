<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyPreview,Audit,Auth,Csrf,Database,HttpException,Request,Session,Url,View};
final class AgencyPreviewController
{
    public function index():void
    {
        Auth::requireLogin();if(!Auth::isSystemAdmin()||AgencyPreview::active())throw new HttpException(403,'Return to Site Administrator to choose an agency preview.');
        $agencies=\App\Core\SingleAgencyMode::organizations();$agency=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('organization_id');$users=[];
        if($agency){$sql="SELECT u.id,u.name,u.email,GROUP_CONCAT(DISTINCT r.name ORDER BY r.name SEPARATOR ', ') roles FROM users u LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN roles r ON r.id=ur.role_id WHERE u.organization_id=? AND u.is_active=1 AND NOT EXISTS(SELECT 1 FROM user_roles x JOIN roles y ON y.id=x.role_id WHERE x.user_id=u.id AND y.slug='system-admin') GROUP BY u.id,u.name,u.email ORDER BY u.name,u.id";if(\App\Core\AgencyWorkspace::ready())$sql=str_replace('LEFT JOIN user_roles ur ON ur.user_id=u.id','LEFT JOIN agency_user_roles ur ON ur.user_id=u.id AND ur.organization_id=u.organization_id',$sql);$q=Database::connection()->prepare($sql);$q->execute([$agency]);$users=$q->fetchAll();}
        View::render('admin/agency-preview',compact('agencies','agency','users'));
    }
    public function start():void{Csrf::verify();AgencyPreview::begin((int)Request::input('organization_id'),(int)Request::input('user_id'));Url::redirect(Auth::can('agency_admin.manage')?'agency-admin':'');}
    public function stop():void
    {
        Csrf::verify();$real=Auth::realUser();if(!$real||!Auth::isSystemAdmin((int)$real['id']))throw new HttpException(403,'Site Administrator access is required.');$state=Session::get('agency_preview');AgencyPreview::clear();Auth::refresh();Audit::log('admin.agency_preview_ended','user',is_array($state)?(int)$state['user_id']:null);Session::flash('success','Site Administrator access restored.');Url::redirect('admin/agency-preview');
    }
}
