<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};

final class NerisFireDetails
{
    public static function options(string $name):array
    {
        static $reference;
        $reference??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/fire-reference-1.5.1.json'),true,32,JSON_THROW_ON_ERROR);
        return $reference['schemas'][$name]['enum'];
    }
    public static function applicable(?array $report):bool
    {
        foreach(NerisIncidentTypes::saved($report) as $item)if(is_string($item['type']??null)&&str_starts_with($item['type'],'FIRE||'))return true;
        return false;
    }
    public static function saved(?array $report):array
    {
        try{$value=json_decode((string)($report['fire_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($value)?$value:[];}catch(\JsonException){return [];}
    }
    public static function requireStorage(\PDO $pdo):void
    {
        try{$pdo->query('SELECT fire_details_json FROM neris_reports WHERE 1=0');}
        catch(\PDOException $error){if(in_array($error->getCode(),['42S22','42S02'],true)||str_contains($error->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 089 in System Updates before saving fire details.');throw $error;}
    }
    private static function text(array $input,string $key,int $limit=255):?string
    {
        $value=$input[$key]??'';if(!is_string($value)||mb_strlen(trim($value))>$limit)throw new HttpException(422,'Use the displayed fire fields and their length limits.');return trim($value)===''?null:trim($value);
    }
    private static function choice(array $input,string $key,array $allowed):?string
    {
        $value=self::text($input,$key);if($value!==null&&!in_array($value,$allowed,true))throw new HttpException(422,'Choose a fire detail from the displayed options.');return $value;
    }
    private static function many(array $input,string $key,string $enum):array
    {
        $values=$input[$key]??[];$allowed=self::options($enum);
        if(!is_array($values)||count($values)>count($allowed))throw new HttpException(422,'Use the displayed fire checkboxes.');
        foreach($values as $value)if(!is_string($value)||!in_array($value,$allowed,true))throw new HttpException(422,'Choose fire details from the displayed checkbox list.');
        $values=array_values(array_unique($values));if(in_array('NONE',$values,true)&&count($values)>1)throw new HttpException(422,'None must be the only choice in an investigation or suppression-tool list.');return $values;
    }
    public static function normalize(array $input):array
    {
        $structure=$input['fire_structure']??[];$outside=$input['fire_outside']??[];
        if(!is_array($structure)||!is_array($outside))throw new HttpException(422,'Use the structure and outside fire fields.');
        $floor=self::text($structure,'floor_of_origin',20);$floorNumber=$floor===null?null:filter_var($floor,FILTER_VALIDATE_INT);
        if($floor!==null&&$floorNumber===false)throw new HttpException(422,'Enter the origin floor as a whole number: 1 for ground, negative below ground, or 0 when unknown.');
        $acres=self::text($outside,'acres_burned',40);if($acres!==null&&(!is_numeric($acres)||!is_finite((float)$acres)||(float)$acres<0))throw new HttpException(422,'Enter non-negative acres burned, or leave it blank when unknown.');
        $progress=self::choice($structure,'progression_evident',['yes','no']);$ordinance=self::choice($outside,'violated_local_ordinance',['yes','no']);
        $reviewed=self::choice($input,'fire_reviewed',['1']);
        return [
            'catalog_version'=>'1.5.1','location_type'=>self::choice($input,'fire_location_type',['STRUCTURE','OUTSIDE']),
            'water_supply'=>self::choice($input,'fire_water_supply',self::options('TypeWaterSupplyValue')),
            'investigation_needed'=>self::choice($input,'fire_investigation_needed',self::options('TypeFireInvestNeedValue')),
            'investigation_types'=>self::many($input,'fire_investigation_types','TypeFireInvestValue'),
            'suppression_appliances'=>self::many($input,'fire_suppression_appliances','TypeSuppressApplianceValue'),
            'structure'=>['floor_of_origin'=>$floorNumber,'arrival_condition'=>self::choice($structure,'arrival_condition',self::options('TypeFireConditionArrivalValue')),'damage_type'=>self::choice($structure,'damage_type',self::options('TypeFireBldgDamageValue')),'room_of_origin_type'=>self::choice($structure,'room_of_origin_type',self::options('TypeRoomValue')),'cause'=>self::choice($structure,'cause',self::options('TypeFireCauseInValue')),'progression_evident'=>$progress===null?null:$progress==='yes'],
            'outside'=>['cause'=>self::choice($outside,'cause',self::options('TypeFireCauseOutValue')),'acres_burned'=>$acres===null?null:(float)$acres,'violated_local_ordinance'=>$ordinance===null?null:$ordinance==='yes'],
            'reviewed'=>$reviewed==='1','verification_notes'=>self::text($input,'fire_verification_notes',1000)
        ];
    }
    public static function errors(?array $report):array
    {
        if(!self::applicable($report))return [];
        $saved=self::saved($report);if(!$saved)return ['Review and save the fire response details.'];
        try{
            if(!is_array($saved['structure']??null)||!is_array($saved['outside']??null))throw new HttpException(422,'Review the saved fire-location fields.');
            $structure=$saved['structure'];$outside=$saved['outside'];$structure['floor_of_origin']=isset($structure['floor_of_origin'])?(string)$structure['floor_of_origin']:'';
            foreach([['structure','progression_evident'],['outside','violated_local_ordinance']] as [$kind,$key]){if($kind==='structure')$structure[$key]=isset($structure[$key])?($structure[$key]?'yes':'no'):'';else $outside[$key]=isset($outside[$key])?($outside[$key]?'yes':'no'):'';}
            $outside['acres_burned']=isset($outside['acres_burned'])?(string)$outside['acres_burned']:'';
            self::normalize(['fire_location_type'=>$saved['location_type']??'','fire_water_supply'=>$saved['water_supply']??'','fire_investigation_needed'=>$saved['investigation_needed']??'','fire_investigation_types'=>$saved['investigation_types']??[],'fire_suppression_appliances'=>$saved['suppression_appliances']??[],'fire_structure'=>$structure,'fire_outside'=>$outside,'fire_reviewed'=>!empty($saved['reviewed'])?'1':'','fire_verification_notes'=>$saved['verification_notes']??'']);
            if(($saved['catalog_version']??'')!=='1.5.1')throw new HttpException(422,'Review the fire details against the current reference.');
        }catch(HttpException $error){return ['Review saved fire details: '.$error->getMessage()];}
        $errors=[];if(empty($saved['reviewed']))$errors[]='Confirm review of this agency fire response details.';
        foreach(['location_type'=>'fire location kind','water_supply'=>'water supply','investigation_needed'=>'investigation decision'] as $key=>$label)if(empty($saved[$key]))$errors[]='Record the '.$label.'.';
        if(empty($saved['investigation_types']))$errors[]='Record investigation types, or explicitly choose None.';
        if(($saved['location_type']??'')==='STRUCTURE')foreach(['floor_of_origin'=>'origin floor','arrival_condition'=>'arrival conditions','damage_type'=>'building damage','room_of_origin_type'=>'origin room','cause'=>'structure-fire cause'] as $key=>$label)if(($saved['structure'][$key]??null)===null)$errors[]='Record the '.$label.'.';
        if(($saved['location_type']??'')==='OUTSIDE'&&empty($saved['outside']['cause']))$errors[]='Record the outside-fire cause.';
        return $errors;
    }
    public static function snapshot(?array $report):array
    {
        $details=self::saved($report);$active=self::applicable($report);$payload=null;
        if($active&&in_array($details['location_type']??null,['STRUCTURE','OUTSIDE'],true)){$branch=$details['location_type']==='STRUCTURE'?'structure':'outside';$payload=['location_detail'=>['type'=>$details['location_type']]+($details[$branch]??[]),'water_supply'=>$details['water_supply']??null,'investigation_needed'=>$details['investigation_needed']??null,'investigation_types'=>$details['investigation_types']??[],'suppression_appliances'=>$details['suppression_appliances']??[]];}
        return ['applicable'=>$active,'active_details'=>$payload,'retained_draft'=>$details];
    }
}
