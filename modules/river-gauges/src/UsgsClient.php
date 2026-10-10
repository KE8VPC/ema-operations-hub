<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Config,HttpException,SecretBox,Settings};
final class UsgsClient
{
    public static function stationId(string $raw):string
    {
        $id=strtoupper(trim($raw));if(preg_match('/^\d{8,15}$/',$id))$id='USGS-'.$id;
        if(!preg_match('/^USGS-\d{8,15}$/',$id))throw new HttpException(422,'Enter the USGS station number, including any leading zeros.');return $id;
    }
    public function request(string $collection,array $query):array
    {
        if(!in_array($collection,['monitoring-locations','latest-continuous','continuous','time-series-metadata'],true))throw new \InvalidArgumentException('Unsupported USGS collection.');
        if((int)Settings::get('river_gauges.retry_after','0')>time())throw new HttpException(429,'USGS checks are temporarily paused after a rate-limit response. Please try later.');
        $url='https://api.waterdata.usgs.gov/ogcapi/v1/collections/'.$collection.'/items?'.http_build_query(['f'=>'json','limit'=>$collection==='continuous'?1000:100]+$query);
        $headers=['Accept: application/geo+json, application/json'];$secret=(string)Settings::get('river_gauges.api_key','');if($secret!=='')$headers[]='X-Api-Key: '.SecretBox::decrypt($secret,'usgs-api-key');
        $body='';$tooLarge=false;$retry=600;$curl=curl_init($url);
        $protocolOptions=defined('CURLOPT_PROTOCOLS_STR')?[constant('CURLOPT_PROTOCOLS_STR')=>'HTTPS']:(defined('CURLOPT_PROTOCOLS')&&defined('CURLPROTO_HTTPS')?[constant('CURLOPT_PROTOCOLS')=>constant('CURLPROTO_HTTPS')]:[]);
        curl_setopt_array($curl,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>15,CURLOPT_HTTPHEADER=>$headers,CURLOPT_USERAGENT=>'OPSHUB River Gauges',
            CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body,&$tooLarge):int{if(strlen($body)+strlen($chunk)>2097152){$tooLarge=true;return 0;}$body.=$chunk;return strlen($chunk);},
            CURLOPT_HEADERFUNCTION=>static function($handle,string $line)use(&$retry):int{if(preg_match('/^Retry-After:\s*(\d+)/i',$line,$match))$retry=min(3600,max(60,(int)$match[1]));return strlen($line);}] + $protocolOptions);
        if(PHP_OS_FAMILY==='Windows'&&defined('CURLSSLOPT_NATIVE_CA'))curl_setopt($curl,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
        $ok=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_RESPONSE_CODE);
        if($status===429){Settings::set('river_gauges.retry_after',(string)(time()+$retry),null);throw new HttpException(429,'USGS request limit reached. Checks will retry later.');}
        if($tooLarge||$ok===false||$status!==200)throw new HttpException(422,'USGS could not return readings (HTTP '.$status.'). Saved readings have been retained.');
        try{$json=json_decode($body,true,64,JSON_THROW_ON_ERROR);}catch(\JsonException){throw new HttpException(422,'USGS returned an unreadable response. Saved readings have been retained.');}if(!is_array($json['features']??null))throw new HttpException(422,'USGS returned an unexpected response.');
        if(count($json['features'])>=($collection==='continuous'?1000:100)||array_filter($json['links']??[],static fn($link)=>is_array($link)&&($link['rel']??'')==='next'))throw new HttpException(422,'This request returned too many observations for one bounded check. Choose a shorter history period.');return $json['features'];
    }
    public function discover(string $raw):array
    {
        $id=self::stationId($raw);$station=null;
        foreach($this->request('monitoring-locations',['id'=>$id]) as $feature)if(($feature['properties']['id']??'')===$id)$station=$feature;
        if(!$station)throw new HttpException(422,'USGS station not found. Check the station number.');
        $metadata=$this->request('time-series-metadata',['monitoring_location_id'=>$id]);
        $latest=$this->request('latest-continuous',['monitoring_location_id'=>$id]);
        return ['id'=>$id,'station'=>$station,'measurements'=>self::discoveryRows($id,$metadata,$latest)];
    }
    public static function discoveryRows(string $id,array $metadata,array $latest):array
    {
        $rows=[];$current=[];
        foreach($latest as $feature){$p=$feature['properties']??[];if(($p['monitoring_location_id']??'')!==$id)continue;$series=$p['time_series_id']??null;if(is_string($series))$current[$series]=$p;}
        foreach($metadata as $feature){$p=$feature['properties']??[];if(($p['monitoring_location_id']??'')!==$id)continue;$code=$p['parameter_code']??'';$series=$p['id']??'';if(!is_string($code)||!preg_match('/^\d{5}$/',$code)||!is_string($series))continue;
            $point=$current[$series]??[];$continuous=($p['computation_period_identifier']??'')==='Points';
            $rows[$series]=['code'=>$code,'name'=>(string)($p['parameter_description']??Measurements::label($code)),'unit'=>(string)($p['unit_of_measure']??''),'period'=>(string)($p['computation_period_identifier']??'Unknown'),'supported'=>$continuous&&Measurements::supported($code),'time'=>(string)($point['time']??$p['end']??''),'value'=>is_scalar($point['value']??null)?(string)$point['value']:'','current'=>isset($current[$series])];
        }
        foreach($current as $series=>$p){if(isset($rows[$series]))continue;$code=$p['parameter_code']??'';if(!is_string($code)||!preg_match('/^\d{5}$/',$code))continue;$rows[$series]=['code'=>$code,'name'=>Measurements::label($code),'unit'=>(string)($p['unit_of_measure']??''),'period'=>'Points','supported'=>Measurements::supported($code),'time'=>(string)($p['time']??''),'value'=>is_scalar($p['value']??null)?(string)$p['value']:'','current'=>true];}
        return array_values($rows);
    }
    public static function observation(array $properties):?array
    {
        if(!Measurements::supported((string)($properties['parameter_code']??'')))return null;
        $value=$properties['value']??null;if(!is_scalar($value)||!is_numeric($value)||!is_finite((float)$value))return null;
        if(!is_string($properties['time']??null)||!is_string($properties['time_series_id']??null)||!is_string($properties['unit_of_measure']??null)||!is_string($properties['approval_status']??'')||!is_string($properties['qualifier']??''))return null;$raw=$properties['time'];if(!preg_match('/^\d{4}-\d{2}-\d{2}T.*(?:Z|[+-]\d{2}:\d{2})$/',$raw))return null;
        try{$time=new \DateTimeImmutable($raw);$errors=\DateTimeImmutable::getLastErrors();}catch(\Throwable){return null;}if(($errors&&($errors['warning_count']||$errors['error_count']))||(int)$time->format('Y')<1000||$time->getTimestamp()>time()+300)return null;
        $series=(string)($properties['time_series_id']??'');$unit=(string)($properties['unit_of_measure']??'');if($series===''||strlen($series)>80||$unit===''||strlen($unit)>30||strlen((string)$value)>40)return null;
        $quality=trim((string)($properties['approval_status']??'').' '.(string)($properties['qualifier']??''));
        return ['code'=>$properties['parameter_code'],'series'=>$series,'value'=>(string)$value,'unit'=>$unit,'time'=>$time->setTimezone(new \DateTimeZone((string)Config::get('app.timezone','America/New_York')))->format('Y-m-d H:i:s'),'quality'=>mb_substr($quality,0,190)];
    }
}
