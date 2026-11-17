<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;

final class NerisReadiness
{
    public static function locationValid(array $incident):bool
    {
        if(trim((string)($incident['address']??''))!=='')return true;
        $lat=$incident['latitude']??null;$lon=$incident['longitude']??null;
        return $lat!==null&&$lat!==''&&$lon!==null&&$lon!==''&&is_numeric($lat)&&is_numeric($lon)&&is_finite((float)$lat)&&is_finite((float)$lon)&&abs((float)$lat)<=90&&abs((float)$lon)<=180;
    }
    public static function errors(array $report,array $incident):array
    {
        $errors=$report['_unit_errors']??[];
        if(($report['reportability']??'')!=='reportable')$errors[]='Set Reportable only if the agency has determined that a report is required.';
        if(empty($report['external_entity_id']))$errors[]='Select the reporting agency with its official NERIS Entity ID.';
        if(($report['enrollment_status']??'')!=='enrolled'||empty($report['reporting_enabled']))$errors[]='Ask the Site Administrator to confirm the reporting agency enrollment and local reporting enablement.';
        $errors=array_merge($errors,NerisIncidentTypes::errors($report),NerisDispatchDetails::errors($report),NerisResponseDetails::errors($report));
        if(empty($report['dispatch_at']))$errors[]='Confirm the dispatch time.';
        $errors=array_merge($errors,NerisLocationDetails::errors($report),NerisFireDetails::errors($report),NerisProtectionDetails::errors($report),NerisMedicalDetails::errors($report),NerisHazsitDetails::errors($report),NerisBaseDetails::errors($report),NerisCasualtyDetails::errors($report),NerisExposureDetails::errors($report),NerisHazardsDetails::errors($report),NerisLocationUseDetails::errors($report),NerisAdditionalDetails::errors($report));
        foreach(['arrival_at'=>'Arrival','controlled_at'=>'Controlled','cleared_at'=>'Cleared'] as $key=>$label)if(!empty($report[$key])&&!empty($report['dispatch_at'])&&$report[$key]<$report['dispatch_at'])$errors[]=$label.' cannot precede dispatch.';
        if(!empty($report['arrival_at'])&&!empty($report['cleared_at'])&&$report['cleared_at']<$report['arrival_at'])$errors[]='Cleared time cannot precede arrival.';
        return $errors;
    }
    public static function checklist(?array $report,array $incident):array
    {
        $report=$report??[];$nonreportable=($report['reportability']??'')==='not_reportable';$rows=[];
        $add=static function($title,$ok,$next)use(&$rows,$nonreportable){$rows[]=['title'=>$title,'status'=>$nonreportable?'Not required for this draft':($ok?'Recorded':'Needs information'),'next'=>$nonreportable?'Keep the operational record; revisit if the agency changes reportability.':($ok?'No change needed for this local check.':$next)];};
        $add('Reporting decision',($report['reportability']??'')==='reportable','Choose the reportability decision for this agency.');
        $add('Reporting agency',!empty($report['external_entity_id'])&&($report['enrollment_status']??'')==='enrolled'&&!empty($report['reporting_enabled']),'Select an officially identified reporting agency; ask the Site Administrator to confirm enrollment.');
        $add('Final reporting types',!NerisIncidentTypes::errors($report),'Choose one to three confirmed types, with one primary, and save the draft.');
        $add('Call received / answered / created',!NerisDispatchDetails::errors($report),'Record the three confirmed dispatch times and timezone below; do not substitute the Hub incident opening time.');
        $add('Reporting locations',!NerisLocationDetails::errors($report),'Open Reporting location, review the structured incident address or coordinates, and confirm whether dispatch used the same location.');
        $add('Response times',!empty($report['dispatch_at'])&&!array_filter(self::errors($report,$incident),static fn($e)=>str_contains($e,'cannot precede')),'Confirm dispatch and any known arrival, controlled and cleared times.');
        $add('Agency and unit responses',empty($report['_unit_errors'])&&!NerisResponseDetails::errors($report),'Record each responding unit on its own page, review the agency-wide actions, and confirm any aid given or received.');
        if(NerisFireDetails::applicable($report))$add('Fire response details',!NerisFireDetails::errors($report),'Open Fire details and review water supply, investigation and the applicable structure/outside origin fields.');
        if(NerisMedicalDetails::applicable($report))$add('Medical response details',!NerisMedicalDetails::errors($report),'Open Medical response details and review the care evaluation, patient status, transport outcome and report number.');
        if(NerisHazsitDetails::applicable($report))$add('Hazardous-situation details',!NerisHazsitDetails::errors($report),'Open Hazardous-situation details and review evacuation count, incident outcome and known materials or releases.');
        $add('Incident-base facts',!NerisBaseDetails::errors($report),'Open Incident-base facts and confirm the agency incident number, review optional impacts and outcome, then save the review.');
        $add('Casualty and rescue entries',!NerisCasualtyDetails::errors($report),'Open Casualty and rescue entries, confirm none or record the known person entries, then review.');
        $add('Exposure entries',!NerisExposureDetails::errors($report),'Open Exposure entries, confirm none or review each affected location, damage and displacement, then save.');
        $add('Additional hazard facts',!NerisHazardsDetails::errors($report),'Open Additional hazard facts and review electrical/stored-energy, power-generation, CSST and medical oxygen decisions.');
        $add('Primary location use',!NerisLocationUseDetails::errors($report),'Open Primary location use, review the site-use decision and known occupancy/vacancy facts, then save.');
        $add('Additional reporting details',!NerisAdditionalDetails::errors($report),'Open Additional reporting details, confirm optional facts and non-fire-agency aid, then use Prepare agency report for combined checks.');
        return $rows;
    }
    public static function topics(?array $report):array
    {
        if(($report['reportability']??'')==='not_reportable')return [];
        $topics=['Structured dispatch and location'=>'Reviewed dispatch locations, call numbers and unit responses are stored locally. Canonical mapping and local report preparation are available; hosted/provider acceptance remains pending.','Units, actions and aid'=>'Review responding units, actions/tactics and aid given or received. The saved response section captures reviewed local facts. Local structure and reporting-rule checks are available on Prepare agency report; provider acceptance remains pending.'];$codes=array_column(NerisIncidentTypes::saved($report),'type');
        foreach($codes as $code){
            if(!is_string($code))continue;
            if(str_starts_with($code,'FIRE||'))$topics['Fire details']='Review applicable fire location, water supply and investigation information. Core fire fields are available on Fire response details. Alarms and installed suppression systems have a separate agency response page.';
            if(str_starts_with($code,'FIRE||STRUCTURE_FIRE||'))$topics['Structure-fire alarms and suppression']='Review smoke alarms, fire alarms, other alarms and suppression systems. The official structure-fire requirement has a support-aid-given exception; that exception needs verified structured aid data.';
            if($code==='FIRE||STRUCTURE_FIRE||CONFINED_COOKING_APPLIANCE_FIRE')$topics['Cooking-fire suppression']='Review the cooking-fire suppression section and the same support-aid exception.';
            if(str_starts_with($code,'MEDICAL||'))$topics['Medical response']='Review patient-care evaluation, transport and applicable medical details. These reporting fields do not replace a patient-care report.';
            if(str_starts_with($code,'HAZSIT||'))$topics['Hazardous situation']='Review applicable evacuation, disposition, material and release details.';
        }
        return $topics;
    }
}
