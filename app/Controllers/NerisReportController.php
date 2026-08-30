<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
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
        $incident=$this->incident((int)Request::input('incident_id'));
        $pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT nr.*,rse.external_entity_id,rse.enrollment_status,o.name reporting_organization FROM neris_reports nr LEFT JOIN reporting_system_entities rse ON rse.id=nr.reporting_entity_id LEFT JOIN organizations o ON o.id=rse.organization_id WHERE nr.incident_id=?');$stmt->execute([$incident['id']]);$report=$stmt->fetch()?:null;
        $stmt=$pdo->prepare("SELECT rse.id,rse.organization_id,rse.external_entity_id,rse.external_entity_type,rse.enrollment_status,rse.reporting_enabled,o.name organization_name FROM reporting_system_entities rse JOIN organizations o ON o.id=rse.organization_id WHERE rse.reporting_system='neris' AND (rse.organization_id=? OR EXISTS(SELECT 1 FROM incident_organizations io WHERE io.incident_id=? AND io.organization_id=rse.organization_id)) ORDER BY o.name");$stmt->execute([$incident['organization_id'],$incident['id']]);$entities=$stmt->fetchAll();
        $snapshots=[];if($report){$stmt=$pdo->prepare('SELECT s.*,u.name created_by_name FROM neris_report_snapshots s JOIN users u ON u.id=s.created_by WHERE s.neris_report_id=? ORDER BY s.snapshot_number DESC');$stmt->execute([$report['id']]);$snapshots=$stmt->fetchAll();}
        View::render('neris/form',compact('incident','report','entities','snapshots'));
    }

    public function save(): void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();$incident=$this->incident((int)Request::input('incident_id'),true);
        $reportability=(string)Request::input('reportability','not_evaluated');$entityId=(int)Request::input('reporting_entity_id');$schema=trim((string)Request::input('schema_version','unverified-current'));
        if(!in_array($reportability,['not_evaluated','not_reportable','reportable','undetermined'],true)||mb_strlen($schema)>40||$schema==='')throw new HttpException(422,'Enter valid NERIS report settings.');
        $fields=[];foreach(['external_incident_id'=>100,'source_system'=>60,'source_event_id'=>120,'incident_type_code'=>100,'aid_type_code'=>100,'location_use_code'=>100,'actions_tactics_text'=>20000,'casualty_summary'=>20000] as $key=>$limit){$value=trim((string)Request::input($key));if(mb_strlen($value)>$limit)throw new HttpException(422,'One or more NERIS report fields exceeds its limit.');$fields[$key]=$value?:null;}
        $dates=[];foreach(['dispatch_at','arrival_at','controlled_at','cleared_at'] as $key)$dates[$key]=$this->dateValue(Request::input($key));
        $pdo=Database::connection();if($entityId){$stmt=$pdo->prepare("SELECT COUNT(*) FROM reporting_system_entities rse WHERE rse.id=? AND rse.reporting_system='neris' AND (rse.organization_id=? OR EXISTS(SELECT 1 FROM incident_organizations io WHERE io.incident_id=? AND io.organization_id=rse.organization_id))");$stmt->execute([$entityId,$incident['organization_id'],$incident['id']]);if(!(int)$stmt->fetchColumn())throw new HttpException(422,'Select a NERIS reporting entity associated with this incident.');}
        if($reportability==='reportable'&&!$entityId)throw new HttpException(422,'A reportable incident requires a reporting entity.');$userId=(int)Auth::user()['id'];
        $sql='INSERT INTO neris_reports(incident_id,reporting_entity_id,reportability,workflow_status,schema_version,external_incident_id,source_system,source_event_id,incident_type_code,aid_type_code,location_use_code,dispatch_at,arrival_at,controlled_at,cleared_at,actions_tactics_text,casualty_summary,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,\'draft\',?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE reporting_entity_id=VALUES(reporting_entity_id),reportability=VALUES(reportability),workflow_status=\'draft\',schema_version=VALUES(schema_version),external_incident_id=VALUES(external_incident_id),source_system=VALUES(source_system),source_event_id=VALUES(source_event_id),incident_type_code=VALUES(incident_type_code),aid_type_code=VALUES(aid_type_code),location_use_code=VALUES(location_use_code),dispatch_at=VALUES(dispatch_at),arrival_at=VALUES(arrival_at),controlled_at=VALUES(controlled_at),cleared_at=VALUES(cleared_at),actions_tactics_text=VALUES(actions_tactics_text),casualty_summary=VALUES(casualty_summary),validation_errors=NULL,validated_at=NULL,validated_by=NULL,updated_by=VALUES(updated_by),updated_at=NOW()';
        $pdo->prepare($sql)->execute([$incident['id'],$entityId?:null,$reportability,$schema,$fields['external_incident_id'],$fields['source_system']?:'ema_operations_hub',$fields['source_event_id'],$fields['incident_type_code'],$fields['aid_type_code'],$fields['location_use_code'],$dates['dispatch_at'],$dates['arrival_at'],$dates['controlled_at'],$dates['cleared_at'],$fields['actions_tactics_text'],$fields['casualty_summary'],$userId,$userId]);
        Audit::log('neris.report_saved','incident',(int)$incident['id'],['reportability'=>$reportability,'schema_version'=>$schema]);Session::flash('success','NERIS report draft saved. No external data was transmitted.');Url::redirect('incidents/neris?incident_id='.$incident['id']);
    }

    public function validateAndSnapshot(): void
    {
        Auth::requirePermission('neris_reports.validate');Csrf::verify();$incident=$this->incident((int)Request::input('incident_id'),true);$pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT nr.*,rse.external_entity_id,rse.enrollment_status,rse.reporting_enabled,o.name reporting_organization FROM neris_reports nr LEFT JOIN reporting_system_entities rse ON rse.id=nr.reporting_entity_id LEFT JOIN organizations o ON o.id=rse.organization_id WHERE nr.incident_id=?');$stmt->execute([$incident['id']]);$report=$stmt->fetch();if(!$report)throw new HttpException(404,'Save the NERIS report draft before validating it.');
        $errors=$this->validateReport($report,$incident);$status=$errors?'needs_information':'validation_ready';$userId=(int)Auth::user()['id'];$pdo->prepare('UPDATE neris_reports SET workflow_status=?,validation_errors=?,validated_at=NOW(),validated_by=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([$status,$errors?json_encode($errors,JSON_UNESCAPED_SLASHES):null,$userId,$userId,$report['id']]);
        if(!$errors){$payload=$this->payload($report,$incident);$json=json_encode($payload,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$stmt=$pdo->prepare('SELECT COALESCE(MAX(snapshot_number),0)+1 FROM neris_report_snapshots WHERE neris_report_id=?');$stmt->execute([$report['id']]);$number=(int)$stmt->fetchColumn();$pdo->prepare('INSERT INTO neris_report_snapshots(neris_report_id,snapshot_number,schema_version,payload_json,payload_sha256,is_schema_verified,created_by,created_at) VALUES(?,?,?,?,?,0,?,NOW())')->execute([$report['id'],$number,$report['schema_version'],$json,hash('sha256',$json),$userId]);}
        Audit::log('neris.report_validated','neris_report',(int)$report['id'],['status'=>$status,'error_count'=>count($errors)]);Session::flash($errors?'error':'success',$errors?'Local completeness validation found '.count($errors).' item(s).':'Local validation passed and a non-submittable draft snapshot was created.');Url::redirect('incidents/neris?incident_id='.$incident['id']);
    }

    private function incident(int $id,bool $manage=false): array
    {
        if(!$id||!AgencyScope::incidentCan($id,$manage?'manager':'view'))throw new HttpException(404,'Incident not found.');$stmt=Database::connection()->prepare('SELECT i.*,o.name organization_name,t.name type_name FROM incidents i JOIN organizations o ON o.id=i.organization_id JOIN incident_types t ON t.id=i.type_id WHERE i.id=? AND i.voided_at IS NULL');$stmt->execute([$id]);$incident=$stmt->fetch();if(!$incident||$incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id']))throw new HttpException(404,'Incident not found.');return $incident;
    }
    private function dateValue(mixed $value): ?string{$value=trim((string)$value);if($value==='')return null;$time=\DateTimeImmutable::createFromFormat('Y-m-d\TH:i',$value);if(!$time)throw new HttpException(422,'Enter valid report date and time values.');return $time->format('Y-m-d H:i:s');}
    private function validateReport(array $r,array $i): array{$e=[];if($r['reportability']!=='reportable')$e[]='Reportability must be set to Reportable before creating a snapshot.';if(!$r['external_entity_id'])$e[]='An official NERIS Entity ID is required.';if($r['enrollment_status']!=='enrolled'||!$r['reporting_enabled'])$e[]='The reporting entity must be enrolled and administratively enabled.';if(!$r['incident_type_code'])$e[]='An externally verified incident type code is required.';if(!$r['dispatch_at'])$e[]='Dispatch time is required.';if(!$i['address']&&!$i['latitude'])$e[]='An address or mapped location is required.';if($r['arrival_at']&&$r['dispatch_at']&&$r['arrival_at']<$r['dispatch_at'])$e[]='Arrival cannot precede dispatch.';if($r['cleared_at']&&$r['dispatch_at']&&$r['cleared_at']<$r['dispatch_at'])$e[]='Cleared time cannot precede dispatch.';return $e;}
    private function payload(array $r,array $i): array{return ['_meta'=>['artifact'=>'NERIS readiness draft','schema_version'=>$r['schema_version'],'schema_verified'=>false,'submittable'=>false,'warning'=>'Local completeness snapshot only; validate against the authoritative NERIS schema before use.'],'entity'=>['neris_id'=>$r['external_entity_id'],'name'=>$r['reporting_organization']],'incident'=>['local_id'=>(int)$i['id'],'local_number'=>$i['incident_number'],'external_id'=>$r['external_incident_id'],'source'=>['system'=>$r['source_system'],'event_id'=>$r['source_event_id']],'type_code'=>$r['incident_type_code'],'aid_type_code'=>$r['aid_type_code'],'location_use_code'=>$r['location_use_code'],'name'=>$i['name'],'address'=>$i['address'],'location_description'=>$i['location_description'],'latitude'=>$i['latitude']!==null?(float)$i['latitude']:null,'longitude'=>$i['longitude']!==null?(float)$i['longitude']:null,'times'=>['dispatch'=>$r['dispatch_at'],'arrival'=>$r['arrival_at'],'controlled'=>$r['controlled_at'],'cleared'=>$r['cleared_at']],'actions_tactics'=>$r['actions_tactics_text'],'casualty_summary'=>$r['casualty_summary']]];}
}
