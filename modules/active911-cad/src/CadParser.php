<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class CadParser
{
    private const FIELDS=['CALL','PLACE','ADDR','CITY','ID','PRI','DATE','TIME','MAP','UNIT','INFO','AGENCY','LAT','LON','LONG','STATUS'];

    public function parse(string $payload,string $format='auto'):array
    {
        $payload=trim(str_replace("\0",'',$payload));
        if($payload===''||strlen($payload)>262144)throw new \InvalidArgumentException('Enter a payload between 1 and 262,144 bytes.');
        if(!in_array($format,['auto','cadpage','standard_a','active911'],true))throw new \InvalidArgumentException('Unsupported fixture format.');
        if($format==='active911')return $this->active911($payload);
        if($format==='standard_a'||($format==='auto'&&!preg_match('/\b(?:CALL|ADDR|CITY|ID|PRI|INFO)\s*:/i',$payload)))return $this->standardA($payload);
        return $this->cadpage($payload);
    }

    private function standardA(string $payload):array
    {
        $parts=array_map('trim',explode(';',$payload,4));
        if(count($parts)<3)throw new \InvalidArgumentException('StandardA requires NATURE;ADDRESS;CITY and may include DETAILS.');
        return $this->normalize(['CALL'=>$parts[0],'ADDR'=>$parts[1],'CITY'=>$parts[2],'INFO'=>$parts[3]??''],[],'standard_a');
    }

    private function cadpage(string $payload):array
    {
        $pattern='/\b('.implode('|',self::FIELDS).')\s*:\s*/i';
        if(!preg_match_all($pattern,$payload,$matches,PREG_OFFSET_CAPTURE))throw new \InvalidArgumentException('No documented Cadpage fields were found.');
        $data=[];$unknown=[];$count=count($matches[0]);
        for($i=0;$i<$count;$i++){
            $key=strtoupper($matches[1][$i][0]);$start=$matches[0][$i][1]+strlen($matches[0][$i][0]);$end=$i+1<$count?$matches[0][$i+1][1]:strlen($payload);
            $value=trim(substr($payload,$start,$end-$start)," \t\r\n;|");
            if(isset($data[$key])&&$value!=='')$data[$key].="\n".$value;else$data[$key]=$value;
        }
        return $this->normalize($data,$unknown,'cadpage');
    }

    private function active911(string $payload):array
    {
        try{$input=json_decode($payload,true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new \InvalidArgumentException('Active911 returned invalid JSON.');}
        // The importer hands this parser a normalized provider envelope inside event.
        // Keep this explicit path so its fields do not get mistaken for raw API fields.
        if(is_array($input['event']??null) && !array_is_list($input['event']) && array_key_exists('provider_event_id',$input['event'])){
            $event=$input['event'];$details=(string)($event['details']??'');$call=$event['call_type']??$this->callTypeFromDetails($details);
            $data=['ID'=>$event['provider_event_id']??null,'AGENCY'=>$event['agency']??null,'CALL'=>$call,'PRI'=>$event['priority']??null,'PLACE'=>$event['place']??null,'ADDR'=>$event['address']??null,'CITY'=>$event['city']??null,'MAP'=>$event['map_reference']??null,'UNIT'=>$event['units']??null,'INFO'=>$details,'LAT'=>$event['latitude']??null,'LON'=>$event['longitude']??null];
            $normalized=$this->normalize($data,[],'active911');$normalized['dispatched_at']=$this->dispatchDateTime($event['dispatched_at']??null,$details);$normalized['lifecycle_state']=(string)($event['lifecycle_state']??'new');
            if(preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i',$details,$match))$normalized['pagegroup']=$this->text($match[1],190);
            return $normalized;
        }
        $alert=is_array($input['alert']??null)?$input['alert']:$input;if(!is_array($alert)||array_is_list($alert))throw new \InvalidArgumentException('Active911 returned an invalid alert record.');
        $agency=$alert['agency']??null;$agencyKey=is_array($agency)?($agency['id']??null):$agency;$units=$alert['units']??null;if(is_array($units))$units=implode(', ',array_map(static fn($v)=>trim((string)$v),$units));$details=(string)($alert['details']??'');
        $data=['ID'=>$alert['id']??null,'AGENCY'=>$agencyKey,'CALL'=>$alert['description']??$this->callTypeFromDetails($details),'PRI'=>$alert['priority']??null,'PLACE'=>$alert['place']??null,'ADDR'=>$alert['address']??null,'CITY'=>$alert['city']??null,'MAP'=>$alert['map_code']??null,'UNIT'=>$units,'INFO'=>$details,'LAT'=>$alert['latitude']??null,'LON'=>$alert['longitude']??null];
        $normalized=$this->normalize($data,[],'active911');if(preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i',$details,$match))$normalized['pagegroup']=$this->text($match[1],190);$normalized['dispatched_at']=$this->dispatchDateTime($alert['sent']??($alert['received']??null),$details);$normalized['lifecycle_state']='new';return $normalized;
    }
    private function callTypeFromDetails(string $details):?string
    {
        if(preg_match('/(?:^|[\r\n])\s*(Fire|EMS|Medical|Rescue|Police|Law|Traffic|Hazmat)\s*(?:[\r\n]|$)/i',$details,$match))return ucfirst(strtolower($match[1]));
        return null;
    }
    private function dispatchDateTime(mixed $value,string $details):?string
    {
        if($value!==null&&$value!==''){try{return (new \DateTimeImmutable((string)$value))->format('Y-m-d H:i:s');}catch(\Throwable){}}
        if(!preg_match('/\bDispatched:\s*([0-2]?\d:\d{2}:\d{2})\b/i',$details,$match))return null;
        $zone=new \DateTimeZone((string)\App\Core\Config::get('app.timezone','America/New_York'));$now=new \DateTimeImmutable('now',$zone);$at=new \DateTimeImmutable($now->format('Y-m-d').' '.$match[1],$zone);
        // The feed is a rolling alert list. A time later than the current clock belongs to the prior day.
        if($at>$now->modify('+5 minutes'))$at=$at->modify('-1 day');return $at->format('Y-m-d H:i:s');
    }    private function normalize(array $data,array $unknown,string $format):array
    {
        $date=trim((string)($data['DATE']??''));$time=trim((string)($data['TIME']??''));$dispatched=null;
        if($date!==''||$time!==''){$stamp=strtotime(trim($date.' '.$time));if($stamp!==false)$dispatched=date('Y-m-d H:i:s',$stamp);}
        $status=strtolower(trim((string)($data['STATUS']??'')));$lifecycle=str_contains($status,'cancel')?'cancelled':(str_contains($status,'update')?'updated':'new');
        $normalized=[
            'format'=>$format,'provider_event_id'=>$this->text($data['ID']??null,190),'cad_number'=>$this->text($data['ID']??null,190),
            'external_agency_key'=>$this->text($data['AGENCY']??null,190),'event_type'=>$this->text($data['CALL']??null,190),'priority'=>$this->text($data['PRI']??null,100),
            'place_name'=>$this->text($data['PLACE']??null,255),'address'=>$this->text($data['ADDR']??null,500),'city'=>$this->text($data['CITY']??null,190),
            'map_reference'=>$this->text($data['MAP']??null,190),'unit_text'=>$this->text($data['UNIT']??null,10000),'details'=>$this->text($data['INFO']??null,65535),
            'latitude'=>$this->coordinate($data['LAT']??null,-90,90),'longitude'=>$this->coordinate($data['LON']??($data['LONG']??null),-180,180),
            'dispatched_at'=>$dispatched,'lifecycle_state'=>$lifecycle,'unknown_fields'=>$unknown,
        ];
        $required=array_filter([$normalized['event_type'],$normalized['address'],$normalized['city']],fn($v)=>$v!==null&&$v!=='');
        $normalized['parse_status']=count($required)>=3?'parsed':(count($required)>=1?'partial':'invalid');
        return $normalized;
    }

    private function text(mixed $value,int $limit):?string{$value=trim((string)$value);return $value===''?null:mb_substr($value,0,$limit);}
    private function coordinate(mixed $value,float $min,float $max):?string{$value=trim((string)$value);if($value===''||!is_numeric($value)||(float)$value<$min||(float)$value>$max)return null;return number_format((float)$value,7,'.','');}
}
