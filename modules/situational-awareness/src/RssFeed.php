<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;

final class RssFeed
{
    private const MAX_BYTES=1048576;

    public static function tile(array $tile):array
    {
        $source=null;
        foreach($tile['sources']??[] as $candidate)if(($candidate['source_type']??'')==='rss'&&!empty($candidate['is_enabled'])){$source=$candidate;break;}
        if(!$source)return ['state'=>'unconfigured','message'=>'Add an active RSS source to this tile.','items'=>[],'source'=>null];
        try{return ['state'=>'available','message'=>'Feed updated.','items'=>self::fetch($source,5),'source'=>['label'=>(string)($source['label']?:$source['source_host']),'url'=>(string)$source['source_url']]];}
        catch(\Throwable $e){error_log('Situational RSS: '.$e->getMessage());return ['state'=>'unavailable','message'=>'The RSS feed could not be refreshed.','items'=>[],'source'=>['label'=>(string)($source['label']?:$source['source_host']),'url'=>(string)$source['source_url']]];}
    }

    private static function fetch(array $source,int $limit):array
    {
        if(!function_exists('curl_init')||!function_exists('simplexml_load_string'))throw new \RuntimeException('RSS dependencies are unavailable.');
        $url=SourceHealth::requestUrl((string)$source['source_url']);$host=(string)parse_url($url,PHP_URL_HOST);$ips=gethostbynamel($host)?:[];
        if(!$ips)throw new \RuntimeException('RSS hostname did not resolve.');
        foreach($ips as $ip)if(!self::publicIp($ip))throw new \RuntimeException('RSS hostname resolved to a prohibited address.');
        $body='';$port=(int)(parse_url($url,PHP_URL_PORT)?:443);$ch=curl_init($url);if($ch===false)throw new \RuntimeException('RSS request initialization failed.');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>false,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_PROXY=>'',CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>12,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'EMA-Operations-Hub-RSS/1.0',CURLOPT_HTTPHEADER=>['Accept: application/rss+xml, application/atom+xml, application/xml, text/xml'],CURLOPT_RESOLVE=>[$host.':'.$port.':'.$ips[0]],CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body):int{if(strlen($body)+strlen($chunk)>self::MAX_BYTES)return 0;$body.=$chunk;return strlen($chunk);}]);
        $ok=curl_exec($ch);$error=trim((string)curl_error($ch));$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);
        if($ok===false)throw new \RuntimeException($error!==''?$error:'RSS response exceeded the size limit.');
        if($status<200||$status>=300)throw new \RuntimeException('RSS provider returned HTTP '.$status.'.');
        $previous=libxml_use_internal_errors(true);$xml=simplexml_load_string($body,\SimpleXMLElement::class,LIBXML_NONET|LIBXML_NOCDATA);libxml_clear_errors();libxml_use_internal_errors($previous);
        if(!$xml)throw new \RuntimeException('RSS response was not valid XML.');
        $nodes=[];
        if(isset($xml->channel->item))$nodes=$xml->channel->item;
        elseif(isset($xml->entry))$nodes=$xml->entry;
        $items=[];
        foreach($nodes as $node){$title=self::clean((string)$node->title,240);if($title==='')continue;$link=trim((string)$node->link);if($link===''&&isset($node->link['href']))$link=trim((string)$node->link['href']);if(!self::safeArticleUrl($link))continue;$summary=self::clean((string)($node->description??$node->summary??''),360);$published=self::date((string)($node->pubDate??$node->published??$node->updated??''));$items[]=['title'=>$title,'url'=>$link,'summary'=>$summary,'published'=>$published];if(count($items)>=$limit)break;}
        return $items;
    }

    private static function clean(string $value,int $max):string{$value=html_entity_decode(strip_tags($value),ENT_QUOTES|ENT_HTML5,'UTF-8');$value=preg_replace('/\s+/u',' ',trim($value))??'';return mb_substr($value,0,$max);}
    private static function safeArticleUrl(string $url):bool{return strlen($url)<=1500&&filter_var($url,FILTER_VALIDATE_URL)!==false&&strtolower((string)parse_url($url,PHP_URL_SCHEME))==='https'&&parse_url($url,PHP_URL_USER)===null&&parse_url($url,PHP_URL_PASS)===null;}
    private static function date(string $value):?string{if(trim($value)==='')return null;$time=strtotime($value);return $time===false?null:date('Y-m-d H:i:s',$time);}
    private static function publicIp(string $ip):bool{return filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE)!==false;}
}
