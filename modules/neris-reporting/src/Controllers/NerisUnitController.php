<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Controllers;
use App\Core\{Auth,Csrf,Database,HttpException,NerisAgencyReports,NerisResponseDetails,NerisIncidentTypes,Request,View,Url,Audit,Session};
final class NerisUnitController
{
    private function context(bool $edit=false):array{return NerisAgencyReports::context((int)Request::input('incident_id'),(int)Request::input('organization_id'),$edit);}
    public function form():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=$this->context();$pdo=Database::connection();$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);$unit=null;
        if($id=(int)Request::input('unit_id')){$stmt=$pdo->prepare('SELECT * FROM neris_unit_responses WHERE id=? AND neris_report_id=?');$stmt->execute([$id,$report['id']??0]);$unit=$stmt->fetch();if(!$unit)throw new HttpException(404,'Unit entry not found.');}
        $unitData=$unit?json_decode($unit['data_json'],true,32,JSON_THROW_ON_ERROR):[];$cadSuggestions=[];$cadPrefill=null;
        if(!$unit&&!empty($agency['can_edit'])&&Auth::can('neris_reports.edit')){
            $cadSuggestions=$this->cadSuggestions((int)$incident['id'],(int)$agency['id']);
            if($sourceId=(int)Request::input('cad_event_id')){if(!$cadSuggestions)throw new HttpException(422,'No authorized Active911 unit source is available.');$cadPrefill=\Modules\Active911Cad\UnitTimeSuggestions::selected($cadSuggestions,$sourceId,(string)Request::input('cad_unit'));if(!$cadPrefill)throw new HttpException(422,'This unit source is no longer available for this agency. Reopen the unit page.');$unitData=['unit'=>array_merge(['reported_unit_id'=>$cadPrefill['unit']],$cadPrefill['times']),'timezone'=>\App\Core\Config::get('app.timezone','America/New_York')];}
        }
        View::render('neris/unit',compact('incident','agency','report','unit','unitData','cadSuggestions','cadPrefill'));
    }
    private function cadSuggestions(int $incident,int $agency):array
    {
        if(!isset(\App\Core\ModuleRegistry::available()['active911-cad'])||!Auth::can('active911.view'))return [];
        return \Modules\Active911Cad\UnitTimeSuggestions::forIncident(Database::connection(),$incident,$agency);
    }
    private function normalize():array
    {
        $input=Request::post();$response=NerisResponseDetails::normalize(['response_timezone'=>$input['response_timezone']??'','units'=>$input['units']??[],'action_status'=>$input['action_status']??'','response_actions'=>$input['response_actions']??[],'no_action_reason'=>$input['no_action_reason']??'','aid_status'=>'none']);
        if(count($response['units'])!==1)throw new HttpException(422,'Enter one identified unit on this unit page.');
        $result=['catalog_version'=>'1.5.1','timezone'=>$response['timezone'],'unit'=>$response['units'][0],'action_status'=>$response['action_status'],'actions'=>$response['actions'],'no_action_reason'=>$response['no_action_reason'],'agency_confirmed'=>Request::input('agency_confirmed')==='1'];
        foreach(['assigned_task'=>300,'unit_notes'=>4000] as $key=>$limit){$value=$input[$key]??'';if(!is_string($value)||mb_strlen(trim($value))>$limit)throw new HttpException(422,'Keep the unit task and notes within their displayed limits.');$result[$key]=trim($value);}
        if(!Request::input('unit_id')&&(int)Request::input('cad_event_id')){
            $suggestions=$this->cadSuggestions((int)Request::input('incident_id'),(int)Request::input('organization_id'));if(!$suggestions)throw new HttpException(409,'The Active911 source is unavailable. Reopen a blank unit page or restore access before saving.');$source=\Modules\Active911Cad\UnitTimeSuggestions::selected($suggestions,(int)Request::input('cad_event_id'),(string)Request::input('cad_unit'));
            if(!$source||!hash_equals($source['hash'],(string)Request::input('cad_prefill_hash')))throw new HttpException(409,'The dispatch data or unit assignment changed. Reload the prefilling source before saving.');
            if(mb_strtolower((string)$result['unit']['reported_unit_id'])!==mb_strtolower($source['unit']))throw new HttpException(422,'Keep the mapped unit identifier when using dispatch prefilling, or reopen a blank unit page for manual entry.');
            $result['active911_source']=$source;
        }
        return $result;
    }
    private function write(\PDO $pdo,int $reportId,array $data,int $id=0,int $revision=0):int
    {
        $local=$data['unit']['reported_unit_id']??null;$official=$data['unit']['unit_neris_id']??null;$keys=[$local===null?null:hash('sha256',mb_strtolower($local)),$official===null?null:hash('sha256',$official)];$user=(int)Auth::user()['id'];
        if($id){$old=$pdo->prepare('SELECT data_json FROM neris_unit_responses WHERE id=? AND neris_report_id=? AND revision=? FOR UPDATE');$old->execute([$id,$reportId,$revision]);$stored=$old->fetchColumn();if($stored===false)throw new HttpException(409,'This unit changed. Reopen its page.');$previous=json_decode($stored,true,32,JSON_THROW_ON_ERROR);if(isset($previous['active911_source']))$data['active911_source']=$previous['active911_source'];$stmt=$pdo->prepare('UPDATE neris_unit_responses SET local_unit_key=?,neris_unit_key=?,data_json=?,revision=revision+1,updated_by=?,updated_at=NOW() WHERE id=? AND neris_report_id=? AND revision=?');$stmt->execute([$keys[0],$keys[1],json_encode($data,JSON_THROW_ON_ERROR),$user,$id,$reportId,$revision]);if($stmt->rowCount()!==1)throw new HttpException(409,'This unit changed since you opened it. Reopen its page before saving.');return $id;}
        $stmt=$pdo->prepare('SELECT COUNT(*) FROM neris_unit_responses WHERE neris_report_id=?');$stmt->execute([$reportId]);if((int)$stmt->fetchColumn()>=50)throw new HttpException(422,'This agency response supports up to 50 units.');
        $pdo->prepare('INSERT INTO neris_unit_responses(neris_report_id,local_unit_key,neris_unit_key,data_json,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,NOW(),NOW())')->execute([$reportId,$keys[0],$keys[1],json_encode($data,JSON_THROW_ON_ERROR),$user,$user]);return (int)$pdo->lastInsertId();
    }
    public function save():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=$this->context(true);$data=$this->normalize();$pdo=Database::connection();$pdo->beginTransaction();
        try{$report=NerisAgencyReports::ensure($pdo,(int)$incident['id'],(int)$agency['id']);$id=$this->write($pdo,(int)$report['id'],$data,(int)Request::input('unit_id'),(int)Request::input('unit_revision'));NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();}
        catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&$error->getCode()==='23000')throw new HttpException(409,'That local unit name or official Unit ID already has an entry for this agency. Open its existing entry.');throw $error;}
        Audit::log('neris.unit_saved','neris_unit_response',$id,['organization_id'=>(int)$agency['id'],'report_id'=>(int)$report['id'],'action_count'=>count($data['actions'])]);Session::flash('success','Unit response saved. No external report was sent.');Url::redirect('incidents/neris/unit?incident_id='.$incident['id'].'&organization_id='.$agency['id'].'&unit_id='.$id);
    }
    public function importPrevious():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=$this->context(true);$pdo=Database::connection();$pdo->beginTransaction();
        try{$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id'],true);if(!$report)throw new HttpException(404,'Agency response not found.');
            if(empty($report['unit_entries_migrated_at'])){$old=NerisResponseDetails::saved($report);$units=$old['units']??[];if(!is_array($units)||count($units)>50)throw new HttpException(422,'Review the previous unit data before moving it.');
                foreach($units as $unit){$data=['catalog_version'=>'1.5.1','timezone'=>$old['timezone']??'America/New_York','unit'=>$unit,'action_status'=>'unknown','actions'=>[],'no_action_reason'=>null,'agency_confirmed'=>false,'assigned_task'=>'','unit_notes'=>'Moved from a previous draft. Review agency ownership and actions; no actions were assigned automatically.'];$this->write($pdo,(int)$report['id'],$data);}
                // Clear only the copied legacy unit list after every unit row
                // was written successfully. Agency actions and aid stay intact.
                $old['units']=[];$old['unit_entries_managed']=true;
                $pdo->prepare('UPDATE neris_reports SET unit_entries_migrated_at=NOW(),response_details_json=? WHERE id=?')->execute([json_encode($old,JSON_THROW_ON_ERROR),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);}
            $pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&$error->getCode()==='23000')throw new HttpException(409,'A previous unit duplicates an existing entry. No units were moved; review the existing entries first.');throw $error;}
        Audit::log('neris.previous_units_moved','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id']]);Session::flash('success','Previous unit entries are available on individual pages. Confirm their agency and actions.');Url::redirect(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id']));
    }
    public function reviewActions():void
    {
        Auth::requirePermission('neris_reports.view');[$incident,$agency]=$this->context();$pdo=Database::connection();$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id']);if(!$report)throw new HttpException(404,'Save the agency response or add a unit first.');$units=NerisAgencyReports::units($pdo,(int)$report['id']);$proposal=$this->proposal($units);$response=NerisResponseDetails::saved($report);View::render('neris/unit-actions',compact('incident','agency','report','units','proposal','response'));
    }
    private function proposal(array $units):array
    {
        $actions=[];$pending=[];$versions=[];foreach($units as $row){$data=$row['data'];$versions[]=[$row['id'],$row['revision']];if(empty($data['agency_confirmed'])||($data['action_status']??'unknown')==='unknown'){$pending[]=$data['unit']['reported_unit_id']??'Unit '.$row['id'];continue;}if($data['action_status']==='taken')foreach($data['actions']??[] as $code)$actions[$code][]=$data['unit']['reported_unit_id']??'Unit '.$row['id'];}
        return ['actions'=>$actions,'pending'=>$pending,'version'=>hash('sha256',json_encode($versions,JSON_THROW_ON_ERROR))];
    }
    public function applyActions():void
    {
        Auth::requirePermission('neris_reports.edit');Csrf::verify();[$incident,$agency]=$this->context(true);$pdo=Database::connection();$pdo->beginTransaction();
        try{$report=NerisAgencyReports::report($pdo,(int)$incident['id'],(int)$agency['id'],true);if(!$report)throw new HttpException(404,'Agency response not found.');$proposal=$this->proposal(NerisAgencyReports::units($pdo,(int)$report['id']));if(!is_string(Request::input('unit_actions_version'))||!hash_equals($proposal['version'],Request::input('unit_actions_version')))throw new HttpException(409,'A unit changed after this review. Reopen the combined actions before applying them.');if(!$proposal['actions'])throw new HttpException(422,'There are no confirmed unit actions to add. Record the agency decision on its response page.');
            $response=NerisResponseDetails::saved($report);$response['actions']=array_values(array_unique(array_merge($response['actions']??[],array_keys($proposal['actions']))));$response['action_status']='taken';$response['no_action_reason']=null;$response['catalog_version']='1.5.1';$response['timezone']=$response['timezone']??'America/New_York';$response['units']=$response['units']??[];$response['aid_status']=$response['aid_status']??'unknown';$response['aid']=$response['aid']??[];
            $pdo->prepare('UPDATE neris_reports SET response_details_json=? WHERE id=?')->execute([json_encode($response,JSON_THROW_ON_ERROR),$report['id']]);NerisAgencyReports::invalidate($pdo,(int)$report['id']);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        Audit::log('neris.unit_actions_reviewed','neris_report',(int)$report['id'],['organization_id'=>(int)$agency['id'],'action_count'=>count($proposal['actions'])]);Session::flash('success','Confirmed unit actions added to the agency summary. Existing summary actions were kept.');Url::redirect(NerisAgencyReports::url((int)$incident['id'],(int)$agency['id']));
    }
}
