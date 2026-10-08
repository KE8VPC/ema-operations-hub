<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisExposureDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisExposureController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisExposureDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$exposureDetails=NerisExposureDetails::saved($report);View::render('neris/exposure',compact('incident','agency','report','exposureDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisExposureDetails::requireStorage($pdo);
        if(Request::input('exposure_form_complete')!=='1')throw new HttpException(409,'The complete exposure-entry form was not received. No changes were saved. Reopen the page; ask the Site Administrator to check the request limit if this repeats.');
        if(Request::input('exposure_details_present')!=='1')throw new HttpException(409,'Refresh the exposure details page before saving.');$details=NerisExposureDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['exposure_details_json']??''));if(!is_string(Request::input('exposure_version'))||!hash_equals($version,Request::input('exposure_version')))throw new HttpException(409,'Someone changed the exposure details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET exposure_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.exposure_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Exposure details saved.');Url::redirect('incidents/neris/exposure?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
