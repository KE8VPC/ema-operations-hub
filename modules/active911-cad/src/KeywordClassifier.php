<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;

final class KeywordClassifier
{
    public static function ready(?\PDO $pdo=null):bool
    {
        $pdo??=Database::connection();
        $sql=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='sqlite'?
            "SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name IN ('cad_keyword_rules','cad_keyword_classification_decisions')":
            "SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('cad_keyword_rules','cad_keyword_classification_decisions')";
        return (int)$pdo->query($sql)->fetchColumn()===2;
    }

    public static function normalize(string $text):string
    {
        return trim((string)preg_replace('/[^\p{L}\p{N}]+/u',' ',mb_strtolower($text,'UTF-8')));
    }

    public static function contains(string $normalizedText,string $phrase):bool
    {
        $phrase=self::normalize($phrase);
        return $phrase!==''&&str_contains(' '.$normalizedText.' ',' '.$phrase.' ');
    }

    public static function narrative(string $details):string
    {
        $lines=[];
        foreach(preg_split('/\R/u',$details)?:[] as $line){
            // These are routing/location/unit metadata, not descriptions of the call.
            if(preg_match('/^\h*(?:WS|XSTREET|LATITUDE|LONGITUDE|Dispatched(?:\h+units)?)\h*:/iu',$line))continue;
            if(preg_match('/^\h*\[\h*\d+(?:\h*,\h*\d+)*\h*\]\h*$/u',$line))continue;
            $lines[]=$line;
        }
        return implode("\n",$lines);
    }

    public static function rules(int $organizationId,?\PDO $pdo=null):array
    {
        $pdo??=Database::connection();if(!self::ready($pdo))return [];
        $q=$pdo->prepare('SELECT r.*,t.name type_name,t.is_active type_active FROM cad_keyword_rules r JOIN incident_types t ON t.id=r.incident_type_id WHERE r.organization_id=? ORDER BY r.priority,r.id LIMIT 200');
        $q->execute([$organizationId]);return $q->fetchAll();
    }

    /** First matching active rule wins, including a suggestion-only rule. */
    public static function evaluate(array $event,array $rules):array
    {
        usort($rules,static fn(array $a,array $b):int=>[(int)$a['priority'],(int)$a['id']]<=>[(int)$b['priority'],(int)$b['id']]);
        $texts=[
            'details'=>self::normalize(self::narrative((string)($event['details']??''))),
            'call_type'=>self::normalize((string)($event['event_type']??$event['call_type']??'')),
        ];
        $winner=null;$trace=[];
        foreach($rules as $rule){
            $item=['id'=>(int)$rule['id'],'name'=>$rule['name'],'priority'=>(int)$rule['priority'],'type_name'=>$rule['type_name'],'mode'=>$rule['action_mode'],'status'=>'no_match','phrase'=>null];
            if(empty($rule['is_active'])||empty($rule['type_active'])){$item['status']='disabled';$trace[]=$item;continue;}
            $field=(string)$rule['search_field'];$haystacks=$field==='both'?array_values($texts):[$texts[$field]??''];
            $excludes=json_decode((string)$rule['exclude_phrases_json'],true);$phrases=json_decode((string)$rule['match_phrases_json'],true);
            // Corrupt rule data must not silently become an automatic match.
            if(!is_array($excludes)||!is_array($phrases)||!$phrases){$item['status']='invalid';$trace[]=$item;continue;}
            $excluded=null;foreach($excludes as $phrase)foreach($haystacks as $text)if(is_string($phrase)&&self::contains($text,$phrase)){$excluded=$phrase;break 2;}
            if($excluded!==null){$item['status']='excluded';$item['phrase']=$excluded;$trace[]=$item;continue;}
            $matched=null;foreach($phrases as $phrase)foreach($haystacks as $text)if(is_string($phrase)&&self::contains($text,$phrase)){$matched=$phrase;break 2;}
            if($matched!==null){
                $item['status']=$winner===null?'winner':'lower_priority_match';$item['phrase']=$matched;
                if($winner===null)$winner=['id'=>(int)$rule['id'],'name'=>$rule['name'],'type_id'=>(int)$rule['incident_type_id'],'label'=>$rule['type_name'],'term'=>$matched,'mode'=>$rule['action_mode'],'field'=>$field];
            }
            $trace[]=$item;
        }
        return ['winner'=>$winner,'trace'=>$trace];
    }

    public static function forAgency(int $organizationId,array $event,?\PDO $pdo=null):array
    {
        return self::evaluate($event,self::rules($organizationId,$pdo));
    }

    /** Keyword rules only change type; they never select an agency or enable creation. */
    public static function automaticType(\PDO $pdo,int $organizationId,array $event,int $routeTypeId):array
    {
        $result=self::forAgency($organizationId,$event,$pdo);$winner=$result['winner'];
        $typeId=$winner&&$winner['mode']==='automatic'?(int)$winner['type_id']:$routeTypeId;
        $q=$pdo->prepare('SELECT id,name FROM incident_types WHERE id=? AND is_active=1');$q->execute([$typeId]);$type=$q->fetch();
        return ['type_id'=>$type?(int)$type['id']:0,'type_name'=>$type?$type['name']:null,'source'=>$winner&&$winner['mode']==='automatic'?'keyword':'route','winner'=>$winner,'trace'=>$result['trace']];
    }

    public static function record(\PDO $pdo,int $eventId,int $incidentId,int $organizationId,array $selection):void
    {
        if(!self::ready($pdo))return;$winner=$selection['winner'];
        $pdo->prepare('INSERT INTO cad_keyword_classification_decisions(cad_event_id,incident_id,organization_id,matched_rule_id,rule_name,matched_phrase,action_mode,selected_type_id,selected_type_name,selection_source,created_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW())')->execute([
            $eventId,$incidentId,$organizationId,$winner['id']??null,$winner['name']??null,$winner['term']??null,$winner['mode']??null,$selection['type_id'],$selection['type_name'],$selection['source']
        ]);
    }

    public static function latest(int $eventId):?array
    {
        if(!self::ready())return null;$q=Database::connection()->prepare('SELECT * FROM cad_keyword_classification_decisions WHERE cad_event_id=? ORDER BY id DESC LIMIT 1');$q->execute([$eventId]);return $q->fetch()?:null;
    }
}
