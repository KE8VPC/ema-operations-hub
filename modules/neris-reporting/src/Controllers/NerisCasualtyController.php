<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisCasualtyDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisCasualtyController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisCasualtyDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$casualtyDetails=NerisCasualtyDetails::saved($report);View::render('neris/casualty',compact('incident','agency','report','casualtyDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisCasualtyDetails::requireStorage($pdo);
        if(Request::input('casualty_form_complete')!=='1')throw new HttpException(409,'The complete person-entry form was not received. No changes were saved. Reopen the page; ask the Site Administrator to check the request limit if this repeats.');
        if(Request::input('casualty_details_present')!=='1')throw new HttpException(409,'Refresh the casualty and rescue details page before saving.');$details=NerisCasualtyDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['casualty_details_json']??''));if(!is_string(Request::input('casualty_version'))||!hash_equals($version,Request::input('casualty_version')))throw new HttpException(409,'Someone changed the casualty and rescue details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET casualty_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.casualty_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Casualty and rescue details saved.');Url::redirect('incidents/neris/casualty?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
