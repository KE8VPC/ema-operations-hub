<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisFireDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisFireController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisFireDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$fireDetails=NerisFireDetails::saved($report);View::render('neris/fire',compact('incident','agency','report','fireDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisFireDetails::requireStorage($pdo);
        if(Request::input('fire_details_present')!=='1')throw new HttpException(409,'Refresh the fire details page before saving.');$details=NerisFireDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['fire_details_json']??''));if(!is_string(Request::input('fire_version'))||!hash_equals($version,Request::input('fire_version')))throw new HttpException(409,'Someone changed the fire details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET fire_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.fire_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'location_type'=>$details['location_type']]);Session::flash('success','Fire response details saved.');Url::redirect('incidents/neris/fire?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
