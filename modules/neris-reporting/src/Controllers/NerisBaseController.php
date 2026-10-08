<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisBaseDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisBaseController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisBaseDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$baseDetails=NerisBaseDetails::saved($report);View::render('neris/base',compact('incident','agency','report','baseDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisBaseDetails::requireStorage($pdo);
        if(Request::input('base_details_present')!=='1')throw new HttpException(409,'Refresh the incident-base details page before saving.');$details=NerisBaseDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['base_details_json']??''));if(!is_string(Request::input('base_version'))||!hash_equals($version,Request::input('base_version')))throw new HttpException(409,'Someone changed the incident-base details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET base_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.base_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Incident-base details saved.');Url::redirect('incidents/neris/base?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
