<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};
final class NerisDispatchDetails
{
    public static function saved(?array $report):array
    {
        try{$details=json_decode((string)($report['dispatch_details_json']??''),true,16,JSON_THROW_ON_ERROR);return is_array($details)?$details:[];}catch(\JsonException){return [];}
    }
    public static function normalize(array $input):array
    {
        foreach(['dispatch_timezone','call_received_at','call_answered_at','call_created_at','call_for_service_number','dispatch_source_notes'] as $key)if(isset($input[$key])&&!is_string($input[$key]))throw new HttpException(422,'Enter dispatch information using the displayed fields.');
        $zone=trim((string)($input['dispatch_timezone']??''));
        if(!in_array($zone,\DateTimeZone::listIdentifiers(),true))throw new HttpException(422,'Enter a valid reporting timezone, such as America/New_York or UTC.');
        $result=['timezone'=>$zone];$timezone=new \DateTimeZone($zone);
        foreach(['call_received_at','call_answered_at','call_created_at'] as $key){$value=trim((string)($input[$key]??''));$result[$key]=null;if($value!==''){NerisUnitMedicalDetails::time($value,$zone);$result[$key]=$value;}}
        foreach([['call_received_at','call_answered_at'],['call_received_at','call_created_at'],['call_answered_at','call_created_at']] as [$first,$second])if($result[$first]&&$result[$second]&&NerisUnitMedicalDetails::time($result[$first],$zone)['epoch']>NerisUnitMedicalDetails::time($result[$second],$zone)['epoch'])throw new HttpException(422,'Call received must be no later than answered, and answered must be no later than dispatch-record creation.');
        foreach(['call_for_service_number'=>100,'dispatch_source_notes'=>1000] as $key=>$limit){$value=trim((string)($input[$key]??''));if(mb_strlen($value)>$limit)throw new HttpException(422,'Keep the call number and dispatch source notes within the displayed limits.');$result[$key]=$value!==''?$value:null;}
        return $result;
    }
    public static function errors(?array $report):array
    {
        $saved=self::saved($report);$errors=[];
        foreach(['call_received_at'=>'Call received time','call_answered_at'=>'Call answered time','call_created_at'=>'Dispatch-record creation time'] as $key=>$label)if(empty($saved[$key]))$errors[]=$label.' is missing. Leave unknown values blank and confirm them with dispatch.';
        if($saved){try{self::normalize(['dispatch_timezone'=>$saved['timezone']??'']+$saved);}catch(HttpException $error){$errors[]=$error->getMessage();}}
        return $errors;
    }
}
