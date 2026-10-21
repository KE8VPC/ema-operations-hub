<?php
declare(strict_types=1);
namespace Modules\Hazmat;

/** Explicit, read-only PubChem PUG REST lookup. Results are not persisted. */
final class PubChemClient
{
 private const API='https://pubchem.ncbi.nlm.nih.gov/rest/pug';
 private const MAX_RESPONSE_BYTES=524288;

 public function lookup(string $query):array
 {
  $query=self::validateQuery($query);
  if(!function_exists('curl_init'))throw new \RuntimeException('The PubChem online lookup requires PHP cURL on the server.');
  $url=self::API.'/compound/name/'.rawurlencode($query).'/property/IUPACName,MolecularFormula,MolecularWeight,InChIKey/JSON';
  $body='';$tooLarge=false;$curl=curl_init($url);
  if($curl===false)throw new \RuntimeException('The PubChem online lookup could not be started.');
  $protocol=defined('CURLOPT_PROTOCOLS_STR')?[constant('CURLOPT_PROTOCOLS_STR')=>'HTTPS']:[CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS];
  curl_setopt_array($curl,[
   CURLOPT_RETURNTRANSFER=>false,
   CURLOPT_FOLLOWLOCATION=>false,
   CURLOPT_CONNECTTIMEOUT=>5,
   CURLOPT_TIMEOUT=>15,
   CURLOPT_SSL_VERIFYPEER=>true,
   CURLOPT_SSL_VERIFYHOST=>2,
   CURLOPT_HTTPHEADER=>['Accept: application/json'],
   CURLOPT_USERAGENT=>'EMA-Operations-Hub PubChem chemical lookup',
   CURLOPT_WRITEFUNCTION=>static function($handle,string $chunk)use(&$body,&$tooLarge):int{
    if(strlen($body)+strlen($chunk)>self::MAX_RESPONSE_BYTES){$tooLarge=true;return 0;}
    $body.=$chunk;return strlen($chunk);
   },
  ]+$protocol);
  try{
   $ok=curl_exec($curl);$status=(int)curl_getinfo($curl,CURLINFO_RESPONSE_CODE);
   if($tooLarge)throw new \RuntimeException('PubChem returned more data than this lookup can display. Refine the chemical name or CAS number.');
   if($ok===false)throw new \RuntimeException('PubChem could not be reached. Check the server internet connection and try again.');
   return self::parseResponse($status,$body);
  }finally{curl_close($curl);}
 }

 public static function validateQuery(string $query):string
 {
  $query=trim($query);
  if(mb_strlen($query)<2||mb_strlen($query)>200||preg_match('/[\x00-\x1F\x7F]/',$query)||preg_match('~^https?://~i',$query))
   throw new \RuntimeException('Enter a chemical name or CAS number between 2 and 200 characters.');
  return $query;
 }

 /** Parse only the documented compound properties used by the HazMat view. */
 public static function parseResponse(int $status,string $body):array
 {
  if($status===400||$status===404)return [];
  if($status!==200)throw new \RuntimeException('PubChem returned HTTP '.$status.'. Try the online lookup again later.');
  try{$data=json_decode($body,true,32,JSON_THROW_ON_ERROR);}catch(\JsonException){throw new \RuntimeException('PubChem returned unreadable data. Try again later.');}
  if(!is_array($data))throw new \RuntimeException('PubChem returned unreadable data. Try again later.');
  if(isset($data['Fault']))return [];
  $items=$data['PropertyTable']['Properties']??null;
  if(!is_array($items))throw new \RuntimeException('PubChem returned an unexpected response. Try again later.');
  $results=[];$seen=[];
  foreach($items as $item){
   if(!is_array($item)||!isset($item['CID'])||!is_numeric($item['CID']))continue;
   $cid=(int)$item['CID'];if($cid<1||isset($seen[$cid]))continue;$seen[$cid]=true;
   $results[]=[
    'cid'=>$cid,
    'iupac_name'=>self::text($item['IUPACName']??null,500),
    'formula'=>self::text($item['MolecularFormula']??null,100),
    'molecular_weight'=>self::text($item['MolecularWeight']??null,80),
    'inchikey'=>self::text($item['InChIKey']??null,100),
    'url'=>'https://pubchem.ncbi.nlm.nih.gov/compound/'.$cid,
   ];
   if(count($results)>=10)break;
  }
  return $results;
 }

 private static function text(mixed $value,int $limit):string
 {
  if(!is_string($value)&&!is_int($value)&&!is_float($value))return '';
  return mb_substr(trim((string)$value),0,$limit);
 }
}
