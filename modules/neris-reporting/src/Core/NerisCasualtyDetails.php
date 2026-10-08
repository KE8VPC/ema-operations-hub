<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException,View};
final class NerisCasualtyDetails
{
 public static function reference():array {static $r;return $r??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/casualty-reference-1.5.1.json'),true,64,JSON_THROW_ON_ERROR);}
 public static function resolve(array $s):array {return isset($s['$ref'])?self::reference()['schemas'][basename($s['$ref'])]:$s;}
 public static function saved(?array $r):array {try{$v=json_decode((string)($r['casualty_details_json']??''),true,64,JSON_THROW_ON_ERROR);return is_array($v)?$v:[];}catch(\JsonException){return [];}}
 public static function requireStorage(\PDO $pdo):void {try{$pdo->query('SELECT casualty_details_json FROM neris_reports WHERE 1=0');}catch(\PDOException $e){if(in_array($e->getCode(),['42S22','42S02'],true)||str_contains($e->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 095 in System Updates before saving casualty and rescue details.');throw $e;}}
 public static function node(array $schema,mixed $value):mixed
 {
  $s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null')return self::node($part,$value);}
  if(isset($s['oneOf'])){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value))throw new HttpException(422,'Use the displayed casualty and rescue fields.');
   $type=$value['type']??null;if($type===null||$type==='')return null;
   foreach($s['oneOf'] as $part){$branch=self::resolve($part);$rule=$branch['properties']['type']??[];if(($rule['const']??null)===$type||in_array($type,$rule['enum']??[],true))return self::node($branch,$value);}
   throw new HttpException(422,'Choose a displayed casualty or rescue option.');
  }
  if(($s['type']??'')==='object'){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value))throw new HttpException(422,'Use the displayed casualty and rescue fields.');
   $out=[];foreach($s['properties'] as $key=>$child){$v=self::node($child,$value[$key]??null);if($v!==null)$out[$key]=$v;}
   return $out?:null;
  }
  if(($s['type']??'')==='array'){
   if($value===null||$value===''||$value===[])return null;
   if(!is_array($value)||count($value)>100)throw new HttpException(422,'Use the displayed protection checkboxes.');
   $out=[];foreach($value as $v){$x=self::node($s['items'],$v);if($x!==null&&!in_array($x,$out,true))$out[]=$x;}if(in_array('NONE',$out,true)&&count($out)>1)throw new HttpException(422,'None must be the only choice in that checkbox group.');return $out?:null;
  }
  if($value===null||$value==='')return null;
  if(($s['type']??'')==='boolean'){if(is_bool($value))return $value;if(!in_array($value,['yes','no'],true))throw new HttpException(422,'Choose Yes, No, or leave the answer unknown.');return $value==='yes';}
  if(in_array($s['type']??'',['integer','number'],true)){if(($s['type']??'')==='number'){if(!is_numeric($value)||!is_finite((float)$value)||(float)$value<0)throw new HttpException(422,'Enter a non-negative numeric value.');return (float)$value;}if(is_int($value)){if($value<0)throw new HttpException(422,'Counts cannot be negative.');return $value;}if(!is_string($value)||filter_var($value,FILTER_VALIDATE_INT)===false)throw new HttpException(422,'Enter a non-negative whole number.');$n=(int)$value;if($n<0)throw new HttpException(422,'Counts cannot be negative.');return $n;}
  if(is_string($value)&&!isset($s['enum'])&&!isset($s['const'])){if(mb_strlen(trim($value))>($s['maxLength']??1000))throw new HttpException(422,'A person entry text field exceeds its length limit.');$value=trim($value);if(isset($s['pattern'])&&$value!==''&&!preg_match('~'.str_replace('~','\~',$s['pattern']).'~u',$value))throw new HttpException(422,'An identifier in the person entry does not match the required format.');return $value===''?null:$value;}
  if(!is_string($value)||(!empty($s['enum'])&&!in_array($value,$s['enum'],true))||(isset($s['const'])&&$value!==$s['const']))throw new HttpException(422,'Choose from the displayed casualty and rescue options.');
  return $value;
 }
 public static function normalize(array $input):array {
  $status=$input['casualty_status']??'';if(!is_string($status)||!in_array($status,['','none','entries'],true))throw new HttpException(422,'Choose the casualty and rescue entry status.');
  $rows=$input['people']??[];if(!is_array($rows)||count($rows)>25)throw new HttpException(422,'Use up to 25 person entries.');$entries=[];
  foreach($rows as $row){$v=self::node(['$ref'=>'#/components/schemas/CasualtyRescuePayload'],$row);if($v===null)continue;
   if(($v['type']??null)!=='FF'){unset($v['rank'],$v['years_of_service'],$v['rescue']['mayday'],$v['casualty']['injury_or_noninjury']['ff_injury_details']);}
   if(($v['type']??null)!=='NONFF')unset($v['rescue']['presence_known']);
   if(isset($v['birth_month_year'])&&!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{4}$/',$v['birth_month_year']))throw new HttpException(422,'Use MM/YYYY for birth month and year.');
   $entries[]=$v;
  }
  if($status==='none'&&$entries)throw new HttpException(422,'Remove person entries before choosing No casualty or rescue entries.');
  $review=$input['casualty_reviewed']??'';$notes=$input['casualty_notes']??'';if(!in_array($review,['','1'],true)||!is_string($notes)||mb_strlen(trim($notes))>1000)throw new HttpException(422,'Use the review checkbox and keep notes within 1,000 characters.');
  return ['catalog_version'=>'1.5.1','status'=>$status?:'unknown','entries'=>$entries,'reviewed'=>$review==='1','notes'=>trim($notes)];
 }
 public static function missing(array $schema,mixed $value,string $path):array {
  if($value===null)return [];$s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null')return self::missing($part,$value,$path);}
  if(isset($s['oneOf'])){foreach($s['oneOf'] as $part){$b=self::resolve($part);$t=$b['properties']['type'];if(($t['const']??null)===($value['type']??null)||in_array($value['type']??null,$t['enum']??[],true))return self::missing($b,$value,$path);}return [$path.': choose a valid option.'];}
  $out=[];if(($s['type']??'')==='object'){foreach($s['required']??[] as $key)if(!isset($value[$key]))$out[]=$path.': record '.self::label($key).'.';foreach($s['properties'] as $key=>$child)if(isset($value[$key]))$out=array_merge($out,self::missing($child,$value[$key],$path.' / '.self::label($key)));}
  if(($s['type']??'')==='array')foreach($value as $item)$out=array_merge($out,self::missing($s['items'],$item,$path));return $out;
 }
 public static function errors(?array $r):array {
  $v=self::saved($r);if(!$v)return ['Review whether this agency has casualty or rescue entries.'];$errors=[];
  if(empty($v['reviewed']))$errors[]='Confirm review of this agency casualty and rescue entries.';
  if(!in_array($v['status']??'', ['none','entries'],true))$errors[]='Confirm whether casualty or rescue entries are needed.';
  if(($v['status']??'')==='entries'&&empty($v['entries']))$errors[]='Add the known casualty or rescue person entries.';
  if(($v['status']??'')==='none'&&!empty($v['entries']))$errors[]='Review the conflicting no-entry decision.';
  foreach($v['entries']??[] as $index=>$entry){$label='Person '.($index+1);try{self::normalize(['casualty_status'=>'entries','people'=>[$entry]]);}catch(HttpException $e){$errors[]=$label.': '.$e->getMessage();continue;}
   $errors=array_merge($errors,self::missing(['$ref'=>'#/components/schemas/CasualtyRescuePayload'],$entry,$label));
   if(empty($entry['casualty'])&&empty($entry['rescue']))$errors[]=$label.': record a casualty outcome or rescue detail.';
  }return $errors;
 }
 public static function snapshot(?array $r):array {$v=self::saved($r);return ['active_entries'=>($v['status']??'')==='entries'?($v['entries']??[]):[],'retained_draft'=>$v];}
 public static function label(string $text):string{return ['FF'=>'Firefighter','NONFF'=>'Non-firefighter','ffrescue_or_nonffrescue'=>'Rescue method','injury_or_noninjury'=>'Casualty outcome','removal_or_nonremoval'=>'Primary rescue action','presence_known'=>'Occupant presence known','alerted_failed_other'=>'Operation outcome'][$text]??ucwords(strtolower(str_replace('_',' ',$text)));}
 public static function render(array $schema,string $name,mixed $value,string $title):void
 {
  $s=self::resolve($schema);
  if(isset($s['anyOf'])){foreach($s['anyOf'] as $part)if(($part['type']??'')!=='null'){self::render($part,$name,$value,$title);return;}}
  if(isset($s['oneOf'])){
   $choices=[];foreach($s['oneOf'] as $part){$branch=self::resolve($part);$rule=$branch['properties']['type'];foreach(isset($rule['const'])?[$rule['const']]:$rule['enum'] as $code)$choices[$code]=$branch;}
   echo '<div class="protection-choice mb-3"><label class="form-label">'.View::e($title).'<select class="form-select" name="'.View::e($name.'[type]').'" data-protection-select><option value="">Not yet recorded</option>';
   foreach($choices as $code=>$branch)echo '<option value="'.View::e($code).'" '.(($value['type']??'')===$code?'selected':'').'>'.View::e(self::label($code)).'</option>';echo '</select></label>';
   foreach($choices as $code=>$branch){echo '<div class="row g-3" data-protection-branch="'.View::e($code).'">';foreach($branch['properties'] as $key=>$child)if($key!=='type'){$role=in_array($key,['rank','years_of_service','mayday','ff_injury_details'],true)?'FF':($key==='presence_known'?'NONFF':'');echo '<div data-person-role="'.$role.'">';self::render($child,$name.'['.$key.']',$value[$key]??null,$child['x-ui-label']??self::label($key));echo '</div>'; }echo '</div>';}
   echo '</div>';return;
  }
  if(($s['type']??'')==='object'){foreach($s['properties'] as $key=>$child){$role=in_array($key,['rank','years_of_service','mayday','ff_injury_details'],true)?'FF':($key==='presence_known'?'NONFF':'');echo '<div data-person-role="'.$role.'">';self::render($child,$name.'['.$key.']',$value[$key]??null,$child['x-ui-label']??self::label($key));echo '</div>';}return;}
  if(($s['type']??'')==='array'){
   $item=self::resolve($s['items']);
   if(($item['type']??'')==='object'){echo '<fieldset class="mb-3"><legend class="fs-6">'.View::e($title).'</legend><p class="form-text">One row per installed system. Leave unused rows blank.</p>';for($i=0;$i<max(4,count($value??[]));$i++){echo '<div class="row g-3 border-bottom py-2">';self::render($item,$name.'['.$i.']',$value[$i]??null,'System '.($i+1));echo '</div>';}echo '</fieldset>';return;}
   echo '<fieldset class="mb-3"><legend class="fs-6">'.View::e($title).'</legend><div class="row g-2">';foreach($item['enum'] as $code)echo '<div class="col-md-6 col-xl-4"><label class="d-flex gap-2"><input class="form-check-input flex-shrink-0" type="checkbox" name="'.View::e($name.'[]').'" value="'.View::e($code).'" '.(in_array($code,$value??[],true)?'checked':'').'>'.View::e(self::label($code)).'</label></div>';echo '</div></fieldset>';return;
  }
  static $counter=0;$id='c-'.(str_contains($name,'__INDEX__')?'__INDEX__-':'').substr(hash('sha256',$name),0,12).'-'.(++$counter);echo '<div class="col-md-6 mb-3"><label class="form-label" for="'.$id.'">'.View::e($title).'</label>';
  if(in_array($s['type']??'',['integer','number'],true))echo '<input class="form-control" type="number" min="0" step="any" id="'.$id.'" name="'.View::e($name).'" value="'.View::e($value===null?'':(string)$value).'">';
  elseif(($s['type']??'')==='string'&&!isset($s['enum']))echo '<input class="form-control" id="'.$id.'" name="'.View::e($name).'" maxlength="'.($s['maxLength']??1000).'" value="'.View::e($value??'').'">';
  else{$opts=$s['enum']??[];if(($s['type']??'')==='boolean'){$opts=['yes','no'];$value=$value===null?null:($value?'yes':'no');}echo '<select class="form-select" id="'.$id.'" name="'.View::e($name).'"><option value="">Not yet recorded</option>';foreach($opts as $code)echo '<option value="'.View::e($code).'" '.($value===$code?'selected':'').'>'.View::e(self::label($code)).'</option>';echo '</select>';}
  echo '</div>';
 }
}
