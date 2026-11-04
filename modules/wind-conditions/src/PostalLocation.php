<?php
declare(strict_types=1);
namespace Modules\WindConditions;

/** Optional online ZIP centroid lookup; never receives a device location or agency data. */
final class PostalLocation
{
    public static function zip(mixed $value):string
    {
        if(!is_string($value)||!preg_match('/^[0-9]{5}$/D',trim($value)))throw new \App\Core\HttpException(422,'Enter a five-digit U.S. ZIP code.');
        return trim($value);
    }

    public static function places(array $data,string $zip):array
    {
        if(($data['country abbreviation']??null)!=='US'||($data['post code']??null)!==$zip||!is_array($data['places']??null)||!array_is_list($data['places'])||!$data['places']||count($data['places'])>30)throw new \RuntimeException('The ZIP service returned an unsupported location. Existing coordinates were kept.');
        $places=[];
        foreach($data['places'] as $place){
            if(!is_array($place))throw new \RuntimeException('The ZIP service returned an unreadable location.');
            [$latitude,$longitude]=Client::location($place['latitude']??null,$place['longitude']??null);
            $name=$place['place name']??null;$state=$place['state abbreviation']??null;
            if(!is_string($name)||trim($name)===''||strlen($name)>200||preg_match('/[\x00-\x1f\x7f]/',$name)||!is_string($state)||!preg_match('/^[A-Z]{2}$/D',$state))throw new \RuntimeException('The ZIP service returned an unreadable place name.');
            $places[]=['label'=>trim($name).', '.$state.' '.$zip,'latitude'=>$latitude,'longitude'=>$longitude];
        }
        return $places;
    }

    public function lookup(string $zip):array
    {
        $zip=self::zip($zip);$host='api.zippopotam.us';$ips=gethostbynamel($host)?:[];
        if(!$ips)throw new \RuntimeException('ZIP lookup is temporarily unavailable. Use device location or manual coordinates.');
        foreach($ips as $ip)if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('ZIP service address validation failed.');
        $body='';$large=false;$curl=curl_init('https://'.$host.'/us/'.$zip);
        $protocol=defined('CURLOPT_PROTOCOLS_STR')?[constant('CURLOPT_PROTOCOLS_STR')=>'HTTPS']:[CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS];
        curl_setopt_array($curl,[CURLOPT_RESOLVE=>[$host.':443:'.$ips[0]],CURLOPT_PROXY=>'',CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>8,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'OPSHUB Wind ZIP lookup',CURLOPT_HTTPHEADER=>['Accept: application/json'],CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body,&$large):int{if(strlen($body)+strlen($chunk)>131072){$large=true;return 0;}$body.=$chunk;return strlen($chunk);}] + $protocol);
        if(PHP_OS_FAMILY==='Windows'&&defined('CURLSSLOPT_NATIVE_CA'))curl_setopt($curl,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
        try{
            $result=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);
            if($result===false||$large)throw new \RuntimeException('ZIP lookup failed or timed out. Existing coordinates were kept.');
            if($status===404)throw new \RuntimeException('That ZIP code was not found. Use device location or manual coordinates.');
            if($status!==200)throw new \RuntimeException('ZIP lookup is temporarily unavailable. Existing coordinates were kept.');
            try{$data=json_decode($body,true,16,JSON_THROW_ON_ERROR);}catch(\JsonException){throw new \RuntimeException('The ZIP service returned unreadable data.');}
            if(!is_array($data))throw new \RuntimeException('The ZIP service returned unreadable data.');
            return self::places($data,$zip);
        }finally{unset($curl);}
    }
}
