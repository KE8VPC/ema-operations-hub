<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};

final class NerisResponseDetails
{
    public static function reference():array
    {
        static $reference;
        return $reference??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/response-reference-1.5.1.json'),true,32,JSON_THROW_ON_ERROR)['schemas'];
    }
    public static function options(string $schema):array{return self::reference()[$schema]['enum'];}
    public static function label(string $code):string{return implode(' / ',array_map(static fn($part)=>ucwords(strtolower(str_replace('_',' ',$part))),explode('||',$code)));}
    public static function suggestionRules():array
    {
        // Reviewed shortcuts only. They never become selected response facts automatically.
        return [
            ['prefix'=>'PUBSERV||CITIZEN_ASSIST||LIFT_ASSIST','actions'=>['PROVIDE_SERVICES||ASSIST_UNINJURED_PERSON','PROVIDE_SERVICES||CONTROL_TRAFFIC']],
            ['prefix'=>'MEDICAL||','actions'=>['EMERGENCY_MEDICAL_CARE||PATIENT_ASSESSMENT','EMERGENCY_MEDICAL_CARE||PROVIDE_BASIC_LIFE_SUPPORT','EMERGENCY_MEDICAL_CARE||PROVIDE_ADVANCED_LIFE_SUPPORT','EMERGENCY_MEDICAL_CARE||PROVIDE_TRANSPORT']],
            ['prefix'=>'FIRE||STRUCTURE_FIRE||','actions'=>['COMMAND_AND_CONTROL||ESTABLISH_INCIDENT_COMMAND','SUPPRESSION||STRUCTURAL_FIRE_SUPPRESSION||INTERIOR','SUPPRESSION||STRUCTURAL_FIRE_SUPPRESSION||EXTERIOR','SEARCH_STRUCTURE||DOOR_INITIATED_SEARCH','VENTILATION||HORIZONTAL']],
            ['prefix'=>'FIRE||OUTSIDE_FIRE||','actions'=>['COMMAND_AND_CONTROL||ESTABLISH_INCIDENT_COMMAND','SUPPRESSION||OUTSIDE_FIRE_SUPPRESSION||FIRE_CONTROL_EXTINGUISHMENT','SUPPRESSION||OUTSIDE_FIRE_SUPPRESSION||STRUCTURE_PROTECTION','PROVIDE_SERVICES||CONTROL_TRAFFIC']],
            ['prefix'=>'FIRE||','actions'=>['COMMAND_AND_CONTROL||ESTABLISH_INCIDENT_COMMAND','CONTROL_UTILITIES','INVESTIGATION','SALVAGE_AND_OVERHAUL']],
            ['prefix'=>'HAZSIT||','actions'=>['INVESTIGATION','HAZARDOUS_SITUATION_MITIGATION||ATMOSPHERIC_MONITORING_EXTERIOR_FENCELINE','HAZARDOUS_SITUATION_MITIGATION||REMOVE_HAZARD','CONTROL_UTILITIES']],
            ['prefix'=>'PUBSERV||','actions'=>['PROVIDE_SERVICES||ASSIST_UNINJURED_PERSON','PROVIDE_SERVICES||CONTROL_TRAFFIC','PROVIDE_SERVICES||SECURE_PROPERTY','INVESTIGATION']],
            ['prefix'=>'RESCUE||','actions'=>['COMMAND_AND_CONTROL||ESTABLISH_INCIDENT_COMMAND','PROVIDE_SERVICES||CONTROL_TRAFFIC','EMERGENCY_MEDICAL_CARE||PATIENT_ASSESSMENT']],
            ['prefix'=>'NOEMERG||','actions'=>['INVESTIGATION','PROVIDE_SERVICES||RESTORE_RESET_ALARM_SYSTEM','INFORMATION_ENFORCEMENT||PROVIDE_PUBLIC_INFORMATION']],
            ['prefix'=>'LAWENFORCE','actions'=>['PROVIDE_SERVICES||CONTROL_TRAFFIC','PROVIDE_SERVICES||CONTROL_CROWD','INFORMATION_ENFORCEMENT||PROVIDE_PUBLIC_INFORMATION']],
            ['prefix'=>'','actions'=>['INVESTIGATION','PROVIDE_SERVICES||ASSIST_UNINJURED_PERSON','PROVIDE_SERVICES||CONTROL_TRAFFIC','COMMAND_AND_CONTROL||ESTABLISH_INCIDENT_COMMAND']]
        ];
    }
    public static function saved(?array $report):array
    {
        try{$value=json_decode((string)($report['response_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($value)?$value:[];}catch(\JsonException){return [];}
    }
    private static function text(array $row,string $key,int $limit=255):?string
    {
        $value=$row[$key]??'';if(!is_string($value))throw new HttpException(422,'Use the displayed unit, action and aid fields.');$value=trim($value);
        if(mb_strlen($value)>$limit)throw new HttpException(422,'A response field exceeds its displayed length limit.');return $value===''?null:$value;
    }
    private static function choice(array $row,string $key,array $allowed):?string
    {
        $value=self::text($row,$key);if($value!==null&&!in_array($value,$allowed,true))throw new HttpException(422,'Choose one of the displayed response options.');return $value;
    }
    private static function rows(array $input,string $key,int $limit):array
    {
        $rows=$input[$key]??[];if(!is_array($rows)||count($rows)>$limit)throw new HttpException(422,'Use up to '.$limit.' '.$key.' entries.');
        foreach($rows as $row)if(!is_array($row))throw new HttpException(422,'Use the displayed response entry fields.');return $rows;
    }
    public static function normalize(array $input):array
    {
        $zone=self::text($input,'response_timezone',80);
        if(!in_array($zone,\DateTimeZone::listIdentifiers(),true))throw new HttpException(422,'Choose a valid timezone for unit response times.');
        $result=['catalog_version'=>'1.5.1','timezone'=>$zone,'units'=>[],'actions'=>[],'aid'=>[]];$timezone=new \DateTimeZone($zone);$identities=[];
        foreach(self::rows($input,'units',50) as $row){
            $unit=['reported_unit_id'=>self::text($row,'reported_unit_id'),'unit_neris_id'=>self::text($row,'unit_neris_id',25),'staffing'=>self::text($row,'staffing',3),'unable_to_dispatch'=>self::choice($row,'unable_to_dispatch',['yes','no']),'response_mode'=>self::choice($row,'response_mode',self::options('TypeResponseModeValue'))];
            foreach(['dispatch','enroute_to_scene','on_scene','canceled_enroute','staging','unit_clear'] as $key){$value=self::text($row,$key,19);$unit[$key]=$value;if($value!==null){NerisUnitMedicalDetails::time($value,$zone);}}
            foreach(['latitude'=>90,'longitude'=>180] as $key=>$range){$value=self::text($row,$key,40);if($value!==null&&(!is_numeric($value)||!is_finite((float)$value)||abs((float)$value)>$range))throw new HttpException(422,'Enter valid unit coordinates.');$unit[$key]=$value;}
            if(($unit['latitude']===null)!==($unit['longitude']===null))throw new HttpException(422,'Enter both unit coordinates or leave both blank.');
            if(!array_filter($unit,static fn($v)=>$v!==null))continue;
            if($unit['reported_unit_id']===null&&$unit['unit_neris_id']===null)throw new HttpException(422,'Enter a local unit name or official NERIS Unit ID for each unit.');
            if($unit['unit_neris_id']!==null&&!preg_match('/^FD\d{8}S[A-Z\d]{3}U[A-Z\d]{3}$/D',$unit['unit_neris_id']))throw new HttpException(422,'Enter the official NERIS Unit ID, or leave it blank when unknown.');
            if($unit['staffing']!==null&&!preg_match('/^\d{1,3}$/D',$unit['staffing']))throw new HttpException(422,'Staffing must be a whole number from 0 to 999, or blank when unknown.');
            foreach(['reported_unit_id','unit_neris_id'] as $key)if($unit[$key]!==null){$identity=$key.':'.mb_strtolower($unit[$key]);if(isset($identities[$identity]))throw new HttpException(422,'Each unit should appear once. Combine its times in one entry.');$identities[$identity]=true;}
            $ordered=['dispatch','enroute_to_scene','on_scene','unit_clear'];$previous=null;foreach($ordered as $key)if($unit[$key]!==null){ $epoch=NerisUnitMedicalDetails::time($unit[$key],$zone)['epoch'];if($previous!==null&&$epoch<$previous)throw new HttpException(422,'Unit times must follow dispatch, en route, on scene, then clear.');$previous=$epoch;}
            if($unit['canceled_enroute']!==null){if($unit['on_scene']!==null)throw new HttpException(422,'A unit canceled en route cannot also have an on-scene time.');foreach(['dispatch','enroute_to_scene'] as $key)if($unit[$key]!==null&&NerisUnitMedicalDetails::time($unit['canceled_enroute'],$zone)['epoch']<NerisUnitMedicalDetails::time($unit[$key],$zone)['epoch'])throw new HttpException(422,'A cancellation cannot precede unit dispatch or en-route time.');if($unit['unit_clear']!==null&&NerisUnitMedicalDetails::time($unit['unit_clear'],$zone)['epoch']<NerisUnitMedicalDetails::time($unit['canceled_enroute'],$zone)['epoch'])throw new HttpException(422,'Unit clear cannot precede cancellation.');}
            if($unit['unable_to_dispatch']==='yes'&&array_filter(array_intersect_key($unit,array_flip(['dispatch','enroute_to_scene','on_scene','canceled_enroute','staging','unit_clear'])),static fn($v)=>$v!==null))throw new HttpException(422,'A unit unable to dispatch should not have response times.');
            $unit['staffing']=$unit['staffing']===null?null:(int)$unit['staffing'];$unit['unable_to_dispatch']=$unit['unable_to_dispatch']===null?null:$unit['unable_to_dispatch']==='yes';$result['units'][]=$unit;
        }
        $result['action_status']=self::choice($input,'action_status',['taken','none'])??'unknown';$result['no_action_reason']=self::choice($input,'no_action_reason',self::options('TypeNoactionValue'));
        $actions=$input['response_actions']??[];if(!is_array($actions)||count($actions)>count(self::options('TypeActionTacticValue')))throw new HttpException(422,'Choose actions using the displayed list.');
        foreach($actions as $code)if(!is_string($code)||!in_array($code,self::options('TypeActionTacticValue'),true))throw new HttpException(422,'Choose current reporting actions from the displayed list.');
        $result['actions']=array_values(array_unique($actions));
        if($result['action_status']!=='taken'&&$result['actions'])throw new HttpException(422,'Choose Actions taken when recording actions, or clear the action selections.');
        if($result['action_status']!=='none'&&$result['no_action_reason']!==null)throw new HttpException(422,'A no-action reason applies only when no action was taken.');
        $result['aid_status']=self::choice($input,'aid_status',['none','recorded'])??'unknown';$seen=[];
        foreach(self::rows($input,'aid',25) as $row){$aid=['agency_name'=>self::text($row,'agency_name',200),'department_neris_id'=>self::text($row,'department_neris_id',10),'aid_type'=>self::choice($row,'aid_type',self::options('TypeAidValue')),'aid_direction'=>self::choice($row,'aid_direction',self::options('TypeAidDirectionValue'))];if(!array_filter($aid,static fn($v)=>$v!==null))continue;
            if($aid['agency_name']===null&&$aid['department_neris_id']===null)throw new HttpException(422,'Enter the other agency name or its official NERIS Entity ID.');
            if($aid['department_neris_id']!==null&&!preg_match('/^(FD|FM)\d{8}$/D',$aid['department_neris_id']))throw new HttpException(422,'Enter the other agency official FD or FM NERIS Entity ID, or leave it blank when unknown.');
            $identity=mb_strtolower($aid['department_neris_id']??$aid['agency_name']).':'.$aid['aid_type'].':'.$aid['aid_direction'];if(isset($seen[$identity]))throw new HttpException(422,'This agency, aid type and direction are already recorded.');$seen[$identity]=true;$result['aid'][]=$aid;
        }
        if($result['aid_status']!=='recorded'&&$result['aid'])throw new HttpException(422,'Choose Aid given or received when recording aid, or clear the aid entries.');
        return $result;
    }
    public static function errors(?array $report):array
    {
        $value=self::saved($report);$errors=[];
        if($value){
            try{
                $units=$value['units']??[];if(!is_array($units))throw new HttpException(422,'Review the saved unit entries.');
                foreach($units as &$unit){if(!is_array($unit))throw new HttpException(422,'Review the saved unit entries.');if(isset($unit['staffing'])&&is_int($unit['staffing']))$unit['staffing']=(string)$unit['staffing'];if(isset($unit['unable_to_dispatch'])&&is_bool($unit['unable_to_dispatch']))$unit['unable_to_dispatch']=$unit['unable_to_dispatch']?'yes':'no';}unset($unit);
                self::normalize(['response_timezone'=>$value['timezone']??'','units'=>!empty($value['unit_entries_managed'])?[]:$units,'action_status'=>($value['action_status']??'unknown')==='unknown'?'':$value['action_status'],'no_action_reason'=>$value['no_action_reason']??'','response_actions'=>$value['actions']??[],'aid_status'=>($value['aid_status']??'unknown')==='unknown'?'':$value['aid_status'],'aid'=>$value['aid']??[]]);
                if(($value['catalog_version']??'')!=='1.5.1')throw new HttpException(422,'Review the response choices against the current catalog.');
            }catch(HttpException $error){return ['Review saved response details: '.$error->getMessage()];}
        }
        if(empty($value['unit_entries_managed'])){
            if(empty($value['units']))$errors[]='Add at least one identified unit response.';
            foreach($value['units']??[] as $unit)if(empty($unit['dispatch'])&&($unit['unable_to_dispatch']??null)!==true)$errors[]='Confirm each unit dispatch time, or mark it unable to dispatch.';
        }
        if(($value['action_status']??'unknown')==='unknown')$errors[]='Confirm whether actions were taken.';
        if(($value['action_status']??'')==='taken'&&empty($value['actions']))$errors[]='Select at least one action taken.';
        if(($value['action_status']??'')==='none'&&empty($value['no_action_reason']))$errors[]='Select the reason no action was taken.';
        if(($value['aid_status']??'unknown')==='unknown')$errors[]='Confirm whether aid was given or received.';
        if(($value['aid_status']??'')==='recorded'){
            if(empty($value['aid']))$errors[]='Add the aid given or received.';
            foreach($value['aid']??[] as $aid)if(empty($aid['department_neris_id'])||empty($aid['aid_type'])||empty($aid['aid_direction']))$errors[]='Complete each aid entry with the other agency official Entity ID, aid type and direction.';
        }
        return array_values(array_unique($errors));
    }
}
