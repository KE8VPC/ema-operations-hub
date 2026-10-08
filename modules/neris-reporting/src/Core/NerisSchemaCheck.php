<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;

/** Offline structural checks against a pinned official reference; provider semantic rules remain separate. */
final class NerisSchemaCheck {
 public static function schemas():array {static $schemas;return $schemas??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/reporting-openapi-1.5.1.json'),true,256,JSON_THROW_ON_ERROR)['components']['schemas'];}
 public static function report(array $payload):array {$value=json_decode(json_encode($payload,JSON_THROW_ON_ERROR),false,256,JSON_THROW_ON_ERROR);return self::check(['$ref'=>'#/components/schemas/IncidentPayload'],$value,'Report');}
 public static function check(array $schema,mixed $value,string $path='Report',int $depth=0):array {
  if($depth>80)return [$path.': schema nesting limit reached; further checking is pending.'];
  if(isset($schema['$ref'])){$key=basename($schema['$ref']);$schemas=self::schemas();if(!str_starts_with($schema['$ref'],'#/components/schemas/')||!isset($schemas[$key]))return [$path.': reference could not be checked.'];return self::check($schemas[$key],$value,$path,$depth+1);}
  foreach(['anyOf','oneOf'] as $union)if(isset($schema[$union])){
   $passed=0;$best=null;$selected=null;
   foreach($schema[$union] as $branch){$resolved=isset($branch['$ref'])?(self::schemas()[basename($branch['$ref'])]??[]):$branch;$errors=self::check($branch,$value,$path,$depth+1);if(!$errors)$passed++;if($best===null||count($errors)<count($best))$best=$errors;
    if(is_object($value)&&isset($value->type)){ $tag=$resolved['properties']['type']??[];if(($tag['const']??null)===$value->type||in_array($value->type,$tag['enum']??[],true))$selected=$errors; }
   }
   if($union==='anyOf'&&$passed>0||$union==='oneOf'&&$passed===1)return [];
   if($union==='oneOf'&&$passed>1)return [$path.': matches more than one allowed branch.'];return $selected??$best??[$path.': does not match an allowed branch.'];
  }
  $errors=[];$type=$schema['type']??null;
  $valid=match($type){'object'=>is_object($value),'array'=>is_array($value),'string'=>is_string($value),'integer'=>is_int($value)||(is_float($value)&&floor($value)===$value),'number'=>is_int($value)||is_float($value),'boolean'=>is_bool($value),'null'=>$value===null,default=>true};
  if(!$valid)return [$path.': must be '.$type.'.'];
  if(array_key_exists('const',$schema)&&$value!==$schema['const'])$errors[]=$path.': must use the specified value.';
  if(isset($schema['enum'])&&!in_array($value,$schema['enum'],true))$errors[]=$path.': value is not in the official choices.';
  if(is_object($value)){
   $fields=get_object_vars($value);foreach($schema['required']??[] as $key)if(!array_key_exists($key,$fields))$errors[]=$path.' / '.self::label($key).': required field is missing.';
   foreach($fields as $key=>$child){if(isset($schema['properties'][$key]))$errors=array_merge($errors,self::check($schema['properties'][$key],$child,$path.' / '.self::label($key),$depth+1));elseif(($schema['additionalProperties']??true)===false)$errors[]=$path.' / '.self::label($key).': unexpected field.';elseif(is_array($schema['additionalProperties']??null))$errors=array_merge($errors,self::check($schema['additionalProperties'],$child,$path.' / '.self::label($key),$depth+1));}
  }
  if(is_array($value)){
   if(isset($schema['minItems'])&&count($value)<$schema['minItems'])$errors[]=$path.': needs at least '.$schema['minItems'].' entry(s).';if(isset($schema['maxItems'])&&count($value)>$schema['maxItems'])$errors[]=$path.': exceeds '.$schema['maxItems'].' entries.';
   if(!empty($schema['uniqueItems'])&&count(array_unique(array_map(static fn($x)=>json_encode($x,JSON_THROW_ON_ERROR),$value)))!==count($value))$errors[]=$path.': entries must be unique.';
   foreach($value as $index=>$child)if(isset($schema['items']))$errors=array_merge($errors,self::check($schema['items'],$child,$path.' / Entry '.($index+1),$depth+1));
  }
  if(is_string($value)){
   $length=mb_strlen($value);if(isset($schema['minLength'])&&$length<$schema['minLength'])$errors[]=$path.': is too short.';if(isset($schema['maxLength'])&&$length>$schema['maxLength'])$errors[]=$path.': is too long.';
   if(isset($schema['pattern'])){$pattern='~'.str_replace('~','\\~',$schema['pattern']).'~u';$match=@preg_match($pattern,$value);if($match!==1)$errors[]=$path.($match===false?': pattern check is unavailable.':': does not match the required format.');}
   if(($schema['format']??'')==='email'&&filter_var($value,FILTER_VALIDATE_EMAIL)===false)$errors[]=$path.': invalid email format.';
   if(($schema['format']??'')==='uri'&&filter_var($value,FILTER_VALIDATE_URL)===false)$errors[]=$path.': invalid URI format.';
   if(($schema['format']??'')==='uuid'&&!preg_match('/^[a-f0-9]{8}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{4}-[a-f0-9]{12}$/iD',$value))$errors[]=$path.': invalid UUID format.';
   if(($schema['format']??'')==='date-time'&&!self::datetime($value))$errors[]=$path.': needs a valid ISO date/time with timezone offset.';
  }
  if(is_int($value)||is_float($value))foreach(['minimum'=>'>=','maximum'=>'<=','exclusiveMinimum'=>'>','exclusiveMaximum'=>'<'] as $key=>$op)if(isset($schema[$key])){$bound=$schema[$key];$ok=match($op){'>='=>$value>=$bound,'<='=>$value<=$bound,'>'=>$value>$bound,'<'=>$value<$bound};if(!$ok)$errors[]=$path.': outside the official numeric range.';}
  return array_values(array_unique($errors));
 }
 private static function datetime(string $v):bool {if(!preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:Z|[+-]\d{2}:\d{2})$/D',$v))return false;try{$time=new \DateTimeImmutable($v);return $time->format('Y-m-d\TH:i:s')===substr($v,0,19);}catch(\Exception){return false;}}
 private static function label(string $key):string {return ucwords(str_replace('_',' ',$key));}
}
