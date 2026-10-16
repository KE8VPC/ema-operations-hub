<?php
declare(strict_types=1);
namespace App\Core {final class Settings {public static string $domains='';public static function get(string $key,mixed $default=null):mixed{return $key==='situational_awareness.allowed_domains'?self::$domains:$default;}}}
namespace Modules\SituationalAwareness {
 final class SourceTransportFixture {public static string $url='';public static array $options=[];public static array $ips=['93.184.216.34'];public static int $requests=0;}
 function gethostbynamel(string $host):array{return SourceTransportFixture::$ips;}
 function curl_init(string $url):object{SourceTransportFixture::$url=$url;return new \stdClass();}
 function curl_setopt_array(object $handle,array $options):bool{SourceTransportFixture::$options=$options;return true;}
 function curl_exec(object $handle):bool{SourceTransportFixture::$requests++;if(isset(SourceTransportFixture::$options[CURLOPT_WRITEFUNCTION]))(SourceTransportFixture::$options[CURLOPT_WRITEFUNCTION])($handle,'<rss><channel><item><title>Fixture item</title><link>https://public.example/article</link></item></channel></rss>');return true;}
 function curl_error(object $handle):string{return '';}
 function curl_getinfo(object $handle,int $option):mixed{return $option===CURLINFO_CONTENT_TYPE?'application/rss+xml':200;}
}
namespace {
require dirname(__DIR__,2).'/app/Core/HttpException.php';require dirname(__DIR__,2).'/modules/situational-awareness/src/SourceHealth.php';
use Modules\SituationalAwareness\SourceHealth;use App\Core\{HttpException,Settings};
$checks=0;function check(bool $ok,string $label):void{global $checks;if(!$ok)throw new RuntimeException($label);$checks++;}
foreach(['http://public.example/feed','ftp://public.example/feed','file://public.example/feed','gopher://public.example:443/feed','//public.example/feed','https://user:secret@public.example/feed','https://127.0.0.1/feed','https://[::1]/feed','https://public.example:8443/feed',"https://public.example/\r\nheader",'https://public.example/'.str_repeat('a',1000)] as $url){$denied=false;try{SourceHealth::assertAllowed($url);}catch(HttpException $e){$denied=$e->status===422;}check($denied,'Invalid source URL rejected: '.bin2hex(substr($url,0,45)));}
foreach(['https://public.example/feed','HTTPS://PUBLIC.EXAMPLE/feed','https://public.example:443/feed?x=1','https://public.example/feed#section'] as $url)check(SourceHealth::assertAllowed($url)==='public.example','Legitimate HTTPS source accepted');
check(SourceHealth::requestUrl('HTTPS://PUBLIC.EXAMPLE.:443/feed?x=1#section')==='https://public.example:443/feed?x=1','Transport authority canonicalized without altering path/query');check(SourceHealth::requestUrl('https://public.example?x=1')==='https://public.example/?x=1','Missing path handled');
Settings::$domains="public.example\n*.feeds.example";check(SourceHealth::assertAllowed('https://public.example/rss')==='public.example','Approved exact domain');check(SourceHealth::assertAllowed('https://one.feeds.example/rss')==='one.feeds.example','Approved subdomain');
foreach(['https://public.example.evil.invalid/','https://feeds.example/','https://other.example/'] as $url){$denied=false;try{SourceHealth::assertAllowed($url);}catch(HttpException $e){$denied=$e->status===422;}check($denied,'Domain policy retained');}
require dirname(__DIR__,2).'/modules/situational-awareness/src/RssFeed.php';
foreach(['health','rss'] as $kind){$source=['source_url'=>'HTTPS://PUBLIC.EXAMPLE./feed?x=1','source_type'=>'rss'];if($kind==='health')check(SourceHealth::check($source)['status']==='available','Health response retained');else{$items=(new ReflectionMethod(Modules\SituationalAwareness\RssFeed::class,'fetch'))->invoke(null,$source,5);check($items[0]['title']==='Fixture item','RSS parser retained');}$options=Modules\SituationalAwareness\SourceTransportFixture::$options;check(Modules\SituationalAwareness\SourceTransportFixture::$url==='https://public.example/feed?x=1','Canonical URL reaches transport');check($options[CURLOPT_PROTOCOLS]===CURLPROTO_HTTPS&&$options[CURLOPT_PROXY]===''&&$options[CURLOPT_FOLLOWLOCATION]===false,'HTTPS/direct/no-redirect transport');check($options[CURLOPT_RESOLVE]===['public.example:443:93.184.216.34'],'Exact authority DNS pin');check($options[CURLOPT_SSL_VERIFYPEER]===true&&$options[CURLOPT_SSL_VERIFYHOST]===2,'TLS checks retained');}
Modules\SituationalAwareness\SourceTransportFixture::$ips=['93.184.216.34','127.0.0.1'];$before=Modules\SituationalAwareness\SourceTransportFixture::$requests;check(SourceHealth::check(['source_url'=>'https://public.example/','source_type'=>'rss'])['status']==='blocked','Mixed public/private DNS rejected');$rejected=false;try{(new ReflectionMethod(Modules\SituationalAwareness\RssFeed::class,'fetch'))->invoke(null,['source_url'=>'https://public.example/'],5);}catch(RuntimeException){$rejected=true;}check($rejected,'RSS private DNS rejected');check(Modules\SituationalAwareness\SourceTransportFixture::$requests===$before,'Blocked DNS makes no request');
echo "$checks source URL and intercepted transport checks passed. No external DNS or HTTP requests.\n";
}
