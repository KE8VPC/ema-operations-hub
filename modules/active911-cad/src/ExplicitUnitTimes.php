<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class ExplicitUnitTimes
{
    public static function parse(string $details):array
    {
        $records=[];$current=null;$open=false;
        foreach(preg_split('/\r\n|\r|\n/u',$details)?:[] as $line){
            $line=trim($line);
            if(preg_match('/^\[([A-Za-z0-9][A-Za-z0-9 _.-]{0,99})\]$/D',$line,$m)){
                $unit=trim($m[1]);$key=mb_strtolower($unit);$current=$key;$open=true;
                if(!isset($records[$key]))$records[$key]=['unit'=>$unit,'times'=>[],'conflicts'=>[],'blocks'=>[]];
                $records[$key]['blocks'][]=$line;continue;
            }
            if(!$open||$current===null||$line==='')continue;
            if(preg_match('/^(Dispatched|Enroute|On Scene):\s*((?:[01]?\d|2[0-3]):[0-5]\d:[0-5]\d)$/iD',$line,$m)){
                $key=['dispatched'=>'dispatch','enroute'=>'enroute_to_scene','on scene'=>'on_scene'][strtolower($m[1])];
                $time=str_pad($m[2],8,'0',STR_PAD_LEFT);$old=$records[$current]['times'][$key]??null;
                if($old!==null&&$old!==$time)$records[$current]['conflicts'][$key]=true;
                $records[$current]['times'][$key]=$time;$records[$current]['blocks'][]=$line;
            }else{$open=false;$current=null;}
        }
        foreach($records as &$record)foreach(array_keys($record['conflicts']) as $key)unset($record['times'][$key]);unset($record);
        return array_values($records);
    }
    /** Keep the date explicit; never infer a midnight rollover or use today's date. */
    public static function dated(array $record,?string $dispatchAt):array
    {
        if(!$dispatchAt||!preg_match('/^(\d{4}-\d{2}-\d{2})[ T]/D',$dispatchAt,$m))return [];
        $date=$m[1];$valid=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);
        if(!$valid||$valid->format('Y-m-d')!==$date)return [];
        $result=[];foreach($record['times'] as $key=>$time)$result[$key]=$date.'T'.$time;return $result;
    }
}
