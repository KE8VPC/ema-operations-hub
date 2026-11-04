<?php
declare(strict_types=1);
namespace Modules\WindConditions;
final class Client
{
 public static function mapMarkers(array $current,string $timezone):array
 {
  $zone=new \DateTimeZone($timezone);$markers=[];
  foreach($current as $item){
   $station=$item['station'];$reading=$item['reading'];$latitude=$reading['latitude']??$station['latitude'];$longitude=$reading['longitude']??$station['longitude'];
   if(!is_numeric($latitude)||!is_numeric($longitude)||!is_finite((float)$latitude)||!is_finite((float)$longitude)||abs((float)$latitude)>90||abs((float)$longitude)>180)continue;
   $arrow=self::arrow($reading,$item['status']);$observed='Not received';
   if(!empty($reading['observed_at_utc'])){try{$observed=(new \DateTimeImmutable($reading['observed_at_utc'],new \DateTimeZone('UTC')))->setTimezone($zone)->format('n/j/Y g:i A T');}catch(\Throwable){$observed='Invalid observation time';}}
   $markers[]=['name'=>$station['name'].' ('.$station['station_id'].')','latitude'=>(float)$latitude,'longitude'=>(float)$longitude,'status'=>$item['status'],'observed'=>$observed,
    'speed'=>$reading&&$reading['speed_mph']!==null?round((float)$reading['speed_mph'],1).' mph':'Unknown',
    'from'=>$reading&&$reading['direction_degrees']!==null?self::bearing((float)$reading['direction_degrees']):($reading['direction_status']??'Unknown'),
    'toward'=>$arrow['toward'],'historical'=>$arrow['historical'],'arrow_label'=>$arrow['toward']!==null?$arrow['label']:'No arrow: '.$arrow['reason']];
  }
  return $markers;
 }
 public static function location(mixed $lat,mixed $lon):array
 {
  if(!is_numeric($lat)||!is_numeric($lon)||!is_finite((float)$lat)||!is_finite((float)$lon)||abs((float)$lat)>90||abs((float)$lon)>180||((float)$lat===0.0&&(float)$lon===0.0))throw new \App\Core\HttpException(422,'Enter valid latitude and longitude.');
  return [(float)$lat,(float)$lon];
 }
 public static function stationId(string $id):string
 {
  $id=strtoupper(trim($id));if(!preg_match('/^[A-Z0-9]{3,12}$/D',$id))throw new \App\Core\HttpException(422,'Choose a valid NWS station identifier.');return $id;
 }
 public static function bearing(float $degrees):string
 {
  $names=['North','North-northeast','Northeast','East-northeast','East','East-southeast','Southeast','South-southeast','South','South-southwest','Southwest','West-southwest','West','West-northwest','Northwest','North-northwest'];
  return $names[(int)floor((fmod($degrees,360)+11.25)/22.5)%16].' ('.round($degrees,1).'°)';
 }
 public static function fahrenheit(mixed $celsius):?float
 {
  if($celsius===null||!is_numeric($celsius)||!is_finite((float)$celsius))return null;
  return round((float)$celsius*9/5+32,1);
 }
 public static function arrow(?array $reading,string $status):array
 {
  $result=['toward'=>null,'historical'=>false,'label'=>'','reason'=>'No saved observation.'];
  if(!$reading)return $result;
  if($status==='Invalid time')return array_replace($result,['reason'=>'Observation time is invalid.']);
  $direction=$reading['direction_degrees']??null;$speed=$reading['speed_mph']??null;$kind=$reading['direction_status']??'Unknown';
  if($kind==='Calm'||(is_numeric($speed)&&(float)$speed===0.0))return array_replace($result,['reason'=>'Calm wind.']);
  if($kind!=='Known'||!is_numeric($direction)||!is_finite((float)$direction)||(float)$direction<0||(float)$direction>360)return array_replace($result,['reason'=>$kind==='Variable'?'Wind direction is variable.':'Wind direction is unavailable.']);
  if(!is_numeric($speed)||!is_finite((float)$speed)||(float)$speed<0||(float)$speed>350)return array_replace($result,['reason'=>'Wind speed is unavailable or invalid.']);
  $toward=fmod((float)$direction+180,360);
  $historical=!in_array($status,['Current','Manual observation'],true);
  return ['toward'=>$toward,'historical'=>$historical,'reason'=>'','label'=>($historical?'Last reported downwind toward ':'Downwind toward ').self::bearing($toward).($historical?' · '.$status:'')];
 }
 public static function distance(float $lat,float $lon,float $otherLat,float $otherLon):float
 {
  $a=sin(deg2rad($otherLat-$lat)/2)**2+cos(deg2rad($lat))*cos(deg2rad($otherLat))*sin(deg2rad($otherLon-$lon)/2)**2;
  return 3958.7613*2*asin(sqrt(min(1,max(0,$a))));
 }
 public function request(string $path):array
 {
  if(preg_match('~^/points/(-?[0-9.]+),(-?[0-9.]+)$~D',$path,$point)){
   [$latitude,$longitude]=self::location($point[1],$point[2]);
   $format=static fn(float $value):string=>rtrim(rtrim(number_format($value,4,'.',''),'0'),'.');
   $path='/points/'.$format($latitude).','.$format($longitude);
  }
  if(!preg_match('~^/(?:points/-?[0-9.]+,-?[0-9.]+|stations/[A-Z0-9]{3,12}(?:/observations/latest)?|gridpoints/[A-Z]{3}/[0-9]+,[0-9]+/(?:stations|forecast/hourly))$~D',$path))throw new \InvalidArgumentException('Unsupported NWS request.');
  $host='api.weather.gov';$ips=gethostbynamel($host)?:[];if(!$ips)throw new \RuntimeException('NWS cannot be reached.');
  foreach($ips as $ip)if(!filter_var($ip,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('NWS address validation failed.');
  $body='';$large=false;$curl=curl_init('https://'.$host.$path);$protocol=defined('CURLOPT_PROTOCOLS_STR')?[constant('CURLOPT_PROTOCOLS_STR')=>'HTTPS']:[CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS];
  curl_setopt_array($curl,[CURLOPT_RESOLVE=>[$host.':443:'.$ips[0]],CURLOPT_PROXY=>'',CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>8,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'OPSHUB Wind Conditions',CURLOPT_HTTPHEADER=>['Accept: application/geo+json'],CURLOPT_WRITEFUNCTION=>static function($h,$chunk)use(&$body,&$large){if(strlen($body)+strlen($chunk)>2097152){$large=true;return 0;}$body.=$chunk;return strlen($chunk);}] + $protocol);
  if(PHP_OS_FAMILY==='Windows'&&defined('CURLSSLOPT_NATIVE_CA'))curl_setopt($curl,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
  try{
   $result=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);
   if($large)throw new \RuntimeException('NWS returned more data than the supported limit. Saved readings remain.');
   if($result===false){error_log('Wind NWS request '.$path.': cURL '.curl_errno($curl).' '.curl_error($curl));throw new \RuntimeException('The NWS connection failed or timed out. Try again shortly. Saved readings remain.');}
   if($status!==200)throw new \RuntimeException('NWS returned HTTP '.$status.'. Try again shortly. Saved readings remain.');
   $data=json_decode($body,true,64,JSON_THROW_ON_ERROR);if(!is_array($data))throw new \RuntimeException('NWS returned unreadable data.');return $data;
  }finally{unset($curl);}
 }
 public static function linkedPath(string $url,string $kind):string
 {
  $parts=parse_url($url);$path=$parts['path']??'';$tail=$kind==='stations'?'stations':'forecast/hourly';
  if(($parts['scheme']??'')!=='https'||($parts['host']??'')!=='api.weather.gov'||isset($parts['user'])||isset($parts['port'])||isset($parts['query'])||isset($parts['fragment'])||!preg_match('~^/gridpoints/[A-Z]{3}/[0-9]+,[0-9]+/'.$tail.'$~D',$path))throw new \RuntimeException('NWS returned an unsupported station or forecast link.');return $path;
 }
 public function discover(float $lat,float $lon):array
 {
  self::location($lat,$lon);$point=$this->request('/points/'.$lat.','.$lon);$list=$this->request(self::linkedPath((string)($point['properties']['observationStations']??''),'stations'));$out=[];
  foreach(array_slice($list['features']??[],0,50) as $f){try{$out[]=self::metadata($f);}catch(\Throwable){}}
  if(!$out)throw new \RuntimeException('No usable NWS stations were returned for this location.');return $out;
 }
 public static function metadata(array $data):array
 {
  $p=$data['properties']??[];$coordinates=$data['geometry']['coordinates']??[];[$lat,$lon]=self::location($coordinates[1]??null,$coordinates[0]??null);
  return ['id'=>self::stationId((string)($p['stationIdentifier']??'')),'name'=>mb_substr((string)($p['name']??$p['stationIdentifier']??''),0,190),'latitude'=>$lat,'longitude'=>$lon];
 }
 private static function quantity(mixed $q,string $kind):?float
 {
  if(!is_array($q)||($q['value']??null)===null)return null;$value=$q['value'];if(!is_numeric($value)||!is_finite((float)$value))throw new \RuntimeException('NWS measurement is invalid.');$unit=$q['unitCode']??'';$value=(float)$value;
  if($kind==='speed'){$factor=match($unit){'wmoUnit:km_h-1'=>0.621371192,'wmoUnit:m_s-1'=>2.236936292,'wmoUnit:kn'=>1.150779448,'wmoUnit:mi_h-1'=>1.0,default=>throw new \RuntimeException('Unsupported wind speed unit.')};$value*=$factor;if($value<0||$value>350)throw new \RuntimeException('Wind speed is outside supported limits.');}
  elseif($kind==='direction'){if($unit!=='wmoUnit:degree_(angle)'||$value<0||$value>360)throw new \RuntimeException('Wind direction is invalid.');$value=fmod($value,360);}
  else{if($unit==='wmoUnit:degF')$value=($value-32)*5/9;elseif($unit!=='wmoUnit:degC')throw new \RuntimeException('Unsupported temperature unit.');if($value< -100||$value>80)throw new \RuntimeException('Temperature is outside supported limits.');}
  return $value;
 }
 public static function observation(array $data,array $station):array
 {
  $p=$data['properties']??[];$raw=(string)($p['timestamp']??'');if(!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D',$raw))throw new \RuntimeException('NWS observation time is missing.');
  $date=new \DateTimeImmutable($raw);$errors=\DateTimeImmutable::getLastErrors();if($errors&&($errors['warning_count']||$errors['error_count']))throw new \RuntimeException('NWS observation time is invalid.');if($date->getTimestamp()>time()+300)throw new \RuntimeException('NWS observation time is in the future.');
  $speed=self::quantity($p['windSpeed']??null,'speed');$direction=self::quantity($p['windDirection']??null,'direction');$status=$speed===0.0?'Calm':($direction!==null?'Known':(preg_match('/\bVRB[0-9]{2,3}(?:G[0-9]{2,3})?(?:KT|MPS|KMH)\b/',(string)($p['rawMessage']??''))?'Variable':'Unknown'));
  if($status==='Calm')$direction=null;
  return ['station_id'=>$station['id'],'observed_at_utc'=>$date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'speed_mph'=>$speed,'gust_mph'=>self::quantity($p['windGust']??null,'speed'),'direction_degrees'=>$direction,'direction_status'=>$status,'temperature_c'=>self::quantity($p['temperature']??null,'temperature'),'latitude'=>$station['latitude'],'longitude'=>$station['longitude']];
 }
 private static function timestamp(mixed $raw):\DateTimeImmutable
 {
  if(!is_string($raw)||!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D',$raw))throw new \RuntimeException('NWS forecast time is missing or invalid.');
  $date=new \DateTimeImmutable($raw);$errors=\DateTimeImmutable::getLastErrors();if($errors&&($errors['warning_count']||$errors['error_count']))throw new \RuntimeException('NWS forecast time is invalid.');return $date;
 }
 public static function forecastData(array $data):array
 {
  $p=$data['properties']??[];$issued=self::timestamp($p['updateTime']??$p['updated']??null);if($issued->getTimestamp()>time()+300)throw new \RuntimeException('NWS forecast issue time is in the future.');$periods=[];
  foreach(array_slice($p['periods']??[],0,24) as $r){$time=self::timestamp($r['startTime']??null);if($time->getTimestamp()<time()-3600)continue;
   foreach(['windSpeed','windDirection'] as $field)if(isset($r[$field])&&!is_string($r[$field]))throw new \RuntimeException('Unsupported forecast wind format.');
   $period=['startTime'=>$time->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'windSpeed'=>mb_substr((string)($r['windSpeed']??'Unknown'),0,80),'windDirection'=>mb_substr((string)($r['windDirection']??'Unknown'),0,20)];
   if(isset($r['endTime'])){$end=self::timestamp($r['endTime']);if($end<=$time)throw new \RuntimeException('NWS forecast end time must follow its start.');$period['endTime']=$end->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');}
   // Keep optional provider values, including null, distinct from confirmed zero.
   if(array_key_exists('temperature',$r)){
    if(is_array($r['temperature']))$period['temperature']=array_intersect_key($r['temperature'],array_flip(['value','unitCode']));
    elseif($r['temperature']===null||is_int($r['temperature'])||is_float($r['temperature']))$period['temperature']=$r['temperature'];
   }
   if(in_array($r['temperatureUnit']??null,['C','F'],true))$period['temperatureUnit']=$r['temperatureUnit'];
   if(isset($r['shortForecast'])&&is_string($r['shortForecast']))$period['shortForecast']=mb_substr($r['shortForecast'],0,500);
   if(is_array($r['probabilityOfPrecipitation']??null))$period['probabilityOfPrecipitation']=array_intersect_key($r['probabilityOfPrecipitation'],array_flip(['value','unitCode']));
   $periods[]=$period;
  }
  if(!$periods)throw new \RuntimeException('NWS forecast periods are unavailable.');
  return ['issued_at_utc'=>$issued->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s'),'periods'=>$periods];
 }
}
