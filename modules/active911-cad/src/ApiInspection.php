<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class ApiInspection
{
    private const FIELDS=[
        'provider_event_id'=>['id','alert_id','uuid','external_id'],
        'cad_number'=>['cad_number','incident_number','number','call_number'],
        'agency'=>['agency','agency_name','department','agency_id'],
        'call_type'=>['call_type','type','incident_type','nature'],
        'priority'=>['priority','priority_name'],
        'place'=>['place','place_name','location_name'],
        'address'=>['address','location','full_address'],
        'city'=>['city','municipality'],
        'map_reference'=>['map_reference','map_page'],
        'units'=>['units','dispatched_units'],
        'details'=>['details','description','narrative','notes'],
        'latitude'=>['latitude','lat'],'longitude'=>['longitude','lng','lon'],
        'dispatched_at'=>['dispatched_at','dispatched','dispatch_time','time_dispatched','alert_time','opened_at','created_at','created','timestamp','time'],
    ];
    private const USES=[
        'provider_event_id'=>'Call identity and duplicate detection',
        'cad_number'=>'Dispatch reference and duplicate review',
        'agency'=>'Agency identification; connection and call rules determine ownership',
        'call_type'=>'Provider call label; optionally searched by agency keyword classification rules',
        'priority'=>'CAD priority; explicit active mapping wins, otherwise incident priority defaults to Normal',
        'place'=>'Place name in incident location details',
        'address'=>'Incident location, list subtitle and duplicate review',
        'city'=>'City in incident location details',
        'map_reference'=>'Stored CAD reference; no automatic incident field',
        'units'=>'CAD dispatched-unit text; not unit response timestamps',
        'details'=>'Situation narrative and agency keyword classification; WS identifies routing page group and known metadata lines are excluded from keyword matching',
        'latitude'=>'Incident coordinates and map placement',
        'longitude'=>'Incident coordinates and map placement',
        'dispatched_at'=>'Dispatch time used for incident opening time',
        'lifecycle_state'=>'CAD lifecycle; importer currently initializes new',
    ];

    public static function prepare(array $report):array
    {
        $rows=[];$removed=0;$truncated=false;
        foreach($report['responses'] as &$response){
            $response['body']=self::redact($response['body'],$removed);
            $walk=function(mixed $value,string $path,int $depth=0)use(&$walk,&$rows,&$truncated,$response):void{
                if($depth>16||count($rows)>=1500){$truncated=true;return;}
                $key=$response['name'].'|'.$path;
                $type=is_array($value)?(array_is_list($value)?'array':'object'):get_debug_type($value);
                if(!isset($rows[$key]))$rows[$key]=['response'=>$response['name'],'path'=>$path,'types'=>[],'count'=>0,'nonempty'=>0,'example'=>'','use'=>self::usage($path)];
                $rows[$key]['types'][$type]=true;$rows[$key]['count']++;
                if($value!==null&&$value!==''&&$value!==[])$rows[$key]['nonempty']++;
                if(!is_array($value)&&$rows[$key]['example']===''&&$value!==null)$rows[$key]['example']=mb_substr(is_bool($value)?($value?'true':'false'):(string)$value,0,240);
                if(!is_array($value))return;
                if(array_is_list($value)){
                    foreach(array_slice($value,0,100) as $child)$walk($child,$path.'[]',$depth+1);
                    if(count($value)>100)$truncated=true;
                }else foreach($value as $name=>$child)$walk($child,$path.'.'.$name,$depth+1);
            };
            $walk($response['body'],'$');
        }
        unset($response);
        $report['normalized']=self::redact($report['normalized']??[],$removed);
        foreach($rows as &$row)$row['types']=implode(', ',array_keys($row['types']));unset($row);
        $report['fields']=array_values($rows);$report['credential_fields_redacted']=$removed;$report['field_scan_limited']=$truncated;
        return $report;
    }

    public static function redact(mixed $value,int &$removed,int $depth=0):mixed
    {
        if($depth>32)return '[depth limit]';
        if(is_array($value)){
            $out=[];foreach($value as $key=>$child){
                if(is_string($key)&&preg_match('/token|password|secret|authorization|credential|api.?key|cookie/i',$key)){$out[$key]='[credential redacted]';$removed++;}
                else $out[$key]=self::redact($child,$removed,$depth+1);
            }return $out;
        }
        if(is_string($value)){
            $value=preg_replace('/(?i)([?&](?:access_token|refresh_token|api_key|token)=)[^&\s]+/','$1[redacted]',$value)??'';
            return preg_replace('/(?i)\bBearer\s+[A-Za-z0-9._~-]+/','Bearer [redacted]',$value)??'';
        }
        return $value;
    }

    public static function usage(string $path):string
    {
        // Restrict mappings to an alert/envelope object; agency metadata and nested device IDs are different fields.
        if(!preg_match('/^\$\.(?:message\.alert|message\.alerts\[\]|event)\.([^.\[\]]+)$/',$path,$match))return 'Response metadata or nested data; not mapped directly to an incident';
        $field=$match[1];if(isset(self::USES[$field]))return $field.' — '.self::USES[$field];foreach(self::FIELDS as $target=>$aliases)if(in_array($field,$aliases,true))return $target.' — '.self::USES[$target];
        if($field==='lifecycle_state')return self::USES[$field];
        return 'Received but not mapped by the current alert importer; candidate for future development';
    }
}
