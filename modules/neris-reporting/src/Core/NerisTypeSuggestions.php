<?php
declare(strict_types=1);
namespace Modules\NerisReporting\Core;
use App\Core\{Audit,HttpException};

/** Local configuration, never an automatic final classification or provider request. */
final class NerisTypeSuggestions
{
    public static function available(\PDO $pdo):bool
    {
        try{$pdo->query('SELECT id FROM neris_type_suggestions WHERE 1=0');return true;}
        catch(\PDOException $error){if($error->getCode()==='42S02'||str_contains($error->getMessage(),'no such table'))return false;throw $error;}
    }
    public static function save(\PDO $pdo,int $organization,int $user,int $localType,string $code):void
    {
        if(!self::available($pdo))throw new HttpException(409,'Apply Core update 084_neris_type_suggestions.sql before saving suggestions.');
        $q=$pdo->prepare('SELECT is_active FROM incident_types WHERE id=?');$q->execute([$localType]);$active=$q->fetchColumn();
        if($active===false||($code!==''&&!(int)$active))throw new HttpException(422,'Choose an active local call type.');
        if($code===''){
            $pdo->prepare('DELETE FROM neris_type_suggestions WHERE organization_id=? AND local_type_id=?')->execute([$organization,$localType]);
            Audit::log('neris.suggestion_removed','organization',$organization,['local_type_id'=>$localType]);return;
        }
        NerisIncidentTypes::normalize([$code],0);
        $pdo->prepare('INSERT INTO neris_type_suggestions(organization_id,local_type_id,type_code,catalog_version,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE type_code=VALUES(type_code),catalog_version=VALUES(catalog_version),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$organization,$localType,$code,NerisIncidentTypes::VERSION,$user]);
        Audit::log('neris.suggestion_saved','organization',$organization,['local_type_id'=>$localType,'type_code'=>$code,'catalog_version'=>NerisIncidentTypes::VERSION]);
    }
    public static function find(\PDO $pdo,int $organization,int $localType):?array
    {
        if(!self::available($pdo))return null;
        $q=$pdo->prepare('SELECT m.*,o.name organization_name,t.name local_type_name FROM neris_type_suggestions m JOIN organizations o ON o.id=m.organization_id JOIN incident_types t ON t.id=m.local_type_id WHERE m.organization_id=? AND m.local_type_id=? AND t.is_active=1');$q->execute([$organization,$localType]);$row=$q->fetch(\PDO::FETCH_ASSOC);
        if(!$row||$row['catalog_version']!==NerisIncidentTypes::VERSION||!isset(NerisIncidentTypes::catalog()[$row['type_code']])||NerisIncidentTypes::catalog()[$row['type_code']]['status']!=='current')return null;
        return $row;
    }
    public static function review(array $items,?array $previous,?array $suggestion,bool $used,int $user):array
    {
        $prior=[];foreach(NerisIncidentTypes::saved($previous) as $item)if(is_array($item)&&is_string($item['type']??null)&&isset($item['reviewed_suggestion']))$prior[$item['type']]=$item['reviewed_suggestion'];
        foreach($items as &$item){
            if(isset($prior[$item['type']]))$item['reviewed_suggestion']=$prior[$item['type']];
            if($used&&$suggestion&&$item['type']===$suggestion['type_code'])$item['reviewed_suggestion']=['mapping_id'=>(int)$suggestion['id'],'organization_id'=>(int)$suggestion['organization_id'],'local_type_id'=>(int)$suggestion['local_type_id'],'type_code'=>$suggestion['type_code'],'catalog_version'=>$suggestion['catalog_version'],'mapping_updated_at'=>$suggestion['updated_at'],'reviewed_by'=>$user,'reviewed_at'=>date('Y-m-d H:i:s')];
        }unset($item);return $items;
    }
}
