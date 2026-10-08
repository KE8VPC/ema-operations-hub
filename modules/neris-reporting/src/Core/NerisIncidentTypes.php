<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};

/** Pinned official identifiers; reporting selection never changes dispatch or local type. */
final class NerisIncidentTypes
{
    public const VERSION='1.5.1';
    public static function catalog():array
    {
        static $values=null;
        if($values===null){$data=json_decode((string)file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/incident-types-1.5.1.json'),true,64,JSON_THROW_ON_ERROR);$values=array_column($data['values'],null,'code');}
        return $values;
    }
    public static function normalize(mixed $codes,mixed $primary):array
    {
        if(!is_array($codes)||count($codes)>3)throw new HttpException(422,'Choose up to three NERIS reporting types.');
        if(!is_string($primary)&&!is_int($primary)&&$primary!==null)throw new HttpException(422,'Mark one selected NERIS type as primary.');
        $result=[];$catalog=self::catalog();
        foreach($codes as $slot=>$code){
            if(!in_array($slot,[0,1,2],true))throw new HttpException(422,'Use the three displayed reporting type choices.');
            if(!is_string($code))throw new HttpException(422,'Choose a NERIS type from the list.');
            $code=trim($code);if($code==='')continue;
            if(!isset($catalog[$code])||$catalog[$code]['status']!=='current')throw new HttpException(422,'Choose a current NERIS type from the list.');
            if(isset($result[$code]))throw new HttpException(422,'Choose each NERIS type only once.');
            $result[$code]=['type'=>$code,'primary'=>(string)$slot===(string)$primary];
        }
        if($result&&count(array_filter($result,static fn($item)=>$item['primary']))!==1)throw new HttpException(422,'Mark one selected NERIS type as primary.');
        return array_values($result);
    }
    public static function saved(?array $report):array
    {
        if(!$report)return [];
        if(!empty($report['incident_types_json'])){try{$items=json_decode($report['incident_types_json'],true,16,JSON_THROW_ON_ERROR);if(is_array($items))return $items;}catch(\JsonException){}}
        return !empty($report['incident_type_code'])?[['type'=>$report['incident_type_code'],'primary'=>true]]:[];
    }
    public static function errors(?array $report):array
    {
        $items=self::saved($report);$errors=[];$seen=[];$primary=0;$catalog=self::catalog();
        if(!$items||count($items)>3)return ['Choose one to three official NERIS reporting types.'];
        foreach($items as $item){if(!is_array($item)||!is_string($item['type']??null)){$errors[]='Review the saved reporting types.';continue;}$code=$item['type'];if(!isset($catalog[$code])||$catalog[$code]['status']!=='current')$errors[]='Replace an unknown or retired reporting type with a current NERIS choice.';if(isset($seen[$code]))$errors[]='Reporting types must be different.';$seen[$code]=true;if(($item['primary']??false)===true)$primary++;}
        if($primary!==1)$errors[]='Mark one reporting type as primary.';
        if(($report['incident_types_catalog_version']??null)!==self::VERSION)$errors[]='Review and save reporting types using the current catalog.';
        return array_values(array_unique($errors));
    }
}
