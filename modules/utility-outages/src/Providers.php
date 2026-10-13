<?php
declare(strict_types=1);
namespace Modules\UtilityOutages;
final class Providers
{
 public const SOURCES=[
  'aes'=>['name'=>'AES Ohio','url'=>'https://myprofile.aes-ohio.com/DATA/DPLOMSDATA.xml','map'=>'https://myprofile.aes-ohio.com/Outages/Outages.html'],
  'midwest'=>['name'=>'Midwest Electric','url'=>'https://outagemap-data.cloud.coop/midwestrec/Hosted_Outage_Map/summary.json','map'=>'https://midwestrec.outagemap.coop/','dataset'=>'County-web'],
  'pioneer'=>['name'=>'Pioneer Electric','url'=>'https://outagemap-data.cloud.coop/pioneerec/Hosted_Outage_Map/summary.json','map'=>'https://pioneerec.outagemap.coop/','dataset'=>'oms-web'],
 ];
 public static function county(string $value):string
 {
  $value=strtoupper(trim($value));
  if($value===''||strlen($value)>80||!preg_match("/^[A-Z][A-Z .'-]*$/D",$value))throw new \InvalidArgumentException('Choose a valid county name.');
  return $value;
 }
 private static function count(mixed $value):int
 {
  if(!is_scalar($value)||!preg_match('/^\d{1,9}$/D',trim((string)$value)))throw new \InvalidArgumentException('Provider customer count is missing or invalid.');
  return (int)$value;
 }
 public static function parse(string $provider,string $raw):array
 {
  if(!isset(self::SOURCES[$provider]))throw new \InvalidArgumentException('Choose an approved utility provider.');
  if(strlen($raw)>2097152)throw new \InvalidArgumentException('Provider response exceeds the size limit.');
  $counties=[];
  if($provider==='aes'){
   if(preg_match('/<!DOCTYPE|<!ENTITY/i',$raw))throw new \InvalidArgumentException('Unexpected XML declarations.');
   $previous=libxml_use_internal_errors(true);
   try{$root=simplexml_load_string($raw,\SimpleXMLElement::class,LIBXML_NONET|LIBXML_NOCDATA);if(!$root)throw new \InvalidArgumentException('Provider XML is unreadable.');}
   finally{libxml_clear_errors();libxml_use_internal_errors($previous);}
   $date=\DateTimeImmutable::createFromFormat('!m/d/Y g:i:s A',trim((string)$root->Message->Outageat),new \DateTimeZone('America/New_York'));
   $errors=\DateTimeImmutable::getLastErrors();
   if(!$date||($errors&&($errors['warning_count']||$errors['error_count'])))throw new \InvalidArgumentException('Provider update time is invalid.');
   if($date->format('m')==='11'&&(int)$date->format('j')<=7&&$date->format('w')==='0'&&$date->format('G')==='1')throw new \InvalidArgumentException('Provider timestamp is ambiguous during the daylight-saving transition.');
   $stamp=$date->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d H:i:s');
   if(count($root->Counties)>200||count($root->Markers)>5000)throw new \InvalidArgumentException('Provider response has excessive records.');
   foreach($root->Counties as $row){
    $key=self::county((string)$row->County);if(isset($counties[$key]))throw new \InvalidArgumentException('Provider returned duplicate county records.');
    $counties[$key]=['name'=>trim((string)$row->County),'out'=>self::count((string)$row->TotOut),'served'=>null,'markers'=>[]];
   }
   foreach($root->Markers as $row){
    $key=strtoupper(trim((string)$row->COUNTY));if(!isset($counties[$key]))continue;
    $lat=(string)$row->LAT;$lon=(string)$row->LNG;
    if(!is_numeric($lat)||!is_numeric($lon)||!is_finite((float)$lat)||!is_finite((float)$lon)||abs((float)$lat)>90||abs((float)$lon)>180||((float)$lat===0.0&&(float)$lon===0.0))continue;
    $count=self::count((string)$row->TOTALCUSTS);if(!$count)continue;
    $counties[$key]['markers'][]=['latitude'=>(float)$lat,'longitude'=>(float)$lon,'customers'=>$count,'id'=>mb_substr((string)$row->INCIDENTID,0,100),'started'=>mb_substr((string)$row->OutageTime,0,100),'restoration'=>mb_substr((string)$row->EstimateTime,0,100)];
   }
  }else{
   $data=json_decode($raw,true,64,JSON_THROW_ON_ERROR);$value=$data['lastUpdate']??null;
   if(!is_numeric($value)||(float)$value<946684800000||(float)$value>4102444800000)throw new \InvalidArgumentException('Provider update time is missing or invalid.');
   $stamp=gmdate('Y-m-d H:i:s',(int)floor((float)$value/1000));
   $matches=array_values(array_filter($data['regionDataSets']??[],static fn($d)=>is_array($d)&&($d['id']??'')===self::SOURCES[$provider]['dataset']));
   if(count($matches)!==1||!is_array($matches[0]['regions']??null)||count($matches[0]['regions'])>200)throw new \InvalidArgumentException('Provider county dataset is missing or duplicated.');
   foreach($matches[0]['regions'] as $row){
    $key=self::county((string)($row['id']??''));if(isset($counties[$key]))throw new \InvalidArgumentException('Provider returned duplicate county records.');
    $counties[$key]=['name'=>(string)$row['id'],'out'=>self::count($row['numberOut']??null),'served'=>self::count($row['numberServed']??null),'markers'=>[]];
   }
  }
  if(!$counties)throw new \InvalidArgumentException('Provider county records are missing.');
  ksort($counties);return ['source_at_utc'=>$stamp,'counties'=>$counties];
 }
 public static function fetch(string $provider):array
 {
  $source=self::SOURCES[$provider]??throw new \InvalidArgumentException('Choose an approved provider.');
  $host=(string)parse_url($source['url'],PHP_URL_HOST);$ips=gethostbynamel($host)?:[];$ip=null;
  foreach($ips as $candidate){if(!filter_var($candidate,FILTER_VALIDATE_IP,FILTER_FLAG_IPV4|FILTER_FLAG_NO_PRIV_RANGE|FILTER_FLAG_NO_RES_RANGE))throw new \RuntimeException('Provider DNS resolved outside public addresses.');$ip??=$candidate;}
  if(!$ip)throw new \RuntimeException('Provider DNS is unavailable.');
  $body='';$large=false;$curl=curl_init($source['url']);if($curl===false)throw new \RuntimeException('Could not initialize provider request.');
  $protocol=defined('CURLOPT_PROTOCOLS_STR')?[constant('CURLOPT_PROTOCOLS_STR')=>'HTTPS']:[CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS];
  curl_setopt_array($curl,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_TIMEOUT=>8,CURLOPT_RESOLVE=>[$host.':443:'.$ip],CURLOPT_PROXY=>'',CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_USERAGENT=>'OPSHUB Utility Monitoring/0.1',CURLOPT_HTTPHEADER=>['Accept: application/json, application/xml, text/xml'],CURLOPT_WRITEFUNCTION=>static function($h,$chunk)use(&$body,&$large){if(strlen($body)+strlen($chunk)>2097152){$large=true;return 0;}$body.=$chunk;return strlen($chunk);}] + $protocol);
  if(PHP_OS_FAMILY==='Windows'&&defined('CURLSSLOPT_NATIVE_CA'))curl_setopt($curl,CURLOPT_SSL_OPTIONS,CURLSSLOPT_NATIVE_CA);
  try{$ok=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);if($large||$ok===false||$status!==200)throw new \RuntimeException('Provider request failed or exceeded limits (HTTP '.$status.').');return self::parse($provider,$body);}
  finally{unset($curl);}
 }
}
