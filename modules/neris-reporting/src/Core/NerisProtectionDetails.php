<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException,View};
final class NerisProtectionDetails
{
 public static function reference():array {static $r;return $r??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/protection-reference-1.5.1.json'),true,64,JSON_THROW_ON_ERROR);}
 public static function resolve(array $s):array {return isset($s['$ref'])?self::reference()['schemas'][basename($s['$ref'])]:$s;}
 public static function saved(?array $r):array {try{$v=json_decode((string)($r['protection_details_json']??''),true,64,JSON_THROW_ON_ERROR);return is_array($v)?$v:[];}catch(\JsonException){return [];}}
 public static function applicable(?array $r):bool {foreach(NerisIncidentTypes::saved($r) as $t)if(str_starts_with($t['type']??'','FIRE||STRUCTURE_FIRE'))return true;return false;}
 public static function cooking(?array $r):bool {foreach(NerisIncidentTypes::saved($r) as $t)if(($t['type']??'')==='FIRE||STRUCTURE_FIRE||CONFINED_COOKING_APPLIANCE_FIRE')return true;return false;}
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT protection_details_json FROM neris_reports WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 090 in System Updates before saving alarm and suppression details.');throw $e;}}
 public static function node(array $schema,mixed $value):mixed
 {
  $s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null')return self::node($part,$value);}
  if(isset($s['oneOf'])){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value))throw new HttpException(422,'Use the displayed protection fields.');
   $type=$value['type']??null;if($type===null||$type==='')return null;
   foreach($s['oneOf'] as $part){$branch=self::resolve($part);$rule=$branch['properties']['type']??[];if(($rule['const']??null)===$type||in_array($type,$rule['enum']??[],true))return self::node($branch,$value);}
   throw new HttpException(422,'Choose a displayed alarm or suppression option.');
  }
  if(($s['type']??'')==='object'){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value))throw new HttpException(422,'Use the displayed protection fields.');
   $out=[];foreach($s['properties'] as $key=>$child){$v=self::node($child,$value[$key]??null);if($v!==null)$out[$key]=$v;}
   return $out?:null;
  }
  if(($s['type']??'')==='array'){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value)||count($value)>100)throw new HttpException(422,'Use the displayed protection checkboxes.');
   $out=[];foreach($value as $v){$x=self::node($s['items'],$v);if($x!==null&&!in_array($x,$out,true))$out[]=$x;}return $out?:null;
  }
  if($value===null||$value==='')return null;
  if(($s['type']??'')==='boolean'){if(is_bool($value))return $value;if(!in_array($value,['yes','no'],true))throw new HttpException(422,'Choose Yes, No, or leave the answer unknown.');return $value==='yes';}
  if(($s['type']??'')==='integer'){if(is_int($value)){if($value<0)throw new HttpException(422,'Sprinkler heads cannot be negative.');return $value;}if(!is_string($value)||filter_var($value,FILTER_VALIDATE_INT)===false)throw new HttpException(422,'Enter a whole number for sprinkler heads.');$n=(int)$value;if($n<0)throw new HttpException(422,'Sprinkler heads cannot be negative.');return $n;}
  if(!is_string($value)||(!empty($s['enum'])&&!in_array($value,$s['enum'],true))||(isset($s['const'])&&$value!==$s['const']))throw new HttpException(422,'Choose from the displayed protection options.');
  return $value;
 }
 public static function normalize(array $input):array {
  $raw=$input['protection']??[];if(!is_array($raw))throw new HttpException(422,'Use the alarm and suppression form.');$out=[];
  foreach(self::reference()['roots'] as $key=>$schema)$out[$key]=self::node(['$ref'=>'#/components/schemas/'.$schema],$raw[$key]??null);
  $review=$input['protection_reviewed']??'';if(!in_array($review,['','1'],true))throw new HttpException(422,'Use the review checkbox.');
  $notes=$input['protection_notes']??'';if(!is_string($notes)||mb_strlen(trim($notes))>1000)throw new HttpException(422,'Keep review notes within 1,000 characters.');
  return ['catalog_version'=>'1.5.1','details'=>$out,'reviewed'=>$review==='1','notes'=>trim($notes)];
 }
 public static function missing(array $schema,mixed $value,string $path):array {
  if($value===null)return [];$s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null')return self::missing($part,$value,$path);}
  if(isset($s['oneOf'])){foreach($s['oneOf'] as $part){$b=self::resolve($part);$t=$b['properties']['type'];if(($t['const']??null)===($value['type']??null)||in_array($value['type']??null,$t['enum']??[],true))return self::missing($b,$value,$path);}return [$path.': choose a valid option.'];}
  $out=[];if(($s['type']??'')==='object'){foreach($s['required']??[] as $key)if(!isset($value[$key]))$out[]=$path.': record '.self::label($key).'.';foreach($s['properties'] as $key=>$child)if(isset($value[$key]))$out=array_merge($out,self::missing($child,$value[$key],$path.' / '.self::label($key)));}
  if(($s['type']??'')==='array')foreach($value as $item)$out=array_merge($out,self::missing($s['items'],$item,$path));return $out;
 }
 public static function supportOnly(?array $r):bool {
  $aid=NerisResponseDetails::saved($r)['aid']??[];if(!$aid)return false;
  foreach($aid as $a)if(($a['aid_type']??'')!=='SUPPORT_AID'||($a['aid_direction']??'')!=='GIVEN'||empty($a['department_neris_id'])||($a['department_neris_id']===($r['external_entity_id']??null)))return false;return true;
 }
 public static function errors(?array $r):array {
  if(!self::applicable($r)||self::supportOnly($r))return [];$v=self::saved($r);if(!$v)return ['Review and save structure-fire alarm and suppression details.'];
  try{$checked=self::normalize(['protection'=>$v['details']??[],'protection_reviewed'=>!empty($v['reviewed'])?'1':'','protection_notes'=>$v['notes']??'']);}catch(HttpException $e){return ['Review saved protection details: '.$e->getMessage()];}
  $errors=[];foreach(self::reference()['roots'] as $key=>$schema)if($key!=='cooking_fire_suppression'||self::cooking($r))$errors=array_merge($errors,self::missing(['$ref'=>'#/components/schemas/'.$schema],$checked['details'][$key],self::label($key)));if(empty($v['reviewed']))$errors[]='Confirm review of alarm and suppression details.';
  foreach(['smoke_alarm'=>'smoke alarms','fire_alarm'=>'building fire alarms','other_alarm'=>'other alarms','fire_suppression'=>'installed suppression'] as $key=>$label)if(empty($v['details'][$key]['presence']['type']))$errors[]='Record whether '.$label.' were present.';
  if(self::cooking($r)&&empty($v['details']['cooking_fire_suppression']['presence']['type']))$errors[]='Record cooking-fire protection presence.';
  return $errors;
 }
 public static function snapshot(?array $r):array {$v=self::saved($r);$active=self::applicable($r);$details=$v['details']??[];if(!self::cooking($r))unset($details['cooking_fire_suppression']);return ['applicable'=>$active,'active_details'=>$active?$details:null,'retained_draft'=>$v];}
 public static function label(string $text):string{return ucwords(strtolower(str_replace('_',' ',$text)));}
 public static function render(array $schema,string $name,mixed $value,string $title):void
 {
  $s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null'){self::render($part,$name,$value,$title);return;}}
  if(isset($s['oneOf'])){
   $choices=[];foreach($s['oneOf'] as $part){$branch=self::resolve($part);$rule=$branch['properties']['type'];foreach(isset($rule['const'])?[$rule['const']]:$rule['enum'] as $code)$choices[$code]=$branch;}
   echo '<div class="protection-choice mb-3"><label class="form-label">'.View::e($title).'<select class="form-select" name="'.View::e($name.'[type]').'" data-protection-select><option value="">Not yet recorded</option>';
   foreach($choices as $code=>$branch)echo '<option value="'.View::e($code).'" '.(($value['type']??'')===$code?'selected':'').'>'.View::e(self::label($code)).'</option>';echo '</select></label>';
   foreach($choices as $code=>$branch){echo '<div class="row g-3" data-protection-branch="'.View::e($code).'">';foreach($branch['properties'] as $key=>$child)if($key!=='type')self::render($child,$name.'['.$key.']',$value[$key]??null,$child['x-ui-label']??self::label($key));echo '</div>';}
   echo '</div>';return;
  }
  if(($s['type']??'')==='object'){foreach($s['properties'] as $key=>$child)self::render($child,$name.'['.$key.']',$value[$key]??null,$child['x-ui-label']??self::label($key));return;}
  if(($s['type']??'')==='array'){
   $item=self::resolve($s['items']);
   if(($item['type']??'')==='object'){echo '<fieldset class="mb-3"><legend class="fs-6">'.View::e($title).'</legend><p class="form-text">One row per installed system. Leave unused rows blank.</p>';for($i=0;$i<max(4,count($value??[]));$i++){echo '<div class="row g-3 border-bottom py-2">';self::render($item,$name.'['.$i.']',$value[$i]??null,'System '.($i+1));echo '</div>';}echo '</fieldset>';return;}
   echo '<fieldset class="mb-3"><legend class="fs-6">'.View::e($title).'</legend><div class="row g-2">';foreach($item['enum'] as $code)echo '<div class="col-md-6 col-xl-4"><label class="d-flex gap-2"><input class="form-check-input flex-shrink-0" type="checkbox" name="'.View::e($name.'[]').'" value="'.View::e($code).'" '.(in_array($code,$value??[],true)?'checked':'').'>'.View::e(self::label($code)).'</label></div>';echo '</div></fieldset>';return;
  }
  static $counter=0;$id='p-'.substr(hash('sha256',$name),0,12).'-'.(++$counter);echo '<div class="col-md-6 mb-3"><label class="form-label" for="'.$id.'">'.View::e($title).'</label>';
  if(($s['type']??'')==='integer')echo '<input class="form-control" type="number" min="0" id="'.$id.'" name="'.View::e($name).'" value="'.View::e($value===null?'':(string)$value).'">';
  else{$opts=$s['enum']??[];if(($s['type']??'')==='boolean'){$opts=['yes','no'];$value=$value===null?null:($value?'yes':'no');}echo '<select class="form-select" id="'.$id.'" name="'.View::e($name).'"><option value="">Not yet recorded</option>';foreach($opts as $code)echo '<option value="'.View::e($code).'" '.($value===$code?'selected':'').'>'.View::e(self::label($code)).'</option>';echo '</select>';}
  echo '</div>';
 }
}
