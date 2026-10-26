<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Audit,Auth,Csrf,ParticipatingAgencies,Request,Session,SingleAgencyMode,Url,View};

final class ParticipatingAgencyController
{
    private function guard():void
    {
        Auth::requirePermission('agency_admin.manage');SingleAgencyMode::requireOrganization(SingleAgencyMode::organizationId());
    }
    public function index():void
    {
        $this->guard();$ready=ParticipatingAgencies::ready();$agencies=ParticipatingAgencies::directory(true);
        View::render('admin/participating-agencies',compact('ready','agencies'));
    }
    public function save():void
    {
        $this->guard();Csrf::verify();
        $id=ParticipatingAgencies::saveDirectory((int)Request::input('id'),(string)Request::input('name'),(string)Request::input('abbreviation'),(string)Request::input('notes'),Request::input('is_active')==='1',(int)Auth::user()['id']);
        Audit::log('participating_agency.saved','participating_agency',$id,['owner_organization_id'=>SingleAgencyMode::organizationId(),'access_granted'=>false]);
        Session::flash('success','Participating agency saved. No account or data access was granted.');Url::redirect('admin/participating-agencies');
    }
}
