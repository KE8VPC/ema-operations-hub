<?php
declare(strict_types=1);
namespace Modules\Weather;

/** Read-only county choices used by NWS alert UGC matching. Ohio is bundled; other states use a cached NWS lookup. */
final class NwsAreaCatalog
{
    private const ROOT='https://api.weather.gov';
    public static function areas(string $state):array
    {
        $state=strtoupper(trim($state));if(!preg_match('/^[A-Z]{2}$/D',$state))throw new \InvalidArgumentException('Enter a two-letter state code before loading areas.');
        $bundled=self::bundled($state);if($bundled!==null)return $bundled;
        $cache=ROOT_PATH.'/storage/cache/nws-alert-areas-'.$state.'.json';
        if(is_file($cache)&&filemtime($cache)>time()-86400){$saved=json_decode((string)file_get_contents($cache),true);if(is_array($saved)&&isset($saved['areas'])&&is_array($saved['areas']))return $saved['areas'];}
        $areas=self::normalize($state,self::fetch('county',$state));
        if($areas&&is_dir(dirname($cache))&&is_writable(dirname($cache))){$temporary=$cache.'.'.bin2hex(random_bytes(4)).'.tmp';if(file_put_contents($temporary,json_encode(['saved_at'=>time(),'areas'=>$areas],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE),LOCK_EX)!==false)@rename($temporary,$cache);else @unlink($temporary);}
        return $areas;
    }
    private static function bundled(string $state):?array
    {
        if($state!=='OH')return null;
        $sqlite=self::sqliteBundled($state);if($sqlite!==null)return $sqlite;
        $path=dirname(__DIR__).'/data/nws-county-areas-oh.json';if(!is_file($path))return null;
        $data=json_decode((string)file_get_contents($path),true);if(!is_array($data)||($data['state']??null)!=='OH'||!is_array($data['areas']??null))return null;
        $areas=[];foreach($data['areas'] as $area){if(!is_array($area))continue;$id=strtoupper(trim((string)($area['id']??'')));$name=trim((string)($area['name']??''));if(!preg_match('/^OHC[0-9]{3}$/D',$id)||$name==='')continue;$areas[$id]=['id'=>$id,'name'=>$name,'type'=>'County'];}
        uasort($areas,static fn(array $a,array $b):int=>[$a['name'],$a['id']]<=>[$b['name'],$b['id']]);return $areas?array_values($areas):null;
    }
    /** Optional immutable catalog reader. JSON remains the compatibility fallback on hosts without pdo_sqlite. */
    private static function sqliteBundled(string $state):?array
    {
        $path=dirname(__DIR__).'/data/weather-resources.sqlite';
        if(!is_file($path)||!in_array('sqlite',\PDO::getAvailableDrivers(),true))return null;
        try{
            $pdo=new \PDO('sqlite:file:'.$path.'?mode=ro',null,null,[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION,\PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC]);
            $pdo->exec('PRAGMA query_only=ON');
            $version=$pdo->query("SELECT value FROM catalog_meta WHERE key='catalog_version'")->fetchColumn();
            if($version!=='1')return null;
            $query=$pdo->prepare('SELECT area_id, area_name, area_type FROM nws_alert_areas WHERE state_code = ? ORDER BY area_name, area_id');$query->execute([$state]);$areas=[];
            foreach($query->fetchAll() as $row){$id=strtoupper(trim((string)$row['area_id']));$name=trim((string)$row['area_name']);$type=(string)$row['area_type'];if(!preg_match('/^OHC[0-9]{3}$/D',$id)||$name===''||$type!=='County')continue;$areas[$id]=['id'=>$id,'name'=>$name,'type'=>$type];}
            return $areas?array_values($areas):null;
        }catch(\Throwable){return null;}
    }
    public static function normalize(string $state,array $features):array
    {
        $state=strtoupper(trim($state));if(!preg_match('/^[A-Z]{2}$/D',$state))throw new \InvalidArgumentException('Enter a two-letter state code before loading areas.');$areas=[];
        foreach($features as $feature){if(!is_array($feature))continue;$p=$feature['properties']??[];if(!is_array($p))$p=[];$uri=(string)($feature['id']??'');$id=strtoupper(trim((string)($p['id']??basename(parse_url($uri,PHP_URL_PATH)?:$uri))));$name=trim((string)($p['name']??''));$rawType=strtolower(trim((string)($feature['_opshub_type']??$p['type']??'')));if($rawType!=='county'||!preg_match('/^'.$state.'C[0-9]{3}$/D',$id)||$name==='')continue;$areas[$id]=['id'=>$id,'name'=>$name,'type'=>'County'];}
        uasort($areas,static fn(array $a,array $b):int=>[$a['type'],$a['name'],$a['id']]<=>[$b['type'],$b['name'],$b['id']]);return array_values($areas);
    }
    private static function fetch(string $type,string $state):array
    {
        if(!function_exists('curl_init'))throw new \RuntimeException('The server cURL extension is required to load official NWS areas.');
        $url=self::ROOT.'/zones/'.$type.'?area='.rawurlencode($state).'&limit=500';$all=[];
        for($page=0;$url!==''&&$page<3;$page++){
            if(!str_starts_with($url,self::ROOT.'/zones/'.$type.'?'))throw new \RuntimeException('The NWS area list returned an unapproved page link.');
            $body='';$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_WRITEFUNCTION=>static function($ch,string $chunk)use(&$body):int{if(strlen($body)+strlen($chunk)>2000000)return 0;$body.=$chunk;return strlen($chunk);},CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_TIMEOUT=>8,CURLOPT_HTTPHEADER=>['Accept: application/geo+json','User-Agent: OPSHUB-Weather/1.0 (area selector)']]);$ok=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$contentType=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));curl_close($ch);
            if($ok===false)throw new \RuntimeException('Could not retrieve NWS areas: '.($error?:'network error').'.');if($status!==200)throw new \RuntimeException('The NWS area service returned HTTP '.$status.'.');if(!str_contains($contentType,'json'))throw new \RuntimeException('The NWS area service returned an unexpected format.');
            $data=json_decode($body,true,48,JSON_THROW_ON_ERROR);if(!is_array($data)||!is_array($data['features']??null))throw new \RuntimeException('The NWS area response was incomplete.');foreach($data['features'] as $feature){if(is_array($feature))$feature['_opshub_type']=$type;$all[]=$feature;}$next=(string)($data['pagination']['next']??'');$url=$next;
        }
        if($url!=='')throw new \RuntimeException('The NWS area list exceeded the safe page limit.');return $all;
    }
}
