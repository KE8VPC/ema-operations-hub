<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\HttpException;
use App\Core\Settings;

final class SourceHealth
{
    private const STATUSES=['available','blocked','unavailable','incompatible'];

    public static function allowedDomains():array
    {
        $lines=preg_split('/[\r\n,]+/',strtolower((string)Settings::get('situational_awareness.allowed_domains','')))?:[];
        return array_values(array_unique(array_filter(array_map(static fn(string $v):string=>trim($v),$lines),static fn(string $v):bool=>$v!=='')));
    }

    public static function staleMinutes():int{return min(10080,max(5,(int)Settings::get('situational_awareness.stale_minutes','60')));}

    public static function youtubeVideoId(string $url):?string
    {
        $host=strtolower((string)parse_url($url,PHP_URL_HOST));$path=(string)parse_url($url,PHP_URL_PATH);$id='';
        if(in_array($host,['youtube.com','www.youtube.com','m.youtube.com'],true)){
            if($path==='/watch'){parse_str((string)parse_url($url,PHP_URL_QUERY),$query);$id=(string)($query['v']??'');}
            elseif(preg_match('~^/(?:live|shorts|embed)/([A-Za-z0-9_-]{6,20})~',$path,$match))$id=$match[1];
        }elseif($host==='youtu.be')$id=trim($path,'/');
        elseif($host==='www.youtube-nocookie.com'&&preg_match('~^/embed/([A-Za-z0-9_-]{6,20})~',$path,$match))$id=$match[1];
        return preg_match('/^[A-Za-z0-9_-]{6,20}$/',$id)?$id:null;
    }

    public static function youtubeEmbedUrl(string $url):?string
    {
        $id=self::youtubeVideoId($url);return $id===null?null:'https://www.youtube-nocookie.com/embed/'.$id.'?autoplay=1&mute=1&playsinline=1&rel=0';
    }

    public static function youtubeWatchUrl(string $url):?string
    {
        $id=self::youtubeVideoId($url);return $id===null?null:'https://www.youtube.com/watch?v='.$id;
    }

    public static function assertAllowed(string $url):string
    {
        if(strlen($url)>1000||filter_var($url,FILTER_VALIDATE_URL)===false||strtolower((string)parse_url($url,PHP_URL_SCHEME))!=='https'||preg_match('/[\x00-\x20\x7f\\\\]/',$url))throw new HttpException(422,'Source URLs must be valid HTTPS URLs without spaces, control characters or backslashes.');
        $host=strtolower(rtrim((string)parse_url($url,PHP_URL_HOST),'.'));
        $port=parse_url($url,PHP_URL_PORT);
        if($host===''||$host==='localhost'||!str_contains($host,'.')||!preg_match('/^[a-z0-9.-]+$/',$host)||filter_var($host,FILTER_VALIDATE_IP)!==false||parse_url($url,PHP_URL_USER)!==null||parse_url($url,PHP_URL_PASS)!==null||($port!==null&&(int)$port!==443))throw new HttpException(422,'Source URLs must use an approved public HTTPS hostname on the standard HTTPS port without embedded credentials.');
        if(!self::hostAllowed($host))throw new HttpException(422,'That source hostname is not in the approved-domain list.');
        return $host;
    }

    /** Keep the authority cURL uses identical to the validated DNS pin. */
    public static function requestUrl(string $url):string
    {
        $host=self::assertAllowed($url);$parts=parse_url($url);
        return 'https://'.$host.(isset($parts['port'])?':443':'').($parts['path']??'/').(isset($parts['query'])?'?'.$parts['query']:'');
    }

    public static function hostAllowed(string $host):bool
    {
        $host=strtolower(rtrim($host,'.'));if($host===''||$host==='localhost'||!str_contains($host,'.')||!preg_match('/^[a-z0-9.-]+$/',$host)||filter_var($host,FILTER_VALIDATE_IP)!==false)return false;$allowed=self::allowedDomains();
        return !$allowed||self::hostMatches($host,$allowed);
    }

    public static function check(array $source):array
    {
        if(!function_exists('curl_init'))return self::result('unavailable','PHP cURL is not available on this server.');
        $url=self::requestUrl((string)$source['source_url']);$host=(string)parse_url($url,PHP_URL_HOST);$ips=gethostbynamel($host)?:[];
        if(!$ips)return self::result('unavailable','The source hostname could not be resolved.');
        foreach($ips as $ip)if(!self::publicIp($ip))return self::result('blocked','The hostname resolves to a local, private, or reserved address.');
        $ip=$ips[0];$port=(int)(parse_url($url,PHP_URL_PORT)?:443);
        $ch=curl_init($url);if($ch===false)return self::result('unavailable','The source check could not be initialized.');
        curl_setopt_array($ch,[CURLOPT_NOBODY=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_HEADER=>false,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_PROXY=>'',CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'EMA-Operations-Hub-Source-Check/1.0',CURLOPT_RESOLVE=>[$host.':'.$port.':'.$ip]]);
        curl_exec($ch);$error=trim((string)curl_error($ch));$code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$type=strtolower(trim((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE)));
        if($error!=='')return self::result('unavailable','Connection failed: '.mb_substr($error,0,430),$code,$type);
        if($code>=300&&$code<400)return self::result('blocked','The provider redirected the check. Review the source URL before following redirects.',$code,$type);
        if(in_array($code,[401,403,407,451],true))return self::result('blocked','The provider refused or restricted the server-side check.',$code,$type);
        if($code<200||$code>=400)return self::result('unavailable','The provider returned HTTP '.$code.'.',$code,$type);
        $expected=(string)$source['source_type'];
        if(($expected==='image'&&!str_starts_with($type,'image/'))||($expected==='video'&&!str_starts_with($type,'video/'))||($expected==='rss'&&!str_contains($type,'xml')&&!str_contains($type,'rss')&&!str_contains($type,'atom')))return self::result('incompatible','The returned content type does not match the configured source type.',$code,$type);
        return self::result('available','Source responded successfully.',$code,$type);
    }

    private static function result(string $status,string $message,int $code=0,string $type=''):array
    {
        if(!in_array($status,self::STATUSES,true))$status='unavailable';
        return ['status'=>$status,'message'=>$message,'http_status'=>$code?:null,'content_type'=>$type!==''?mb_substr($type,0,190):null];
    }
    private static function hostMatches(string $host,array $rules):bool
    {
        foreach($rules as $rule){$rule=strtolower(rtrim($rule,'.'));if($rule===$host)return true;if(str_starts_with($rule,'*.')){$suffix=substr($rule,1);if(str_ends_with($host,$suffix)&&$host!==substr($suffix,1))return true;}}
        return false;
    }
    private static function publicIp(string $ip):bool{return filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)!==false;}
}
