<?php
declare(strict_types=1);
namespace App\Updates;

/** The publisher key comes only from local configuration, never from a feed or ZIP. */
final class Trust
{
    public const MAX_PACKAGE=110*1024*1024;
    public static function json(string $raw):array
    {
        $value=json_decode($raw,true,32,JSON_THROW_ON_ERROR);
        if(!is_array($value)||json_encode($value,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)!==$raw)throw new \RuntimeException('Noncanonical update metadata.');
        return $value;
    }
    public static function signed(string $payload,string $signature,string $key):array
    {
        if(strlen($key)!==32||strlen($signature)!==64||!sodium_crypto_sign_verify_detached($signature,$payload,$key))throw new \RuntimeException('Update signature verification failed.');
        return self::json($payload);
    }
    public static function feed(string $raw,string $key,int $floor,int $now):array
    {
        if(strlen($raw)>1048576)throw new \RuntimeException('Update feed is too large.');
        $envelope=self::json($raw);
        $payload=base64_decode((string)($envelope['payload']??''),true);$signature=base64_decode((string)($envelope['signature']??''),true);
        if($payload===false||$signature===false)throw new \RuntimeException('Invalid update envelope.');
        return self::offer(self::signed($payload,$signature,$key),$floor,$now);
    }
    public static function offer(array $feed,int $floor,int $now):array
    {
        foreach(['build','base_build','expires','sequence','package_bytes'] as $field)if(!is_int($feed[$field]??null)||$feed[$field]<1)throw new \RuntimeException('Invalid release number.');
        if($feed['expires']<$now)throw new \RuntimeException('The signed release feed has expired. The release publisher must renew it; checking again cannot renew its signature.');
        if(($feed['format']??'')!=='opshub-feed-v1'||$feed['sequence']<$floor||$feed['expires']>$now+1209600||$feed['build']<=$feed['base_build']||$feed['package_bytes']>self::MAX_PACKAGE)throw new \RuntimeException('Replayed or incompatible update feed.');
        foreach(['package_sha256','manifest_sha256'] as $field)if(!is_string($feed[$field]??null)||!preg_match('/^[a-f0-9]{64}$/D',$feed[$field]))throw new \RuntimeException('Invalid release digest.');
        if(!is_string($feed['version']??null)||!preg_match('/^\d+\.\d+\.\d+$/D',$feed['version']))throw new \RuntimeException('Invalid release version.');
        if(!is_string($feed['notes']??'')||strlen($feed['notes']??'')>10000)throw new \RuntimeException('Invalid release notes.');
        self::url((string)($feed['package_url']??''));return $feed;
    }
    public static function url(string $url):array
    {
        $p=parse_url($url);$host=strtolower($p['host']??'');
        if(strlen($url)>2048||!filter_var($url,FILTER_VALIDATE_URL)||($p['scheme']??'')!=='https'||isset($p['user'],$p['pass'])||isset($p['user'])||isset($p['pass'])||isset($p['fragment'])||isset($p['query'])||isset($p['port'])&&$p['port']!==443||preg_match('/[\s\\\\]/',$url)||!filter_var($host,FILTER_VALIDATE_DOMAIN,FILTER_FLAG_HOSTNAME)||!str_contains($host,'.')||filter_var($host,FILTER_VALIDATE_IP))throw new \RuntimeException('Use a public HTTPS update URL without credentials, query or fragment.');
        return $p;
    }
    /** Pin a verified public DNS answer; never follow redirects or use a proxy. */
    public static function download(string $url,string $path,int $limit,string $allowedHost):void
    {
        $p=self::url($url);if(strtolower($p['host'])!==strtolower($allowedHost))throw new \RuntimeException('Update package must use the configured release host.');
        self::transfer($url,$p['host'],$path,$limit,false);
    }

    /** Only GitHub Release downloads may make one cross-host hop. */
    public static function downloadGitHub(string $url,string $path,int $limit,string $repository):void
    {
        GitHubReleases::requireAsset($url,$repository);
        $redirect=self::transfer($url,'github.com',$path,$limit,true);
        if($redirect!==null){
            $host=GitHubReleases::redirectHost($redirect);
            self::transfer($redirect,$host,$path,$limit,false);
        }
    }

    private static function transfer(string $url,string $host,string $path,int $limit,bool $redirectAllowed):?string
    {
        $answers=dns_get_record($host,DNS_A|DNS_AAAA);$addresses=[];
        foreach($answers?:[] as $answer){$ip=$answer['ip']??$answer['ipv6']??null;if($ip!==null){if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('Release host resolves to a nonpublic address.');$addresses[]=$ip;}}
        if(!$addresses)throw new \RuntimeException('Release host has no public address.');
        $ip=$addresses[0];$target=str_contains($ip,':')?'['.$ip.']':$ip;$file=fopen($path,'xb');if(!$file)throw new \RuntimeException('Download target exists or is unavailable.');chmod($path,0600);$bytes=0;$ok=false;$curl=curl_init($url);
        try{curl_setopt_array($curl,[CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_PROXY=>'',CURLOPT_RESOLVE=>[$host.':443:'.$target],CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>120,CURLOPT_USERAGENT=>'OPSHUB-Updater/1',CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use($file,$limit,&$bytes):int{$bytes+=strlen($chunk);return $bytes>$limit?0:(fwrite($file,$chunk)?:0);}]);
            if(curl_exec($curl)===false)throw new \RuntimeException('Release download failed or exceeded its limit.');
            $status=curl_getinfo($curl,CURLINFO_RESPONSE_CODE);
            if($redirectAllowed&&$status===302)return (string)curl_getinfo($curl,CURLINFO_REDIRECT_URL);
            if($status!==200)throw new \RuntimeException(self::downloadError($url,$status));
            $ok=true;return null;
        }finally{fclose($file);if(!$ok&&is_file($path))unlink($path);}
    }

    public static function downloadError(string $url,int $status):string
    {
        $path=(string)parse_url($url,PHP_URL_PATH);
        if($status===404&&parse_url($url,PHP_URL_HOST)==='github.com'
            &&preg_match('#/releases/download/(stable|preview)/(latest|from-[0-9]+)\.json$#D',$path,$match)){
            $channel=ucfirst($match[1]);
            return $match[2]==='latest'
                ? 'No release feed is published for GitHub · '.$channel.'. Check the selected release source or contact the publisher. Your source has not been changed.'
                : 'GitHub · '.$channel.' has no compatible upgrade path for this installed build. Contact the publisher for a signed bridge update.';
        }
        if($status===404&&str_ends_with($path,'.zip'))return 'The release ZIP is unavailable (HTTP 404). Contact the publisher to restore the signed package.';
        return 'Release download failed (HTTP '.$status.').';
    }
}
