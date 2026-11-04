<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static function can(string $permission):bool{return false;}public static function isSystemAdmin():bool{return false;}}
 final class ModuleRegistry {public static function available():array{return [];}}
 final class Request {public static function path():string{return '/weather/wind';}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 final class Url {public static function to(string $path):string{return 'file:///'.str_replace('\\','/',ROOT_PATH.'/'.$path);}}
 final class View {public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/modules/wind-conditions/src/Client.php';
 use Modules\WindConditions\Client;
 $checks=0;function check(bool $ok,string $why):void{global $checks;$checks++;if(!$ok)throw new RuntimeException($why);}
 set_error_handler(static function(int $severity,string $message,string $file,int $line):never{throw new ErrorException($message,0,$severity,$file,$line);});
 foreach([[20,68.0],[0,32.0],[-40,-40.0],[15.5,59.9],['10',50.0]] as [$c,$f])check(Client::fahrenheit($c)===$f,'Fahrenheit conversion differs.');
 foreach([null,'bad',INF,NAN] as $value)check(Client::fahrenheit($value)===null,'Missing/invalid temperature became a number.');
 $base=['observed_at_utc'=>gmdate('Y-m-d H:i:s'),'speed_mph'=>5,'gust_mph'=>8,'direction_degrees'=>0,'direction_status'=>'Known','temperature_c'=>20,'latitude'=>40.4,'longitude'=>-84.1];
 foreach([0=>180.0,90=>270.0,180=>0.0,270=>90.0,360=>180.0] as $from=>$to){$r=$base;$r['direction_degrees']=$from;check(Client::arrow($r,'Current')['toward']===$to,'FROM/downwind conversion differs.');}
 foreach(['Stale','Check failed'] as $status){$a=Client::arrow($base,$status);check($a['toward']===180.0&&$a['historical']&&str_contains($a['label'],$status),'Saved direction not labeled historical.');}
 $cases=[['Current',$base],['Stale',$base],['Check failed',$base],['Current',array_replace($base,['speed_mph'=>null])],['Current',array_replace($base,['speed_mph'=>0,'direction_status'=>'Calm'])],['Current',array_replace($base,['direction_status'=>'Variable','direction_degrees'=>null])],['Invalid time',$base],['Missing',null]];
 foreach(array_slice($cases,3) as [$status,$r]){$a=Client::arrow($r,$status);check($a['toward']===null&&$a['reason']!=='','Withheld arrow lacks a reason.');}
 $observation=Client::observation(['properties'=>['timestamp'=>gmdate('Y-m-d\TH:i:s\Z'),'temperature'=>['value'=>68,'unitCode'=>'wmoUnit:degF']]],['id'=>'TEST','latitude'=>40.4,'longitude'=>-84.1]);check($observation['temperature_c']===20.0&&Client::fahrenheit($observation['temperature_c'])===68.0,'Provider Fahrenheit temperature was converted twice.');
 $current=[];foreach($cases as $i=>[$status,$reading])$current[]=['station'=>['name'=>'Synthetic station '.($i+1),'station_id'=>'TEST'.($i+1),'latitude'=>40.4+$i/100,'longitude'=>-84.1],'reading'=>$reading,'status'=>$status];
 $org=1;$organizations=[];$config=['latitude'=>40.4,'longitude'=>-84.1,'stale_minutes'=>90];$manual=$graphs=[];$forecast=null;
 ob_start();require ROOT_PATH.'/modules/wind-conditions/Views/index.php';$html=ob_get_clean();
 check(str_contains($html,'68 °F')&&!str_contains($html,' °C'),'Wind cards did not use Fahrenheit.');check(substr_count($html,'Last reported downwind toward')===2,'Historical labels differ between cards and map data.');check(str_contains($html,'No arrow: Calm wind.')&&str_contains($html,'No arrow: Wind speed is unavailable or invalid.'),'Missing-arrow reasons not rendered.');
 check(!str_contains($html,'Add a manual wind reading')&&!str_contains($html,'Manual readings (20 most recent)'),'Manual controls remain visible.');
 check(str_contains($html,'weather/wind/map'),'Wind map shortcut missing.');
 $windMarkers=Client::mapMarkers($current,'America/New_York');ob_start();require ROOT_PATH.'/modules/wind-conditions/Views/station-map.php';$html.=ob_get_clean();
 preg_match('~<script type="application/json" id="wind-map-data">(.*?)</script>~s',$html,$match);$markers=json_decode($match[1],true,32,JSON_THROW_ON_ERROR);
 check($markers[0]['toward']===180&&$markers[1]['historical']===true&&$markers[3]['toward']===null,'Card/map arrow rules diverged.');
 $out=ROOT_PATH.'/outputs/wind-display-checks';if(!is_dir($out))mkdir($out,0750,true);
 $mock='<script>window.__markers=[];window.maplibregl={Map:class{addControl(){} resize(){} fitBounds(){} on(event,fn){if(event==="load")fn()}},NavigationControl:class{},LngLatBounds:class{extend(){} isEmpty(){return false}},Popup:class{setDOMContent(el){this.content=el;return this}},Marker:class{constructor(options){this.options=options;window.__markers.push(this)} setLngLat(){return this}setPopup(p){this.popup=p;return this}addTo(){document.getElementById("wind-station-map").append(this.options.element);return this}}};</script>';
 $html=preg_replace('~<script src="[^"]*/vendor/maplibre-6\.4\.1/maplibre-gl\.js"></script>~',$mock,$html);
 file_put_contents($out.'/wind.html','<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="'.App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css').'"></head><body><main class="container py-3">'.$html.'</main></body></html>');
 echo "$checks wind direction/Fahrenheit/parser/view checks passed. Synthetic observations; no database or provider requests.\n";
}
