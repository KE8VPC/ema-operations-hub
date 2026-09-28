<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
final class GisClient
{
    public function get(string $serviceUrl, bool $query, array $parameters):array
    {
        $url=GisCatalog::normalizeServiceUrl($serviceUrl).($query?'/query':'').'?'.http_build_query($parameters,'','&',PHP_QUERY_RFC3986);
        $host='gis.auglaizecounty.org';$ips=gethostbynamel($host)?:[];$ip=null;
        foreach($ips as $candidate){if(!filter_var($candidate,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('County DNS resolved to a nonpublic address.');$ip??=$candidate;}
        if($ip===null)throw new \RuntimeException('County DNS unavailable.');
        $body='';$ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>12,
            CURLOPT_RESOLVE=>[$host.':443:'.$ip],CURLOPT_PROXY=>'',CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_HTTPHEADER=>['Accept: application/json'],CURLOPT_USERAGENT=>'EMA-Operations-Hub/GIS-Snapshot-Preview',
            CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body):int{if(strlen($body)+strlen($chunk)>8*1024*1024)return 0;$body.=$chunk;return strlen($chunk);}]);
        $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
        if($ok===false||$status!==200)throw new \RuntimeException('County GIS request failed or exceeded limits (HTTP '.$status.').');
        $data=json_decode($body,true,64,JSON_THROW_ON_ERROR);
        if(!is_array($data)||isset($data['error']))throw new \RuntimeException('County GIS returned an error response.');
        return $data;
    }
}
