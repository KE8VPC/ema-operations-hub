<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts;

use App\Core\Database;
use App\Core\Settings;

final class NwsAlertImporter
{
    private const API_ROOT='https://api.weather.gov';

    public function poll():array
    {
        if(!\App\Core\AgencyModules::anyAgency('weather-alerts'))return ['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'expired'=>0,'errors'=>0,'message'=>'Weather checks skipped: all agencies opted out.'];
        if(Settings::get('weather_alerts.enabled','0')!=='1')return ['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'expired'=>0,'errors'=>0,'message'=>'Weather alert polling is disabled.'];
        $email=trim((string)Settings::get('weather_alerts.contact_email',''));
        if(filter_var($email,FILTER_VALIDATE_EMAIL)===false)throw new \RuntimeException('Configure a valid administrative contact email for the shared NWS service.');
        $regions=\App\Core\WeatherPreferences::ready()?\App\Core\WeatherPreferences::alertRegions():[(string)Settings::get('weather_alerts.area_code','')=>$this->ugcCodes((string)Settings::get('weather_alerts.ugc_codes',''))];
        if(!$regions)return ['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'expired'=>0,'errors'=>0,'message'=>'No agencies have automatic alert monitoring configured.'];
        $keys=array_keys($regions);$offset=(int)Settings::get('weather.nws.region_cursor','0')%count($keys);$ordered=array_merge(array_slice($keys,$offset),array_slice($keys,0,$offset));$areas=array_slice($ordered,0,1);$features=[];
        foreach($areas as $area){if(!preg_match('/^[A-Z]{2}$/D',$area))throw new \RuntimeException('Configure valid agency state codes.');foreach($this->fetchAll(self::API_ROOT.'/alerts/active?area='.rawurlencode($area),$email) as $feature)$features[]=$feature;}
        $result=['scanned'=>count($features),'imported'=>0,'updated'=>0,'unchanged'=>0,'expired'=>0,'errors'=>0,'message'=>'NWS alert poll completed.'];
        $seen=[];
        foreach($features as $feature){
            try{
                if(!is_array($feature)||!is_array($feature['properties']??null))continue;
                $properties=$feature['properties'];$codes=$this->featureUgc($properties);
                $matched=false;foreach($areas as $area){$wanted=$regions[$area];if(array_filter($codes,static fn(string $code):bool=>str_starts_with($code,$area))&&(!$wanted||array_intersect($wanted,$codes))){$matched=true;break;}}if(!$matched)continue;
                $id=trim((string)($feature['id']??$properties['id']??''));if($id===''||strlen($id)>500)continue;
                $seen[]=$id;$state=$this->store($id,$properties,$codes,$feature);$result[$state]++;
            }catch(\Throwable){$result['errors']++;}
        }
        $result['expired']=$this->expireMissing($seen,$areas);Settings::set('weather.nws.region_cursor',(string)(($offset+count($areas))%count($keys)),null);
        Settings::set('weather_alerts.last_status',$result['errors']?'completed_with_errors':'success',null);
        Settings::set('weather_alerts.last_message',sprintf('Scanned %d; imported %d; updated %d; unchanged %d; expired %d; errors %d.',$result['scanned'],$result['imported'],$result['updated'],$result['unchanged'],$result['expired'],$result['errors']),null);
        Settings::set('weather_alerts.last_checked_at',date('Y-m-d H:i:s'),null);
        if(!$result['errors'])Settings::set('weather_alerts.last_success_at',date('Y-m-d H:i:s'),null);
        return $result;
    }

    private function fetchAll(string $url,string $email):array
    {
        $all=[];$deadline=microtime(true)+24;
        for($page=0;$page<5&&$url!=='';$page++){
            if(!str_starts_with($url,self::API_ROOT.'/'))throw new \RuntimeException('NWS pagination returned an unapproved URL.');
            $remaining=(int)floor($deadline-microtime(true));if($remaining<1)throw new \RuntimeException('NWS check reached its time limit; saved alerts retained.');$ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to initialize the NWS request.');
            $body='';curl_setopt_array($ch,[CURLOPT_WRITEFUNCTION=>static function($ch,string $chunk)use(&$body):int{if(strlen($body)+strlen($chunk)>4194304)return 0;$body.=$chunk;return strlen($chunk);},CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>min(6,$remaining),CURLOPT_HTTPHEADER=>['Accept: application/geo+json','User-Agent: OPSHUB-Weather/1.0 ('.$email.')']]);
            $success=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$type=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));
            if($success===false)throw new \RuntimeException('NWS request failed: '.($error?:'unknown network error'));
            if($status!==200)throw new \RuntimeException('NWS returned HTTP '.$status.'.');
            if(!str_contains($type,'json'))throw new \RuntimeException('NWS returned an unexpected content type.');
            $data=json_decode($body,true,64,JSON_THROW_ON_ERROR);if(!is_array($data)||!is_array($data['features']??null))throw new \RuntimeException('NWS returned an unexpected response structure.');
            $all=array_merge($all,$data['features']);$next=(string)($data['pagination']['next']??'');
            $url=$next!==''?$next:'';
        }
        if($url!=='')throw new \RuntimeException('NWS pagination exceeded the bounded check; saved alerts retained.');return $all;
    }

    private function store(string $providerId,array $p,array $codes,array $feature):string
    {
        $payload=json_encode($feature,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);$hash=hash('sha256',$payload);$pdo=Database::connection();
        $find=$pdo->prepare("SELECT id,payload_hash FROM weather_alerts WHERE provider='nws' AND provider_alert_id=?");$find->execute([$providerId]);$existing=$find->fetch();
        $values=[
            $this->text($p['event']??'Weather Alert',190)??'Weather Alert',$this->text($p['headline']??null,1000),$this->text($p['areaDesc']??null,65535),$this->choice($p['severity']??null),$this->choice($p['certainty']??null),$this->choice($p['urgency']??null),$this->choice($p['status']??null),$this->choice($p['messageType']??null),
            $this->date($p['effective']??null),$this->date($p['onset']??null),$this->date($p['expires']??null),$this->date($p['ends']??null),$this->text($p['description']??null,16777215),$this->text($p['instruction']??null,16777215),$this->choice($p['response']??null),implode(',',$codes),$this->geometry($feature['geometry']??null),str_starts_with($providerId,self::API_ROOT.'/alerts/')?$providerId:self::API_ROOT.'/alerts',$hash
        ];
        if(!$existing){
            $sql='INSERT INTO weather_alerts(provider,provider_alert_id,event_name,headline,area_description,severity,certainty,urgency,provider_status,message_type,effective_at,onset_at,expires_at,ends_at,description,instruction,response_code,ugc_codes,geometry_json,source_url,payload_hash,first_seen_at,last_seen_at,is_active,updated_at) VALUES(\'nws\',?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW(),1,NOW())';
            $pdo->prepare($sql)->execute(array_merge([$providerId],$values));$alertId=(int)$pdo->lastInsertId();$state='imported';
        }elseif(hash_equals((string)$existing['payload_hash'],$hash)){
            $pdo->prepare('UPDATE weather_alerts SET geometry_json=?,last_seen_at=NOW(),is_active=1,updated_at=NOW() WHERE id=?')->execute([$values[16],(int)$existing['id']]);return 'unchanged';
        }else{
            $sql='UPDATE weather_alerts SET event_name=?,headline=?,area_description=?,severity=?,certainty=?,urgency=?,provider_status=?,message_type=?,effective_at=?,onset_at=?,expires_at=?,ends_at=?,description=?,instruction=?,response_code=?,ugc_codes=?,geometry_json=?,source_url=?,payload_hash=?,last_seen_at=NOW(),is_active=1,updated_at=NOW() WHERE id=?';
            $pdo->prepare($sql)->execute(array_merge($values,[(int)$existing['id']]));$alertId=(int)$existing['id'];$state='updated';
        }
        $pdo->prepare('INSERT IGNORE INTO weather_alert_revisions(weather_alert_id,payload_hash,payload_json,observed_at) VALUES(?,?,?,NOW())')->execute([$alertId,$hash,$payload]);return $state;
    }

    private function expireMissing(array $seen,array $areas=[]):int
    {
        $pdo=Database::connection();
        $scope=$areas?' AND ('.implode(' OR ',array_map(static fn($a)=>'ugc_codes LIKE '.$pdo->quote('%"'.$a.'%'),$areas)).')':'';
        if(!$seen){$s=$pdo->prepare("UPDATE weather_alerts SET is_active=0,updated_at=NOW() WHERE provider='nws' AND is_active=1 AND last_seen_at<DATE_SUB(NOW(),INTERVAL 10 MINUTE)".$scope);$s->execute();return $s->rowCount();}
        $marks=implode(',',array_fill(0,count($seen),'?'));$s=$pdo->prepare("UPDATE weather_alerts SET is_active=0,updated_at=NOW() WHERE provider='nws' AND is_active=1 AND provider_alert_id NOT IN ($marks) AND last_seen_at<DATE_SUB(NOW(),INTERVAL 10 MINUTE)".$scope);$s->execute($seen);return $s->rowCount();
    }
    private function ugcCodes(string $raw):array{$parts=preg_split('/[\s,]+/',strtoupper(trim($raw)))?:[];return array_values(array_unique(array_filter($parts,fn($v)=>preg_match('/^[A-Z]{3}\d{3}$/',$v))));}
    private function featureUgc(array $p):array{$ugc=$p['geocode']['UGC']??[];if(!is_array($ugc))return [];return array_values(array_unique(array_filter(array_map(fn($v)=>strtoupper(trim((string)$v)),$ugc),fn($v)=>preg_match('/^[A-Z]{3}\d{3}$/',$v))));}
    private function text(mixed $value,int $max):?string{$v=trim((string)$value);if($v==='')return null;return mb_substr($v,0,$max);}
    private function choice(mixed $value):?string{return $this->text($value,50);}
    private function date(mixed $value):?string{if(!$value)return null;try{return (new \DateTimeImmutable((string)$value))->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s');}catch(\Throwable){return null;}}
    private function geometry(mixed $geometry):?string
    {
        if(!is_array($geometry)||!in_array($geometry['type']??null,['Polygon','MultiPolygon'],true)||!is_array($geometry['coordinates']??null))return null;
        $points=0;$walk=function(mixed $coordinates,int $depth)use(&$walk,&$points):void{
            if($depth>8||!is_array($coordinates)||$coordinates===[])throw new \InvalidArgumentException('Invalid NWS alert geometry.');
            if(is_numeric($coordinates[0]??null)){
                if(count($coordinates)<2||!is_numeric($coordinates[1]))throw new \InvalidArgumentException('Invalid NWS alert position.');
                $longitude=(float)$coordinates[0];$latitude=(float)$coordinates[1];
                if(!is_finite($longitude)||!is_finite($latitude)||$longitude< -180||$longitude>180||$latitude< -90||$latitude>90)throw new \InvalidArgumentException('NWS alert position is outside the permitted range.');
                if(++$points>100000)throw new \InvalidArgumentException('NWS alert geometry is too large.');return;
            }
            foreach($coordinates as $child)$walk($child,$depth+1);
        };
        try{$walk($geometry['coordinates'],0);return json_encode(['type'=>$geometry['type'],'coordinates'=>$geometry['coordinates']],JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);}catch(\Throwable){return null;}
    }
}
