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
        $alert=is_array($input['alert']??null)?$input['alert']:$input;if(!is_array($alert)||array_is_list($alert))throw new \InvalidArgumentException('Active911 returned an invalid alert record.');
        $agency=$alert['agency']??null;$agencyKey=is_array($agency)?($agency['id']??null):$agency;
        $units=$alert['units']??null;if(is_array($units))$units=implode(', ',array_map(static fn($v)=>trim((string)$v),$units));
        $sent=$alert['sent']??($alert['received']??null);$dispatched=null;if($sent){try{$dispatched=(new \DateTimeImmutable((string)$sent))->format('Y-m-d H:i:s');}catch(\Throwable){}}
        $data=['ID'=>$alert['id']??null,'AGENCY'=>$agencyKey,'CALL'=>$alert['description']??null,'PRI'=>$alert['priority']??null,'PLACE'=>$alert['place']??null,'ADDR'=>$alert['address']??null,'CITY'=>$alert['city']??null,'MAP'=>$alert['map_code']??null,'UNIT'=>$units,'INFO'=>$alert['details']??null,'LAT'=>$alert['latitude']??null,'LON'=>$alert['longitude']??null];
        $normalized=$this->normalize($data,[],'active911');
        // Dispatch systems commonly place the paging/workstation group in details as "WS: GROUP".
        // Preserve that explicit label as routing context; do not infer a group from free-form narrative text.
        if (preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i', (string) ($alert['details'] ?? ''), $match)) {
            $normalized['pagegroup']=$this->text($match[1],190);
        }
        $normalized['dispatched_at']=$dispatched;$normalized['lifecycle_state']='new';return $normalized;
    }

    private function normalize(array $data,array $unknown,string $format):array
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
