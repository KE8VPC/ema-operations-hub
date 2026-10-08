<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisLocationUseDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisLocationUseController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisLocationUseDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$locationUseDetails=NerisLocationUseDetails::saved($report);View::render('neris/location-use',compact('incident','agency','report','locationUseDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisLocationUseDetails::requireStorage($pdo);
        if(Request::input('location_use_details_present')!=='1')throw new HttpException(409,'Refresh the location-use details page before saving.');$details=NerisLocationUseDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['location_use_details_json']??''));if(!is_string(Request::input('location_use_version'))||!hash_equals($version,Request::input('location_use_version')))throw new HttpException(409,'Someone changed the location-use details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET location_use_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.location_use_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Location-use details saved.');Url::redirect('incidents/neris/location-use?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
