<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Database,NerisAgencyReports,NerisPayloadMapping,HttpException,Request,View};
final class NerisMappingController {
 public function preview():void {
  Auth::requirePermission('neris_reports.view');
  [$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
  \App\Core\NerisAdditionalDetails::requireStorage(Database::connection());$report=NerisAgencyReports::report(Database::connection(),(int)$incident['id'],(int)$agency['id']);
  if(!$report)throw new HttpException(404,'Save an agency reporting draft before opening its mapping preview.');
  $mapping=NerisPayloadMapping::preview($report,NerisAgencyReports::units(Database::connection(),(int)$report['id']));View::render('neris/mapping',compact('incident','agency','mapping'));
 }
}
