<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{AgencyScope,Auth,Database,HttpException};
final class NerisAgencyReports
{
    public static function requireMigration(\PDO $pdo):void
    {
        try{$pdo->query('SELECT organization_id,unit_entries_migrated_at,ownership_confirmed_at FROM neris_reports WHERE 1=0');$pdo->query('SELECT revision FROM neris_unit_responses WHERE 1=0');}
        catch(\PDOException $error){if(in_array($error->getCode(),['42S22','42S02'],true)||str_contains($error->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 087 in System Updates before opening agency responses and unit entries.');throw $error;}
        NerisUnitMedicalDetails::requireStorage($pdo);
    }
    public static function context(int $incidentId,int $organizationId=0,bool $edit=false):array
    {
        \App\Core\ModuleRegistry::requireActive('neris-reporting');
        if(!$incidentId||!AgencyScope::incidentCan($incidentId,'view'))throw new HttpException(404,'Incident not found.');
        $pdo=Database::connection();self::requireMigration($pdo);
        $stmt=$pdo->prepare('SELECT i.*,o.name organization_name,t.name type_name FROM incidents i JOIN organizations o ON o.id=i.organization_id JOIN incident_types t ON t.id=i.type_id WHERE i.id=? AND i.voided_at IS NULL');$stmt->execute([$incidentId]);$incident=$stmt->fetch();
        if(!$incident||$incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id']))throw new HttpException(404,'Incident not found.');
        if(Auth::isSystemAdmin()&&\App\Core\SingleAgencyMode::enabled()){
            $id=\App\Core\SingleAgencyMode::organizationId();$canEdit=$id===(int)$incident['organization_id']?1:0;$stmt=$pdo->prepare('SELECT id,name,? can_edit FROM organizations WHERE id=? AND is_active=1');$stmt->execute([$canEdit,$id]);
        }elseif(Auth::isSystemAdmin()){
            $stmt=$pdo->prepare("SELECT o.id,o.name,1 can_edit FROM organizations o WHERE (o.id=? OR EXISTS(SELECT 1 FROM incident_organizations io WHERE io.incident_id=? AND io.organization_id=o.id) OR EXISTS(SELECT 1 FROM incident_shares s WHERE s.incident_id=? AND s.organization_id=o.id AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW())) OR EXISTS(SELECT 1 FROM neris_reports r WHERE r.incident_id=? AND r.organization_id=o.id)) ORDER BY o.name");$stmt->execute([$incident['organization_id'],$incidentId,$incidentId,$incidentId]);
        }elseif(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){
            $id=(int)(AgencyScope::organizationIds()[0]??0);$canEdit=AgencyScope::ownsOrganization($id,'update')&&AgencyScope::incidentCan($incidentId,'participate')?1:0;$stmt=$pdo->prepare('SELECT id,name,? can_edit FROM organizations WHERE id=? AND is_active=1');$stmt->execute([$canEdit,$id]);
        }else{
            $stmt=$pdo->prepare("SELECT DISTINCT o.id,o.name,CASE WHEN uo.can_update_incidents=1 AND (o.id=? OR EXISTS(SELECT 1 FROM incident_shares s WHERE s.incident_id=? AND s.organization_id=o.id AND s.access_level IN('participate','collaborate','manager') AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW()))) THEN 1 ELSE 0 END can_edit FROM organizations o JOIN user_organizations uo ON uo.organization_id=o.id AND uo.user_id=? AND uo.is_active=1 AND uo.can_view_incidents=1 WHERE o.is_active=1 AND (o.id=? OR EXISTS(SELECT 1 FROM incident_shares s WHERE s.incident_id=? AND s.organization_id=o.id AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW()))) ORDER BY o.name");$stmt->execute([$incident['organization_id'],$incidentId,Auth::user()['id'],$incident['organization_id'],$incidentId]);
        }
        $agencies=$stmt->fetchAll();$ids=array_map('intval',array_column($agencies,'id'));
        if(!$organizationId){$preferred=Auth::isSystemAdmin()?(int)$incident['organization_id']:(int)(Auth::user()['organization_id']??0);$organizationId=in_array($preferred,$ids,true)?$preferred:($ids[0]??0);}
        $agency=null;foreach($agencies as $item)if((int)$item['id']===$organizationId)$agency=$item;
        if(!$agency)throw new HttpException(404,'Agency response not found for your account.');
        if($edit&&(!(bool)$agency['can_edit']||!Auth::can('neris_reports.edit')))throw new HttpException(403,'You may view this agency response, but cannot edit it.');
        return [$incident,$agency,$agencies];
    }
    public static function report(\PDO $pdo,int $incidentId,int $organizationId,bool $lock=false):?array
    {
        $stmt=$pdo->prepare('SELECT nr.*,rse.external_entity_id,rse.enrollment_status,rse.reporting_enabled,o.name reporting_organization FROM neris_reports nr LEFT JOIN reporting_system_entities rse ON rse.id=nr.reporting_entity_id JOIN organizations o ON o.id=nr.organization_id WHERE nr.incident_id=? AND nr.organization_id=?'.($lock?' FOR UPDATE':''));$stmt->execute([$incidentId,$organizationId]);return $stmt->fetch()?:null;
    }
    public static function ensure(\PDO $pdo,int $incidentId,int $organizationId):array
    {
        \App\Core\ModuleRegistry::requireActive('neris-reporting');
        $pdo->prepare("INSERT INTO neris_reports(incident_id,organization_id,reportability,workflow_status,schema_version,created_by,updated_by,created_at,updated_at,ownership_confirmed_at) VALUES(?,?,'not_evaluated','draft','unverified-current',?,?,NOW(),NOW(),NOW()) ON DUPLICATE KEY UPDATE id=id")->execute([$incidentId,$organizationId,Auth::user()['id'],Auth::user()['id']]);return self::report($pdo,$incidentId,$organizationId,true);
    }
    public static function units(\PDO $pdo,int $reportId):array
    {
        $stmt=$pdo->prepare('SELECT * FROM neris_unit_responses WHERE neris_report_id=? ORDER BY id');$stmt->execute([$reportId]);$rows=$stmt->fetchAll();foreach($rows as &$row){$row['data']=json_decode($row['data_json'],true,32,JSON_THROW_ON_ERROR);$row['medical_transport_snapshot']=NerisUnitMedicalDetails::snapshot($row);}return $rows;
    }
    public static function responseUnits(array $units):array{return array_map(static fn($row)=>$row['data']['unit'],$units);}
    public static function unitErrors(array $report,array $units):array
    {
        $errors=[];
        if(empty($report['ownership_confirmed_at']))$errors[]='Review and confirm the agency ownership of this previous reporting draft.';
        $legacy=NerisResponseDetails::saved($report)['units']??[];
        if($legacy&&empty($report['unit_entries_migrated_at']))$errors[]='Move the previous unit entries into individual unit pages, then review their agency ownership and actions.';
        if(!$units)$errors[]='Add and review individual responding unit entries.';
        foreach($units as $row){$data=$row['data'];$name=$data['unit']['reported_unit_id']??'Unit '.$row['id'];foreach(NerisUnitMedicalDetails::errors($row) as $error)$errors[]=$name.': '.$error;
            try{$unit=$data['unit'];if(isset($unit['staffing']))$unit['staffing']=(string)$unit['staffing'];if(isset($unit['unable_to_dispatch'])&&is_bool($unit['unable_to_dispatch']))$unit['unable_to_dispatch']=$unit['unable_to_dispatch']?'yes':'no';NerisResponseDetails::normalize(['response_timezone'=>$data['timezone']??'','units'=>[$unit],'action_status'=>($data['action_status']??'unknown')==='unknown'?'':$data['action_status'],'response_actions'=>$data['actions']??[],'no_action_reason'=>$data['no_action_reason']??'','aid_status'=>'none']);}catch(HttpException $error){$errors[]=$name.': '.$error->getMessage();}
            if(empty($data['unit']['dispatch'])&&($data['unit']['unable_to_dispatch']??null)!==true)$errors[]=$name.': confirm dispatch time or mark unable to dispatch.';
            if(empty($data['agency_confirmed']))$errors[]=$name.': confirm this unit responded for the selected agency.';if(($data['action_status']??'unknown')==='unknown')$errors[]=$name.': confirm actions taken or the no-action reason.';if(($data['action_status']??'')==='taken'&&empty($data['actions']))$errors[]=$name.': choose the actions this unit actually performed.';if(($data['action_status']??'')==='none'&&empty($data['no_action_reason']))$errors[]=$name.': record the no-action reason.';}
        return $errors;
    }
    public static function invalidate(\PDO $pdo,int $reportId):void{\App\Core\ModuleRegistry::requireActive('neris-reporting');$pdo->prepare("UPDATE neris_reports SET workflow_status='draft',validation_errors=NULL,validated_at=NULL,validated_by=NULL,approved_at=NULL,approved_by=NULL,updated_by=?,updated_at=NOW() WHERE id=?")->execute([Auth::user()['id'],$reportId]);}
    public static function url(int $incidentId,int $organizationId):string{return 'incidents/neris?incident_id='.$incidentId.'&organization_id='.$organizationId;}
}
