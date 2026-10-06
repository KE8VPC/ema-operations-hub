<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
final class GisClient
{
    public function get(string $serviceUrl, bool $query, array $parameters):array
    {
        return $this->request(GisCatalog::normalizeServiceUrl($serviceUrl).($query?'/query':''),$parameters);
    }
    public function discover(string $url):array{return $this->request(GisCatalog::normalizeDiscoveryUrl($url),['f'=>'json']);}
    private function request(string $endpoint,array $parameters):array
    {
        $url=$endpoint.'?'.http_build_query($parameters,'','&',PHP_QUERY_RFC3986);
        $host=(string)parse_url($endpoint,PHP_URL_HOST);$ips=gethostbynamel($host)?:[];$ip=null;
        foreach($ips as $candidate){if(!filter_var($candidate,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('GIS DNS resolved to a nonpublic address.');$ip??=$candidate;}
        if($ip===null)throw new \RuntimeException('GIS DNS unavailable.');
        if(!function_exists('curl_init'))throw new \RuntimeException('PHP cURL is required for GIS requests.');$body='';$tooLarge=false;$ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>20,
            CURLOPT_RESOLVE=>[$host.':443:'.$ip],CURLOPT_PROXY=>'',CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
            CURLOPT_HTTPHEADER=>['Accept: application/json'],CURLOPT_USERAGENT=>'EMA-Operations-Hub/GIS-Snapshot-Preview',
            CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body,&$tooLarge):int{if(strlen($body)+strlen($chunk)>8*1024*1024){$tooLarge=true;return 0;}$body.=$chunk;return strlen($chunk);}]);
        $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$number=curl_errno($ch);$error=curl_error($ch);
        if($tooLarge)throw new \RuntimeException('GIS response exceeded the 8 MiB request limit. The layer needs a smaller feature batch.',413);
        if($number===CURLE_OPERATION_TIMEDOUT)throw new \RuntimeException('GIS provider response timed out after 20 seconds. The layer may need a smaller feature batch.',408);
        if($ok===false||$status!==200)throw new \RuntimeException('GIS provider request failed (HTTP '.$status.'). '.substr($error,0,300));
        $data=json_decode($body,true,64,JSON_THROW_ON_ERROR);
        if(!is_array($data)||isset($data['error']))throw new \RuntimeException('GIS provider returned an error response.');
        return $data;
    }
}
