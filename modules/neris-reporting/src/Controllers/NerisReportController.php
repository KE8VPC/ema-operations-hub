<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;

use App\Core\AgencyScope;
use App\Core\NerisIncidentTypes;
use App\Core\NerisTypeSuggestions;
use App\Core\NerisDispatchDetails;
use App\Core\NerisReadiness;
use App\Core\NerisResponseDetails;
use App\Core\NerisAgencyReports;
use App\Core\NerisLocationDetails;
use App\Core\NerisFireDetails;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;

final class NerisReportController
{
    public function form(): void
    {
        Auth::requirePermission('neris_reports.view');
        [$incident,$agency,$agencies]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'));
        $pdo=Database::connection();$this->requireTypeMigration($pdo);
        $report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);
        $units=$report?NerisAgencyReports::units($pdo,(int)$report['id']):[];
        if($report)$report['_unit_errors']=NerisAgencyReports::unitErrors($report,$units);
        $stmt=$pdo->prepare("SELECT rse.*,o.name organization_name FROM reporting_system_entities rse JOIN organizations o ON o.id=rse.organization_id WHERE rse.reporting_system='neris' AND rse.organization_id=? ORDER BY o.name");$stmt->execute([$agency['id']]);$entities=$stmt->fetchAll();
        $snapshots=[];if($report){$stmt=$pdo->prepare('SELECT s.*,u.name created_by_name FROM neris_report_snapshots s JOIN users u ON u.id=s.created_by WHERE s.neris_report_id=? ORDER BY s.snapshot_number DESC');$stmt->execute([$report['id']]);$snapshots=$stmt->fetchAll();}
        $typeSuggestion=NerisTypeSuggestions::find($pdo,(int)$agency['id'],(int)$incident['type_id']);
        $reviewState=\App\Core\NerisLocalReview::state($pdo,$report,$incident,$units);
        View::render('neris/form',compact('incident','agency','agencies','report','entities','snapshots','typeSuggestion','units','reviewState'));
    }

    public function save(): void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);
        $reportability=(string)Request::input('reportability','not_evaluated');$entityId=(int)Request::input('reporting_entity_id');$schema=trim((string)Request::input('schema_version','unverified-current'));
        if(!in_array($reportability,['not_evaluated','not_reportable','reportable','undetermined'],true)||mb_strlen($schema)>40||$schema==='')throw new HttpException(422,'Enter valid NERIS report settings.');
        $fields=[];foreach(['external_incident_id'=>100,'source_system'=>60,'source_event_id'=>120,'incident_type_code'=>100,'aid_type_code'=>100,'location_use_code'=>100,'actions_tactics_text'=>20000,'casualty_summary'=>20000] as $key=>$limit){$value=trim((string)Request::input($key));if(mb_strlen($value)>$limit)throw new HttpException(422,'One or more NERIS report fields exceeds its limit.');$fields[$key]=$value?:null;}
        $dates=[];foreach(['dispatch_at','arrival_at','controlled_at','cleared_at'] as $key)$dates[$key]=$this->dateValue(Request::input($key));
        $pdo=Database::connection();$this->requireTypeMigration($pdo);
        if(Request::input('dispatch_details_present')!=='1')throw new HttpException(409,'Refresh the reporting page before saving dispatch details.');
        if(Request::input('agency_response_present')!=='1')throw new HttpException(409,'Refresh the agency response page before saving.');
        $pdo->beginTransaction();
        try {
            $previousReport=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id'],true);
            \Modules\NerisReporting\Core\NerisDraftVersion::requireCurrent(Request::input('draft_version'),$previousReport);
            $dispatchDetails=NerisDispatchDetails::normalize(Request::post());
            if(Request::input('response_details_present')!=='1')throw new HttpException(409,'Refresh the reporting page before saving unit, action and aid information.');
            $responseInput=Request::post();$responseInput['units']=[];
            // Unit times now live in the separate agency-scoped unit entries. Keep
            // the old draft timezone only while legacy unit rows are still present.
            $responseInput['response_timezone']=$previousReport
                ? (NerisResponseDetails::saved($previousReport)['timezone']??\App\Core\Config::get('app.timezone','America/New_York'))
                : \App\Core\Config::get('app.timezone','America/New_York');
            $responseDetails=NerisResponseDetails::normalize($responseInput);
            $responseDetails['units']=empty($previousReport['unit_entries_migrated_at'])
                ? (NerisResponseDetails::saved($previousReport)['units']??[])
                : [];
            $responseDetails['unit_entries_managed']=true;
            if(Request::input('neris_types_present')!=='1')throw new HttpException(409,'Refresh the NERIS page and review the reporting types before saving.');
            $selectedTypes=NerisIncidentTypes::normalize(Request::input('neris_types',[]),Request::input('neris_primary'));
            if(!$selectedTypes&&NerisIncidentTypes::saved($previousReport)&&NerisIncidentTypes::errors($previousReport)&&Request::input('clear_previous_neris_type')!=='1')throw new HttpException(422,'Select a current reporting type or confirm removal of the previous classification.');
            $typeSuggestion=Request::input('reviewed_neris_suggestion')==='1'?NerisTypeSuggestions::find($pdo,(int)$agency['id'],(int)$incident['type_id']):null;
            $selectedTypes=NerisTypeSuggestions::review($selectedTypes,$previousReport,$typeSuggestion,Request::input('reviewed_neris_suggestion')==='1',(int)Auth::user()['id']);
            $primaryType=null;foreach($selectedTypes as $item)if($item['primary'])$primaryType=$item['type'];$fields['incident_type_code']=$primaryType;
            if($entityId){$stmt=$pdo->prepare("SELECT COUNT(*) FROM reporting_system_entities WHERE id=? AND reporting_system='neris' AND organization_id=?");$stmt->execute([$entityId,$agency['id']]);if(!(int)$stmt->fetchColumn())throw new HttpException(422,'Select this agency official reporting entity. Other agency reporting owners belong to their own response.');}
            if($reportability==='reportable'&&!$entityId)throw new HttpException(422,'A reportable incident requires a reporting entity.');$userId=(int)Auth::user()['id'];
            $sql='INSERT INTO neris_reports(incident_id,organization_id,reporting_entity_id,reportability,workflow_status,schema_version,external_incident_id,source_system,source_event_id,incident_type_code,incident_types_json,incident_types_catalog_version,dispatch_details_json,response_details_json,aid_type_code,location_use_code,dispatch_at,arrival_at,controlled_at,cleared_at,actions_tactics_text,casualty_summary,created_by,updated_by,created_at,updated_at,ownership_confirmed_at) VALUES(?,?,?,?,\'draft\',?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW(),?)';
            if($previousReport)$sql.=' ON DUPLICATE KEY UPDATE ownership_confirmed_at=COALESCE(ownership_confirmed_at,VALUES(ownership_confirmed_at)),reporting_entity_id=VALUES(reporting_entity_id),reportability=VALUES(reportability),workflow_status=\'draft\',schema_version=VALUES(schema_version),external_incident_id=VALUES(external_incident_id),source_system=VALUES(source_system),source_event_id=VALUES(source_event_id),incident_type_code=VALUES(incident_type_code),incident_types_json=VALUES(incident_types_json),incident_types_catalog_version=VALUES(incident_types_catalog_version),dispatch_details_json=VALUES(dispatch_details_json),response_details_json=VALUES(response_details_json),aid_type_code=VALUES(aid_type_code),location_use_code=VALUES(location_use_code),dispatch_at=VALUES(dispatch_at),arrival_at=VALUES(arrival_at),controlled_at=VALUES(controlled_at),cleared_at=VALUES(cleared_at),actions_tactics_text=VALUES(actions_tactics_text),casualty_summary=VALUES(casualty_summary),validation_errors=NULL,validated_at=NULL,validated_by=NULL,approved_at=NULL,approved_by=NULL,updated_by=VALUES(updated_by),updated_at=NOW()';
            $pdo->prepare($sql)->execute([$incident['id'],$agency['id'],$entityId?:null,$reportability,$schema,$fields['external_incident_id'],$fields['source_system']?:'ema_operations_hub',$fields['source_event_id'],$fields['incident_type_code'],json_encode($selectedTypes,JSON_THROW_ON_ERROR),NerisIncidentTypes::VERSION,json_encode($dispatchDetails,JSON_THROW_ON_ERROR),json_encode($responseDetails,JSON_THROW_ON_ERROR),$fields['aid_type_code'],$fields['location_use_code'],$dates['dispatch_at'],$dates['arrival_at'],$dates['controlled_at'],$dates['cleared_at'],$fields['actions_tactics_text'],$fields['casualty_summary'],$userId,$userId,(!$previousReport||Request::input('confirm_agency_ownership')==='1')?date('Y-m-d H:i:s'):null]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if($pdo->inTransaction())$pdo->rollBack();
            if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1062,1205,1213],true))throw new HttpException(409,'The reporting draft was saved or changed by another request. Reopen it before trying again.');
            throw $error;
        }
        Audit::log('neris.report_saved','incident',(int)$incident['id'],['reportability'=>$reportability,'schema_version'=>$schema,'incident_types'=>$selectedTypes,'catalog_version'=>NerisIncidentTypes::VERSION]);Session::flash('success','NERIS report draft saved. No external data was transmitted.');Url::redirect(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id']));
    }

    public function validateAndSnapshot(): void
    {
        Auth::requirePermission('neris_reports.validate');Csrf::verify();[$incident,$agency]=NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),true);$pdo=Database::connection();$this->requireTypeMigration($pdo);
        $pdo->beginTransaction();try{
        $report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id'],true);if(!$report)throw new HttpException(404,'Save the agency response before validating it.');
        $lockIncident=$pdo->prepare('SELECT * FROM incidents WHERE id=? FOR UPDATE');$lockIncident->execute([$incident['id']]);$lockedIncident=$lockIncident->fetch();if(!$lockedIncident||$lockedIncident['voided_at']!==null)throw new HttpException(404,'Incident no longer available.');$incident=array_replace($incident,$lockedIncident);
        $report['_unit_errors']=NerisAgencyReports::unitErrors($report,NerisAgencyReports::units($pdo,(int)$report['id']));
        $errors=$this->validateReport($report,$incident);$status=$errors?'needs_information':'validation_ready';$userId=(int)Auth::user()['id'];$pdo->prepare('UPDATE neris_reports SET workflow_status=?,validation_errors=?,validated_at=NOW(),validated_by=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$status,$errors?json_encode($errors,JSON_UNESCAPED_SLASHES):null,$userId,$userId,$report['id']]);
        if(!$errors){$payload=$this->payload($report,$incident);$json=json_encode($payload,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$stmt=$pdo->prepare('SELECT COALESCE(MAX(snapshot_number),0)+1 FROM neris_report_snapshots WHERE neris_report_id=?');$stmt->execute([$report['id']]);$number=(int)$stmt->fetchColumn();$pdo->prepare('INSERT INTO neris_report_snapshots(neris_report_id,snapshot_number,schema_version,payload_json,payload_sha256,is_schema_verified,created_by,created_at) VALUES(?,?,?,?,?,0,?,NOW())')->execute([$report['id'],$number,$report['schema_version'],$json,hash('sha256',$json),$userId]);}
        $pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Audit::log('neris.report_validated','neris_report',(int)$report['id'],['status'=>$status,'error_count'=>count($errors)]);Session::flash($errors?'error':'success',$errors?'Local completeness validation found '.count($errors).' item(s).':'Local validation passed and a non-submittable draft snapshot was created.');Url::redirect(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id']));
    }

    private function requireTypeMigration(\PDO $pdo):void
    {
        NerisAgencyReports::requireMigration($pdo);
        try{$pdo->query('SELECT incident_types_json,incident_types_catalog_version,dispatch_details_json,response_details_json,location_details_json,fire_details_json,protection_details_json,medical_details_json,hazsit_details_json,base_details_json,casualty_details_json,exposure_details_json,hazards_details_json,location_use_details_json FROM neris_reports WHERE 1=0');}
        catch(\PDOException $error){if($error->getCode()==='42S22'||str_contains($error->getMessage(),'no such column'))throw new HttpException(409,'Apply the missing NERIS Core updates 083-099 in System Updates before opening this reporting page.');throw $error;}
    }
    private function incident(int $id,bool $manage=false): array
    {
        if(!$id||!AgencyScope::incidentCan($id,$manage?'manager':'view'))throw new HttpException(404,'Incident not found.');$stmt=Database::connection()->prepare('SELECT i.*,o.name organization_name,t.name type_name FROM incidents i JOIN organizations o ON o.id=i.organization_id JOIN incident_types t ON t.id=i.type_id WHERE i.id=? AND i.voided_at IS NULL');$stmt->execute([$id]);$incident=$stmt->fetch();if(!$incident||$incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id']))throw new HttpException(404,'Incident not found.');return $incident;
    }
    private function dateValue(mixed $value): ?string{$value=trim((string)$value);if($value==='')return null;$time=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);if(!$time||$time->format('Y-m-d\TH:i')!==$value)throw new HttpException(422,'Enter valid report date and time values.');return $time->format('Y-m-d H:i:s');}
    private function validateReport(array $r,array $i):array{return NerisReadiness::errors($r,$i);}
    private function payload(array $r,array $i): array{return ['_meta'=>['artifact'=>'NERIS readiness draft','local_review_fingerprint'=>\App\Core\NerisLocalReview::fingerprint($r,$i,NerisAgencyReports::units(Database::connection(),(int)$r['id'])),'schema_version'=>$r['schema_version'],'schema_verified'=>false,'submittable'=>false,'warning'=>'Local completeness snapshot only; validate against the authoritative NERIS schema before use.'],'entity'=>['neris_id'=>$r['external_entity_id'],'name'=>$r['reporting_organization']],'incident'=>['local_id'=>(int)$i['id'],'reporting_organization_id'=>(int)$r['organization_id'],'unit_responses'=>NerisAgencyReports::units(Database::connection(),(int)$r['id']),'local_number'=>$i['incident_number'],'external_id'=>$r['external_incident_id'],'source'=>['system'=>$r['source_system'],'event_id'=>$r['source_event_id']],'confirmed_dispatch'=>NerisDispatchDetails::saved($r),'confirmed_locations'=>NerisLocationDetails::snapshot($r),'confirmed_fire'=>NerisFireDetails::snapshot($r),'confirmed_protection'=>\App\Core\NerisProtectionDetails::snapshot($r),'confirmed_medical'=>\App\Core\NerisMedicalDetails::snapshot($r),'confirmed_hazsit'=>\App\Core\NerisHazsitDetails::snapshot($r),'confirmed_base'=>\App\Core\NerisBaseDetails::snapshot($r,$i),'confirmed_casualty_rescues'=>\App\Core\NerisCasualtyDetails::snapshot($r),'confirmed_exposures'=>\App\Core\NerisExposureDetails::snapshot($r),'confirmed_additional_hazards'=>\App\Core\NerisHazardsDetails::snapshot($r),'confirmed_additional'=>\App\Core\NerisAdditionalDetails::saved($r),'confirmed_location_use'=>\App\Core\NerisLocationUseDetails::snapshot($r),'response_details'=>NerisResponseDetails::saved($r),'type_code'=>$r['incident_type_code'],'incident_types'=>NerisIncidentTypes::saved($r),'incident_types_catalog_version'=>$r['incident_types_catalog_version'],'local_type'=>['id'=>(int)$i['type_id'],'name'=>$i['type_name']],'aid_type_code'=>$r['aid_type_code'],'location_use_code'=>$r['location_use_code'],'name'=>$i['name'],'address'=>$i['address'],'location_description'=>$i['location_description'],'latitude'=>$i['latitude']!==null?(float)$i['latitude']:null,'longitude'=>$i['longitude']!==null?(float)$i['longitude']:null,'times'=>['dispatch'=>$r['dispatch_at'],'arrival'=>$r['arrival_at'],'controlled'=>$r['controlled_at'],'cleared'=>$r['cleared_at']],'actions_tactics'=>$r['actions_tactics_text'],'casualty_summary'=>$r['casualty_summary']]];}
}
