<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;

use App\Core\Database;

final class FilenameProfiles
{
    public const KEY='pager_audio.filename_profiles.v1';
    public static function defaults():array
    {
        return [
            ['name'=>'TwoToneDetect','format'=>'twotonedetect','template'=>'','timezone'=>'','receiver'=>'','enabled'=>1],
            ['name'=>'Tone Sentry','format'=>'tone-sentry','template'=>'','timezone'=>'','receiver'=>'','enabled'=>0],
        ];
    }
    public static function load():array
    {
        $stmt=Database::connection()->prepare('SELECT setting_value FROM app_settings WHERE setting_key=?');
        $stmt->execute([self::KEY]);$raw=$stmt->fetchColumn();
        return $raw===false?self::defaults():self::validate(json_decode((string)$raw,true,32,JSON_THROW_ON_ERROR));
    }
    public static function validate(mixed $rows):array
    {
        if(!is_array($rows)||count($rows)>20)throw new \InvalidArgumentException('Use at most 20 filename profiles.');
        $result=[];$names=[];$signatures=[];
        foreach($rows as $row){
            if(!is_array($row))throw new \InvalidArgumentException('Invalid profile fields.');
            $p=[];foreach(['name','format','template','timezone','receiver'] as $key){if(isset($row[$key])&&!is_string($row[$key]))throw new \InvalidArgumentException('Profile fields must be text.');$p[$key]=trim($row[$key]??'');}
            if($p['name']===''&&empty($row['enabled']))continue;
            $p['enabled']=empty($row['enabled'])?0:1;
            if($p['name']===''||strlen($p['name'])>80||isset($names[strtolower($p['name'])]))throw new \InvalidArgumentException('Each profile needs a unique name of at most 80 characters.');
            $names[strtolower($p['name'])]=true;
            if(!in_array($p['format'],['twotonedetect','tone-sentry','custom'],true))throw new \InvalidArgumentException('Choose a supported filename format.');
            if($p['timezone']!==''&&!in_array($p['timezone'],\DateTimeZone::listIdentifiers(),true)&&$p['timezone']!=='UTC')throw new \InvalidArgumentException('Choose a named recording timezone, such as America/New_York.');
            if(strlen($p['receiver'])>64||preg_match('/[^A-Za-z0-9.-]/',$p['receiver']))throw new \InvalidArgumentException('Receiver filters may use letters, numbers, dots and hyphens, up to 64 characters.');
            if($p['format']==='custom')self::pattern($p['template']);else $p['template']='';
            $signature=$p['format'].'|'.$p['template'].'|'.strtolower($p['receiver']);
            if($p['enabled']&&isset($signatures[$signature]))throw new \InvalidArgumentException('Two enabled profiles have the same format and receiver filter.');
            if($p['enabled'])$signatures[$signature]=true;
            $result[]=$p;
        }
        return $result;
    }
    public static function pattern(string $template):string
    {
        if(strlen($template)>200||!str_ends_with(strtolower($template),'.mp3')||preg_match('/[\x00-\x1f\x7f\/\\\\]/',$template))throw new \InvalidArgumentException('Use a filename template ending in .mp3, at most 200 characters, without paths.');
        $tokens=['agency'=>'.{1,150}?','year'=>'[0-9]{4}','month'=>'[0-9]{2}','day'=>'[0-9]{2}','hour'=>'[0-9]{2}','minute'=>'[0-9]{2}','second'=>'[0-9]{2}','receiver'=>'[A-Za-z0-9][A-Za-z0-9.-]{0,63}','id'=>'[A-Za-z0-9][A-Za-z0-9-]{0,63}'];
        $parts=preg_split('/(\{[a-z]+\})/',$template,-1,PREG_SPLIT_DELIM_CAPTURE);$seen=[];$regex='';
        foreach($parts as $part){if(preg_match('/^\{([a-z]+)\}$/D',$part,$m)){$token=$m[1];if(!isset($tokens[$token])||isset($seen[$token]))throw new \InvalidArgumentException('Unknown or repeated template token.');$seen[$token]=true;$regex.='(?<'.$token.'>'.$tokens[$token].')';}else{if(strpbrk($part,'{}')!==false)throw new \InvalidArgumentException('Invalid template token.');$regex.=preg_quote($part,'~');}}
        foreach(['agency','year','month','day','hour','minute','second'] as $token)if(!isset($seen[$token]))throw new \InvalidArgumentException('Template needs agency and all six date/time tokens.');
        return '~\A'.$regex.'\z~i';
    }
    public static function evaluate(string $filename,array $profiles,string $sourceTimezone,string $appTimezone):array
    {
        if(strlen($filename)>255||preg_match('/[\x00-\x1f\x7f\/\\\\]/',$filename))return ['status'=>'unmatched','parsed'=>null,'matches'=>[]];
        $matches=[];
        foreach($profiles as $profile){
            if(!$profile['enabled'])continue;
            $zone=$profile['timezone']?:$sourceTimezone;
            if($profile['format']==='custom'){
                if(!preg_match(self::pattern($profile['template']),$filename,$m))continue;
                $canonical=sprintf('%s_%s_%s_%s_%s_%s_%s.mp3',$m['agency'],$m['year'],$m['month'],$m['day'],$m['hour'],$m['minute'],$m['second']);
                $parsed=FilenameDecoder::decode($canonical,$zone,$appTimezone);
                if($parsed){$parsed['file_name']=$filename;$parsed['format']='custom';$parsed['receiver']=$m['receiver']??null;$parsed['recording_id']=$m['id']??null;}
            }else{$parsed=FilenameDecoder::decode($filename,$zone,$appTimezone);if($parsed&&$parsed['format']!==$profile['format'])$parsed=null;}
            if(!$parsed)continue;
            if($profile['receiver']!==''&&strcasecmp($profile['receiver'],$parsed['receiver']??'')!==0)continue;
            $parsed['profile_name']=$profile['name'];$matches[]=$parsed;
        }
        if(count($matches)!==1)return ['status'=>$matches?'ambiguous':'unmatched','parsed'=>null,'matches'=>array_column($matches,'profile_name')];
        if($matches[0]['ambiguous_time'])return ['status'=>'ambiguous_time','parsed'=>null,'matches'=>[$matches[0]['profile_name']]];
        return ['status'=>'matched','parsed'=>$matches[0],'matches'=>[$matches[0]['profile_name']]];
    }
    public static function matchingRules(string $agency,array $rules):array
    {
        $key=mb_strtolower(FilenameDecoder::normalizeAgency($agency),'UTF-8');
        return array_values(array_filter($rules,static fn(array $rule):bool=>mb_strtolower(FilenameDecoder::normalizeAgency((string)$rule['filename_key']),'UTF-8')===$key));
    }
}
