<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisProtectionDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisProtectionController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisProtectionDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$protectionDetails=NerisProtectionDetails::saved($report);View::render('neris/protection',compact('incident','agency','report','protectionDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisProtectionDetails::requireStorage($pdo);
        if(Request::input('protection_details_present')!=='1')throw new HttpException(409,'Refresh the alarm and suppression details page before saving.');$details=NerisProtectionDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['protection_details_json']??''));if(!is_string(Request::input('protection_version'))||!hash_equals($version,Request::input('protection_version')))throw new HttpException(409,'Someone changed the alarm and suppression details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET protection_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.protection_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Alarm and suppression details saved.');Url::redirect('incidents/neris/protection?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
