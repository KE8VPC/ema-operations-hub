<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisMedicalDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisMedicalController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisMedicalDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$medicalDetails=NerisMedicalDetails::saved($report);View::render('neris/medical',compact('incident','agency','report','medicalDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisMedicalDetails::requireStorage($pdo);
        if(Request::input('medical_details_present')!=='1')throw new HttpException(409,'Refresh the medical details page before saving.');$details=NerisMedicalDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['medical_details_json']??''));if(!is_string(Request::input('medical_version'))||!hash_equals($version,Request::input('medical_version')))throw new HttpException(409,'Someone changed the medical details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET medical_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.medical_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Medical response details saved.');Url::redirect('incidents/neris/medical?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
