<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,NerisAgencyReports,NerisLocalReview,NerisReadiness,HttpException,Request,Audit,Session,Url};
final class NerisReviewController
{
 public function save():void {
  Auth::requirePermission('neris_reports.edit');Csrf::verify();$action=Request::input('review_action');if(!in_array($action,['requested','reviewed','returned','reopened'],true))throw new HttpException(422,'Choose one of the displayed review actions.');
  if(in_array($action,['reviewed','returned'],true))Auth::requirePermission('neris_reports.validate');
  [$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$notes=Request::input('review_notes','');if(!is_string($notes)||mb_strlen(trim($notes))>2000)throw new HttpException(422,'Keep review notes within 2,000 characters.');$notes=trim($notes);if($action==='returned'&&$notes==='')throw new HttpException(422,'Explain what needs changing before returning the report.');
  if(in_array($action,['requested','reviewed'],true)&&Request::input('review_confirmed')!=='1')throw new HttpException(422,'Confirm that you reviewed the saved agency facts.');
  $pdo=Database::connection();NerisLocalReview::requireStorage($pdo);$pdo->beginTransaction();
  try{$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id'],true);if(!$report)throw new HttpException(404,'Save the agency response first.');$lockIncident=$pdo->prepare('SELECT * FROM incidents WHERE id=? FOR UPDATE');$lockIncident->execute([$incident['id']]);$lockedIncident=$lockIncident->fetch();if(!$lockedIncident||$lockedIncident['voided_at']!==null)throw new HttpException(404,'Incident no longer available.');$incident=array_replace($incident,$lockedIncident);$units=NerisAgencyReports::units($pdo,(int)$report['id']);$state=NerisLocalReview::state($pdo,$report,$incident,$units);$version=Request::input('review_version');if(!is_string($version)||!hash_equals($state['version'],$version))throw new HttpException(409,'The agency response or review changed. Reopen the page before continuing.');
   if(!$state['snapshot'])throw new HttpException(409,'Run local completeness validation to create a draft snapshot first.');
   if($action==='requested'){
    if($state['status']==='requested'||$state['status']==='reviewed')throw new HttpException(409,'Reopen this review before requesting another review.');
    $report['_unit_errors']=NerisAgencyReports::unitErrors($report,$units);if(!$state['snapshot_current']||NerisReadiness::errors($report,$incident))throw new HttpException(409,'Run local completeness validation again and resolve its findings before requesting review.');
   }
   if(in_array($action,['reviewed','returned'],true)&&$state['status']!=='requested')throw new HttpException(409,'Only a current report awaiting review can be reviewed or returned.');
   if($action==='reviewed'){$report['_unit_errors']=NerisAgencyReports::unitErrors($report,$units);if(NerisReadiness::errors($report,$incident))throw new HttpException(409,'The report now needs information. Reopen and validate it again.');}
   if($action==='reopened'&&!in_array($state['status'],['requested','reviewed','returned'],true))throw new HttpException(409,'There is no current review to reopen.');
   $pdo->prepare('INSERT INTO neris_report_reviews(neris_report_id,snapshot_id,action,content_sha256,notes,created_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$report['id'],$state['snapshot']['id'],$action,$state['fingerprint'],$notes?:null,Auth::user()['id']]);
   $pdo->commit();
  }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
  Audit::log('neris.local_review_'.$action,'neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'snapshot_id'=>(int)$state['snapshot']['id']]);Session::flash('success',NerisLocalReview::label($action).'. No external report was submitted.');Url::redirect(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id']));
 }
}
