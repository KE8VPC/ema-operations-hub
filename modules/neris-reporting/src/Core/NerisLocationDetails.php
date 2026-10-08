<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{HttpException};

final class NerisLocationDetails
{
    public const TEXT_FIELDS=['complete_number','street_prefix_direction','street','street_postfix_direction','postal_community','incorporated_municipality','unincorporated_community','county','postal_code','postal_code_extension','site','structure','floor','unit_prefix','unit_value','room','distance_marker','additional_info','street_prefix_modifier','street_postfix_modifier','street_preposition_type_separator','number_prefix','number_suffix','number','neighborhood_community','subsite','wing','section','row','seat','marker'];
    public const ENUM_FIELDS=['state'=>'StatesTerrs','country'=>'TypeLocCspCountryValue','street_prefix'=>'TypeLocSnPrePostValue','street_postfix'=>'TypeLocSnPrePostValue','direction_of_travel'=>'TypeLocSnDirectionValue','place_type'=>'TypeLocPlaceValue'];
    public static function options(string $name):array
    {
        static $reference;
        $reference??=json_decode(file_get_contents(ROOT_PATH.'/modules/neris-reporting/data/location-reference-1.5.1.json'),true,64,JSON_THROW_ON_ERROR);
        return $reference['schemas'][$name]['enum'];
    }
    public static function requireStorage(\PDO $pdo):void
    {
        try{$pdo->query('SELECT location_details_json FROM neris_reports WHERE 1=0');}
        catch(\PDOException $error){if(in_array($error->getCode(),['42S22','42S02'],true)||str_contains($error->getMessage(),'no such'))throw new HttpException(409,'Apply Core update 088 in System Updates before saving reporting locations.');throw $error;}
    }
    public static function saved(?array $report):array
    {
        try{$value=json_decode((string)($report['location_details_json']??''),true,32,JSON_THROW_ON_ERROR);return is_array($value)?$value:[];}catch(\JsonException){return [];}
    }
    private static function text(array $input,string $key,int $limit=255):?string
    {
        $value=$input[$key]??'';
        if(!is_string($value)||mb_strlen(trim($value))>$limit)throw new HttpException(422,'Enter location text within the displayed field limits.');
        return trim($value)===''?null:trim($value);
    }
    private static function choice(array $input,string $key,string $enum):?string
    {
        $value=self::text($input,$key);
        if($value!==null&&!in_array($value,self::options($enum),true))throw new HttpException(422,'Choose a location option from the displayed list.');return $value;
    }
    private static function location(array $input):array
    {
        $address=[];
        foreach(self::TEXT_FIELDS as $key)$address[$key]=self::text($input,$key);
        foreach(self::ENUM_FIELDS as $key=>$enum)$address[$key]=self::choice($input,$key,$enum);
        $rows=$input['cross_streets']??[];
        if(!is_array($rows)||count($rows)>2)throw new HttpException(422,'Enter up to two cross streets.');
        $cross=[];$seen=[];
        foreach($rows as $row){
            if(!is_array($row))throw new HttpException(422,'Use the displayed cross-street fields.');
            $item=['street'=>self::text($row,'street'),'street_prefix_direction'=>self::text($row,'street_prefix_direction'),'street_postfix'=>self::choice($row,'street_postfix','TypeLocSnPrePostValue'),'cross_street_modifier'=>self::choice($row,'cross_street_modifier','TypeLocationCrossStreetValue')];
            if(!array_filter($item,static fn($v)=>$v!==null))continue;
            if($item['street']===null)throw new HttpException(422,'Enter a name for each cross street you record.');
            $identity=mb_strtolower(implode('|',array_slice($item,0,3)));if(isset($seen[$identity]))throw new HttpException(422,'Enter each cross street once.');$seen[$identity]=true;$cross[]=$item;
        }
        $address['cross_streets']=$cross;
        $point=[];
        foreach(['latitude'=>90,'longitude'=>180] as $key=>$range){$value=self::text($input,$key,40);if($value!==null&&(!is_numeric($value)||!is_finite((float)$value)||abs((float)$value)>$range))throw new HttpException(422,'Enter valid latitude and longitude values.');$point[$key]=$value===null?null:(float)$value;}
        if(($point['latitude']===null)!==($point['longitude']===null))throw new HttpException(422,'Enter both coordinates, or leave both blank.');
        $confirmation=$input['confirmed']??'';if(!is_string($confirmation)||!in_array($confirmation,['','1'],true))throw new HttpException(422,'Use the location confirmation checkbox.');
        return ['address'=>$address,'point'=>$point,'township'=>self::text($input,'township'),'verification_notes'=>self::text($input,'verification_notes',1000),'confirmed'=>$confirmation==='1'];
    }
    public static function normalize(array $input):array
    {
        $mode=$input['dispatch_location_mode']??'unknown';
        if(!is_string($mode)||!in_array($mode,['unknown','same','separate'],true))throw new HttpException(422,'Choose how the dispatch location relates to the incident location.');
        $locations=$input['locations']??[];
        if(!is_array($locations)||!is_array($locations['incident']??[])||!is_array($locations['dispatch']??[]))throw new HttpException(422,'Use the displayed reporting location fields.');
        // Preserve a separately entered dispatch draft when switching modes.
        return ['catalog_version'=>'1.5.1','incident'=>self::location($locations['incident']??[]),'dispatch_mode'=>$mode,'dispatch'=>self::location($locations['dispatch']??[])];
    }
    public static function errors(?array $report):array
    {
        $details=self::saved($report);$errors=[];
        if(!$details)return ['Review and save the structured reporting location.'];
        try{
            $input=[];foreach(['incident','dispatch'] as $kind){$part=$details[$kind]??[];$input[$kind]=($part['address']??[])+['township'=>$part['township']??'','verification_notes'=>$part['verification_notes']??'','confirmed'=>!empty($part['confirmed'])?'1':''];foreach($part['point']??[] as $key=>$value)$input[$kind][$key]=$value===null?'':(string)$value;}
            self::normalize(['locations'=>$input,'dispatch_location_mode'=>$details['dispatch_mode']??'unknown']);
            if(($details['catalog_version']??'')!=='1.5.1')throw new HttpException(422,'Review reporting locations against the current reference.');
        }catch(HttpException $error){return ['Review saved reporting locations: '.$error->getMessage()];}
        $check=static function(array $location,string $label)use(&$errors):void{
            if(empty($location['confirmed']))$errors[]='Confirm the '.$label.' location.';
            $address=$location['address']??[];$point=$location['point']??[];
            if(empty($address['street'])&&empty($address['site'])&&empty($address['distance_marker'])&&!(isset($point['latitude'],$point['longitude'])))$errors[]='Add a street, named site, distance marker or coordinate pair for the '.$label.' location.';
        };
        $check($details['incident'],'incident');
        if(($details['dispatch_mode']??'unknown')==='unknown')$errors[]='Confirm whether dispatch used the incident location or a different location.';
        if(($details['dispatch_mode']??'')==='separate')$check($details['dispatch'],'dispatch');
        return $errors;
    }
    public static function summary(array $location):string
    {
        $address=$location['address']??[];$parts=[];
        foreach(['complete_number','street_prefix','street_prefix_direction','street','street_postfix','street_postfix_direction','incorporated_municipality','county','state','postal_code'] as $key)if(($address[$key]??null)!==null)$parts[]=$address[$key];
        if(!$parts)foreach(['site','distance_marker'] as $key)if(!empty($address[$key]))$parts[]=$address[$key];
        $point=$location['point']??[];if(!$parts&&isset($point['latitude'],$point['longitude']))$parts[]=$point['latitude'].', '.$point['longitude'];
        return implode(' ',$parts)?:'Not entered';
    }
    public static function nerisPoint(array $location):?array
    {
        if(empty($location['confirmed'])||!is_array($location['point']??null))return null;
        $lat=$location['point']['latitude']??null;$lon=$location['point']['longitude']??null;
        if($lat===null||$lon===null||$lat===''||$lon===''||!is_numeric($lat)||!is_numeric($lon)||!is_finite((float)$lat)||!is_finite((float)$lon)||abs((float)$lat)>90||abs((float)$lon)>180)return null;
        return ['crs'=>4326,'geometry'=>['type'=>'Point','coordinates'=>[(float)$lon,(float)$lat]]];
    }
    public static function snapshot(?array $report):array
    {
        $details=self::saved($report);
        $details['effective_dispatch']=match($details['dispatch_mode']??'unknown'){'same'=>$details['incident']??null,'separate'=>$details['dispatch']??null,default=>null};
        $details['incident_neris_point']=self::nerisPoint($details['incident']??[]);
        $details['dispatch_neris_point']=self::nerisPoint($details['effective_dispatch']??[]);
        return $details;
    }
}
