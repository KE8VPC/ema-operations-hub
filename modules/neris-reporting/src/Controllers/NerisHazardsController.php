<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisHazardsDetails,HttpException,Request,View,Url,Audit,Session};
final class NerisHazardsController
{
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();NerisHazardsDetails::requireStorage($pdo);$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$hazardsDetails=NerisHazardsDetails::saved($report);View::render('neris/hazards',compact('incident','agency','report','hazardsDetails'));
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();NerisHazardsDetails::requireStorage($pdo);
        if(Request::input('hazards_form_complete')!=='1')throw new HttpException(409,'The complete hazard-entry form was not received. No changes were saved. Reopen the page; ask the Site Administrator to check the request limit if this repeats.');
        if(Request::input('hazards_details_present')!=='1')throw new HttpException(409,'Refresh the additional hazard details page before saving.');$details=NerisHazardsDetails::normalize(Request::post());$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$version=hash('sha256',(string)($report['hazards_details_json']??''));if(!is_string(Request::input('hazards_version'))||!hash_equals($version,Request::input('hazards_version')))throw new HttpException(409,'Someone changed the additional hazard details. Reopen the page before saving.');
            $pdo->prepare('UPDATE neris_reports SET hazards_details_json=? WHERE id=?')->execute([json_encode($details,JSON_THROW_ON_ERROR|JSON_PRESERVE_ZERO_FRACTION),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.hazards_saved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'reviewed'=>$details['reviewed']]);Session::flash('success','Additional hazard details saved.');Url::redirect('incidents/neris/hazards?incident_id='.$incident['id'].'&organization_id='.$agency['id']);
    }
}
