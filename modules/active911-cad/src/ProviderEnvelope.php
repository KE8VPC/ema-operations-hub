<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class ProviderEnvelope
{
    public const VERSION = 'cad-envelope-v1';
    private const SECRET_KEYS = ['authorization','api_key','apikey','access_token','refresh_token','token','password','secret','credential','device_code'];

    public function preview(string $json): array
    {
        if ($json === '' || strlen($json) > 262144) throw new \InvalidArgumentException('Enter a provider response no larger than 256 KiB.');
        try {$input=json_decode($json,true,64,JSON_THROW_ON_ERROR);}catch(\JsonException){throw new \InvalidArgumentException('Enter valid JSON provider data.');}
        if(!is_array($input)||array_is_list($input))throw new \InvalidArgumentException('The provider response must be one JSON object.');
        $redacted=[];$clean=$this->redact($input,$redacted);
        $event=$this->object($clean['event']??$clean);
        $providerId=$this->text($event,'provider_event_id',190,true);
        $lifecycle=strtolower($this->text($event,'lifecycle_state',20,false,'new'));
        if(!in_array($lifecycle,['new','updated','cancelled'],true))throw new \InvalidArgumentException('lifecycle_state must be new, updated, or cancelled.');
        $latitude=$this->number($event,'latitude',-90,90);$longitude=$this->number($event,'longitude',-180,180);
        if(($latitude===null)!==($longitude===null))throw new \InvalidArgumentException('Latitude and longitude must be supplied together.');
        $normalized=[
            'contract_version'=>self::VERSION,'provider_event_id'=>$providerId,'cad_number'=>$this->text($event,'cad_number',190),
            'external_agency_key'=>$this->text($event,'agency',190),'event_type'=>$this->text($event,'call_type',190),
            'priority'=>$this->text($event,'priority',100),'place_name'=>$this->text($event,'place',255),
            'address'=>$this->text($event,'address',255),'city'=>$this->text($event,'city',190),
            'map_reference'=>$this->text($event,'map_reference',190),'unit_text'=>$this->listText($event['units']??null),
            'details'=>$this->text($event,'details',4000),'latitude'=>$latitude,'longitude'=>$longitude,
            'dispatched_at'=>$this->dateTime($event['dispatched_at']??null),'lifecycle_state'=>$lifecycle,'parse_status'=>'parsed'
        ];
        $context=['agency'=>$normalized['external_agency_key'],'pagegroup'=>$this->text($event,'pagegroup',190),'unit'=>$normalized['unit_text'],'cad_code'=>$this->text($event,'cad_code',190)];
        return ['normalized'=>$normalized,'context'=>$context,'redacted_fields'=>array_values(array_unique($redacted)),'sanitized_source'=>$clean];
    }

    private function redact(array $value,array &$paths,string $path=''):array
    {
        $result=[];foreach($value as $key=>$item){$name=strtolower((string)$key);$next=$path===''?(string)$key:$path.'.'.$key;
            if(in_array($name,self::SECRET_KEYS,true)){ $paths[]=$next;continue; }
            $result[$key]=is_array($item)?$this->redact($item,$paths,$next):$item;
        }return $result;
    }
    private function object(mixed $value):array{if(!is_array($value)||array_is_list($value))throw new \InvalidArgumentException('The event field must be a JSON object.');return $value;}
    private function text(array $row,string $key,int $max,bool $required=false,string $default=''):?string{$value=$row[$key]??$default;if($value===null||$value===''){if($required)throw new \InvalidArgumentException($key.' is required.');return null;}$value=trim((string)$value);if($value===''&&$required)throw new \InvalidArgumentException($key.' is required.');if(mb_strlen($value)>$max)throw new \InvalidArgumentException($key.' is too long.');return $value===''?null:$value;}
    private function number(array $row,string $key,float $min,float $max):?float{if(!isset($row[$key])||$row[$key]==='')return null;if(!is_numeric($row[$key]))throw new \InvalidArgumentException($key.' must be numeric.');$value=(float)$row[$key];if($value<$min||$value>$max)throw new \InvalidArgumentException($key.' is outside the permitted range.');return $value;}
    private function listText(mixed $value):?string{if($value===null||$value==='')return null;if(is_array($value))$value=implode(', ',array_map(static fn($v)=>trim((string)$v),array_slice($value,0,100)));$value=trim((string)$value);if(mb_strlen($value)>2000)throw new \InvalidArgumentException('units is too long.');return $value===''?null:$value;}
    private function dateTime(mixed $value):?string{if($value===null||$value==='')return null;try{$date=new \DateTimeImmutable((string)$value);}catch(\Throwable){throw new \InvalidArgumentException('dispatched_at must be a valid date and time.');}return $date->format('Y-m-d H:i:s');}
}
