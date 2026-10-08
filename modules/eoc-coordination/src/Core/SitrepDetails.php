<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;
use App\Core\{HttpException};

/** Saved reporting-period facts, never a projection of current live sources. */
final class SitrepDetails
{
    public const TEXT = [
        'prepared_name'=>'Preparer name','prepared_title'=>'Preparer title / role','prepared_agency'=>'Preparer agency',
        'jurisdiction'=>'County / jurisdiction','threat_level'=>'Threat level / disaster magnitude',
        'eoc_level'=>'EOC activation level at reporting time',
        'water_status'=>'Water / wastewater status','communications'=>'Communications impacts',
        'road_closures'=>'Road closures','bridge_damage'=>'Bridge damage','transit'=>'Transit disruptions',
        'human_services'=>'Human services / shelter notes','impact_sources'=>'Infrastructure / human-service sources and as-of information','shortfalls'=>'Critical resource shortfalls',
        'state_requests'=>'Outstanding State EOC / regional coordinator requests',
        'allocations'=>'Resource allocations / fulfillment status','next_priorities'=>'Next operational period priorities',
        'next_timeframe'=>'Next-period timeframe (for example, next 12 to 24 hours)',
    ];
    public const COUNTS = ['power_customers'=>'Customers without power','fatalities'=>'Fatalities','injuries'=>'Injuries','shelters_open'=>'Shelters open','shelter_population'=>'Shelter population'];
    public const STATES = ['not_reported'=>'Not reported','unknown'=>'Unknown','estimated'=>'Estimated','confirmed'=>'Confirmed','not_applicable'=>'Not applicable'];

    public static function decode(?string $json):array
    {
        if(!$json)return [];
        $value=json_decode($json,true,32,JSON_THROW_ON_ERROR);
        return is_array($value)?$value:[];
    }

    public static function validate(mixed $input):array
    {
        if(!is_array($input))throw new HttpException(422,'Enter valid situation-report details.');
        $out=['version'=>1];
        foreach(self::TEXT as $key=>$label)$out[$key]=self::text($input[$key]??'',in_array($key,['prepared_name','prepared_title','prepared_agency','jurisdiction','threat_level','eoc_level','next_timeframe'],true)?190:5000,$label);
        $status=(string)($input['declaration_status']??'not_reported');
        if(!in_array($status,['yes','no','unknown','not_reported'],true))throw new HttpException(422,'Choose a valid emergency declaration status.');
        $date=self::text($input['declaration_date']??'',10,'Declaration date');
        if($status==='yes'&&!$date)throw new HttpException(422,'Enter the declaration date when a local emergency has been declared.');
        if($date){$parsed=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);if(!$parsed||$parsed->format('Y-m-d')!==$date)throw new HttpException(422,'Enter a valid declaration date.');if($status!=='yes')throw new HttpException(422,'A declaration date is only used when declaration status is Yes.');}
        $out['declaration_status']=$status;$out['declaration_date']=$date;
        foreach(self::COUNTS as $key=>$label){
            $metric=$input[$key]??[];if(!is_array($metric))throw new HttpException(422,'Enter valid '.$label.' details.');
            $state=(string)($metric['status']??'not_reported');if(!isset(self::STATES[$state]))throw new HttpException(422,'Choose a valid count status for '.$label.'.');
            $value=self::text($metric['value']??'',10,$label);
            if(in_array($state,['estimated','confirmed'],true)){if($value===null||!preg_match('/^(0|[1-9][0-9]{0,8})$/D',$value))throw new HttpException(422,$label.' needs a whole number of zero or more.');$value=(int)$value;}
            elseif($value!==null)throw new HttpException(422,'Clear the '.$label.' count or mark it Estimated / Confirmed.');
            $asOf=self::text($metric['as_of']??'',16,$label.' as-of time');
            if($asOf){$dateTime=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$asOf);if(!$dateTime||$dateTime->format('Y-m-d\TH:i')!==$asOf)throw new HttpException(422,'Enter a valid as-of time for '.$label.'.');}
            $out[$key]=['status'=>$state,'value'=>$value,'source'=>self::text($metric['source']??'',190,$label.' source'),'as_of'=>$asOf,'notes'=>self::text($metric['notes']??'',2000,$label.' notes')];
        }
        return $out;
    }
    private static function text(mixed $value,int $limit,string $label):?string
    {
        if(!is_scalar($value)&&$value!==null)throw new HttpException(422,$label.' must be text.');
        $value=trim((string)$value);if(mb_strlen($value)>$limit)throw new HttpException(422,$label.' is too long.');return $value===''?null:$value;
    }
}
