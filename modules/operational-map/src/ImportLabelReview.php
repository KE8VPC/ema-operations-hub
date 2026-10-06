<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\HttpException;

final class ImportLabelReview
{
    private static function length(string $value): int
    {
        if(function_exists('mb_strlen'))return mb_strlen($value,'UTF-8');
        return preg_match_all('/./us',$value);
    }
    private static function cut(string $value,int $start,int $limit): string
    {
        if(function_exists('mb_substr'))return mb_substr($value,$start,$limit,'UTF-8');
        return implode('',array_slice(preg_split('//u',$value,-1,PREG_SPLIT_NO_EMPTY)?:[],$start,$limit));
    }
    public static function properties(array $row): array
    {
        $properties=json_decode((string)($row['properties_json']??'{}'),true,64,JSON_THROW_ON_ERROR);
        return is_array($properties)?$properties:[];
    }
    public static function fields(array $rows): array
    {
        $fields=['__source_name'];
        foreach($rows as $row)foreach(self::properties($row) as $key=>$value)
            if(is_string($key)&&$key!==''&&(is_scalar($value)||$value===null))$fields[]=$key;
        $fields=array_values(array_unique($fields));
        $source=array_shift($fields);sort($fields,SORT_NATURAL|SORT_FLAG_CASE);
        return array_merge([$source],$fields);
    }
    public static function value(array $row,string $field): string
    {
        $value=$field==='__source_name'?($row['name']??''):(self::properties($row)[$field]??'');
        return is_scalar($value)?self::cut(trim(is_bool($value)?($value?'Yes':'No'):(string)$value),0,190):'';
    }
    public static function apply(array $row,string $primary,string $secondary,mixed $manualName,mixed $manualDetail,mixed $extra): array
    {
        if(!is_scalar($manualName)||!is_scalar($manualDetail)||!is_array($extra))throw new HttpException(422,'Enter plain text for manual map values.');
        $name=trim((string)$manualName);$detail=trim((string)$manualDetail);
        if(self::length($name)>190||self::length($detail)>190)throw new HttpException(422,'Manual map labels must be 190 characters or fewer.');
        if(count($extra)>2)throw new HttpException(422,'Add no more than two additional fields per feature.');
        $fields=[];
        foreach($extra as $entry){
            if(!is_array($entry)||!is_scalar($entry['key']??'')||!is_scalar($entry['value']??''))throw new HttpException(422,'Enter plain text for additional fields.');
            $key=trim((string)($entry['key']??''));$value=trim((string)($entry['value']??''));
            if($key===''&&$value==='')continue;
            if($key===''||$value==='')throw new HttpException(422,'Enter both a field name and its value.');
            if(self::length($key)>60||self::length($value)>500)throw new HttpException(422,'Additional field names must be 60 characters or fewer; values must be 500 characters or fewer.');
            if(array_key_exists($key,$fields))throw new HttpException(422,'Give each additional field a different name.');
            $fields[$key]=$value;
        }
        $label=$name!==''?$name:self::value($row,$primary);
        if($label==='')$label=self::cut((string)$row['name'],0,190);
        $support=$detail!==''?$detail:($secondary!==''?self::value($row,$secondary):'');
        $lines=$support!==''?[$support]:[];
        foreach($fields as $key=>$value)$lines[]=$key.': '.$value;
        return ['name'=>$label,'detail'=>implode("\n",$lines),'provenance'=>[
            'source_properties'=>self::properties($row),
            'review'=>['source_name'=>$row['name'],'primary_field'=>$primary,'secondary_field'=>$secondary?:null,
                'manual_primary'=>$name?:null,'manual_secondary'=>$detail?:null,'additional_fields'=>$fields]
        ]];
    }
}
