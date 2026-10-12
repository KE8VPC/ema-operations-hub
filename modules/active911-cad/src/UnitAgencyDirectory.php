<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class UnitAgencyDirectory
{
    public static function ready(\PDO $pdo):bool
    {
        try{$pdo->query('SELECT id FROM cad_unit_agency_rules WHERE 1=0');return true;}catch(\PDOException $e){if(in_array($e->getCode(),['42S02'],true)||str_contains($e->getMessage(),'no such table'))return false;throw $e;}
    }
    public static function rows(\PDO $pdo,int $connection):array
    {
        $q=$pdo->prepare('SELECT r.*,o.name organization_name FROM cad_unit_agency_rules r LEFT JOIN organizations o ON o.id=r.organization_id WHERE r.connection_id=? ORDER BY r.match_kind,r.range_start,r.unit_value,r.id');$q->execute([$connection]);return $q->fetchAll(\PDO::FETCH_ASSOC);
    }
    public static function inspect(string $text,array $rules):array
    {
        $result=[];
        foreach(RouteMatch::units($text) as $unit){
            $exact=[];$ranges=[];
            foreach($rules as $rule){
                if($rule['match_kind']==='exact'&&mb_strtolower(trim($rule['unit_value']))===mb_strtolower($unit))$exact[]=$rule;
                elseif($rule['match_kind']==='range'&&preg_match('/^\d{1,7}$/D',$unit)&&(int)$unit>=(int)$rule['range_start']&&(int)$unit<=(int)$rule['range_end'])$ranges[]=$rule;
            }
            $matches=$exact?:$ranges;$targets=[];
            foreach($matches as $rule){$key=!empty($rule['organization_id'])?'local:'.$rule['organization_id']:'outside:'.mb_strtolower(trim($rule['outside_agency_name']));$targets[$key]=$rule;}
            $state=count($targets)>1?'conflict':(count($targets)===1?'matched':'unmapped');
            $rule=$state==='matched'?array_values($targets)[0]:null;
            $result[]=['unit'=>$unit,'state'=>$state,'organization_id'=>$rule&&!empty($rule['organization_id'])?(int)$rule['organization_id']:null,'agency_name'=>$rule?($rule['organization_name']?:$rule['outside_agency_name']):null,'outside'=>$rule&&empty($rule['organization_id']),'matched_by'=>$rule?$rule['match_kind']:null];
        }
        return $result;
    }
    public static function save(\PDO $pdo,int $connection,int $user,array $input):void
    {
        $id=(int)($input['rule_id']??0);$kind=(string)($input['match_kind']??'exact');$value=trim((string)($input['unit_value']??''));$name=trim((string)($input['outside_agency_name']??''));$org=(int)($input['organization_id']??0);
        $start=filter_var($input['range_start']??null,FILTER_VALIDATE_INT);$end=filter_var($input['range_end']??null,FILTER_VALIDATE_INT);
        if(!in_array($kind,['exact','range'],true)||mb_strlen($value)>100||mb_strlen($name)>190||($kind==='exact'&&($value===''||preg_match('/[,;\r\n]/u',$value)))||($kind==='range'&&($start===false||$end===false||$start<0||$end<$start||$end>9999999)))throw new \InvalidArgumentException('Enter one exact unit or a valid whole-number range from 0 to 9999999.');
        if(!$org&&$name==='')throw new \InvalidArgumentException('Choose a local agency or enter the outside agency name.');
        if($org){$q=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$org]);if(!$q->fetchColumn())throw new \InvalidArgumentException('Choose an active local agency.');$name='';}
        if($id){$q=$pdo->prepare('SELECT id FROM cad_unit_agency_rules WHERE id=? AND connection_id=?');$q->execute([$id,$connection]);if(!$q->fetchColumn())throw new \InvalidArgumentException('Unit assignment not found for this connection.');}
        $q=$pdo->prepare('SELECT id FROM cad_unit_agency_rules WHERE connection_id=? AND match_kind=? AND id<>? AND ((?=\'exact\' AND LOWER(unit_value)=LOWER(?)) OR (?=\'range\' AND range_start=? AND range_end=?))');$q->execute([$connection,$kind,$id,$kind,$value,$kind,$start,$end]);if($q->fetchColumn())throw new \InvalidArgumentException('That exact unit or range already exists. Edit the saved assignment.');
        if(!$id){$q=$pdo->prepare('SELECT COUNT(*) FROM cad_unit_agency_rules WHERE connection_id=?');$q->execute([$connection]);if((int)$q->fetchColumn()>=500)throw new \InvalidArgumentException('This connection already has 500 assignments. Remove unused entries first.');}
        $args=[$kind,$kind==='exact'?$value:'',$kind==='range'?$start:null,$kind==='range'?$end:null,$org?:null,$name];
        if($id)$pdo->prepare('UPDATE cad_unit_agency_rules SET match_kind=?,unit_value=?,range_start=?,range_end=?,organization_id=?,outside_agency_name=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND connection_id=?')->execute([...$args,$id,$connection]);
        else $pdo->prepare('INSERT INTO cad_unit_agency_rules(match_kind,unit_value,range_start,range_end,organization_id,outside_agency_name,connection_id,created_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,CURRENT_TIMESTAMP,CURRENT_TIMESTAMP)')->execute([...$args,$connection,$user]);
    }
    public static function delete(\PDO $pdo,int $connection,int $id):void
    {
        $q=$pdo->prepare('DELETE FROM cad_unit_agency_rules WHERE id=? AND connection_id=?');$q->execute([$id,$connection]);if(!$q->rowCount())throw new \InvalidArgumentException('Unit assignment not found for this connection.');
    }
}
